<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ExamController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        try {
            if ($user->role === 'instructor') {
                $exams = Exam::where('instructor_id', $user->id)
                    ->with('course')
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

                // Calculate stats for instructor
                $totalExams = Exam::where('instructor_id', $user->id)->count();
                $activeExams = Exam::where('instructor_id', $user->id)
                    ->where('status', 'published')
                    ->where(function ($query) {
                        $query->whereNull('start_datetime')
                            ->orWhere('start_datetime', '<=', now());
                    })
                    ->where(function ($query) {
                        $query->whereNull('end_datetime')
                            ->orWhere('end_datetime', '>=', now());
                    })
                    ->count();
                $draftExams = Exam::where('instructor_id', $user->id)
                    ->where('status', 'draft')
                    ->count();
                $completedExams = Exam::where('instructor_id', $user->id)
                    ->where('end_datetime', '<', now())
                    ->count();
            } else {
                // For students, get exams from enrolled courses
                $exams = Exam::whereIn('course_id', $user->courses()->pluck('courses.id'))
                    ->with(['course', 'instructor'])
                    ->where('status', 'published')
                    ->orderBy('start_datetime', 'asc')
                    ->paginate(10);

                // Calculate stats for student
                $courseIds = $user->courses()->pluck('courses.id');
                $totalExams = Exam::whereIn('course_id', $courseIds)
                    ->where('status', 'published')
                    ->count();
                $activeExams = Exam::whereIn('course_id', $courseIds)
                    ->where('status', 'published')
                    ->where(function ($query) {
                        $query->whereNull('start_datetime')
                            ->orWhere('start_datetime', '<=', now());
                    })
                    ->where(function ($query) {
                        $query->whereNull('end_datetime')
                            ->orWhere('end_datetime', '>=', now());
                    })
                    ->count();
                $draftExams = 0; // Students don't see drafts
                $completedExams = Exam::whereIn('course_id', $courseIds)
                    ->where('status', 'published')
                    ->where('end_datetime', '<', now())
                    ->count();
            }

            $stats = [
                'total' => $totalExams,
                'active' => $activeExams,
                'drafts' => $draftExams,
                'completed' => $completedExams
            ];
        } catch (\Exception $e) {
            Log::error('Error in ExamController::index: ' . $e->getMessage());
            $exams = collect();
            $stats = ['total' => 0, 'active' => 0, 'drafts' => 0, 'completed' => 0];
        }

        return view('exams.index-new', compact('exams', 'stats'));
    }

    public function create()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Only instructors can create exams
        if ($user->role !== 'instructor') {
            return redirect()->route('student.dashboard')
                ->with('error', 'Only instructors can create exams.');
        }

        // Get instructor's courses
        $courses = Course::where('instructor_id', $user->id)->get();

        return view('exams.create', compact('courses'));
    }

    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role !== 'instructor') {
            return redirect()->route('student.dashboard')
                ->with('error', 'Only instructors can create exams.');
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

        // Combine date and time fields
        if ($validated['start_date'] && $validated['start_time']) {
            $validated['start_datetime'] = $validated['start_date'] . ' ' . $validated['start_time'];
        }
        if ($validated['end_date'] && $validated['end_time']) {
            $validated['end_datetime'] = $validated['end_date'] . ' ' . $validated['end_time'];
        }

        // Remove individual date/time fields
        unset($validated['start_date'], $validated['start_time'], $validated['end_date'], $validated['end_time']);

        $validated['instructor_id'] = $user->id;
        $validated['status'] = $request->has('publish') ? 'published' : 'draft';

        $exam = Exam::create($validated);

        $message = $validated['status'] === 'published'
            ? 'Exam created and published successfully!'
            : 'Exam saved as draft successfully!';

        return redirect()->route('exams.index')->with('success', $message);
    }

    public function show(Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check if user has access to this exam
        if ($user->role === 'instructor') {
            if ($exam->instructor_id !== $user->id) {
                abort(403, 'You do not have permission to view this exam.');
            }
        } else {
            // Check if student is enrolled in the course
            if (!$user->courses()->where('courses.id', $exam->course_id)->exists()) {
                abort(403, 'You are not enrolled in this course.');
            }

            // Check if exam is published
            if ($exam->status !== 'published') {
                abort(404, 'Exam not found.');
            }
        }

        return view('exams.show-new', compact('exam'));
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

        // Combine date and time fields
        if ($validated['start_date'] && $validated['start_time']) {
            $validated['start_datetime'] = $validated['start_date'] . ' ' . $validated['start_time'];
        }
        if ($validated['end_date'] && $validated['end_time']) {
            $validated['end_datetime'] = $validated['end_date'] . ' ' . $validated['end_time'];
        }

        // Remove individual date/time fields
        unset($validated['start_date'], $validated['start_time'], $validated['end_date'], $validated['end_time']);

        if ($request->has('publish')) {
            $validated['status'] = 'published';
        }

        $exam->update($validated);

        $message = isset($validated['status']) && $validated['status'] === 'published'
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

    /**
     * Show the exam attempt page for students
     */
    public function attempt(Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Only students can attempt exams
        if ($user->role !== 'student') {
            abort(403, 'Only students can attempt exams.');
        }

        // Check if student is enrolled in the course
        if (!$user->courses()->where('courses.id', $exam->course_id)->exists()) {
            abort(403, 'You are not enrolled in this course.');
        }

        // Check if exam is active
        if (!$exam->isActive()) {
            return redirect()->route('exams.index')->with('error', 'This exam is not currently available.');
        }

        // Check if student already has an attempt
        $existingAttempt = $exam->attempts()->where('student_id', $user->id)->first();

        if ($existingAttempt) {
            if ($existingAttempt->status === 'submitted') {
                return redirect()->route('exams.result', $exam)->with('info', 'You have already submitted this exam.');
            }

            // Continue existing attempt
            $attempt = $existingAttempt;
        } else {
            // Create new attempt
            $attempt = $exam->attempts()->create([
                'student_id' => $user->id,
                'started_at' => now(),
                'status' => 'in_progress'
            ]);
        }

        // Get exam questions (we'll need to create this later)
        $questions = $exam->questions()->get();

        return view('exams.attempt', compact('exam', 'attempt', 'questions'));
    }

    /**
     * Save student's answer for a question
     */
    public function saveAnswer(Request $request, Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $attempt = $exam->attempts()->where('student_id', $user->id)
            ->where('status', 'in_progress')
            ->firstOrFail();

        $answers = $attempt->answers ?? [];
        $answers[$request->question_id] = $request->answer;

        $attempt->update(['answers' => $answers]);

        return response()->json(['success' => true]);
    }

    /**
     * Submit the exam attempt
     */
    public function submitAttempt(Request $request, Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $attempt = $exam->attempts()->where('student_id', $user->id)
            ->where('status', 'in_progress')
            ->firstOrFail();

        // Calculate time spent
        $timeSpent = now()->diffInSeconds($attempt->started_at);

        // Calculate score (basic implementation - can be enhanced)
        $score = $this->calculateScore($exam, $attempt->answers ?? []);

        $attempt->update([
            'submitted_at' => now(),
            'time_spent' => $timeSpent,
            'score' => $score,
            'status' => 'submitted'
        ]);

        return redirect()->route('exams.result', $exam)->with('success', 'Exam submitted successfully!');
    }

    /**
     * Show exam result
     */
    public function result(Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $attempt = $exam->attempts()->where('student_id', $user->id)
            ->where('status', 'submitted')
            ->firstOrFail();

        return view('exams.result', compact('exam', 'attempt'));
    }

    /**
     * Calculate exam score
     */
    private function calculateScore(Exam $exam, array $answers)
    {
        // Basic scoring - this can be enhanced based on question types
        $totalQuestions = $exam->questions()->count();
        $correctAnswers = 0;

        foreach ($exam->questions as $question) {
            $studentAnswer = $answers[$question->id] ?? null;
            $correctAnswer = $question->correct_answer;

            if ($studentAnswer === $correctAnswer) {
                $correctAnswers++;
            }
        }

        return $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * $exam->total_points : 0;
    }

    /**
     * Show exam attempts for instructor
     */
    public function attempts(Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Only instructor can view attempts
        if ($user->role !== 'instructor' || $exam->instructor_id !== $user->id) {
            return redirect()->route('exams.index')
                ->with('error', 'You can only view attempts for your own exams.');
        }

        $attempts = $exam->attempts()->with('student')->latest()->paginate(20);

        return view('exams.attempts', compact('exam', 'attempts'));
    }
}
