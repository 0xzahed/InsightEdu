<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AssignmentController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role === 'instructor') {
            $assignments = Assignment::where('instructor_id', $user->id)
                ->with(['course.students', 'submissions'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            // Calculate stats for instructor
            $totalAssignments = Assignment::where('instructor_id', $user->id)->count();
            $activeAssignments = Assignment::where('instructor_id', $user->id)
                ->where('status', 'published')
                ->where('due_date', '>=', now())
                ->count();
            $draftAssignments = Assignment::where('instructor_id', $user->id)
                ->where('status', 'draft')
                ->count();
            $closedAssignments = Assignment::where('instructor_id', $user->id)
                ->where('due_date', '<', now())
                ->count();
        } else {
            // For students, get assignments from enrolled courses
            $assignments = Assignment::whereIn('course_id', $user->courses()->pluck('courses.id'))
                ->with(['course', 'instructor'])
                ->where('status', 'published')
                ->orderBy('due_date', 'asc')
                ->get();

            // Add submission status to each assignment
            $assignments->each(function ($assignment) use ($user) {
                $assignment->submission_status = $assignment->getSubmissionStatusForStudent($user->id);
            });

            // Calculate stats for student
            $courseIds = $user->courses()->pluck('courses.id');
            $totalAssignments = Assignment::whereIn('course_id', $courseIds)
                ->where('status', 'published')
                ->count();
            $activeAssignments = Assignment::whereIn('course_id', $courseIds)
                ->where('status', 'published')
                ->where('due_date', '>=', now())
                ->count();
            $draftAssignments = 0; // Students don't see drafts
            $closedAssignments = Assignment::whereIn('course_id', $courseIds)
                ->where('status', 'published')
                ->where('due_date', '<', now())
                ->count();
        }

        $stats = [
            'total' => $totalAssignments,
            'active' => $activeAssignments,
            'drafts' => $draftAssignments,
            'closed' => $closedAssignments
        ];

        return view('assignments.index', compact('assignments', 'stats'));
    }

    public function create()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Only instructors can create assignments
        if ($user->role !== 'instructor') {
            return redirect()->route('student.dashboard')
                ->with('error', 'Only instructors can create assignments.');
        }

        // Get instructor's courses
        $courses = Course::where('instructor_id', $user->id)->get();

        return view('assignments.create', compact('courses'));
    }

    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role !== 'instructor') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Preprocess the request data before validation
        $requestData = $request->all();

        // Handle allowed_file_types JSON string to array conversion
        if (isset($requestData['allowed_file_types'])) {
            $fileTypes = $requestData['allowed_file_types'];
            if (is_string($fileTypes)) {
                $requestData['allowed_file_types'] = json_decode($fileTypes, true) ?: [];
            }
        }

        // Handle boolean fields - convert checkbox values to proper booleans
        $booleanFields = ['allow_late_submission', 'notify_on_assign', 'send_reminders', 'require_password', 'limit_attempts', 'notify_on_submission', 'notify_late_submission'];
        foreach ($booleanFields as $field) {
            if (isset($requestData[$field])) {
                $requestData[$field] = $requestData[$field] === 'on' || $requestData[$field] === '1' || $requestData[$field] === 1 || $requestData[$field] === true;
            } else {
                $requestData[$field] = false;
            }
        }

        $validator = Validator::make($requestData, [
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'course_id' => 'required|exists:courses,id',
            'assignment_type' => 'required|string|in:homework,project,quiz,exam,lab,presentation',
            'assign_date' => 'required|date',
            'due_date' => 'required|date|after:assign_date',
            'points' => 'required|integer|min:1|max:1000',
            'late_penalty_per_day' => 'nullable|integer|min:0|max:100',
            'instructions' => 'required|string',
            'submission_type' => 'required|string|in:file,text,both,url',
            'max_file_size_mb' => 'nullable|integer|min:1|max:100',
            'allowed_file_types' => 'nullable|array',
            'grading_type' => 'required|string|in:points,percentage,letter,rubric',
            'grade_display' => 'required|string|in:immediately,after_due,manual',
            'assign_to' => 'required|string|in:all,groups,individuals',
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

        // Verify instructor owns the course
        $course = Course::where('id', $requestData['course_id'])
            ->where('instructor_id', $user->id)
            ->first();

        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'You can only create assignments for your own courses.'
            ], 403);
        }

        try {
            $assignmentData = $requestData;
            $assignmentData['instructor_id'] = $user->id;

            if ($request->has('rubric_criteria')) {
                $assignmentData['rubric_criteria'] = $request->rubric_criteria;
            }

            if ($request->has('reminder_schedule')) {
                $assignmentData['reminder_schedule'] = $request->reminder_schedule;
            }

            // Set status
            $assignmentData['status'] = $request->action === 'publish' ? 'published' : 'draft';

            if ($assignmentData['status'] === 'published') {
                $assignmentData['published_at'] = now();
            }

            $assignment = Assignment::create($assignmentData);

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
            return response()->json([
                'success' => false,
                'message' => 'Failed to create assignment: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(Assignment $assignment)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check permission
        if ($user->role === 'instructor') {
            if ($assignment->instructor_id !== $user->id) {
                return redirect()->route('assignments.index')
                    ->with('error', 'You can only view your own assignments.');
            }
        } else {
            // For students, check if they're enrolled in the course
            if (!$user->courses()->where('course_id', $assignment->course_id)->exists()) {
                return redirect()->route('assignments.index')
                    ->with('error', 'You are not enrolled in this course.');
            }
        }

        $assignment->load(['course', 'instructor']);

        return view('assignments.show-new', compact('assignment'));
    }

    public function edit(Assignment $assignment)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role !== 'instructor' || $assignment->instructor_id !== $user->id) {
            return redirect()->route('assignments.index')
                ->with('error', 'You can only edit your own assignments.');
        }

        $courses = Course::where('instructor_id', $user->id)->get();

        return view('assignments.edit', compact('assignment', 'courses'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role !== 'instructor' || $assignment->instructor_id !== $user->id) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }
            return redirect()->route('assignments.index')
                ->with('error', 'You can only edit your own assignments.');
        }

        // If this is just a status update (for publishing)
        if ($request->has('status') && count($request->all()) <= 2) { // status + _token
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

                return redirect()->route('assignments.index')
                    ->with('success', 'Assignment ' . $request->status . ' successfully!');
            } catch (\Exception $e) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to update assignment status: ' . $e->getMessage()
                    ], 500);
                }
                return redirect()->back()->with('error', 'Failed to update assignment status.');
            }
        }

        // Full assignment update - preprocessing
        $data = $request->all();

        // Handle boolean checkbox fields
        $booleanFields = [
            'allow_late_submission',
            'notify_on_assign',
            'send_reminders',
            'require_password',
            'limit_attempts',
            'notify_on_submission',
            'notify_late_submission'
        ];

        foreach ($booleanFields as $field) {
            $data[$field] = $request->has($field) && $request->$field;
        }

        // Handle array fields (checkboxes)
        if (!$request->has('allowed_file_types')) {
            $data['allowed_file_types'] = [];
        }

        $validator = Validator::make($data, [
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:500',
            'course_id' => 'required|exists:courses,id',
            'assignment_type' => 'required|string|in:homework,project,quiz,lab,essay',
            'assign_date' => 'required|date',
            'due_date' => 'required|date|after:assign_date',
            'points' => 'required|integer|min:1|max:1000',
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
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            $assignment->update($data);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Assignment updated successfully!',
                    'assignment' => $assignment->load('course')
                ]);
            }

            return redirect()->route('assignments.index')
                ->with('success', 'Assignment updated successfully!');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update assignment: ' . $e->getMessage()
                ], 500);
            }
            return redirect()->back()->with('error', 'Failed to update assignment.');
        }
    }

    public function destroy(Assignment $assignment)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role !== 'instructor' || $assignment->instructor_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $assignment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Assignment deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete assignment: ' . $e->getMessage()
            ], 500);
        }
    }

    public function duplicate(Assignment $assignment)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role !== 'instructor' || $assignment->instructor_id !== $user->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $newAssignment = $assignment->replicate();
            $newAssignment->title = $assignment->title . ' (Copy)';
            $newAssignment->status = 'draft';
            $newAssignment->published_at = null;
            $newAssignment->save();

            return response()->json([
                'success' => true,
                'message' => 'Assignment duplicated successfully!',
                'assignment' => $newAssignment->load('course'),
                'redirect' => route('assignments.edit', $newAssignment)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to duplicate assignment: ' . $e->getMessage()
            ], 500);
        }
    }

    public function submit(Assignment $assignment)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Only students can submit assignments
        if ($user->role !== 'student') {
            return redirect()->route('instructor.dashboard')
                ->with('error', 'Only students can submit assignments.');
        }

        // Check if student is enrolled in the course
        if (!$user->courses()->where('courses.id', $assignment->course_id)->exists()) {
            return redirect()->route('student.dashboard')
                ->with('error', 'You are not enrolled in this course.');
        }

        // Get existing submission or create new
        $submission = AssignmentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', $user->id)
            ->latest()
            ->first();

        return view('assignments.submit', compact('assignment', 'submission'));
    }

    public function processSubmission(Request $request, Assignment $assignment)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Only students can submit assignments
        if ($user->role !== 'student') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // Check if student is enrolled in the course
        if (!$user->courses()->where('courses.id', $assignment->course_id)->exists()) {
            return response()->json(['success' => false, 'message' => 'You are not enrolled in this course.'], 403);
        }

        try {
            $validator = Validator::make($request->all(), [
                'submission_text' => 'nullable|string|max:10000',
                'submission_files.*' => 'nullable|file|max:51200', // 50MB max per file
                'live_url' => 'nullable|url|max:255',
                'github_url' => 'nullable|url|max:255',
                'comments' => 'nullable|string|max:2000',
                'save_as_draft' => 'nullable|boolean'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Get or create submission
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
                // Create new attempt if multiple attempts allowed
                $submission = new AssignmentSubmission();
                $submission->assignment_id = $assignment->id;
                $submission->student_id = $user->id;
                $submission->attempt_number = AssignmentSubmission::where('assignment_id', $assignment->id)
                    ->where('student_id', $user->id)
                    ->max('attempt_number') + 1;
            }

            // Handle file uploads
            $uploadedFiles = [];
            if ($request->hasFile('submission_files')) {
                foreach ($request->file('submission_files') as $file) {
                    $fileName = time() . '_' . $file->getClientOriginalName();
                    $filePath = $file->storeAs('assignments/' . $assignment->id . '/submissions/' . $user->id, $fileName, 'public');
                    $uploadedFiles[] = [
                        'original_name' => $file->getClientOriginalName(),
                        'stored_name' => $fileName,
                        'path' => $filePath,
                        'size' => $file->getSize(),
                        'mime_type' => $file->getMimeType()
                    ];
                }
            }

            // Prepare URLs
            $urls = [];
            if ($request->live_url) {
                $urls['live_url'] = $request->live_url;
            }
            if ($request->github_url) {
                $urls['github_url'] = $request->github_url;
            }

            // Update submission data
            $submission->submission_text = $request->submission_text;
            $submission->submission_files = !empty($uploadedFiles) ? $uploadedFiles : null;
            $submission->submission_urls = !empty($urls) ? $urls : null;
            $submission->comments = $request->comments;

            // Set status based on action
            if ($request->save_as_draft) {
                $submission->status = 'draft';
            } else {
                $submission->status = 'submitted';
                $submission->submitted_at = now();
            }

            $submission->save();

            $message = $request->save_as_draft ? 'Draft saved successfully!' : 'Assignment submitted successfully!';

            return response()->json([
                'success' => true,
                'message' => $message,
                'submission' => $submission,
                'is_draft' => $submission->isDraft()
            ]);
        } catch (\Exception $e) {
            Log::error('Assignment submission error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to process submission: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadSubmissionFile(Assignment $assignment, AssignmentSubmission $submission, $fileIndex)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check permissions - student can download their own files, instructor can download any
        if ($user->role === 'student' && $submission->student_id !== $user->id) {
            abort(403, 'Unauthorized access to submission files.');
        }

        if ($user->role === 'instructor' && $assignment->instructor_id !== $user->id) {
            abort(403, 'Unauthorized access to submission files.');
        }

        $files = $submission->submission_files;
        if (!$files || !isset($files[$fileIndex])) {
            abort(404, 'File not found.');
        }

        $file = $files[$fileIndex];
        $filePath = $file['path'];

        if (!Storage::disk('public')->exists($filePath)) {
            abort(404, 'File not found on storage.');
        }

        $fullPath = storage_path('app/public/' . $filePath);
        return response()->download($fullPath, $file['original_name']);
    }
}
