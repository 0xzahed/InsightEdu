<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AssignmentInstructorController extends Controller
{
    public function submissions(Assignment $assignment)
    {
        $user = Auth::user();
        if ($user->role !== 'instructor' || $assignment->instructor_id !== $user->id) {
            return redirect()->route('assignments.index')->with('error', 'Unauthorized to view submissions for this assignment.');
        }
        $assignment->load(['submissions.student']);
        return view('assignments.submissions', compact('assignment'));
    }

    public function create()
    {
        $user = Auth::user();
        if ($user->role !== 'instructor') {
            return redirect()->route('student.dashboard')
                ->with('error', 'Only instructors can create assignments.');
        }
        $courses = Course::where('instructor_id', $user->id)->get();
        return view('assignments.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'instructor') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $data = $request->all();
        if (isset($data['allowed_file_types']) && is_string($data['allowed_file_types'])) {
            $data['allowed_file_types'] = json_decode($data['allowed_file_types'], true) ?: [];
        }
        foreach (['allow_late_submission','notify_on_assign','send_reminders','require_password','limit_attempts','notify_on_submission','notify_late_submission'] as $field) {
            $data[$field] = isset($data[$field]) && ($data[$field] === 'on' || $data[$field] === '1' || $data[$field] === 1 || $data[$field] === true);
        }
        $data['marks'] = $data['marks'] ?? 100;
        $data['max_file_size_mb'] = $data['max_file_size_mb'] ?? 10;

        $validator = Validator::make($data, [
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'course_id' => 'required|exists:courses,id',
            'assignment_type' => 'required|string|in:assignment',
            'assign_date' => 'required|date',
            'due_date' => 'required|date|after:assign_date',
            'marks' => 'nullable|integer|min:1|max:1000',
            'late_penalty_per_day' => 'nullable|integer|min:0|max:100',
            'instructions' => 'required|string',
            'submission_type' => 'required|string|in:file,text,both,url',
            'max_file_size_mb' => 'nullable|integer|min:1|max:100',
            'allowed_file_types' => 'nullable|array',
            'grading_type' => 'nullable|string|in:points,percentage,letter',
            'grade_display' => 'nullable|string|in:immediately,after_due,manual',
            'assign_to' => 'nullable|string|in:all,groups,individuals',
            'access_password' => 'nullable|string|max:255',
            'max_attempts' => 'nullable|integer|min:1|max:10',
            'allow_late_submission' => 'boolean',
            'notify_on_assign' => 'boolean',
            'send_reminders' => 'boolean',
            'require_password' => 'boolean',
            'limit_attempts' => 'boolean',
            'notify_on_submission' => 'boolean',
            'notify_late_submission' => 'boolean',
        ]);

        if ($validator->fails()) {
            Log::error('Assignment validation failed', [
                'errors' => $validator->errors()->toArray(),
                'input' => $request->all()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $course = Course::where('id', $data['course_id'])->where('instructor_id', $user->id)->first();
        if (!$course) {
            return response()->json(['success' => false, 'message' => 'You can only create assignments for your own courses.'], 403);
        }

        try {
            $assignmentData = [
                'title' => $data['title'],
                'short_description' => $data['short_description'] ?? null,
                'course_id' => $data['course_id'],
                'instructor_id' => $user->id,
                'assignment_type' => $data['assignment_type'],
                'assign_date' => $data['assign_date'],
                'due_date' => $data['due_date'],
                'marks' => $data['marks'] ?? 100,
                'instructions' => $data['instructions'],
                'submission_type' => $data['submission_type'],
                'max_file_size_mb' => $data['max_file_size_mb'] ?? 10,
                'allowed_file_types' => $data['allowed_file_types'] ?? ['pdf','doc','docx'],
                'grading_type' => $data['grading_type'] ?? 'points',
                'grade_display' => $data['grade_display'] ?? 'immediately',
                'assign_to' => $data['assign_to'] ?? 'all',
                'max_attempts' => $data['max_attempts'] ?? 1,
                'allow_late_submission' => $data['allow_late_submission'] ?? false,
                'notify_on_assign' => $data['notify_on_assign'] ?? false,
                'send_reminders' => $data['send_reminders'] ?? false,
                'limit_attempts' => $data['limit_attempts'] ?? false,
                'notify_on_submission' => $data['notify_on_submission'] ?? false,
                'notify_late_submission' => $data['notify_late_submission'] ?? false,
                'status' => $request->action === 'publish' ? 'published' : 'draft'
            ];
            if ($assignmentData['status'] === 'published') {
                $assignmentData['published_at'] = now();
            }
            if ($request->has('rubric_criteria')) {
                $assignmentData['rubric_criteria'] = $request->rubric_criteria;
            }
            if ($request->has('reminder_schedule')) {
                $assignmentData['reminder_schedule'] = $request->reminder_schedule;
            }

            Log::info('Assignment data before create:', $assignmentData);
            $assignment = Assignment::create($assignmentData);

            if ($request->hasFile('instructor_files')) {
                $uploadedFiles = [];
                foreach ($request->file('instructor_files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    // Use original filename for Google Drive - the drive service will handle naming
                    $fileName = $originalName;
                    $folderId = '19E0Xyps8MjUF6c3efI5-XTUVU2LRO3WH';

                    $fileInfo = [
                        'name' => $originalName,
                        'size' => $file->getSize(),
                        'type' => $file->getMimeType()
                    ];

                    $googleUploadSuccess = false;
                    try {
                        $uploadResult = app(GoogleDriveService::class)->uploadFile($file, $fileName, $folderId);
                        if ($uploadResult && isset($uploadResult['id'])) {
                            $fileInfo['drive_id'] = $uploadResult['id'];
                            $fileInfo['drive_link'] = 'https://drive.google.com/file/d/' . $uploadResult['id'] . '/view';
                            $googleUploadSuccess = true;
                        }
                    } catch (\Exception $e) {
                        Log::warning('Google Drive upload failed (instructor), will store locally', ['error' => $e->getMessage()]);
                    }

                    if (!$googleUploadSuccess) {
                        $localPath = $file->storeAs('assignment_files', $fileName, 'public');
                        $fileInfo['local_path'] = $localPath;
                        $fileInfo['local_url'] = asset('storage/' . $localPath);
                    }

                    $uploadedFiles[] = $fileInfo;
                }

                if (!empty($uploadedFiles)) {
                    $assignment->update(['instructor_files' => json_encode($uploadedFiles)]);
                }
            }

            if ($assignmentData['status'] === 'published') {
                $this->notifyEnrolledStudents($assignment, $course);
            }

            $message = $assignmentData['status'] === 'published'
                ? 'Assignment published successfully!'
                : 'Assignment saved as draft!';

            return response()->json([
                'success' => true,
                'message' => $message,
                'assignment' => $assignment->load('course'),
                'redirect' => route('assignments.show', $assignment)
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to create assignment: ' . $e->getMessage()], 500);
        }
    }

    public function edit(Assignment $assignment)
    {
        $user = Auth::user();
        if ($user->role !== 'instructor' || $assignment->instructor_id !== $user->id) {
            return redirect()->route('assignments.index')->with('error', 'You can only edit your own assignments.');
        }
        $courses = Course::where('instructor_id', $user->id)->get();
        return view('assignments.edit', compact('assignment', 'courses'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $user = Auth::user();
        if ($user->role !== 'instructor' || $assignment->instructor_id !== $user->id) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            return redirect()->route('assignments.index')->with('error', 'You can only edit your own assignments.');
        }

        if ($request->has('status') && count($request->all()) <= 2) {
            try {
                $assignment->update(['status' => $request->status]);
                if ($request->status === 'published') {
                    $assignment->update(['published_at' => now()]);
                }
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Assignment ' . $request->status . ' successfully!',
                        'assignment' => $assignment->load('course')
                    ]);
                }
                return redirect()->route('assignments.index')->with('success', 'Assignment ' . $request->status . ' successfully!');
            } catch (\Exception $e) {
                if ($request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Failed to update assignment status: ' . $e->getMessage()], 500);
                }
                return redirect()->back()->with('error', 'Failed to update assignment status.');
            }
        }

        $data = $request->all();
        foreach (['allow_late_submission','notify_on_assign','send_reminders','require_password','limit_attempts','notify_on_submission','notify_late_submission'] as $field) {
            $data[$field] = $request->has($field) && $request->$field;
        }
        if (!$request->has('allowed_file_types')) {
            $data['allowed_file_types'] = [];
        }

        $validator = Validator::make($data, [
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'course_id' => 'required|exists:courses,id',
            'assignment_type' => 'required|string|in:assignment',
            'assign_date' => 'required|date',
            'due_date' => 'required|date|after:assign_date',
            'marks' => 'nullable|integer|min:1|max:1000',
            'late_penalty_per_day' => 'nullable|integer|min:0|max:100',
            'instructions' => 'required|string',
            'submission_type' => 'required|string|in:file,text,both,url',
            'max_file_size_mb' => 'nullable|integer|min:1|max:100',
            'allowed_file_types' => 'nullable|array',
            'grading_type' => 'required|string|in:points,percentage,letter_grade,pass_fail',
            'grade_display' => 'required|string|in:immediately,after_due_date,manual',
            'max_attempts' => 'nullable|integer|min:1|max:10',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $validator->errors()], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $assignment->update($data);
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Assignment updated successfully!', 'assignment' => $assignment->load('course')]);
            }
            return redirect()->route('assignments.index')->with('success', 'Assignment updated successfully!');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to update assignment: ' . $e->getMessage()], 500);
            }
            return redirect()->back()->with('error', 'Failed to update assignment.');
        }
    }

    public function destroy(Assignment $assignment)
    {
        $user = Auth::user();
        if ($user->role !== 'instructor' || $assignment->instructor_id !== $user->id) {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            return redirect()->route('assignments.index')->with('error', 'Unauthorized to delete this assignment.');
        }
        try {
            $title = $assignment->title;
            $assignment->delete();
            if (request()->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Assignment deleted successfully!']);
            }
            return redirect()->route('assignments.index')->with('success', "Assignment '{$title}' deleted successfully!");
        } catch (\Exception $e) {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to delete assignment: ' . $e->getMessage()], 500);
            }
            return redirect()->route('assignments.index')->with('error', 'Failed to delete assignment: ' . $e->getMessage());
        }
    }

    public function duplicate(Assignment $assignment)
    {
        $user = Auth::user();
        if ($user->role !== 'instructor' || $assignment->instructor_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        try {
            $new = $assignment->replicate();
            $new->title = $assignment->title . ' (Copy)';
            $new->status = 'draft';
            $new->published_at = null;
            $new->save();
            return response()->json([
                'success' => true,
                'message' => 'Assignment duplicated successfully!',
                'assignment' => $new->load('course'),
                'redirect' => route('assignments.edit', $new)
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to duplicate assignment: ' . $e->getMessage()], 500);
        }
    }

    private function notifyEnrolledStudents($assignment, $course)
    {
        try {
            $enrolledStudents = DB::table('course_enrollments')
                ->join('users', 'course_enrollments.user_id', '=', 'users.id')
                ->where('course_enrollments.course_id', $course->id)
                ->where('users.role', 'student')
                ->select('users.*')
                ->get();

            foreach ($enrolledStudents as $student) {
                DB::table('notifications')->insert([
                    'id' => Str::uuid(),
                    'type' => 'App\\Notifications\\AssignmentCreated',
                    'notifiable_type' => 'App\\Models\\User',
                    'notifiable_id' => $student->id,
                    'data' => json_encode([
                        'assignment_id' => $assignment->id,
                        'assignment_title' => $assignment->title,
                        'course_title' => $course->title,
                        'instructor_name' => Auth::user()->name,
                        'due_date' => $assignment->due_date,
                        'message' => "New assignment '{$assignment->title}' has been created in {$course->title}"
                    ]),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
            Log::info('Assignment notifications sent', ['assignment_id' => $assignment->id, 'students_notified' => $enrolledStudents->count()]);
        } catch (\Exception $e) {
            Log::error('Failed to send assignment notifications', ['assignment_id' => $assignment->id, 'error' => $e->getMessage()]);
        }
    }
}
