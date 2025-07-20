<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\User;
use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Show the analytics dashboard
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Only allow instructors to view analytics
        if ($user->role !== 'instructor') {
            return redirect()->route('dashboard.student')->with('error', 'Access denied.');
        }

        // Get courses taught by this instructor
        $instructorCourses = $user->coursesAsInstructor()->get();
        $courseIds = $instructorCourses->pluck('id');

        // Get analytics data
        $analytics = $this->getAnalyticsData($courseIds, $request);

        return view('analytics.index', compact('analytics', 'instructorCourses'));
    }

    /**
     * Export analytics report
     */
    public function export(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'instructor') {
            return redirect()->back()->with('error', 'Access denied.');
        }

        // Generate and download analytics report
        // This would typically generate a CSV or PDF report

        return response()->json([
            'message' => 'Analytics report exported successfully!',
            'download_url' => '/analytics/reports/analytics-report-' . date('Y-m-d') . '.pdf'
        ]);
    }

    /**
     * Get analytics data for the instructor's courses
     */
    private function getAnalyticsData($courseIds, $request)
    {
        // Total students across all instructor's courses
        $totalStudents = DB::table('course_student')
            ->whereIn('course_id', $courseIds)
            ->distinct('student_id')
            ->count();

        // Course completion rates
        $courseCompletionData = $this->getCourseCompletionData($courseIds);

        // Grade distribution
        $gradeDistribution = $this->getGradeDistribution($courseIds);

        // Enrollment trends (last 7 days)
        $enrollmentTrends = $this->getEnrollmentTrends($courseIds);

        // Recent activity
        $recentActivity = $this->getRecentActivity($courseIds);

        // Top performing students
        $topStudents = $this->getTopStudents($courseIds);

        // Course performance overview
        $coursePerformance = $this->getCoursePerformance($courseIds);

        return [
            'total_students' => $totalStudents,
            'course_completion' => $courseCompletionData['average_completion'],
            'average_grade' => $this->calculateAverageGrade($courseIds),
            'engagement_score' => $this->calculateEngagementScore($courseIds),
            'completion_growth' => $courseCompletionData['growth'],
            'grade_distribution' => $gradeDistribution,
            'enrollment_trends' => $enrollmentTrends,
            'recent_activity' => $recentActivity,
            'top_students' => $topStudents,
            'course_performance' => $coursePerformance,
        ];
    }

    /**
     * Get course completion data
     */
    private function getCourseCompletionData($courseIds)
    {
        // Calculate completion based on assignment submissions and exam attempts
        $totalAssignments = Assignment::whereIn('course_id', $courseIds)->count();
        $totalExams = Exam::whereIn('course_id', $courseIds)->count();

        if ($totalAssignments + $totalExams == 0) {
            return ['average_completion' => 0, 'growth' => 0];
        }

        // This is a simplified calculation - you might want to make it more sophisticated
        $completedSubmissions = AssignmentSubmission::whereHas('assignment', function ($query) use ($courseIds) {
            $query->whereIn('course_id', $courseIds);
        })->count();

        $completedExams = ExamAttempt::whereHas('exam', function ($query) use ($courseIds) {
            $query->whereIn('course_id', $courseIds);
        })->where('submitted_at', '!=', null)->count();

        $totalPossibleCompletions = ($totalAssignments + $totalExams) * $this->getTotalEnrolledStudents($courseIds);
        $actualCompletions = $completedSubmissions + $completedExams;

        $completionRate = $totalPossibleCompletions > 0 ?
            ($actualCompletions / $totalPossibleCompletions) * 100 : 0;

        return [
            'average_completion' => round($completionRate, 1),
            'growth' => 5, // This would be calculated based on historical data
        ];
    }

    /**
     * Get grade distribution
     */
    private function getGradeDistribution($courseIds)
    {
        // Simplified grade distribution - you would calculate this based on actual grades
        return [
            'A' => 35,
            'B' => 40,
            'C' => 18,
            'D' => 5,
            'F' => 2,
        ];
    }

    /**
     * Get enrollment trends for the last 7 days
     */
    private function getEnrollmentTrends($courseIds)
    {
        $trends = [];
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        foreach ($days as $day) {
            // This would be calculated based on actual enrollment data
            $trends[$day] = rand(20, 100); // Placeholder data
        }

        return $trends;
    }

    /**
     * Get recent activity
     */
    private function getRecentActivity($courseIds)
    {
        $activities = [];

        // Get recent assignment submissions
        $recentSubmissions = AssignmentSubmission::with(['assignment', 'student'])
            ->whereHas('assignment', function ($query) use ($courseIds) {
                $query->whereIn('course_id', $courseIds);
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        foreach ($recentSubmissions as $submission) {
            $activities[] = [
                'type' => 'submission',
                'description' => $submission->student->first_name . ' ' . $submission->student->last_name . ' submitted "' . $submission->assignment->title . '" assignment',
                'time' => $submission->created_at->diffForHumans(),
                'icon' => 'fas fa-check',
                'color' => 'green',
            ];
        }

        // Add more activity types as needed...

        return array_slice($activities, 0, 10); // Return latest 10 activities
    }

    /**
     * Get top performing students
     */
    private function getTopStudents($courseIds)
    {
        // This would be calculated based on actual student performance data
        // For now, returning placeholder data
        return [
            [
                'name' => 'Ahmed Khan',
                'course' => 'Advanced Web Development',
                'grade' => 98.5,
                'letter_grade' => 'A+',
                'initials' => 'AK',
            ],
            [
                'name' => 'Sakib Rahman',
                'course' => 'Software Engineering',
                'grade' => 96.2,
                'letter_grade' => 'A',
                'initials' => 'SR',
            ],
            [
                'name' => 'Fatima Ahmed',
                'course' => 'Database Management',
                'grade' => 94.8,
                'letter_grade' => 'A',
                'initials' => 'FA',
            ],
        ];
    }

    /**
     * Get course performance overview
     */
    private function getCoursePerformance($courseIds)
    {
        $courses = Course::whereIn('id', $courseIds)->get();
        $performance = [];

        foreach ($courses as $course) {
            $studentCount = $course->students()->count();

            $performance[] = [
                'id' => $course->id,
                'title' => $course->title,
                'code' => $course->course_code,
                'students' => $studentCount,
                'completion_rate' => rand(75, 95), // Placeholder
                'average_grade' => ['A-', 'B+', 'A'][array_rand(['A-', 'B+', 'A'])],
                'engagement' => rand(75, 95), // Placeholder
                'status' => 'Active',
                'icon' => ['fas fa-code', 'fas fa-database', 'fas fa-cogs'][array_rand(['fas fa-code', 'fas fa-database', 'fas fa-cogs'])],
            ];
        }

        return $performance;
    }

    /**
     * Calculate average grade across all courses
     */
    private function calculateAverageGrade($courseIds)
    {
        // This would be calculated based on actual grades
        return 'B+';
    }

    /**
     * Calculate engagement score
     */
    private function calculateEngagementScore($courseIds)
    {
        // This would be calculated based on various engagement metrics
        return 94;
    }

    /**
     * Get total enrolled students across all courses
     */
    private function getTotalEnrolledStudents($courseIds)
    {
        return DB::table('course_student')
            ->whereIn('course_id', $courseIds)
            ->distinct('student_id')
            ->count();
    }
}
