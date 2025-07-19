<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
                $query->where('student_id', $user->id);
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

        return view('announcements.create', compact('courses'));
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

        Announcement::create([
            'title' => $request->title,
            'content' => $request->content,
            'course_id' => $request->course_id,
            'instructor_id' => $user->id
        ]);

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
            $isEnrolled = $announcement->course->students()->where('student_id', $user->id)->exists();
            if (!$isEnrolled) {
                abort(403, 'Unauthorized action.');
            }
        }

        return view('announcements.show', compact('announcement'));
    }
}
