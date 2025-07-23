<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\User;

class CourseController extends Controller
{
    /**
     * Display courses for instructor management
     */
    public function index()
    {
        // Only allow instructors to access this page
        if (Auth::user()->role !== 'instructor') {
            return redirect()->route('student.dashboard');
        }

        $user = Auth::user();
        $courses = Course::where('instructor_id', $user->id)->with(['students' => function ($query) {
            $query->select('users.id', 'users.first_name', 'users.last_name', 'users.email', 'users.user_id')
                ->withPivot('created_at');
        }])->get();

        // Calculate stats
        $stats = [
            'activeCourses' => $courses->count(),
            'totalStudents' => $courses->sum(function ($course) {
                return $course->students()->count();
            }),
            'pendingGrades' => 0, // Can be calculated from pending assignments/exams
            'currentSemester' => 'Summer 2025'
        ];

        return view('courses.manage', compact('courses', 'stats'));
    }

    /**
     * Store a new course
     */
    public function store(Request $request)
    {
        // Only allow instructors to create courses
        if (Auth::user()->role !== 'instructor') {
            return redirect()->route('student.dashboard');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:courses,code',
            'credits' => 'required|integer|min:1|max:6',
            'capacity' => 'required|integer|min:1|max:500',
            'semester' => 'required|string|max:50',
            'days' => 'nullable|string|max:20',
            'time' => 'nullable|string',
            'room' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'prerequisites' => 'nullable|string|max:255'
        ]);

        $validated['instructor_id'] = Auth::user()->id;
        $validated['schedule'] = ($validated['days'] ?? '') . ' ' . ($validated['time'] ?? '');

        Course::create($validated);

