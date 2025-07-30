<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\User;

class CourseController extends Controller
{
    /**
     * Show the form for creating a new course (instructor only)
     */
    public function create()
    {
        // Only allow instructors to access this page
        if (Auth::user()->role !== 'instructor') {
            return redirect()->route('student.dashboard');
        }
        return view('courses.create');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $courses = Course::where('instructor_id', $user->id)->with(['students' => function ($query) {
            $query->select('users.id', 'users.first_name', 'users.last_name', 'users.email', 'users.user_id')
                ->withPivot('created_at');
        }])->get();

        $stats = [
            'activeCourses' => $courses->count(),
            'totalStudents' => $courses->sum(function ($course) {
                return $course->students()->count();
            }),
            'pendingGrades' => 0, // Can be calculated from pending assignments/exams
            'currentSemester' => 'Spring 2025'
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
            'course_code' => 'required|string|max:10|unique:courses,course_code',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:6',
            'schedule' => 'nullable|string',
            'location' => 'nullable|string',
            'max_students' => 'nullable|integer|min:1',
        ]);

        $course = new Course();
        $course->title = $validated['title'];
        $course->course_code = $validated['course_code'];
        $course->description = $validated['description'] ?? '';
        $course->credits = $validated['credits'];
        $course->schedule = $validated['schedule'] ?? '';
        $course->location = $validated['location'] ?? '';
        $course->max_students = $validated['max_students'] ?? null;
        $course->instructor_id = Auth::id();
        $course->status = 'active';
        $course->save();

        return redirect()->route('courses.manage')->with('success', 'Course created successfully!');
    }

    /**
     * Show course details for management
     */
    public function show($id)
    {
        $course = Course::with(['students', 'assignments', 'materials'])
            ->where('instructor_id', Auth::id())
            ->findOrFail($id);

        return view('courses.show', compact('course'));
    }

    /**
     * Show course enrollment page for students
     */
    public function enrollment()
    {
        $user = Auth::user();

        if ($user->role === 'instructor') {
            return redirect()->route('courses.manage');
        }

        // Get enrolled courses
        $enrolledCourses = $user->enrolledCourses()->with('instructor')->get();

        // Get available courses (not enrolled in)
        $availableCourses = Course::where('status', 'active')
            ->whereNotIn('id', $enrolledCourses->pluck('id'))
            ->with('instructor')
            ->get();

        return view('courses.enrollment', compact('enrolledCourses', 'availableCourses'));
    }

    /**
     * Enroll student in a course
     */
    public function enroll(Request $request, $courseId)
    {
        $user = Auth::user();

        if ($user->role !== 'student') {
            return redirect()->route('instructor.dashboard');
        }

        $course = Course::findOrFail($courseId);

        // Check if already enrolled
        if ($user->enrolledCourses()->where('course_id', $courseId)->exists()) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        // Check max students limit
        if ($course->max_students && $course->students()->count() >= $course->max_students) {
            return back()->with('error', 'This course has reached its maximum enrollment limit.');
        }

        // Enroll the student
        $user->enrolledCourses()->attach($courseId, ['created_at' => now(), 'updated_at' => now()]);

        return back()->with('success', 'Successfully enrolled in ' . $course->title);
    }

    /**
     * Unenroll student from a course
     */
    public function unenroll($courseId)
    {
        $user = Auth::user();

        if ($user->role !== 'student') {
            return redirect()->route('instructor.dashboard');
        }

        $course = Course::findOrFail($courseId);
        $user->enrolledCourses()->detach($courseId);

        return back()->with('success', 'Successfully unenrolled from ' . $course->title);
    }

    /**
     * Manage course for instructors
     */
    public function manage()
    {
        return $this->index(); // Redirect to index method
    }

    /**
     * Show course details
     */
    public function details($id)
    {
        $course = Course::with(['instructor', 'students', 'assignments', 'materials'])->findOrFail($id);

        // Check if user has access to this course
        $user = Auth::user();
        $hasAccess = false;

        if ($user->role === 'instructor' && $course->instructor_id == $user->id) {
            $hasAccess = true;
        } elseif ($user->role === 'student' && $user->enrolledCourses()->where('course_id', $id)->exists()) {
            $hasAccess = true;
        }

        if (!$hasAccess) {
            return redirect()->route('student.dashboard')->with('error', 'You do not have access to this course.');
        }

        return view('courses.details', compact('course'));
    }

    /**
     * Update course information
     */
    public function update(Request $request, $id)
    {
        $course = Course::where('instructor_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits' => 'required|integer|min:1|max:6',
            'schedule' => 'nullable|string',
            'location' => 'nullable|string',
            'max_students' => 'nullable|integer|min:1',
            'status' => 'required|in:active,inactive,archived'
        ]);

        $course->update($validated);

        return back()->with('success', 'Course updated successfully!');
    }

    /**
     * Delete a course
     */
    public function destroy($id)
    {
        $course = Course::where('instructor_id', Auth::id())->findOrFail($id);

        // Check if course has enrolled students
        if ($course->students()->count() > 0) {
            return back()->with('error', 'Cannot delete course with enrolled students. Please remove all students first.');
        }

        $course->delete();

        return redirect()->route('courses.manage')->with('success', 'Course deleted successfully!');
    }

    /**
     * Show my courses page for students
     */
    public function myCourses()
    {
        $user = Auth::user();

        if ($user->role === 'instructor') {
            return redirect()->route('courses.manage');
        }

        $enrolledCourses = $user->enrolledCourses()
            ->with(['instructor', 'assignments' => function ($query) {
                $query->where('due_date', '>=', now())->orderBy('due_date');
            }])
            ->get();

        return view('courses.my-courses', compact('enrolledCourses'));
    }

    /**
     * Remove student from course (instructor only)
     */
    public function removeStudent(Request $request, $courseId, $studentId)
    {
        $course = Course::where('instructor_id', Auth::id())->findOrFail($courseId);
        $student = User::findOrFail($studentId);

        $course->students()->detach($studentId);

        return back()->with('success', $student->first_name . ' ' . $student->last_name . ' has been removed from the course.');
    }
}
