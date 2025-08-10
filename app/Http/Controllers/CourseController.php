<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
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
        $rules = [
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:courses,code',
            'prerequisites' => 'nullable|string|max:500',
            'capacity' => 'required|integer|min:1|max:200',
            'password' => 'required|string|max:255',
        ];
        $validated = $request->validate($rules);

        $course = new Course();
        $course->title = $validated['title'];
        $course->code = $validated['code'];
        $course->prerequisites = $validated['prerequisites'] ?? '';
        $course->capacity = $validated['capacity'];
        $course->instructor_id = Auth::id();
        $course->password = $validated['password'];
        $course->enrolled_students = 0;
        $course->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Course created successfully!',
                'course' => [
                    'id' => $course->id,
                    'title' => $course->title,
                    'code' => $course->code,
                    'capacity' => $course->capacity,
                    'enrolled_students' => $course->enrolled_students,
                ]
            ]);
        }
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
            $query->orderBy('created_at');
        }]);

        return view('courses.view', compact('course'));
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
        } elseif ($user->role === 'student') {
            // Check if student is enrolled in this course
            $hasAccess = DB::table('course_student')
                ->where('student_id', $user->id)
                ->where('course_id', $id)
                ->exists();
        }

        if (!$hasAccess) {
            return redirect()->route('student.dashboard')->with('error', 'You do not have access to this course.');
        }

        // Filter materials based on user role
        if ($user->role === 'student') {
            // Students only see public materials
            $materials = $course->materials()->where('is_private', 0)->orderBy('created_at', 'desc')->get();
        } else {
            // Instructors see all materials
            $materials = $course->materials()->orderBy('created_at', 'desc')->get();
        }

        // Check enrollment status for students
        $isEnrolled = false;
        if ($user->role === 'student') {
            $isEnrolled = DB::table('course_student')
                ->where('student_id', $user->id)
                ->where('course_id', $id)
                ->exists();
        }

        // Prepare additional data for the view
        $data = [
            'course' => $course,
            'totalEnrolled' => $course->students()->count(),
            'assignments' => $course->assignments,
            'materials' => $materials,
            'isEnrolled' => $isEnrolled,
            'progressPercentage' => 0, // Calculate based on completed assignments if needed
            'averageGrade' => 0, // Calculate from grades if needed
        ];

        // Add instructor-specific data
        if ($user->role === 'instructor') {
            $data['enrolledStudents'] = $course->students;
            $data['recentEnrollments'] = $course->students()->latest('pivot_created_at')->take(5)->get();
        }

        // Add student-specific data
        if ($user->role === 'student') {
            $data['myGrades'] = []; // Get student's grades for this course
            $data['completedAssignments'] = 0; // Count completed assignments
        }

        return view('courses.details', $data);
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
        // Decrement cached enrolled_students if maintained
        if(!is_null($course->enrolled_students) && $course->enrolled_students > 0){
            $course->decrement('enrolled_students');
        }
        if($request->expectsJson()){
            return response()->json(['success'=>true,'message'=>$student->first_name.' '.$student->last_name.' removed']);
        }
        return back()->with('success', $student->first_name . ' ' . $student->last_name . ' has been removed from the course.');
    }

    /**
     * Return students list for a course (instructor AJAX)
     */
    public function studentsList($courseId)
    {
        $course = Course::where('instructor_id', Auth::id())->with(['students' => function($q){
            $q->select('users.id','first_name','last_name','email','user_id');
        }])->findOrFail($courseId);
        $students = $course->students->map(function($s){
            return [
                'id'=>$s->id,
                'first_name'=>$s->first_name,
                'last_name'=>$s->last_name,
                'email'=>$s->email,
                'user_id'=>$s->user_id,
                'pivot_created_at'=>$s->pivot->created_at ?? null
            ];
        });
        return response()->json(['course_id'=>$course->id,'students'=>$students]);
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
                'user_role' => Auth::user() ? Auth::user()->role : 'not authenticated',
                'request_method' => $request->method(),
                'content_type' => $request->header('Content-Type')
            ]);

            // Validate request
            $request->validate([
                'password' => 'nullable|string'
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

            // Find course by ID with enhanced validation
            $courseModel = Course::find($course);
            if (!$courseModel) {
                Log::error('Course not found', [
                    'course_parameter' => $course,
                    'is_numeric' => is_numeric($course),
                    'all_courses' => Course::select('id', 'title')->get()->toArray()
                ]);
                return response()->json(['error' => 'Course not found'], 404);
            }

            Log::info('Course found', [
                'course_id' => $courseModel->id,
                'course_title' => $courseModel->title,
                'has_password' => !empty($courseModel->password),
                'password_value' => $courseModel->password ? '[HIDDEN]' : 'null',
                'password_length' => $courseModel->password ? strlen($courseModel->password) : 0
            ]);

            // Check if student is already enrolled
            $isAlreadyEnrolled = $courseModel->students()->wherePivot('student_id', $user->id)->exists();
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
                
                Log::info('Password validation details', [
                    'has_course_password' => true,
                    'course_password_set' => !empty($courseModel->password),
                    'provided_password' => $password ? '[PROVIDED]' : '[NOT PROVIDED]',
                    'provided_password_length' => $password ? strlen($password) : 0,
                    'expected_password_length' => strlen($courseModel->password),
                    'raw_request_data' => $request->all(),
                    'request_method' => $request->method(),
                    'content_type' => $request->header('Content-Type')
                ]);
                
                if (!$password || trim($password) === '') {
                    Log::warning('Password required but not provided');
                    return response()->json(['error' => 'Course password is required'], 400);
                }
                
                // Trim whitespace and compare
                $trimmedPassword = trim($password);
                $trimmedCoursePassword = trim($courseModel->password);
                
                Log::info('Password comparison', [
                    'provided_trimmed_length' => strlen($trimmedPassword),
                    'course_trimmed_length' => strlen($trimmedCoursePassword),
                    'exact_match' => $trimmedPassword === $trimmedCoursePassword,
                    'case_sensitive_match' => strcmp($trimmedPassword, $trimmedCoursePassword) === 0
                ]);
                
                if ($trimmedPassword !== $trimmedCoursePassword) {
                    Log::error('Password mismatch after validation', [
                        'course_id' => $courseModel->id,
                        'provided_length' => strlen($trimmedPassword),
                        'expected_length' => strlen($trimmedCoursePassword)
                    ]);
                    return response()->json(['error' => 'Incorrect course password'], 400);
                }
                
                Log::info('Password validation successful');
            } else {
                Log::info('Course has no password requirement');
            }

            // Enroll the student with transaction safety
            Log::info('Attempting to attach student to course', [
                'student_id' => $user->id,
                'course_id' => $courseModel->id,
                'current_enrollment' => $currentEnrollment
            ]);

            try {
                // Use database transaction to prevent race conditions
                DB::beginTransaction();
                
                // Double-check enrollment status within transaction to prevent duplicates
                $alreadyEnrolledInTransaction = $courseModel->students()
                    ->wherePivot('student_id', $user->id)
                    ->lockForUpdate()
                    ->exists();
                
                if ($alreadyEnrolledInTransaction) {
                    DB::rollBack();
                    Log::warning('Student already enrolled (detected in transaction)', [
                        'student_id' => $user->id,
                        'course_id' => $courseModel->id
                    ]);
                    return response()->json(['error' => 'You are already enrolled in this course'], 400);
                }
                
                $courseModel->students()->attach($user->id, [
                    'created_at' => now(), 
                    'updated_at' => now()
                ]);
                
                Log::info('Student attached successfully to pivot table');
                
                // Update course enrolled_students count
                $newEnrollmentCount = $currentEnrollment + 1;
                $courseModel->update(['enrolled_students' => $newEnrollmentCount]);

                Log::info('Course enrolled_students count updated', [
                    'previous_count' => $currentEnrollment,
                    'new_count' => $newEnrollmentCount
                ]);
                
                // Commit the transaction
                DB::commit();

                Log::info('Enrollment process completed successfully', [
                    'student_id' => $user->id,
                    'course_id' => $courseModel->id,
                    'course_title' => $courseModel->title
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Successfully enrolled in ' . $courseModel->title,
                    'redirect' => route('student.my-courses'),
                    'course_id' => $courseModel->id,
                    'course_title' => $courseModel->title
                ]);
                
            } catch (\Exception $attachmentError) {
                DB::rollBack();
                Log::error('Failed to attach student to course (rolled back)', [
                    'error' => $attachmentError->getMessage(),
                    'student_id' => $user->id,
                    'course_id' => $courseModel->id,
                    'stack_trace' => $attachmentError->getTraceAsString()
                ]);
                return response()->json([
                    'error' => 'Failed to enroll in course. Please try again.',
                    'debug_info' => config('app.debug') ? $attachmentError->getMessage() : null
                ], 500);
            }
        } catch (\Exception $e) {
            // Rollback any pending transaction
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            
            Log::error('Course enrollment error: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'course_parameter' => $course ?? 'unknown',
                'request_data' => $request->all(),
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'stack_trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'An error occurred during enrollment. Please try again.',
                'debug_info' => config('app.debug') ? $e->getMessage() : 'Contact administrator if problem persists'
            ], 500);
        }
    }
}
