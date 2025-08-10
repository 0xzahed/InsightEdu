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

    // Updated to use normalized view name (previously exams.index-new)
    return view('exams.index', compact('exams', 'stats'));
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

    // Updated to use normalized view name (previously exams.show-new)
    return view('exams.show', compact('exam'));
    }

    

    /**
     * Show the exam attempt page for students
     */
    

    /**
     * Save student's answer for a question
     */
    

    /**
     * Submit the exam attempt
     */
    

    /**
     * Show exam result
     */
    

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
    

    /**
     * Show a single attempt detail for review (instructor only)
     */
    

    /**
     * Grade a submitted attempt (instructor only)
     */
    

    

    

    
}
