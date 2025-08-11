<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\Course;
use App\Models\Announcement;
use App\Models\User;
use App\Mail\AnnouncementNotification;

class AnnouncementController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        Log::info('Announcement index accessed', [
            'user_id' => $user->id,
            'user_name' => $user->first_name . ' ' . $user->last_name,
            'user_role' => $user->role
        ]);

        if ($user->role === 'instructor') {
            // Instructors can ONLY see announcements they created themselves
            $announcements = Announcement::where('instructor_id', $user->id)
                ->with(['course', 'instructor'])
                ->orderBy('created_at', 'desc')
                ->get();
                
            Log::info('Instructor announcements loaded', [
                'instructor_id' => $user->id,
                'announcement_count' => $announcements->count(),
                'privacy_level' => 'instructor_only'
            ]);
        } else {
            // Students can only see announcements for courses they are enrolled in
            $announcements = Announcement::whereHas('course.students', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })->with(['course', 'instructor'])->orderBy('created_at', 'desc')->get();
            
            Log::info('Student announcements loaded', [
                'student_id' => $user->id,
                'announcement_count' => $announcements->count(),
                'privacy_level' => 'enrolled_courses_only'
            ]);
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

        Log::info('Announcement store method called', [
            'user_id' => $user->id,
            'user_name' => $user->first_name . ' ' . $user->last_name,
            'request_data' => $request->all()
        ]);

        // Only instructors can create announcements
        if ($user->role !== 'instructor') {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'course_id' => 'required|exists:courses,id',
            'send_email' => 'boolean'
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

        Log::info('Announcement created via web interface', [
            'announcement_id' => $announcement->id,
            'title' => $announcement->title,
            'course_id' => $course->id,
            'course_title' => $course->title,
            'instructor_id' => $user->id,
            'instructor_name' => $user->first_name . ' ' . $user->last_name,
            'send_email_requested' => $request->boolean('send_email', true)
        ]);

        // Notify all enrolled students in this course
        $sendEmail = $request->boolean('send_email', true); // Default to true if not specified
        $this->notifyEnrolledStudentsOfAnnouncement($announcement, $course, $sendEmail);

        $message = 'Announcement created successfully!';
        if ($sendEmail) {
            // Get actual enrolled student count
            $enrolledStudentCount = DB::table('course_enrollments')
                ->join('users', 'course_enrollments.user_id', '=', 'users.id')
                ->where('course_enrollments.course_id', $course->id)
                ->where('course_enrollments.status', 'enrolled')
                ->where('users.role', 'student')
                ->count();
            $message .= " Email notifications sent to {$enrolledStudentCount} enrolled students.";
        }

        return redirect()->route('announcements.index')
            ->with('success', $message);
    }

    public function show($id)
    {
        $announcement = Announcement::with(['course', 'instructor'])->findOrFail($id);

        $user = Auth::user();

        // Strict privacy control: Only the instructor who created the announcement can view it
        if ($user->role === 'instructor') {
            // Instructor can ONLY see announcements they created themselves
            if ($announcement->instructor_id !== $user->id) {
                abort(403, 'You can only view announcements that you created.');
            }
        } else {
            // Students can only see announcements from courses they are enrolled in
            $isEnrolled = $announcement->course->students()->where('users.id', $user->id)->exists();
            if (!$isEnrolled) {
                abort(403, 'You can only view announcements from courses you are enrolled in.');
            }
        }

        return view('announcements.show', compact('announcement'));
    }

    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        $user = Auth::user();

        // Only instructor who created the announcement can edit
        if ($user->role !== 'instructor' || $announcement->instructor_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        // Get courses taught by this instructor
        $courses = Course::where('instructor_id', $user->id)->get();

        return view('announcements.edit', compact('announcement', 'courses'));
    }

    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);
        $user = Auth::user();

        // Only instructor who created the announcement can update
        if ($user->role !== 'instructor' || $announcement->instructor_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'course_id' => 'required|exists:courses,id',
        ]);

        // Verify the instructor owns the new course (if changed)
        $course = Course::where('id', $request->course_id)
            ->where('instructor_id', $user->id)
            ->firstOrFail();

        $announcement->update([
            'title' => $request->title,
            'content' => $request->content,
            'course_id' => $request->course_id,
        ]);

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement updated successfully!');
    }

    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        $user = Auth::user();

        // Only instructor who created the announcement can delete
        if ($user->role !== 'instructor' || $announcement->instructor_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $announcement->delete();

        return redirect()->route('announcements.index')
            ->with('success', 'Announcement deleted successfully!');
    }

    private function notifyEnrolledStudentsOfAnnouncement(Announcement $announcement, Course $course, bool $sendEmail = true): void
    {
        try {
            $students = DB::table('course_enrollments')
                ->join('users', 'course_enrollments.user_id', '=', 'users.id')
                ->where('course_enrollments.course_id', $course->id)
                ->where('course_enrollments.status', 'enrolled')
                ->where('users.role', 'student')
                ->select('users.id as user_id', 'users.first_name', 'users.last_name', 'users.email as user_email')
                ->get();

            Log::info('Found students for announcement notification', [
                'announcement_id' => $announcement->id,
                'course_id' => $course->id,
                'student_count' => $students->count()
            ]);

            foreach ($students as $student) {
                // Create database notification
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
                        'instructor_name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
                        'message' => "New announcement: '{$announcement->title}' in {$course->title}",
                    ]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Send email notification if enabled
                if ($sendEmail) {
                    try {
                        $studentUser = User::find($student->user_id);
                        if ($studentUser && $studentUser->email) {
                            Mail::to($studentUser->email)->send(new AnnouncementNotification($announcement, $studentUser));
                            Log::info('Announcement email sent', [
                                'announcement_id' => $announcement->id,
                                'student_id' => $student->user_id,
                                'student_email' => $studentUser->email,
                                'student_name' => $student->first_name . ' ' . $student->last_name,
                            ]);
                        }
                    } catch (\Exception $emailError) {
                        Log::error('Failed to send announcement email', [
                            'announcement_id' => $announcement->id,
                            'student_id' => $student->user_id,
                            'error' => $emailError->getMessage(),
                        ]);
                        // Continue with other notifications even if one email fails
                    }
                }
            }
            
            Log::info('Announcement notifications sent', [
                'announcement_id' => $announcement->id,
                'students_notified' => $students->count(),
                'emails_sent' => $sendEmail,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send announcement notifications', [
                'announcement_id' => $announcement->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
