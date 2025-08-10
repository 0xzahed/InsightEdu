<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ExamStudentController extends Controller
{
    public function take(Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        Log::info('Exam take attempt', [
            'exam_id' => $exam->id,
            'exam_title' => $exam->title,
            'user_id' => $user->id,
            'user_role' => $user->role,
            'exam_status' => $exam->status,
            'start_datetime' => $exam->start_datetime,
            'end_datetime' => $exam->end_datetime,
            'current_time' => now()
        ]);

        if ($user->role !== 'student') {
            return redirect()->route('exams.index')->with('error', 'Only students can take exams.');
        }

        // Use the new canStudentStart method
        if (!$exam->canStudentStart($user)) {
            $message = 'You cannot take this exam. ';
            if ($exam->status !== 'published') {
                $message .= 'The exam is not yet available.';
            } elseif (!$user->courses()->where('courses.id', $exam->course_id)->exists()) {
                $message .= 'You are not enrolled in this course.';
            } elseif ($exam->access_control === 'cohort_only' && $exam->groups()->exists()) {
                $message .= 'You are not assigned to the cohort for this exam.';
            } elseif ($exam->max_attempts > 0) {
                $attemptCount = $exam->attempts()->where('student_id', $user->id)->count();
                if ($attemptCount >= $exam->max_attempts) {
                    $message .= 'You have reached the maximum number of attempts.';
                }
            } else {
                $message .= 'Time window has passed or other restrictions apply.';
            }
            return redirect()->route('exams.index')->with('error', $message);
        }

        // Check for ongoing attempt
        $ongoingAttempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $user->id)
            ->where('status', 'in_progress')
            ->first();

        if ($ongoingAttempt) {
            // Server-side time check - more secure than client-side
            $startedAt = \Carbon\Carbon::parse($ongoingAttempt->started_at);
            $elapsedMinutes = now()->diffInMinutes($startedAt);
            
            if ($elapsedMinutes >= $exam->duration) {
                // Time expired - auto submit
                $this->autoSubmitExpiredAttempt($ongoingAttempt);
                return redirect()->route('exams.result', $exam->id)
                    ->with('warning', 'Your exam time has expired and was automatically submitted.');
            }
            
            $exam->load('questions', 'course', 'instructor');
            return view('exams.take', compact('exam', 'ongoingAttempt'));
        }

        // Create new attempt
        $attempt = ExamAttempt::create([
            'exam_id' => $exam->id,
            'student_id' => $user->id,
            'started_at' => now(),
            'status' => 'in_progress',
            'answers' => [],
            'score' => 0,
            'auto_score' => 0,
            'is_submitted' => false,
        ]);

        $exam->load('questions', 'course', 'instructor');
        return view('exams.take', compact('exam', 'attempt'));
    }

    public function submit(Request $request, Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->role !== 'student') {
            return redirect()->route('exams.index')->with('error', 'Only students can submit exams.');
        }

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $user->id)
            ->where('id', $request->attempt_id)
            ->where('status', 'in_progress')
            ->first();

        if (!$attempt) {
            return redirect()->route('exams.index')->with('error', 'No active attempt found.');
        }

        // Check if time expired
        if ($attempt->hasExpired()) {
            $this->autoSubmitExpiredAttempt($attempt);
            return redirect()->route('exams.result', $exam->id)
                ->with('warning', 'Your exam time has expired and was automatically submitted.');
        }

        $answers = [];
        $autoScore = 0;

        DB::transaction(function () use ($request, $exam, $attempt, $user, &$answers, &$autoScore) {
            if ($exam->exam_type === 'mcq' || $exam->exam_type === 'text') {
                // Handle MCQ and short answer questions
                foreach ($exam->questions as $question) {
                    $questionKey = 'question_' . $question->id;
                    
                    if ($question->type === 'multiple_choice') {
                        $selectedAnswer = $request->input($questionKey);
                        if ($selectedAnswer !== null) {
                            $answers[$questionKey] = $selectedAnswer;
                            if ($selectedAnswer == $question->correct_answer) {
                                $autoScore += $question->points;
                            }
                        }
                    } elseif ($question->type === 'short_answer') {
                        $textAnswer = $request->input($questionKey);
                        if ($textAnswer) {
                            $answers[$questionKey] = $textAnswer;
                        }
                    }
                }
            } elseif ($exam->exam_type === 'file') {
                // Handle file upload
                if ($request->hasFile('answer_file')) {
                    $file = $request->file('answer_file');
                    $filename = time() . '_' . $user->id . '_' . $file->getClientOriginalName();
                    $path = $file->storeAs('exam_submissions', $filename, 'public');
                    $answers['answer_file'] = $path;
                    $answers['file_name'] = $file->getClientOriginalName();
                }
                $autoScore = 0; // File exams require manual grading
            } elseif ($exam->exam_type === 'text') {
                $answers['text_answer'] = $request->input('text_answer');
                $autoScore = 0; // Text exams require manual grading
            }

            // Calculate total score (auto + any existing manual score)
            $manualScore = $attempt->manual_score ?? 0;
            $finalScore = $autoScore + $manualScore;
            $totalPoints = $exam->total_points ?? $exam->questions->sum('points') ?? 1;
            $percentage = ($finalScore / $totalPoints) * 100;

            $attempt->update([
                'status' => 'submitted',
                'submitted_at' => now(),
                'answers' => $answers,
                'auto_score' => $autoScore,
                'score' => $finalScore,
                'percentage' => $percentage,
                'is_submitted' => true,
                'time_spent' => now()->diffInSeconds($attempt->started_at),
            ]);
        });

        return redirect()->route('exams.result', $exam->id)->with('success', 'Exam submitted successfully!');
    }

    public function saveProgress(Request $request, Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        if ($user->role !== 'student') {
            return response()->json(['success' => false, 'message' => 'Only students can save progress.']);
        }

        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $user->id)
            ->where('id', $request->attempt_id)
            ->where('status', 'in_progress')
            ->first();

        if (!$attempt) {
            return response()->json(['success' => false, 'message' => 'No active attempt found.']);
        }

        // Check if expired
        if ($attempt->hasExpired()) {
            $this->autoSubmitExpiredAttempt($attempt);
            return response()->json([
                'success' => false, 
                'message' => 'Exam time has expired.',
                'expired' => true
            ]);
        }

        $answers = $attempt->answers ?? [];

        if (in_array($exam->exam_type, ['mcq', 'text'])) {
            foreach ($exam->questions as $question) {
                $questionKey = 'question_' . $question->id;
                
                if ($question->type === 'multiple_choice') {
                    $selectedAnswer = $request->input($questionKey);
                    if ($selectedAnswer !== null) {
                        $answers[$questionKey] = $selectedAnswer;
                    }
                } elseif ($question->type === 'short_answer') {
                    $textAnswer = $request->input($questionKey);
                    if ($textAnswer !== null) {
                        $answers[$questionKey] = $textAnswer;
                    }
                }
            }
        } elseif ($exam->exam_type === 'text') {
            $textAnswer = $request->input('text_answer');
            if ($textAnswer !== null) {
                $answers['text_answer'] = $textAnswer;
            }
        }

        $attempt->update(['answers' => $answers]);

        return response()->json([
            'success' => true, 
            'message' => 'Progress saved successfully.',
            'remaining_seconds' => $attempt->getRemainingSeconds()
        ]);
    }

    public function result(Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $attempt = $exam->attempts()->where('student_id', $user->id)
            ->whereIn('status', ['submitted', 'graded'])
            ->latest('submitted_at')
            ->firstOrFail();

        // Check if results should be visible
        if (!$exam->areResultsVisible()) {
            return view('exams.result-pending', compact('exam', 'attempt'));
        }

        return view('exams.result', compact('exam', 'attempt'));
    }

    /**
     * Heartbeat endpoint for timer synchronization.
     */
    public function heartbeat(Request $request, Exam $exam)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $attempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('student_id', $user->id)
            ->where('id', $request->attempt_id)
            ->where('status', 'in_progress')
            ->first();

        if (!$attempt) {
            return response()->json(['success' => false, 'message' => 'No active attempt found.']);
        }

        $remainingSeconds = $attempt->getRemainingSeconds();
        $autoSubmitTrigger = false;

        // Check if should auto-submit
        if ($remainingSeconds <= 0 && $exam->auto_submit) {
            $this->autoSubmitExpiredAttempt($attempt);
            $autoSubmitTrigger = true;
        }

        return response()->json([
            'success' => true,
            'remaining_seconds' => max(0, $remainingSeconds),
            'status' => $attempt->fresh()->status,
            'auto_submit_trigger' => $autoSubmitTrigger,
        ]);
    }

    /**
     * Auto-submit an expired attempt.
     */
    private function autoSubmitExpiredAttempt(ExamAttempt $attempt): void
    {
        if ($attempt->status !== 'in_progress') {
            return;
        }

        $exam = $attempt->exam;
        $answers = $attempt->answers ?? [];
        $autoScore = 0;

        // Calculate auto-score for any MCQ answers already saved
        if (in_array($exam->exam_type, ['mcq', 'text'])) {
            foreach ($exam->questions()->where('type', 'multiple_choice')->get() as $question) {
                $questionKey = 'question_' . $question->id;
                $selectedAnswer = $answers[$questionKey] ?? null;
                
                if ($selectedAnswer !== null && $selectedAnswer == $question->correct_answer) {
                    $autoScore += $question->points;
                }
            }
        }

        $totalPoints = $exam->total_points ?? $exam->questions->sum('points') ?? 1;
        $percentage = ($autoScore / $totalPoints) * 100;

        $attempt->update([
            'status' => 'expired',
            'submitted_at' => now(),
            'auto_score' => $autoScore,
            'score' => $autoScore,
            'percentage' => $percentage,
            'is_submitted' => true,
            'time_spent' => now()->diffInSeconds($attempt->started_at),
        ]);
    }
}
