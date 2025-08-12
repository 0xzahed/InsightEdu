<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use App\Models\Grade;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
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
        
        // Load submissions with student relationship and grades from gradebook
        $assignment->load(['submissions.student']);
        
        // For each submission, check if there's a corresponding grade in the grades table
        foreach ($assignment->submissions as $submission) {
            if ($submission->grade === null) {
                try {
                    // Check if there's a grade in the grades table for this student and assignment
                    $gradeRecord = Grade::where('student_id', $submission->student_id)
                        ->where('course_id', $assignment->course_id)
                        ->where('assignment_id', $assignment->id)
                        ->first();
                    
                    if ($gradeRecord && $gradeRecord->grade !== null) {
                        // Update the submission with the grade from gradebook
                        $submission->update([
                            'grade' => $gradeRecord->grade,
                            'status' => 'graded',
                            'graded_at' => $gradeRecord->updated_at,
                            'graded_by' => $user->id
                        ]);
                        $submission->refresh(); // Reload the updated data
                    }
                } catch (\Exception $e) {
                    // If assignment_id column doesn't exist, skip this sync for now
                    Log::info('Grade sync skipped due to missing assignment_id column: ' . $e->getMessage());
                }
            }
        }
        
        return view('assignments.submissions', compact('assignment'));
    }

    public function viewSubmission($submissionId)
    {
        $submission = AssignmentSubmission::with(['student', 'assignment'])->findOrFail($submissionId);
        
        // Check if the instructor owns this assignment
        if ($submission->assignment->instructor_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Format submission data for frontend
        $submissionData = [
            'id' => $submission->id,
            'student_name' => $submission->student->first_name . ' ' . $submission->student->last_name,
            'submitted_at' => $submission->submitted_at,
            'is_late' => $submission->submitted_at > $submission->assignment->due_date,
            'submission_text' => $submission->submission_text,
            'submission_files' => $submission->submission_files,
            'submission_urls' => $submission->submission_urls,
            'comments' => $submission->comments,
            'grade' => $submission->grade
        ];

        return response()->json(['success' => true, 'submission' => $submissionData]);
    }

    public function downloadSubmissionFile($submissionId, $fileIndex)
    {
        $submission = AssignmentSubmission::with('assignment')->findOrFail($submissionId);
        
        // Check if the instructor owns this assignment
        if ($submission->assignment->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $files = $submission->submission_files;
        if (!$files || !isset($files[$fileIndex])) {
            abort(404, 'File not found.');
        }

        $file = $files[$fileIndex];

        // Handle Google Drive files
        if (isset($file['drive_link']) && !empty($file['drive_link'])) {
            return redirect($file['drive_link']);
        }

        // Handle local files with 'path' field
        if (isset($file['path']) && !empty($file['path'])) {
            $fullPath = storage_path('app/public/' . $file['path']);
            if (file_exists($fullPath)) {
                return response()->download($fullPath, $file['original_name'] ?? basename($file['path']));
            }
        }

        // Handle legacy file structure with 'stored_name'
        if (isset($file['stored_name'])) {
            $fullPath = storage_path('app/public/assignments/' . $file['stored_name']);
            if (file_exists($fullPath)) {
                return response()->download($fullPath, $file['original_name'] ?? $file['stored_name']);
            }
        }

        abort(404, 'File not found.');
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
        Log::info('Assignment creation request data:', $data);

        $validator = Validator::make($data, [
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'course_id' => 'required|exists:courses,id',
            'assignment_type' => 'required|string|in:assignment,quiz,exam,project',
            'assign_date' => 'required|date',
            'due_date' => 'required|date|after:assign_date',
            'marks' => 'required|numeric|min:1',
            'allow_late_submission' => 'boolean',
            'late_penalty_per_day' => 'nullable|numeric|min:0|max:100',
            'instructions' => 'nullable|string',
            'submission_type' => 'required|string|in:text,file,both',
            'max_file_size_mb' => 'nullable|numeric|min:1|max:500',
            'allowed_file_types' => 'nullable|array',
            'grading_type' => 'nullable|string|in:points,percentage,letter_grade,pass_fail',
            'grade_display' => 'nullable|string|in:immediately,after_due,manual',
            'rubric_criteria' => 'nullable|array',
            'assign_to' => 'nullable|string|in:all,specific_students,groups',
            'access_password' => 'nullable|string|max:50',
            'limit_attempts' => 'boolean',
            'max_attempts' => 'nullable|integer|min:1|max:10',
            'notify_on_assign' => 'boolean',
            'notify_on_submission' => 'boolean',
            'send_reminders' => 'boolean',
            'notify_late_submission' => 'boolean',
            'reminder_schedule' => 'nullable|array',
            'instructor_files' => 'nullable|array',
            'instructor_files.*' => 'file|max:51200', // 50MB max per file
        ]);

        if ($validator->fails()) {
            Log::info('Validation failed:', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $course = Course::findOrFail($data['course_id']);
            if ($course->instructor_id !== $user->id) {
                return response()->json(['success' => false, 'message' => 'Unauthorized course access'], 403);
            }

            $assignmentData = [
                'title' => $data['title'],
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'] ?? null,
                'course_id' => $data['course_id'],
                'instructor_id' => $user->id,
                'assignment_type' => $data['assignment_type'],
                'assign_date' => $data['assign_date'],
                'due_date' => $data['due_date'],
                'marks' => $data['marks'],
                'allow_late_submission' => $data['allow_late_submission'] ?? false,
                'late_penalty_per_day' => $data['late_penalty_per_day'] ?? 0,
                'instructions' => $data['instructions'] ?? null,
                'submission_type' => $data['submission_type'],
                'max_file_size_mb' => $data['max_file_size_mb'] ?? 10,
                'allowed_file_types' => $data['allowed_file_types'] ?? ['pdf', 'doc', 'docx'],
                'grading_type' => $data['grading_type'] ?? 'points',
                'grade_display' => $data['grade_display'] ?? 'immediately',
                'rubric_criteria' => $data['rubric_criteria'] ?? null,
                'assign_to' => $data['assign_to'] ?? 'all',
                'access_password' => $data['access_password'] ?? null,
                'limit_attempts' => $data['limit_attempts'] ?? false,
                'max_attempts' => $data['max_attempts'] ?? 1,
                'notify_on_assign' => $data['notify_on_assign'] ?? true,
                'notify_on_submission' => $data['notify_on_submission'] ?? false,
                'send_reminders' => $data['send_reminders'] ?? false,
                'notify_late_submission' => $data['notify_late_submission'] ?? false,
                'reminder_schedule' => $data['reminder_schedule'] ?? null,
                'status' => 'published',
                'published_at' => now(),
            ];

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
                    }

                    $uploadedFiles[] = $fileInfo;
                }

                $assignment->update(['instructor_files' => json_encode($uploadedFiles)]);
            }

            DB::commit();

            Log::info('Assignment created successfully', ['assignment_id' => $assignment->id]);

            $this->sendAssignmentNotifications($assignment);

            return response()->json([
                'success' => true,
                'message' => 'Assignment created successfully!',
                'assignment' => $assignment,
                'redirect' => route('assignments.index')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Assignment creation failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create assignment: ' . $e->getMessage()
            ], 500);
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

    /**
     * Grade a submission
     */
    public function gradeSubmission(Request $request, AssignmentSubmission $submission)
    {
        $user = Auth::user();
        
        // Check if user is instructor and owns the assignment
        if ($user->role !== 'instructor' || $submission->assignment->instructor_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to grade this submission.'
            ], 403);
        }

        $request->validate([
            'grade' => 'required|numeric|min:0|max:' . $submission->assignment->marks,
            'feedback' => 'nullable|string|max:1000'
        ]);

        try {
            // Update the assignment submission
            $submission->update([
                'grade' => $request->grade,
                'feedback' => $request->feedback,
                'status' => 'graded',
                'graded_at' => now(),
                'graded_by' => $user->id
            ]);
            
            // Refresh the submission to get the updated data
            $submission->refresh();

            // Also update/create entry in grades table for gradebook integration
            Grade::updateOrCreate([
                'student_id' => $submission->student_id,
                'course_id' => $submission->assignment->course_id,
                'assignment_id' => $submission->assignment->id,
                'assignment_type' => 'assignment',
            ], [
                'grade' => $request->grade,
                'max_points' => $submission->assignment->marks,
                'points_earned' => $request->grade,
                'points_possible' => $submission->assignment->marks,
                'percentage' => round(($request->grade / $submission->assignment->marks) * 100, 2),
                'feedback' => $request->feedback,
                'graded_by' => $user->id,
                'graded_at' => now(),
                'is_published' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Submission graded successfully',
                'data' => [
                    'grade' => $submission->grade,
                    'max_marks' => $submission->assignment->marks,
                    'percentage' => number_format(($submission->grade / $submission->assignment->marks) * 100, 1),
                    'feedback' => $submission->feedback,
                    'graded_at' => $submission->graded_at->format('M d, Y H:i')
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to grade submission: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update assignment total marks and optionally update existing grades
     */
    public function updateMarks(Request $request, Assignment $assignment)
    {
        $user = Auth::user();
        
        // Check if user is instructor and owns the assignment
        if ($user->role !== 'instructor' || $assignment->instructor_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized to update this assignment.'
            ], 403);
        }

        $request->validate([
            'new_marks' => 'required|numeric|min:1|max:1000',
            'update_option' => 'required|string|in:proportional,keep_grades'
        ]);

        try {
            DB::beginTransaction();

            $oldMarks = $assignment->marks;
            $newMarks = $request->new_marks;
            $updateOption = $request->update_option;

            // Update assignment marks
            $assignment->update(['marks' => $newMarks]);

            if ($updateOption === 'proportional' && $oldMarks > 0) {
                // Calculate ratio for proportional update
                $ratio = $newMarks / $oldMarks;

                // Update existing submission grades proportionally
                $submissions = $assignment->submissions()->whereNotNull('grade')->get();
                foreach ($submissions as $submission) {
                    $newGrade = round($submission->grade * $ratio, 2);
                    $submission->update(['grade' => $newGrade]);

                    // Also update grades in gradebook
                    Grade::where('student_id', $submission->student_id)
                        ->where('course_id', $assignment->course_id)
                        ->where('assignment_id', $assignment->id)
                        ->update([
                            'grade' => $newGrade,
                            'max_points' => $newMarks,
                            'updated_at' => now()
                        ]);
                }
            } else {
                // Just update max_points in gradebook without changing grades
                Grade::where('assignment_id', $assignment->id)
                    ->update([
                        'max_points' => $newMarks,
                        'updated_at' => now()
                    ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Assignment marks updated successfully',
                'data' => [
                    'old_marks' => $oldMarks,
                    'new_marks' => $newMarks,
                    'update_option' => $updateOption,
                    'assignment' => $assignment->load('submissions')
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Assignment marks update failed', [
                'assignment_id' => $assignment->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update assignment marks: ' . $e->getMessage()
            ], 500);
        }
    }

    private function sendAssignmentNotifications(Assignment $assignment)
    {
        try {
            $course = $assignment->course;
            $enrolledStudents = $course->students;

            foreach ($enrolledStudents as $student) {
                // Placeholder for sending notifications
                Log::info('Notification sent to student', ['student_id' => $student->id, 'assignment_id' => $assignment->id]);
            }
            Log::info('Assignment notifications sent', ['assignment_id' => $assignment->id, 'students_notified' => $enrolledStudents->count()]);
        } catch (\Exception $e) {
            Log::error('Failed to send assignment notifications', ['assignment_id' => $assignment->id, 'error' => $e->getMessage()]);
        }
    }
}
