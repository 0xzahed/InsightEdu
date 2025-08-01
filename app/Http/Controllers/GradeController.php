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

        // Get instructor's courses and related data
        $courses = Course::where('instructor_id', $user->id)->with('students', 'assignments')->get();

        // Get all students from instructor's courses
        $students = collect();
        foreach ($courses as $course) {
            $students = $students->merge($course->students);
        }
        $students = $students->unique('id');

        // Get all assignments from instructor's courses
        $assignments = Assignment::whereIn('course_id', $courses->pluck('id'))->with(['course', 'submissions'])->get();

        // Get grades from database
        $grades = Grade::whereIn('course_id', $courses->pluck('id'))
            ->with(['student', 'course'])
            ->get();

        // Calculate actual class average from database
        $classAvg = $grades->whereNotNull('grade')->avg('grade') ?? 0;

        // Sample data for gradebook analytics
        $gradeDistribution = [
            'labels' => ['A+', 'A', 'B+', 'B', 'C+', 'C', 'D', 'F'],
            'values' => [15, 25, 20, 15, 10, 8, 5, 2]
        ];

        $performanceTrend = [
            'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6'],
            'values' => [78, 82, 85, 83, 87, 89]
        ];

        // Sample highest grade data
        $highestGrade = [
            'grade' => 95.5,
            'student_name' => 'John Doe'
        ];

        // Sample students at risk data (students with grades below 60%)
        $studentsAtRisk = collect([
            ['name' => 'Jane Smith', 'grade' => 58.5],
            ['name' => 'Bob Johnson', 'grade' => 45.2]
        ]);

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
            'latestAssignmentAvg'
        ));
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

            // Save grade to database
            $grade = Grade::updateOrCreate([
                'student_id' => $request->student_id,
                'course_id' => $request->course_id,
                'assignment_type' => $request->assignment_type,
            ], [
                'grade' => $request->grade,
                'max_points' => $maxGrade,
            ]);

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
                'earned_points' => 0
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
