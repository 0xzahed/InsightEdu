<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AssignmentStudentController extends Controller
{
    public function submit(Assignment $assignment)
    {
        $user = Auth::user();
        if ($user->role !== 'student') {
            return redirect()->route('instructor.dashboard')->with('error', 'Only students can submit assignments.');
        }
        // Verify enrollment without relying on dynamic relations
        $enrolled = DB::table('course_student')
            ->where('student_id', $user->id)
            ->where('course_id', $assignment->course_id)
            ->exists();
        if (!$enrolled) {
            return redirect()->route('student.dashboard')->with('error', 'You are not enrolled in this course.');
        }
        $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', $user->id)
            ->latest()
            ->first();
        return view('assignments.submit', compact('assignment', 'submission'));
    }

    public function processSubmission(Request $request, Assignment $assignment)
    {
        $user = Auth::user();
        if ($user->role !== 'student') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }
        // Verify enrollment without relying on dynamic relations
        $enrolled = DB::table('course_student')
            ->where('student_id', $user->id)
            ->where('course_id', $assignment->course_id)
            ->exists();
        if (!$enrolled) {
            return response()->json(['success' => false, 'message' => 'You are not enrolled in this course.'], 403);
        }

        try {
            $validator = Validator::make($request->all(), [
                'submission_text' => 'nullable|string|max:10000',
                'submission_files.*' => 'nullable|file|max:51200',
                'live_url' => 'nullable|url|max:255',
                'github_url' => 'nullable|url|max:255',
                'comments' => 'nullable|string|max:2000',
                'save_as_draft' => 'nullable|boolean'
            ]);
            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => 'Validation failed.', 'errors' => $validator->errors()], 422);
            }

            // Additional validation for submission content when not saving as draft
            if (!$request->save_as_draft) {
                $hasText = !empty(trim($request->submission_text));
                $hasFiles = $request->hasFile('submission_files');
                $hasUrls = !empty(trim($request->live_url)) || !empty(trim($request->github_url));
                
                if ($assignment->submission_type === 'file' && !$hasFiles) {
                    return response()->json(['success' => false, 'message' => 'File upload is required for this assignment.'], 422);
                } elseif ($assignment->submission_type === 'text' && !$hasText) {
                    return response()->json(['success' => false, 'message' => 'Text submission is required for this assignment.'], 422);
                } elseif ($assignment->submission_type === 'both' && !$hasText && !$hasFiles && !$hasUrls) {
                    return response()->json(['success' => false, 'message' => 'Please provide submission content (text, file, or URLs).'], 422);
                }
            }

            $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
                ->where('student_id', $user->id)
                ->latest()
                ->first();
            if (!$submission) {
                $submission = new AssignmentSubmission();
                $submission->assignment_id = $assignment->id;
                $submission->student_id = $user->id;
                $submission->attempt_number = 1;
            } elseif ($submission->isSubmitted() && !$assignment->limit_attempts) {
                $submission = new AssignmentSubmission();
                $submission->assignment_id = $assignment->id;
                $submission->student_id = $user->id;
                $submission->attempt_number = AssignmentSubmission::where('assignment_id', $assignment->id)
                    ->where('student_id', $user->id)
                    ->max('attempt_number') + 1;
            }

            $uploadedFiles = [];
            if ($request->hasFile('submission_files')) {
                foreach ($request->file('submission_files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    // Use original filename for Google Drive - the drive service will handle naming
                    $fileName = $originalName;

                    $googleUploadSuccess = false;
                    $folderId = '1Ru7kmdp87ljBEHvXKgjFZje_soOHm4za';
                    try {
                        $drive = app(GoogleDriveService::class);
                        $uploadResult = $drive->uploadFile($file, $fileName, $folderId);
                        if ($uploadResult && isset($uploadResult['id'])) {
                            $fileInfo = [
                                'original_name' => $originalName,
                                'stored_name' => $fileName,
                                'drive_id' => $uploadResult['id'],
                                'drive_link' => 'https://drive.google.com/file/d/' . $uploadResult['id'] . '/view',
                                'size' => $file->getSize(),
                                'mime_type' => $file->getClientMimeType(),
                            ];
                            $googleUploadSuccess = true;
                        }
                    } catch (\Exception $e) {
                        Log::warning('Google Drive upload (student submission) failed, will store locally', ['error' => $e->getMessage()]);
                    }

                    if (!$googleUploadSuccess) {
                        $filePath = $file->storeAs('assignments/' . $assignment->id . '/submissions/' . $user->id, $fileName, 'public');
                        $fileInfo = [
                            'original_name' => $originalName,
                            'stored_name' => $fileName,
                            'path' => $filePath,
                            'size' => $file->getSize(),
                            'mime_type' => $file->getMimeType()
                        ];
                    }

                    $uploadedFiles[] = $fileInfo;
                }
            }

            $urls = [];
            if ($request->live_url) { $urls['live_url'] = $request->live_url; }
            if ($request->github_url) { $urls['github_url'] = $request->github_url; }

            $submission->submission_text = $request->submission_text;
            $submission->submission_files = !empty($uploadedFiles) ? $uploadedFiles : null;
            $submission->submission_urls = !empty($urls) ? $urls : null;
            $submission->comments = $request->comments;

            if ($request->save_as_draft) {
                $submission->status = 'draft';
            } else {
                $submission->status = 'submitted';
                $submission->submitted_at = now();
            }

            $submission->save();

            // Notify instructor on submission (only when actually submitted, not draft)
            if (!$request->save_as_draft) {
                try {
                    $instructorId = $assignment->instructor_id;
                    if ($instructorId) {
                        DB::table('notifications')->insert([
                            'id' => Str::uuid(),
                            'type' => 'App\\Notifications\\AssignmentSubmitted',
                            'notifiable_type' => 'App\\Models\\User',
                            'notifiable_id' => $instructorId,
                            'data' => json_encode([
                                'assignment_id' => $assignment->id,
                                'assignment_title' => $assignment->title,
                                'course_id' => $assignment->course_id,
                                'student_id' => $user->id,
                                'student_name' => $user->name,
                                'submitted_at' => $submission->submitted_at,
                                'message' => $user->name . " submitted '" . $assignment->title . "'.",
                            ]),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error('Failed to insert instructor notification for submission', [
                        'assignment_id' => $assignment->id,
                        'student_id' => $user->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }

            $message = $request->save_as_draft ? 'Draft saved successfully!' : 'Assignment submitted successfully!';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => $message, 'submission' => $submission, 'is_draft' => $submission->isDraft()]);
            }
            return redirect()->route('assignments.show', $assignment)->with('success', $message);
        } catch (\Exception $e) {
            Log::error('Assignment submission error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to process submission: ' . $e->getMessage()], 500);
        }
    }

    public function downloadSubmission(AssignmentSubmission $submission)
    {
        $user = Auth::user();
        $assignment = Assignment::find($submission->assignment_id);
        if ($user->role === 'student' && $submission->student_id !== $user->id) { abort(403, 'Unauthorized'); }
        if ($user->role === 'instructor' && $assignment && $assignment->instructor_id !== $user->id) { abort(403, 'Unauthorized'); }
        $files = $submission->submission_files;
        if (!$files || count($files) === 0) { abort(404, 'File not found.'); }
        $file = $files[0];
        if (!empty($file['drive_link'])) { return redirect($file['drive_link']); }
        if (!empty($file['path']) && Storage::disk('public')->exists($file['path'])) {
            $fullPath = storage_path('app/public/' . $file['path']);
            return response()->download($fullPath, $file['original_name'] ?? basename($file['path']));
        }
        abort(404, 'File not found.');
    }
}
