<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Announcement;

class DashboardController extends Controller
{
    /**
     * Main dashboard route - redirects based on user role
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'instructor') {
            return redirect()->route('instructor.dashboard')->withInput()->with(session()->all());
        } else {
            return redirect()->route('student.dashboard')->withInput()->with(session()->all());
        }
    }

    /**
     * Student dashboard
     */
    public function studentDashboard()
    {
        $user = Auth::user();

        // Get student's enrolled courses
        $courses = Course::whereHas('students', function ($query) use ($user) {
            $query->where('course_student.student_id', $user->id);
        })->with(['assignments', 'instructor'])->get();

        $enrolledCourses = $courses->count();

        // Get assignments for enrolled courses
        $assignments = Assignment::whereIn('course_id', $courses->pluck('id'))
            ->where('due_date', '>=', now())
            ->orderBy('due_date')->get();
        $pendingAssignments = $assignments->count();

        // Get recent announcements for enrolled courses
        $announcements = Announcement::whereHas('course.students', function ($query) use ($user) {
            $query->where('users.id', $user->id);
        })->with(['course', 'instructor'])->orderBy('created_at', 'desc')->limit(5)->get();

        // Dynamic exams from database (if Exam model exists)
        $exams = collect();
        $upcomingExams = $exams->count();

        // Dynamic grades from database (if Grade model exists)
        $grades = collect();
        $averageGrade = $grades->avg('score') ?? null;

        $colorPalettes = [
            ['#f093fb', '#f5576c'],
            ['#43e97b', '#38f9d7'],
            ['#667eea', '#764ba2'],
            ['#30cfd0', '#330867'],
            ['#f7971e', '#ffd200'],
            ['#43cea2', '#185a9d'],
        ];
        $colorIndex = $user->id % count($colorPalettes);
        $dashboardGradient = 'linear-gradient(135deg, ' . $colorPalettes[$colorIndex][0] . ' 0%, ' . $colorPalettes[$colorIndex][1] . ' 100%)';

        $response = response()->view('dashboard.student', [
            'user' => $user,
            'courses' => $courses,
            'assignments' => $assignments,
            'pendingAssignments' => $pendingAssignments,
            'upcomingExams' => $upcomingExams,
            'averageGrade' => $averageGrade,
            'dashboardGradient' => $dashboardGradient,
            'announcements' => $announcements,
            'exams' => $exams,
            'grades' => $grades,
        ]);

        // Prevent caching to avoid back button issues after logout
        $response->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
        $response->header('Pragma', 'no-cache');
        $response->header('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');

        return $response;
    }