        return redirect()->route('courses.index')->with('success', 'Course created successfully!');
    }

    /**
     * Show the form for editing a course
     */
    public function edit(Course $course)
    {
        // Only allow course instructor to edit
        if (Auth::user()->id !== $course->instructor_id) {
            return redirect()->route('courses.index')->with('error', 'Unauthorized access.');
        }

        return response()->json($course);
    }

    /**
     * Update the specified course
     */
    public function update(Request $request, Course $course)
    {
        // Only allow course instructor to update
        if (Auth::user()->id !== $course->instructor_id) {
            return redirect()->route('courses.index')->with('error', 'Unauthorized access.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:courses,code,' . $course->id,
            'credits' => 'required|integer|min:1|max:6',
            'capacity' => 'required|integer|min:1|max:500',
            'semester' => 'required|string|max:50',
            'days' => 'nullable|string|max:20',
            'time' => 'nullable|string',
            'room' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'prerequisites' => 'nullable|string|max:255'
        ]);

        $validated['schedule'] = ($validated['days'] ?? '') . ' ' . ($validated['time'] ?? '');

        $course->update($validated);

        return redirect()->route('courses.index')->with('success', 'Course updated successfully!');
    }

    /**
     * Remove the specified course
     */
    public function destroy(Course $course)
    {
        // Only allow course instructor to delete
        if (Auth::user()->id !== $course->instructor_id) {
            return redirect()->route('courses.index')->with('error', 'Unauthorized access.');
        }

        // Check if course has enrolled students
        if ($course->students()->count() > 0) {
            return redirect()->route('courses.index')->with('error', 'Cannot delete course with enrolled students.');
        }

        // Delete related assignments first
        $course->assignments()->delete();

        // Delete the course
        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted successfully!');
    }

    /**
     * Display course enrollment page for students
     */
    public function enrollment()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role === 'instructor') {
            // For instructors, redirect to courses.index (manage page)
            return redirect()->route('courses.index');
        }

        // For students, show enrollment page
        // Get all available courses
        $availableCourses = Course::with('instructor')->get();

        // Get courses the student is already enrolled in
        $enrolledCourses = $user->courses()->get();
        $enrolledCourseIds = $enrolledCourses->pluck('id');

        // Calculate stats
        $stats = [
            'enrolledCourses' => $enrolledCourses->count(),
            'totalCredits' => $enrolledCourses->sum('credits'),
            'waitlisted' => 0, // Can be implemented later
            'currentSemester' => 'Spring 2025'
        ];

        return view('courses.enrollment', compact('availableCourses', 'enrolledCourseIds', 'stats'));
    }

    /**
     * Enroll student in a course
     */
    public function enroll(Request $request)
    {
        // Only allow students to enroll
        if (Auth::user()->role !== 'student') {
            return redirect()->route('instructor.dashboard');
        }

        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $course = Course::findOrFail($validated['course_id']);

        // Check if student is already enrolled
        if ($user->courses()->where('course_id', $course->id)->exists()) {
            return redirect()->route('courses.enrollment')->with('error', 'You are already enrolled in this course.');
        }

        // Check if course has available seats
        if ($course->enrolled_students >= $course->capacity) {
            return redirect()->route('courses.enrollment')->with('error', 'This course is full.');
        }

        // Enroll the student
        $user->courses()->attach($course->id);

        // Update enrolled students count
        $course->increment('enrolled_students');

        return redirect()->route('courses.enrollment')->with('success', 'Successfully enrolled in ' . $course->title . '!');
    }

    /**
     * Drop student from a course
     */
    public function drop(Request $request)
    {
        // Only allow students to drop courses
        if (Auth::user()->role !== 'student') {
            return redirect()->route('instructor.dashboard');
        }

        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id'
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $course = Course::findOrFail($validated['course_id']);

        // Check if student is enrolled in this course
        if (!$user->courses()->where('course_id', $course->id)->exists()) {
            return redirect()->route('courses.enrollment')->with('error', 'You are not enrolled in this course.');
        }

        // Drop the student from the course
        $user->courses()->detach($course->id);

        // Update enrolled students count
        $course->decrement('enrolled_students');

        return redirect()->route('courses.enrollment')->with('success', 'Successfully dropped from ' . $course->title . '.');
    }

    /**
     * Remove a student from a course
     */
    public function removeStudent(Course $course, User $student)
    {
        // Only allow course instructor to remove students
        if (Auth::user()->id !== $course->instructor_id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access.'], 403);
        }

        // Check if student is enrolled in this course
        if (!$student->courses()->where('course_id', $course->id)->exists()) {
            return response()->json(['success' => false, 'message' => 'Student is not enrolled in this course.'], 400);
        }

        // Remove the student from the course
        $student->courses()->detach($course->id);

        // Update enrolled students count
        $course->decrement('enrolled_students');

        return response()->json(['success' => true, 'message' => 'Student removed successfully.']);
    }

    /**
     * Show course details for enrolled students
     */
    public function show(Course $course)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role === 'instructor') {
            // For instructors, check if they own this course
            if ($user->id !== $course->instructor_id) {
                return redirect()->route('courses.enrollment')->with('error', 'You can only view your own courses.');
            }
            // Redirect to course details for instructors
            return redirect()->route('course.details', $course->id);
        }

        // For students, check if they are enrolled in this course
        if (!$user->courses()->where('course_id', $course->id)->exists()) {
            return redirect()->route('courses.enrollment')->with('error', 'You are not enrolled in this course.');
        }

        // Load course with instructor relationship, enrolled students, and materials
        $course->load(['instructor', 'students' => function ($query) {
            $query->select('users.id', 'users.first_name', 'users.last_name', 'users.email', 'users.user_id')
                ->withPivot('created_at');
        }, 'materials' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }]);

        // Get assignments for this course
        $assignments = Assignment::where('course_id', $course->id)
            ->orderBy('due_date')
            ->get();

        // Calculate progress (for now, based on assignments submitted - placeholder logic)
        $totalAssignments = $assignments->count();
        $completedAssignments = 0; // Would be calculated from submissions table when implemented
        $progressPercentage = $totalAssignments > 0 ? round(($completedAssignments / $totalAssignments) * 100) : 0;

        // Get enrolled students (classmates for the current student)
        $enrolledStudents = $course->students;
        $totalEnrolled = $enrolledStudents->count();

        // Get course materials that students can access
        $materials = $course->materials()
            ->with('instructor')
            ->orderBy('created_at', 'desc')
            ->get();

        // Dynamic discussions (empty for now, can be added later)
        $discussions = collect([]);

        // Dynamic announcements for this course (empty for now, can be added later)
        $announcements = collect([]);

        // Recent activities for this course (empty for now, can be added later)
        $activities = collect([]);

        // Grades for this course (empty for now, can be added later)
        $grades = collect([]);
        $averageGrade = null;

        // Course schedule info
        $scheduleInfo = [
            'days' => $course->days ?? 'TBD',
            'time' => $course->time ?? 'TBD',
            'room' => $course->room ?? 'TBD'
        ];

        return view('courses.details', compact(
            'course',
            'assignments',
            'progressPercentage',
            'materials',
            'discussions',
            'announcements',
            'activities',
            'grades',
            'averageGrade',
            'scheduleInfo',
            'enrolledStudents',
            'totalEnrolled'
        ));
    }

    /**
     * Show course details for instructors
     */
    public function instructorCourseDetails(Course $course)
    {
        $user = Auth::user();

        // Only allow instructors to access this page
        if ($user->role !== 'instructor') {
            return redirect()->route('student.dashboard');
        }

        // Check if instructor owns this course
        if ($course->instructor_id !== $user->id) {
            return redirect()->route('courses.index')->with('error', 'You can only view your own courses.');
        }

        // Load course with instructor relationship, enrolled students, and materials
        $course->load(['instructor', 'students' => function ($query) {
            $query->select('users.id', 'users.first_name', 'users.last_name', 'users.email', 'users.user_id')
                ->withPivot('created_at');
        }, 'materials' => function ($query) {
            $query->with('instructor')->orderBy('created_at', 'desc');
        }]);

        // Get assignments for this course
        $assignments = Assignment::where('course_id', $course->id)
            ->orderBy('due_date')
            ->get();

        // Calculate progress and stats
        $totalAssignments = $assignments->count();
        $enrolledStudents = $course->students;
        $totalEnrolled = $enrolledStudents->count();

        // Calculate course completion rate (placeholder logic)
        $completionRate = $totalEnrolled > 0 ? rand(70, 95) : 0;

        // Course materials are already loaded via relationship
        $materials = $course->materials;

        // Dynamic discussions (empty for now, can be added later)
        $discussions = collect([]);

        // Dynamic announcements for this course (empty for now, can be added later)
        $announcements = collect([]);

        // Recent activities for this course (empty for now, can be added later)
        $activities = collect([
            (object) [
                'description' => "Course '{$course->title}' was created",
                'created_at' => $course->created_at,
                'icon' => 'fas fa-plus-circle',
                'color' => 'green'
            ]
        ]);

        // Grades for this course (empty for now, can be added later)
        $grades = collect([]);
        $averageGrade = rand(75, 90); // Placeholder

        // Course schedule info
        $scheduleInfo = [
            'days' => $course->days ?? 'Mon, Wed, Fri',
            'time' => $course->time ?? '10:00 AM - 11:30 AM',
            'room' => $course->room ?? 'Room 101'
        ];

        return view('courses.instructor-details', compact(
            'course',
            'assignments',
            'completionRate',
            'materials',
            'discussions',
            'announcements',
            'activities',
            'grades',
            'averageGrade',
            'scheduleInfo',
            'enrolledStudents',
            'totalEnrolled'
        ));
    }

    public function details(Course $course)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Access control
        if ($user->role === 'instructor') {
            // Instructors can only view details of their own courses
            if ($user->id !== $course->instructor_id) {
                return redirect()->route('courses.enrollment')->with('error', 'You can only view details of your own courses.');
            }
        } elseif ($user->role === 'student') {
            // Students can only view details of courses they are enrolled in
            if (!$user->courses()->where('course_id', $course->id)->exists()) {
                return redirect()->route('courses.enrollment')->with('error', 'You are not enrolled in this course.');
            }
        }

        // Load course with related data
        $course->load(['instructor', 'students', 'assignments', 'materials']);

        // Prepare schedule information
        $scheduleInfo = [
            'days' => $course->days ?? 'TBD',
            'time' => $course->time ?? 'TBD',
            'room' => $course->room ?? 'TBD'
        ];

        // Calculate progress percentage (example: based on assignments completion)
        $totalAssignments = $course->assignments->count();
        $progressPercentage = $totalAssignments > 0 ? min(100, ($totalAssignments * 15)) : 0;

        // Additional variables for the view
        $assignments = $course->assignments;
        $materials = $course->materials;
        $enrolledStudents = $course->students;
        $totalEnrolled = $course->students->count();
        $averageGrade = 85; // Sample average grade - you can calculate this based on actual grades

        // Load announcements for this course
        $announcements = \App\Models\Announcement::where('course_id', $course->id)
            ->latest()
            ->take(5)
            ->get();

        // Placeholder collections for features not yet implemented
        $activities = collect(); // Empty collection for now
        $discussions = collect(); // Empty collection for now  
        $grades = collect(); // Empty collection for now

        return view('courses.details', compact('course', 'scheduleInfo', 'progressPercentage', 'assignments', 'materials', 'enrolledStudents', 'totalEnrolled', 'averageGrade', 'announcements', 'activities', 'discussions', 'grades'));
    }

    public function googleAuthorize()
    {
        // Redirect to Google Drive authorization
        // This should integrate with Google Drive API
        return redirect()->back()->with('info', 'Google Drive authorization is not yet implemented.');
    }
}
