<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
     * Show the form for editing a course
     */
    public function edit($id)
    {
        // Only allow instructors to edit courses
        if (Auth::user()->role !== 'instructor') {
            return redirect()->route('student.dashboard');
        }

        $course = Course::where('instructor_id', Auth::id())->findOrFail($id);

        // Since we're using modals for editing, redirect to manage page with course ID
        return redirect()->route('courses.manage')->with('openEditModal', $id);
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
            'code' => 'required|string|max:10|unique:courses,code',
            'prerequisites' => 'nullable|string|max:500',
            'capacity' => 'required|integer|min:1|max:200',
            'password' => 'required|string|max:255',
        ]);

        $course = new Course();
        $course->title = $validated['title'];
        $course->code = $validated['code'];
        $course->prerequisites = $validated['prerequisites'] ?? '';
        $course->capacity = $validated['capacity'];
        $course->instructor_id = Auth::id();
        $course->password = $validated['password'];
        $course->enrolled_students = 0;
        $course->save();

        return redirect()->route('courses.manage')->with('success', 'Course created successfully!');
    }

    /**
     * Show course details for management
     */
    public function show($id)
    {
        $course = Course::with(['students', 'assignments'])
            ->where('instructor_id', Auth::id())
            ->findOrFail($id);

        // Load all materials for instructors (including private ones)
        $course->load(['materials' => function ($query) {
            $query->orderBy('section')->orderBy('created_at');
        }]);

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
        $enrolledCourseIds = $enrolledCourses->pluck('id');

        // Get available courses (not enrolled in)
        $availableCourses = Course::whereNotIn('id', $enrolledCourseIds)
            ->with('instructor')
            ->get()
            ->map(function ($course) {
                $course->instructor_name = $course->instructor ?
                    $course->instructor->first_name . ' ' . $course->instructor->last_name :
                    'Instructor TBA';
                $course->course_code = $course->code ?? $course->title;
                $course->available_seats = $course->capacity ?
                    ($course->capacity - ($course->enrolled_students ?? 0)) :
                    999;
                $course->max_capacity = $course->capacity ?? 'Unlimited';
                $course->department = substr($course->code ?? 'GEN', 0, 3);
                $course->has_password = !empty($course->password);
                return $course;
            });

        // Calculate stats
        $stats = [
            'enrolled_courses' => $enrolledCourses->count(),
            'total_credits' => $enrolledCourses->sum('credits'),
            'available_courses' => $availableCourses->count(),
            'total_courses' => Course::count(),
            'waitlisted' => 0,
            'currentSemester' => 'Spring 2025'
        ];

        return view('courses.enrollment', compact('enrolledCourses', 'availableCourses', 'enrolledCourseIds', 'stats'));
    }

    /**
     * Show student's enrolled courses (My Courses page)
     */
    public function myCourses()
    {
        $user = Auth::user();

        if ($user->role !== 'student') {
            return redirect()->route('instructor.dashboard');
        }

        // Get enrolled courses with detailed info
        $enrolledCourses = $user->enrolledCourses()
            ->with(['instructor', 'assignments', 'exams'])
            ->get();

        // Calculate stats
        $totalCredits = $enrolledCourses->sum('credits');
        $totalAssignments = $enrolledCourses->sum(function ($course) {
            return $course->assignments->count();
        });
        $totalExams = $enrolledCourses->sum(function ($course) {
            return $course->exams->count();
        });

        $stats = [
            'totalCourses' => $enrolledCourses->count(),
            'totalCredits' => $totalCredits,
            'totalAssignments' => $totalAssignments,
            'totalExams' => $totalExams,
            'currentSemester' => 'Spring 2025'
        ];

        return view('courses.my-courses', compact('enrolledCourses', 'stats'));
    }

    /**
     * Enroll student in a course
     */
    public function enroll(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'student') {
            return redirect()->route('instructor.dashboard');
        }

        $courseId = $request->course_id;
        $course = Course::findOrFail($courseId);

        // Check if already enrolled
        if ($user->enrolledCourses()->where('course_id', $courseId)->exists()) {
            return back()->with('error', 'You are already enrolled in this course.');
        }

        // Check capacity limit
        $currentEnrollment = $course->enrolled_students ?? 0;
        if ($course->capacity && $currentEnrollment >= $course->capacity) {
            return back()->with('error', 'This course has reached its maximum enrollment limit.');
        }

        // Enroll the student
        $user->enrolledCourses()->attach($courseId, ['created_at' => now(), 'updated_at' => now()]);

        // Update enrolled count
        $course->increment('enrolled_students');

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

        // Update enrolled count
        $course->decrement('enrolled_students');

        return back()->with('success', 'Successfully unenrolled from ' . $course->title);
    }

    /**
     * Drop course - alias for unenroll
     */
    public function drop(Request $request)
    {
        $courseId = $request->course_id;
        return $this->unenroll($courseId);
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
            'code' => 'required|string|max:10|unique:courses,code,' . $id,
            'prerequisites' => 'nullable|string|max:500',
            'capacity' => 'required|integer|min:1|max:200',
            'password' => 'required|string|max:255',
            'status' => 'sometimes|in:active,inactive,archived'
        ]);

        // Update course with new data
        $course->title = $validated['title'];
        $course->code = $validated['code'];
        $course->prerequisites = $validated['prerequisites'];
        $course->capacity = $validated['capacity'];
        $course->password = $validated['password'];

        if (isset($validated['status'])) {
            $course->status = $validated['status'];
        }

        $course->save();

        // Return JSON response for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Course updated successfully!',
                'course' => $course
            ]);
        }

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
     * Remove student from course (instructor only)
     */
    public function removeStudent(Request $request, $courseId, $studentId)
    {
        $course = Course::where('instructor_id', Auth::id())->findOrFail($courseId);
        $student = User::findOrFail($studentId);

        $course->students()->detach($studentId);

        return back()->with('success', $student->first_name . ' ' . $student->last_name . ' has been removed from the course.');
    }

    /**
     * Enroll student in a course
     */
    public function enrollInCourse(Request $request, $course)
    {
        try {
            Log::info('Enrollment method called', [
                'course_parameter' => $course,
                'request_data' => $request->all(),
                'user_id' => Auth::id(),
                'user_role' => Auth::user() ? Auth::user()->role : 'not authenticated'
            ]);

            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'Not authenticated'], 401);
            }

            // Check if user is a student
            if ($user->role !== 'student') {
                Log::error('Non-student enrollment attempt', ['user_role' => $user->role]);
                return response()->json(['error' => 'Only students can enroll in courses'], 403);
            }

            // Find course by ID
            $courseModel = Course::find($course);
            if (!$courseModel) {
                Log::error('Course not found', ['course_id' => $course]);
                return response()->json(['error' => 'Course not found'], 404);
            }

            Log::info('Course found', [
                'course_id' => $courseModel->id,
                'course_title' => $courseModel->title,
                'has_password' => !empty($courseModel->password)
            ]);

            // Check if student is already enrolled
            $isAlreadyEnrolled = $courseModel->students()->where('student_id', $user->id)->exists();
            Log::info('Enrollment check', ['already_enrolled' => $isAlreadyEnrolled]);

            if ($isAlreadyEnrolled) {
                return response()->json(['error' => 'You are already enrolled in this course'], 400);
            }

            // Check course capacity
            $currentEnrollment = $courseModel->students()->count();
            if ($courseModel->capacity && $currentEnrollment >= $courseModel->capacity) {
                return response()->json(['error' => 'This course has reached its maximum enrollment limit'], 400);
            }

            // Check course password if required
            if ($courseModel->password) {
                $password = $request->input('password');
                if (!$password || $password !== $courseModel->password) {
                    Log::error('Password mismatch', [
                        'provided_password' => $password,
                        'expected_password' => $courseModel->password
                    ]);
                    return response()->json(['error' => 'Incorrect course password'], 400);
                }
            }

            // Enroll the student
            Log::info('Attempting to attach student to course', [
                'student_id' => $user->id,
                'course_id' => $courseModel->id
            ]);

            $courseModel->students()->attach($user->id, ['created_at' => now(), 'updated_at' => now()]);

            Log::info('Student attached successfully');

            // Update course enrolled_students count
            $courseModel->update(['enrolled_students' => $currentEnrollment + 1]);

            Log::info('Course enrolled_students count updated', ['new_count' => $currentEnrollment + 1]);

            return response()->json([
                'success' => true,
                'message' => 'Successfully enrolled in ' . $courseModel->title,
                'redirect' => route('student.my-courses')
            ]);
        } catch (\Exception $e) {
            Log::error('Course enrollment error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'course_id' => $course ?? 'unknown',
                'stack_trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => 'Enrollment failed: ' . $e->getMessage()], 500);
        }
    }
}