    public function instructor()
    {
        $user = Auth::user();
        $courses = Course::where('instructor_id', $user->id)->get();
        $assignments = Assignment::whereIn('course_id', $courses->pluck('id'))->orderBy('due_date')->get();

        // Get recent announcements for instructor's courses
        $announcements = Announcement::where('instructor_id', $user->id)
            ->with(['course'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Dynamic stats
        $activeCourses = $courses->count();
        $totalStudents = $courses->sum(function ($course) {
            return $course->students()->count();
        });
        $pendingAssignments = $assignments->count();
        $todaysClasses = 0; // Dynamic - count from schedule/timetable table if exists
        $currentSemester = date('F Y'); // Dynamic - current date instead of hardcoded

        // Example dynamic courses array for dashboard cards
        // Dynamic courses array - only process if courses exist
        $coursesArr = $courses->map(function ($course, $i) {
            $colors = ['bg-blue-600', 'bg-green-600', 'bg-purple-600', 'bg-red-600'];
            $icons = ['fas fa-code', 'fas fa-database', 'fas fa-brain', 'fas fa-network-wired'];
            return [
                'title' => $course->title,
                'code' => $course->code,
                'students' => $course->students()->count(),
                'color' => $colors[$i % count($colors)],
                'icon' => $icons[$i % count($icons)],
                'next' => '', // Remove placeholder text
            ];
        });

        // Dynamic assignments array - only process if assignments exist
        $assignmentsArr = $assignments->map(function ($a, $i) {
            $borders = ['border-orange-200', 'border-red-200', 'border-blue-200'];
            $bgs = ['bg-orange-50', 'bg-red-50', 'bg-blue-50'];
            $dots = ['bg-orange-500', 'bg-red-500', 'bg-blue-500'];
            $btns = ['bg-orange-600 hover:bg-orange-700', 'bg-red-600 hover:bg-red-700', 'bg-blue-600 hover:bg-blue-700'];
            return [
                'title' => $a->title,
                'course' => $a->course->title ?? '',
                'pending' => 0, // Remove random placeholder
                'border' => $borders[$i % 3],
                'bg' => $bgs[$i % 3],
                'dot' => $dots[$i % 3],
                'btn' => $btns[$i % 3],
            ];
        });

        // Dynamic schedule - only show if data exists
        $schedule = collect(); // Empty collection - will show "No classes scheduled today" message

        // Dynamic activities - only show if data exists
        $activities = collect(); // Empty collection - will show "No recent activity" message

        // Dynamic quick actions array
        $quickActions = [
            ['bg' => 'bg-blue-50', 'hover' => 'bg-blue-100', 'icon' => 'fas fa-plus', 'icon_color' => 'text-blue-600', 'text_color' => 'text-blue-700', 'label' => 'Create Assignment'],
            ['bg' => 'bg-green-50', 'hover' => 'bg-green-100', 'icon' => 'fas fa-bullhorn', 'icon_color' => 'text-green-600', 'text_color' => 'text-green-700', 'label' => 'Send Announcement'],
            ['bg' => 'bg-purple-50', 'hover' => 'bg-purple-100', 'icon' => 'fas fa-chart-bar', 'icon_color' => 'text-purple-600', 'text_color' => 'text-purple-700', 'label' => 'View Analytics'],
            ['bg' => 'bg-orange-50', 'hover' => 'bg-orange-100', 'icon' => 'fas fa-calendar-plus', 'icon_color' => 'text-orange-600', 'text_color' => 'text-orange-700', 'label' => 'Schedule Class'],
        ];

        $response = response()->view('dashboard.instructor', [
            'user' => $user,
            'courses' => $courses, // Pass the original courses collection
            'pendingAssignments' => $assignments, // Pass pending assignments
            'totalStudents' => $totalStudents,
            'pendingGrades' => $pendingAssignments,
            'todayClasses' => $todaysClasses,
            'todaySchedule' => $schedule,
            'recentActivities' => $activities,
            'announcements' => $announcements,
        ]);

        // Prevent caching to avoid back button issues after logout
        $response->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
        $response->header('Pragma', 'no-cache');
        $response->header('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');

        return $response;
    }

    public function welcome()
    {
        // If user is already logged in, redirect to appropriate dashboard
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->role === 'student') {
                return redirect()->route('student.dashboard');
            } elseif ($user->role === 'instructor') {
                return redirect()->route('instructor.dashboard');
            }
        }

        $branding = config('app.name', 'InsightEdu');
        $welcomeText = 'Complete Education Management Platform for Assignments, Exams, and Courses';
        $slides = [
            [
                'svg' => 'palette1',
                'title' => 'All-in-one Platform',
                'desc' => 'Manage assignments, exams, and courses in one place.'
            ],
            [
                'svg' => 'palette2',
                'title' => 'Easy Collaboration',
                'desc' => 'Students and instructors connect and collaborate easily.'
            ],
            [
                'svg' => 'palette3',
                'title' => 'Track Progress',
                'desc' => 'Visualize grades, deadlines, and announcements.'
            ],
        ];
        $palette = ['#19c7b2', '#ffc6c2', '#9ee7ff', '#5eb96b', '#e04e3b', '#fff6a3', '#d1b6f7', '#baffc9', '#f7c99b', '#5ca3f7'];
        return view('welcome', compact('branding', 'welcomeText', 'slides', 'palette'));
    }

    public function instructorDashboard()
    {
        return $this->instructor();
    }

    public function student()
    {
        return $this->studentDashboard();
    }
}
