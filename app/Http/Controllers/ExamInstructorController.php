<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExamInstructorController extends Controller
{
    public function __construct(private GoogleDriveService $drive)
    {
        // Ensure only instructors access these actions via routes middleware as well
    }

    public function create()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->role !== 'instructor') {
            return redirect()->route('student.dashboard')->with('error', 'Only instructors can create exams.');
        }
    // Return unified create view (formerly create-simple)
    $courses = Course::where('instructor_id', $user->id)->get();
    return view('exams.create', compact('courses'));
    }

    public function createSimple()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->role !== 'instructor') {
            return redirect()->route('student.dashboard')->with('error', 'Only instructors can create exams.');
        }
    // Backward compatibility route: delegate to unified create view
    $courses = Course::where('instructor_id', $user->id)->get();
    return view('exams.create', compact('courses'));
    }

    private function handleExamFileUpload(Request $request, array &$validated): void
    {
        if (($validated['exam_type'] ?? null) !== 'file') {
            return;
        }

        // Prefer uploading the provided file to Google Drive fixed folder for exams
        $folderId = config('services.google.exams_folder_id')
            ?: config('services.google.folder_id')
            ?: '12doPoLXsgun9AuGbxxwePNiK2muZfM8i';

        if ($request->hasFile('exam_file')) {
            $file = $request->file('exam_file');
            $fileName = time() . '_' . $file->getClientOriginalName();

            $upload = $this->drive->uploadFile($file, $fileName, $folderId);
            if (($upload['success'] ?? false) && isset($upload['file_id'])) {
                // Make public to ensure students can view
                $this->drive->makeFilePublic($upload['file_id']);

                $validated['file_path'] = $upload['web_view_link']
                    ?? ('https://drive.google.com/file/d/' . $upload['file_id'] . '/view');
                $validated['file_type'] = 'google_drive';
                $validated['file_name'] = $upload['name'] ?? $file->getClientOriginalName();
                return;
            }
            // Fallback to local storage if Drive upload fails
            $path = $file->storeAs('exams', $fileName, 'public');
            $validated['file_path'] = $path;
            $validated['file_type'] = $file->getClientOriginalExtension();
            $validated['file_name'] = $file->getClientOriginalName();
            return;
        }

        // Backward compat: if instructor provided a Google Drive URL directly
        if ($request->has('use_google_drive') && $request->filled('google_drive_url')) {
            $validated['file_path'] = $request->input('google_drive_url');
            $validated['file_type'] = 'google_drive';
        }
    }

    public function storeSimple(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->role !== 'instructor') {
            return redirect()->route('student.dashboard')->with('error', 'Only instructors can create exams.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'description' => 'nullable|string',
            'exam_type' => 'required|in:mcq,file,text',
            'duration' => 'required|integer|min:1',
            'total_points' => 'required|integer|min:1',
            'start_datetime' => 'nullable|date',
            'end_datetime' => 'nullable|date',
            'exam_file' => 'nullable|file|mimes:pdf,doc,docx,txt|max:10240',
            'google_drive_url' => 'nullable|url',
            'use_google_drive' => 'boolean',
            'exam_content' => 'nullable|string',
            'questions' => 'nullable|array',
            'questions.*.question' => 'required_if:exam_type,mcq|string',
            'questions.*.points' => 'required_if:exam_type,mcq|integer|min:1',
            'questions.*.options' => 'required_if:exam_type,mcq|array|min:2',
            'questions.*.correct' => 'required_if:exam_type,mcq|integer',
        ]);

        // Defaults
        $validated['instructor_id'] = $user->id;
        $validated['status'] = $request->input('action') === 'publish' ? 'published' : 'draft';
        $validated['passing_score'] = 60;
        $validated['allow_late_submission'] = false;
        $validated['access_control'] = 'all_students';
        $validated['max_attempts'] = 1;
        $validated['grade_calculation'] = 'highest';
        $validated['question_display'] = 'all';
        $validated['shuffle_questions'] = false;
        $validated['shuffle_answers'] = false;
        $validated['auto_submit'] = true;

        // File upload to Google Drive (fixed folder) or fallback
        $this->handleExamFileUpload($request, $validated);

        $exam = Exam::create($validated);

        if ($validated['exam_type'] === 'mcq' && isset($validated['questions'])) {
            $order = $exam->questions()->count();
            $currentSection = null;
            $sectionQuestionCount = 0;
            
            foreach ($validated['questions'] as $questionData) {
                if (!empty($questionData['question'])) {
                    $order++;
                    
                    // Auto-generate section for MCQ questions
                    $questionDataWithType = array_merge($questionData, ['type' => 'multiple_choice']);
                    $section = $this->determineQuestionSection($questionDataWithType, $order, $currentSection, $sectionQuestionCount);
                    
                    if ($section !== $currentSection) {
                        $currentSection = $section;
                        $sectionQuestionCount = 1;
                    } else {
                        $sectionQuestionCount++;
                    }
                    
                    $exam->questions()->create([
                        // Match DB columns & model $fillable
                        'question' => $questionData['question'],
                        'type' => 'multiple_choice', // map internal 'mcq' to enum value
                        'points' => (int)$questionData['points'],
                        'options' => $questionData['options'] ?? [], // let cast handle array -> json
                        'correct_answer' => $questionData['correct'] ?? null,
                        'section' => $section,
                        'order' => $order,
                    ]);
                }
            }
        }

        $message = $validated['status'] === 'published'
            ? 'Exam created and published successfully!'
            : 'Exam saved as draft successfully!';

        return redirect()->route('exams.index')->with('success', $message);
    }

    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->role !== 'instructor') {
            return redirect()->route('student.dashboard')->with('error', 'Only instructors can create exams.');
        }

        // TODO: store() and storeSimple() now duplicate almost all logic.
        // Consolidate into a single private method to avoid divergence when adding features
        // (e.g., group assignment, question total validation, marks terminology updates).

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'description' => 'nullable|string',
            'exam_type' => 'required|in:mcq,file,text',
            'duration' => 'required|integer|min:1',
            'total_points' => 'nullable|integer|min:1',
            'start_datetime' => 'nullable|date',
            'end_datetime' => 'nullable|date|after:start_datetime',
            'exam_file' => 'nullable|file|mimes:pdf,doc,docx,txt|max:10240',
            'google_drive_url' => 'nullable|url',
            'use_google_drive' => 'boolean',
            'exam_content' => 'nullable|string',
            'questions' => 'required_unless:exam_type,file|array',
            'questions.*.question' => 'required_with:questions.*|string',
            'questions.*.type' => 'required_with:questions.*|in:multiple_choice,short_answer',
            'questions.*.points' => 'required_with:questions.*|integer|min:1',
            'questions.*.options' => 'required_if:questions.*.type,multiple_choice|array|min:2',
            'questions.*.correct' => 'required_if:questions.*.type,multiple_choice|integer',
            'questions.*.explanation' => 'nullable|string',
            'access_control' => 'in:all_students,cohort_only',
            'cohort_ids' => 'nullable|array',
            'cohort_ids.*' => 'exists:course_groups,id',
            'release_results_at' => 'nullable|date',
        ]);

        // Defaults
        $validated['instructor_id'] = $user->id;
        $validated['status'] = $request->input('action') === 'publish' ? 'published' : 'draft';
        $validated['passing_score'] = 60;
        $validated['allow_late_submission'] = $request->has('allow_late_submission');
        $validated['access_control'] = $validated['access_control'] ?? 'all_students';
        $validated['max_attempts'] = 1;
        $validated['grade_calculation'] = 'highest';
        $validated['question_display'] = 'all';
        $validated['shuffle_questions'] = $request->has('shuffle_questions');
        $validated['shuffle_answers'] = $request->has('shuffle_answers');
        $validated['auto_submit'] = $request->has('auto_submit') ?: true;

        // Calculate total points from questions if not provided
        if (!isset($validated['total_points']) && isset($validated['questions'])) {
            $validated['total_points'] = collect($validated['questions'])->sum('points');
        }

        $this->handleExamFileUpload($request, $validated);

        DB::transaction(function () use ($validated, $request) {
            $exam = Exam::create($validated);

            // Create questions for MCQ and text exams
            if (in_array($validated['exam_type'], ['mcq', 'text']) && isset($validated['questions'])) {
                $order = 0;
                $currentSection = null;
                $sectionQuestionCount = 0;
                
                foreach ($validated['questions'] as $questionData) {
                    if (!empty($questionData['question'])) {
                        $order++;
                        
                        // Auto-generate section based on question type and position
                        $section = $this->determineQuestionSection($questionData, $order, $currentSection, $sectionQuestionCount);
                        
                        if ($section !== $currentSection) {
                            $currentSection = $section;
                            $sectionQuestionCount = 1;
                        } else {
                            $sectionQuestionCount++;
                        }
                        
                        $exam->questions()->create([
                            'question' => $questionData['question'],
                            'type' => $questionData['type'],
                            'points' => (int)$questionData['points'],
                            'options' => $questionData['type'] === 'multiple_choice' ? ($questionData['options'] ?? []) : null,
                            'correct_answer' => $questionData['type'] === 'multiple_choice' ? ($questionData['correct'] ?? null) : null,
                            'section' => $section,
                            'explanation' => $questionData['explanation'] ?? null,
                            'order' => $order,
                        ]);
                    }
                }
            }

            // Attach cohorts if specified
            if (!empty($validated['cohort_ids'])) {
                $exam->groups()->sync($validated['cohort_ids']);
            }
        });

        $message = $validated['status'] === 'published'
            ? 'Exam created and published successfully!'
            : 'Exam saved as draft successfully!';

        return redirect()->route('exams.index')->with('success', $message);
    }

    /**
     * Automatically determine section for questions based on type and position
     */
    private function determineQuestionSection(array $questionData, int $order, ?string $currentSection, int $sectionQuestionCount): string
    {
        $type = $questionData['type'];
        
        // Auto-create sections based on question type and logical grouping
        if ($type === 'multiple_choice') {
            // Group MCQs in sections of 10
            $sectionNumber = ceil($order / 10);
            return "Part {$sectionNumber}: Multiple Choice Questions";
        } elseif ($type === 'short_answer') {
            // Create separate section for short answers
            if ($currentSection && str_contains($currentSection, 'Short Answer')) {
                return $currentSection; // Continue same section
            }
            return "Part " . (ceil($order / 5)) . ": Short Answer Questions";
        }
        
        // Default fallback
        return "Section " . ceil($order / 5);
    }

    public function edit(Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->role !== 'instructor' || $exam->instructor_id !== $user->id) {
            abort(403, 'You do not have permission to edit this exam.');
        }
        $courses = Course::where('instructor_id', $user->id)->get();
        return view('exams.edit', compact('exam', 'courses'));
    }

    public function update(Request $request, Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->role !== 'instructor' || $exam->instructor_id !== $user->id) {
            abort(403, 'You do not have permission to update this exam.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'course_id' => 'required|exists:courses,id',
            'description' => 'nullable|string',
            'total_points' => 'required|integer|min:1',
            'passing_score' => 'required|integer|min:0|max:100',
            'start_date' => 'nullable|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_date' => 'nullable|date',
            'end_time' => 'nullable|date_format:H:i',
            'duration' => 'required|integer|min:1',
            'allow_late_submission' => 'boolean',
            'access_control' => 'string|in:all_students,selected_students,password_required,ip_restriction',
            'exam_password' => 'nullable|string',
            'require_webcam' => 'boolean',
            'screen_recording' => 'boolean',
            'browser_lockdown' => 'boolean',
            'disable_copy_paste' => 'boolean',
            'max_attempts' => 'required|integer|min:-1',
            'grade_calculation' => 'string|in:highest,latest,average,first',
            'question_display' => 'string|in:all,one',
            'shuffle_questions' => 'boolean',
            'shuffle_answers' => 'boolean',
            'auto_submit' => 'boolean',
        ]);

        if (!empty($validated['start_date']) && !empty($validated['start_time'])) {
            $validated['start_datetime'] = $validated['start_date'] . ' ' . $validated['start_time'];
        }
        if (!empty($validated['end_date']) && !empty($validated['end_time'])) {
            $validated['end_datetime'] = $validated['end_date'] . ' ' . $validated['end_time'];
        }
        unset($validated['start_date'], $validated['start_time'], $validated['end_date'], $validated['end_time']);

        if ($request->has('publish')) {
            $validated['status'] = 'published';
        }

        $exam->update($validated);

        $message = (isset($validated['status']) && $validated['status'] === 'published')
            ? 'Exam updated and published successfully!'
            : 'Exam updated successfully!';

        return redirect()->route('exams.index')->with('success', $message);
    }

    public function destroy(Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->role !== 'instructor' || $exam->instructor_id !== $user->id) {
            abort(403, 'You do not have permission to delete this exam.');
        }
        $exam->delete();
        return redirect()->route('exams.index')->with('success', 'Exam deleted successfully!');
    }

    public function attempts(Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->role !== 'instructor' || $exam->instructor_id !== $user->id) {
            return redirect()->route('exams.index')->with('error', 'You can only view attempts for your own exams.');
        }
        $attempts = $exam->attempts()->with('student')->latest()->paginate(20);
        return view('exams.attempts', compact('exam', 'attempts'));
    }

    public function showAttempt(Exam $exam, ExamAttempt $attempt)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->role !== 'instructor' || $exam->instructor_id !== $user->id) {
            return redirect()->route('exams.index')->with('error', 'You can only view attempts for your own exams.');
        }
        if ($attempt->exam_id !== $exam->id) {
            return redirect()->route('exams.attempts', $exam)->with('error', 'Invalid attempt for this exam.');
        }
        $answers = is_array($attempt->answers) ? $attempt->answers : json_decode($attempt->answers ?? '[]', true);
        $exam->load('questions');
        return view('exams.attempt-show', compact('exam', 'attempt', 'answers'));
    }

    public function gradeAttempt(Request $request, Exam $exam, ExamAttempt $attempt)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->role !== 'instructor' || $exam->instructor_id !== $user->id) {
            return redirect()->route('exams.index')->with('error', 'You can only grade attempts for your own exams.');
        }
        if ($attempt->exam_id !== $exam->id) {
            return redirect()->route('exams.attempts', $exam)->with('error', 'Invalid attempt for this exam.');
        }
        if (!in_array($attempt->status, ['submitted', 'graded'])) {
            return redirect()->route('exams.attempts', $exam)->with('error', 'Only submitted attempts can be graded.');
        }

        $rules = [
            'feedback' => 'nullable|string|max:2000',
        ];

        // For file and text exams, allow overall score
        if (in_array($exam->exam_type, ['file', 'text'])) {
            $rules['score'] = 'required|numeric|min:0|max:' . ($exam->total_points ?? 100);
        } else {
            // For mixed MCQ + short answer, allow per-question manual scores
            foreach ($exam->questions()->where('type', 'short_answer')->get() as $question) {
                $rules["question_{$question->id}_score"] = 'nullable|numeric|min:0|max:' . $question->points;
            }
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $exam, $attempt) {
            if (in_array($exam->exam_type, ['file', 'text'])) {
                // Simple overall score for file/text exams
                $manualScore = $validated['score'];
                $totalPoints = $exam->total_points ?? 100;
                $percentage = ($manualScore / $totalPoints) * 100;

                $attempt->update([
                    'manual_score' => $manualScore,
                    'score' => $manualScore,
                    'percentage' => $percentage,
                    'feedback' => $validated['feedback'] ?? $attempt->feedback,
                    'status' => 'graded',
                ]);
            } else {
                // Mixed exam: sum manual scores for short answer questions
                $manualScore = 0;
                foreach ($exam->questions()->where('type', 'short_answer')->get() as $question) {
                    $scoreKey = "question_{$question->id}_score";
                    if (isset($validated[$scoreKey])) {
                        $manualScore += $validated[$scoreKey];
                    }
                }

                $autoScore = $attempt->auto_score ?? 0;
                $finalScore = $autoScore + $manualScore;
                $totalPoints = $exam->total_points ?? $exam->questions->sum('points') ?? 1;
                $percentage = ($finalScore / $totalPoints) * 100;

                $attempt->update([
                    'manual_score' => $manualScore,
                    'score' => $finalScore,
                    'percentage' => $percentage,
                    'feedback' => $validated['feedback'] ?? $attempt->feedback,
                    'status' => 'graded',
                ]);
            }
        });

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Attempt graded successfully.',
                'data' => [
                    'score' => $attempt->fresh()->score,
                    'percentage' => $attempt->fresh()->percentage,
                    'status' => $attempt->fresh()->status,
                    'feedback' => $attempt->fresh()->feedback,
                ]
            ]);
        }

        return redirect()->route('exams.attempts', $exam)->with('success', 'Attempt graded successfully.');
    }
}
