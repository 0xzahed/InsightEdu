<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\User;
use App\Models\AssignmentSubmission;
use App\Models\Grade;

class GradeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Fetch all instructor courses (for dropdown)
        $courses = Course::where('instructor_id', $user->id)->with('students')->get();

        if ($courses->isEmpty()) {
            // No courses yet – return view with empty datasets
            return view('gradebook.index', [
                'user' => $user,
                'courses' => collect(),
                'students' => collect(),
                'assignments' => collect(),
                'grades' => collect(),
                'classAvg' => 0,
                // analytics sample data kept below
                'gradeDistribution' => ['labels' => [], 'values' => []],
                'performanceTrend' => ['labels' => [], 'values' => []],
                'highestGrade' => ['grade' => 0, 'student_name' => null],
                'studentsAtRisk' => collect(),
                'classTrend' => ['change' => '0'],
                'assignmentAnalysis' => [],
                'latestAssignmentAvg' => 0,
                'selectedCourseId' => null,
            ]);
        }

        $requestedCourseId = request()->query('course_id');
        $selectedCourse = $courses->first();
        if ($requestedCourseId) {
            $candidate = $courses->firstWhere('id', (int)$requestedCourseId);
            if ($candidate) {
                $selectedCourse = $candidate;
            }
        }
        $selectedCourseId = $selectedCourse->id;

        // Students only from selected course
        $students = $selectedCourse->students; // already eager loaded

        // Assignments only from selected course
        $assignments = Assignment::where('course_id', $selectedCourseId)
            ->with(['course', 'submissions'])
            ->get();

        // Grades only for selected course
        $grades = Grade::where('course_id', $selectedCourseId)
            ->with(['student', 'course'])
            ->get();

        $classAvg = $grades->whereNotNull('grade')->avg('grade') ?? 0;

        // Central definition of assignment types & max points (kept in controller for now; could move to config)
        $assignmentTypes = [
            'midterm' => 25,
            'final' => 40,
            'quiz1' => 15,
            'quiz2' => 15,
            'quiz3' => 15,
            'assignment' => 5,
            'presentation' => 8,
            'attendance' => 7,
        ];

        // Sample data for gradebook analytics
        $gradeDistribution = [
            'labels' => ['A+', 'A', 'B+', 'B', 'C+', 'C', 'D', 'F'],
            'values' => [15, 25, 20, 15, 10, 8, 5, 2]
        ];

        $performanceTrend = [
            'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6'],
            'values' => [78, 82, 85, 83, 87, 89]
        ];

        // Get highest grade from actual data
        $maxGrade = Grade::max('grade') ?? 0;
        $highestGradeQuery = null;
        
        if ($maxGrade > 0) {
            $highestGradeQuery = Grade::join('users', 'grades.student_id', '=', 'users.id')
                ->selectRaw('grades.grade, CONCAT(users.first_name, " ", users.last_name) as student_name')
                ->where('grades.grade', $maxGrade)
                ->first();
        }

        $highestGrade = $highestGradeQuery ? [
            'grade' => $highestGradeQuery->grade ?? 0,
            'student_name' => $highestGradeQuery->student_name ?? 'No data available'
        ] : [
            'grade' => 0,
            'student_name' => 'No grades recorded'
        ];

        // Get students at risk from actual data (grades below 60%)
        $studentsAtRisk = Grade::join('users', 'grades.student_id', '=', 'users.id')
            ->selectRaw('CONCAT(users.first_name, " ", users.last_name) as name, AVG(grades.grade) as grade')
            ->groupBy('users.id', 'users.first_name', 'users.last_name')
            ->havingRaw('AVG(grades.grade) < 60')
            ->limit(5)
            ->get();

        // Sample class trend data
        $classTrend = [
            'change' => '+2.5'
        ];

        // Sample assignment analysis data
        $assignmentAnalysis = [
            [
                'name' => 'Assignment 1',
                'avg' => 82.5,
                'median' => 85.0,
                'stdDev' => 12.5,
                'difficulty' => 'Medium',
                'submissions' => 45
            ],
            [
                'name' => 'Assignment 2',
                'avg' => 78.3,
                'median' => 80.0,
                'stdDev' => 15.2,
                'difficulty' => 'Hard',
                'submissions' => 42
            ],
            [
                'name' => 'Assignment 3',
                'avg' => 89.1,
                'median' => 90.0,
                'stdDev' => 8.5,
                'difficulty' => 'Easy',
                'submissions' => 48
            ]
        ];

        // Sample latest assignment average
        $latestAssignmentAvg = 82.7;

        return view('gradebook.index', compact(
            'user',
            'students',
            'assignments',
            'courses',
            'grades',
            'classAvg',
            'gradeDistribution',
            'performanceTrend',
            'highestGrade',
            'studentsAtRisk',
            'classTrend',
            'assignmentAnalysis',
            'latestAssignmentAvg',
            'selectedCourseId',
            'assignmentTypes'
        ));
    }

    /**
     * AJAX: Return gradebook data for a specific course (instructor only)
     */
    public function courseData(Request $request)
    {
        $user = Auth::user();
        $courseId = (int)$request->query('course_id');
        if (!$courseId) {
            return response()->json(['success' => false, 'message' => 'course_id required'], 422);
        }
        $course = Course::where('id', $courseId)->where('instructor_id', $user->id)->with('students')->first();
        if (!$course) {
            return response()->json(['success' => false, 'message' => 'Course not found or unauthorized'], 404);
        }
        $grades = Grade::where('course_id', $courseId)->get();

        $assignmentTypes = [
            'midterm' => 25,
            'final' => 40,
            'quiz1' => 15,
            'quiz2' => 15,
            'quiz3' => 15,
            'assignment' => 5,
            'presentation' => 8,
            'attendance' => 7,
        ];

        $studentPayload = $course->students->map(function ($student) use ($grades, $assignmentTypes, $courseId) {
            $g = $grades->where('student_id', $student->id)->keyBy('assignment_type');
            $gradeMap = [];
            foreach ($assignmentTypes as $type => $max) {
                $gradeMap[$type] = [
                    'grade' => optional($g->get($type))->grade,
                    'max_points' => $max,
                ];
            }
            return [
                'id' => $student->id,
                'first_name' => $student->first_name,
                'last_name' => $student->last_name,
                'email' => $student->email,
                'grades' => $gradeMap,
            ];
        })->values();

        $classAvg = $grades->whereNotNull('grade')->avg('grade') ?? 0;

        return response()->json([
            'success' => true,
            'course_id' => $courseId,
            'students' => $studentPayload,
            'assignment_types' => $assignmentTypes,
            'class_avg' => $classAvg,
            'counts' => [
                'students' => $course->students->count(),
                'assignments' => count($assignmentTypes)
            ]
        ]);
    }

    /**
     * Update grade for a student
     */
    public function updateGrade(Request $request)
    {
        $request->validate([
            'student_id' => 'required|integer',
            'assignment_type' => 'required|string|in:midterm,final,quiz1,quiz2,quiz3,assignment,presentation,attendance',
            'grade' => 'required|numeric|min:0',
            'course_id' => 'required|integer'
        ]);

        try {
            // Get the student and course
            $student = User::findOrFail($request->student_id);
            $course = Course::findOrFail($request->course_id);

            // Check if the authenticated user is the instructor of this course
            if (Auth::user()->id !== $course->instructor_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized: You can only update grades for your own courses'
                ], 403);
            }

            // Determine max grade based on assignment type
            $maxGrades = [
                'midterm' => 25,
                'final' => 40,
                'quiz1' => 15,
                'quiz2' => 15,
                'quiz3' => 15,
                'assignment' => 5,
                'presentation' => 8,
                'attendance' => 7
            ];

            $maxGrade = $maxGrades[$request->assignment_type] ?? 100;

            // Validate grade doesn't exceed maximum
            if ($request->grade > $maxGrade) {
                return response()->json([
                    'success' => false,
                    'message' => "Grade cannot exceed {$maxGrade} for {$request->assignment_type}"
                ], 400);
            }

            // Build unique key: include assignment_id if provided so multiple assignments of same type don't overwrite
            $uniqueKey = [
                'student_id' => $request->student_id,
                'course_id' => $request->course_id,
                'assignment_type' => $request->assignment_type,
            ];
            if ($request->filled('assignment_id')) {
                $uniqueKey['assignment_id'] = $request->assignment_id;
            }

            // Save grade to database (assignment_id will persist in key if present)
            $grade = Grade::updateOrCreate(
                $uniqueKey,
                [
                    'grade' => $request->grade,
                    'max_points' => $maxGrade,
                ]
            );

            // If this is an assignment grade, also update the assignment submission if it exists
            if ($request->assignment_type === 'assignment' && isset($request->assignment_id)) {
                $submission = AssignmentSubmission::where('student_id', $request->student_id)
                    ->where('assignment_id', $request->assignment_id)
                    ->first();
                
                if ($submission) {
                    $submission->update([
                        'grade' => $request->grade,
                        'status' => 'graded',
                        'graded_at' => now(),
                        'graded_by' => Auth::user()->id
                    ]);
                }
            }

            // Log the grade update for debugging
            Log::info('Grade updated', [
                'student_id' => $request->student_id,
                'course_id' => $request->course_id,
                'assignment_type' => $request->assignment_type,
                'grade' => $request->grade,
                'instructor_id' => Auth::user()->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Grade updated successfully',
                'data' => [
                    'student_id' => $request->student_id,
                    'assignment_type' => $request->assignment_type,
                    'grade' => $request->grade,
                    'updated_at' => now()->toDateTimeString()
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Grade update failed', [
                'error' => $e->getMessage(),
                'student_id' => $request->student_id,
                'assignment_type' => $request->assignment_type
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update grade: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show student's own gradebook
     */
    public function studentGradebook()
    {
        $user = Auth::user();

        // Get student's enrolled courses using direct query
        $courses = Course::whereHas('students', function ($query) use ($user) {
            $query->where('course_student.student_id', $user->id);
        })->with(['assignments.submissions', 'instructor'])->get();

        // Get student's grades from database
        $studentGrades = collect();
        if ($courses->isNotEmpty()) {
            $studentGrades = Grade::where('student_id', $user->id)
                ->whereIn('course_id', $courses->pluck('id'))
                ->with('course')
                ->get()
                ->groupBy('course_id');
        }

        // Get all assignments from student's courses
        $assignments = collect();
        foreach ($courses as $course) {
            $assignments = $assignments->merge($course->assignments);
        }

        // Calculate student's overall GPA and statistics using actual grades
        $totalGrades = collect();
        $courseGrades = [];

        foreach ($courses as $course) {
            $courseGrades[$course->id] = [
                'course' => $course,
                'grades' => [],
                'average' => 0,
                'total_points' => 0,
                'earned_points' => 0,
                'assignments' => []
            ];

            // Get grades for this course
            $courseGradeData = $studentGrades->get($course->id, collect());

            // Define assignment types and their max points
            $assignmentTypes = [
                'midterm' => 25,
                'final' => 40,
                'quiz1' => 15,
                'quiz2' => 15,
                'quiz3' => 15,
                'assignment' => 5,
                'presentation' => 8,
                'attendance' => 7
            ];

            foreach ($assignmentTypes as $type => $maxPoints) {
                $gradeRecord = $courseGradeData->where('assignment_type', $type)->first();
                $grade = $gradeRecord ? $gradeRecord->grade : null;

                $courseGrades[$course->id]['grades'][] = [
                    'assignment_type' => $type,
                    'grade' => $grade,
                    'max_points' => $maxPoints,
                    'percentage' => $grade ? ($grade / $maxPoints) * 100 : null,
                ];

                if ($grade) {
                    $totalGrades->push(($grade / $maxPoints) * 100);
                    $courseGrades[$course->id]['earned_points'] += $grade;
                }
                $courseGrades[$course->id]['total_points'] += $maxPoints;
            }

            // Build per-assignment details for this course (for the view)
            $courseAssignments = [];
            foreach ($course->assignments as $assignment) {
                // Find the student's latest submission for this assignment (relations are eager-loaded)
                $submission = $assignment->submissions->where('student_id', $user->id)
                    ->sortByDesc('submitted_at')
                    ->first();

                $gradeValue = $submission?->grade;
                $maxPoints = $assignment->marks ?? 100;
                $percentage = ($gradeValue !== null && $maxPoints > 0)
                    ? ($gradeValue / $maxPoints) * 100
                    : null;

                $courseAssignments[] = [
                    'assignment' => $assignment,
                    'grade' => $gradeValue,
                    'max_points' => $maxPoints,
                    'percentage' => $percentage,
                    'submission' => $submission,
                ];
            }

            $courseGrades[$course->id]['assignments'] = $courseAssignments;

            // Calculate course average
            if ($courseGrades[$course->id]['total_points'] > 0) {
                $courseGrades[$course->id]['average'] =
                    ($courseGrades[$course->id]['earned_points'] / $courseGrades[$course->id]['total_points']) * 100;
            }
        }

        // Calculate overall statistics
        $overallAverage = $totalGrades->count() > 0 ? $totalGrades->avg() : 0;
        $highestGrade = $totalGrades->count() > 0 ? $totalGrades->max() : 0;
        $lowestGrade = $totalGrades->count() > 0 ? $totalGrades->min() : 0;

        // Grade distribution for student
        $gradeRanges = [
            'A' => $totalGrades->filter(fn($g) => $g >= 90)->count(),
            'B' => $totalGrades->filter(fn($g) => $g >= 80 && $g < 90)->count(),
            'C' => $totalGrades->filter(fn($g) => $g >= 70 && $g < 80)->count(),
            'D' => $totalGrades->filter(fn($g) => $g >= 60 && $g < 70)->count(),
            'F' => $totalGrades->filter(fn($g) => $g < 60)->count(),
        ];

        // Performance trend (last 6 assignments)
        $recentGrades = $totalGrades->take(-6)->values();
        $performanceTrend = [
            'labels' => $recentGrades->keys()->map(fn($i) => 'Assignment ' . ($i + 1))->toArray(),
            'values' => $recentGrades->toArray()
        ];

        return view('gradebook.student', compact(
            'user',
            'courses',
            'assignments',
            'courseGrades',
            'overallAverage',
            'highestGrade',
            'lowestGrade',
            'gradeRanges',
            'performanceTrend',
            'totalGrades'
        ));
    }
}
