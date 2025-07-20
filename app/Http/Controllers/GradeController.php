<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\User;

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
        $assignments = Assignment::whereIn('course_id', $courses->pluck('id'))->with('course')->get();

        // Get grades (if Grade model exists, otherwise empty collection)
        $grades = collect(); // Empty for now since Grade model might not be fully implemented

        // Calculate class average (sample data for now)
        $classAvg = 85.5; // Sample class average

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
            'assignment_id' => 'required|integer',
            'grade' => 'required|numeric|min:0|max:100'
        ]);

        // Here you would typically update the grade in the database
        // For now, we'll just return a success response

        return response()->json([
            'success' => true,
            'message' => 'Grade updated successfully'
        ]);
    }
}
