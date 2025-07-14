<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Models\Assignment;
use App\Models\Exam;
use App\Models\Grade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradebookController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'instructor') {
            abort(403);
        }
        // Get all courses for this instructor
        $courses = Course::where('instructor_id', $user->id)->with(['students', 'assignments', 'exams'])->get();
        // For simplicity, show the first course or selected course
        $course = $courses->first();
        if ($request->has('course_id')) {
            $course = $courses->where('id', $request->course_id)->first();
        }
        $students = $course ? $course->students : collect();
        $assignments = $course ? $course->assignments : collect();
        $exams = $course ? $course->exams : collect();

        // Load grades for this course
        $grades = collect();
        $overallGrades = collect();
        if ($course) {
            // Get all grades for students in this course
            $grades = Grade::where('course_id', $course->id)
                          ->whereIn('student_id', $students->pluck('id'))
                          ->get();
            
            // Calculate overall grades for each student
            $overallGrades = $this->calculateOverallGrades($course, $students, $grades);
        }

        // Build categories array for the view
        $categoryMap = [
            'exam' => ['name' => 'Exams', 'weight' => 40, 'color' => 'red'],
            'quiz' => ['name' => 'Quizzes', 'weight' => 25, 'color' => 'yellow'],
            'homework' => ['name' => 'Homework', 'weight' => 20, 'color' => 'blue'],
            'project' => ['name' => 'Projects', 'weight' => 10, 'color' => 'green'],
            'participation' => ['name' => 'Participation', 'weight' => 5, 'color' => 'purple'],
        ];

        $categories = [];
        foreach ($categoryMap as $slug => $info) {
            $count = $assignments->where('category', $slug)->count();
            $categories[] = [
                'slug' => $slug,
                'name' => $info['name'],
                'weight' => $info['weight'],
                'count' => $count,
                'color' => $info['color'],
            ];
        }

        // Ensure all variables passed to the view are always defined, even if empty
        $grades = isset($grades) ? $grades : collect();
        $overallGrades = isset($overallGrades) ? $overallGrades : collect();
        $gradeTrends = isset($gradeTrends) ? $gradeTrends : collect();
        $classAvg = isset($classAvg) ? $classAvg : null;
        $classTrend = isset($classTrend) ? $classTrend : collect();
        $highestGrade = isset($highestGrade) ? $highestGrade : null;
        $studentsAtRisk = isset($studentsAtRisk) ? $studentsAtRisk : collect();
        $latestAssignmentAvg = isset($latestAssignmentAvg) ? $latestAssignmentAvg : null;
        $gradeDistribution = isset($gradeDistribution) ? $gradeDistribution : collect();
        $performanceTrend = isset($performanceTrend) ? $performanceTrend : collect();
        $assignmentAnalysis = isset($assignmentAnalysis) ? $assignmentAnalysis : collect();

        // Ensure all analytics arrays have required keys, even if empty
        if ($gradeDistribution instanceof \Illuminate\Support\Collection) $gradeDistribution = $gradeDistribution->toArray();
        if (!is_array($gradeDistribution)) $gradeDistribution = [];
        if (!isset($gradeDistribution['labels'])) $gradeDistribution['labels'] = [];
        if (!isset($gradeDistribution['values'])) $gradeDistribution['values'] = [];
        if ($performanceTrend instanceof \Illuminate\Support\Collection) $performanceTrend = $performanceTrend->toArray();
        if (!is_array($performanceTrend)) $performanceTrend = [];
        if (!isset($performanceTrend['labels'])) $performanceTrend['labels'] = [];
        if (!isset($performanceTrend['values'])) $performanceTrend['values'] = [];

        return view('gradebook.index', compact(
            'course', 'students', 'assignments', 'grades', 'overallGrades', 'gradeTrends',
            'classAvg', 'classTrend', 'highestGrade', 'studentsAtRisk', 'latestAssignmentAvg',
            'gradeDistribution', 'performanceTrend', 'assignmentAnalysis', 'categories'
        ));
    }

    public function updateGrade(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'instructor') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'student_id' => 'required|integer|exists:users,id',
            'assignment' => 'required|string',
            'grade' => 'nullable|numeric|min:0'
        ]);

        try {
            $studentId = $request->student_id;
            $assignment = $request->assignment;
            $gradeValue = $request->grade;

            // Get the instructor's first course (you can modify this logic)
            $courses = Course::where('instructor_id', $user->id)->get();
            $course = $courses->first();
            
            if (!$course) {
                return response()->json(['success' => false, 'message' => 'No course found'], 404);
            }

            // Define max points for each assignment type
            $maxPoints = [
                'midterm' => 100,
                'final' => 150,
                'quiz1' => 25,
                'quiz2' => 25, 
                'quiz3' => 25,
                'hw1' => 50,
                'hw2' => 50,
                'project' => 200
            ];

            $maxPoint = $maxPoints[$assignment] ?? 100;

            // Update or create grade record
            Grade::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'course_id' => $course->id,
                    'assignment_type' => $assignment
                ],
                [
                    'grade' => $gradeValue,
                    'max_points' => $maxPoint
                ]
            );

            // Recalculate overall grade for this student
            $studentGrades = Grade::where('student_id', $studentId)
                                  ->where('course_id', $course->id)
                                  ->get();
            
            $totalPoints = 0;
            $earnedPoints = 0;
            
            foreach ($maxPoints as $assignmentType => $maxPts) {
                $grade = $studentGrades->where('assignment_type', $assignmentType)->first();
                
                $totalPoints += $maxPts;
                if ($grade && $grade->grade !== null) {
                    $earnedPoints += $grade->grade;
                }
            }
            
            $overallGrade = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;

            return response()->json([
                'success' => true,
                'message' => 'Grade updated successfully',
                'overall_grade' => round($overallGrade, 1)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update grade: ' . $e->getMessage()
            ], 500);
        }
    }

    private function calculateOverallGrades($course, $students, $grades)
    {
        $overallGrades = collect();
        
        // Define assignment types and their max points
        $assignmentTypes = [
            'midterm' => 100,
            'final' => 150,
            'quiz1' => 25,
            'quiz2' => 25,
            'quiz3' => 25,
            'hw1' => 50,
            'hw2' => 50,
            'project' => 200
        ];

        foreach ($students as $student) {
            $studentGrades = $grades->where('student_id', $student->id);
            
            $totalPoints = 0;
            $earnedPoints = 0;
            
            foreach ($assignmentTypes as $assignmentType => $maxPoints) {
                $grade = $studentGrades->where('assignment_type', $assignmentType)->first();
                
                $totalPoints += $maxPoints;
                if ($grade && $grade->grade !== null) {
                    $earnedPoints += $grade->grade;
                }
            }
            
            $overallPercentage = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;
            
            $overallGrades->push((object)[
                'student_id' => $student->id,
                'overall_grade' => round($overallPercentage, 1)
            ]);
        }
        
        return $overallGrades;
    }
}
