<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Models\Course;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'instructor') {
            // Get announcements for courses taught by this instructor
            $announcements = Announcement::whereHas('course', function ($query) use ($user) {
                $query->where('instructor_id', $user->id);
            })->with(['course', 'instructor'])->orderBy('created_at', 'desc')->get();
        } else {
            // Get announcements for courses the student is enrolled in
            $announcements = Announcement::whereHas('course.students', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })->with(['course', 'instructor'])->orderBy('created_at', 'desc')->get();
        }

        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        $user = Auth::user();

        // Only instructors can create announcements
        if ($user->role !== 'instructor') {
            abort(403, 'Unauthorized action.');
        }

    // Get courses taught by this instructor
    $courses = Course::where('instructor_id', $user->id)->get();

    return view('announcements.create_simple', compact('courses'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Only instructors can create announcements
        if ($user->role !== 'instructor') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'course_id' => 'required|exists:courses,id'
        ]);

        // Verify the instructor owns this course
        $course = Course::where('id', $request->course_id)
            ->where('instructor_id', $user->id)
            ->firstOrFail();

    $announcement = Announcement::create([
            'title' => $request->title,
            'content' => $request->content,
            'course_id' => $request->course_id,
            'instructor_id' => $user->id
        ]);

    // Notify all enrolled students in this course
    $this->notifyEnrolledStudentsOfAnnouncement($announcement, $course);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement created successfully!');
    }

    public function show($id)
    {
        $announcement = Announcement::with(['course', 'instructor'])->findOrFail($id);

        $user = Auth::user();

        // Check if user has access to this announcement
        if ($user->role === 'instructor') {
            // Instructor can see announcements from their courses
            if ($announcement->instructor_id !== $user->id) {
                abort(403, 'Unauthorized action.');
            }
        } else {
            // Student can see announcements from enrolled courses
            $isEnrolled = $announcement->course->students()->where('users.id', $user->id)->exists();
            if (!$isEnrolled) {
                abort(403, 'Unauthorized action.');
            }
        }

        return view('announcements.show', compact('announcement'));
    }

    private function notifyEnrolledStudentsOfAnnouncement(Announcement $announcement, Course $course): void
    {
        try {
            $students = DB::table('course_enrollments')
                ->join('users', 'course_enrollments.user_id', '=', 'users.id')
                ->where('course_enrollments.course_id', $course->id)
                ->where('users.role', 'student')
                ->select('users.id as user_id', 'users.name as user_name')
                ->get();

            foreach ($students as $student) {
                DB::table('notifications')->insert([
                    'id' => Str::uuid(),
                    'type' => 'App\\Notifications\\AnnouncementCreated',
                    'notifiable_type' => 'App\\Models\\User',
                    'notifiable_id' => $student->user_id,
                    'data' => json_encode([
                        'announcement_id' => $announcement->id,
                        'title' => $announcement->title,
                        'course_id' => $course->id,
                        'course_title' => $course->title,
                        'instructor_name' => Auth::user()->name,
                        'message' => "New announcement: '{$announcement->title}' in {$course->title}",
                    ]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            Log::info('Announcement notifications sent', [
                'announcement_id' => $announcement->id,
                'students_notified' => $students->count(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send announcement notifications', [
                'announcement_id' => $announcement->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
