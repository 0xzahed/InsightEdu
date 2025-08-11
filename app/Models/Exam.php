<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'course_id',
        'instructor_id',
        'total_points',
        'passing_score',
        'start_datetime',
        'end_datetime',
        'duration',
        'status',
        'allow_late_submission',
        'access_control',
        'exam_password',
        'require_webcam',
        'screen_recording',
        'browser_lockdown',
        'disable_copy_paste',
        'max_attempts',
        'grade_calculation',
        'question_display',
        'shuffle_questions',
        'shuffle_answers',
        'auto_submit',
        'exam_type',
        'file_path',
        'file_type',
        'file_name',
        'exam_content',
        'release_results_at',
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'release_results_at' => 'datetime',
        'allow_late_submission' => 'boolean',
        'require_webcam' => 'boolean',
        'screen_recording' => 'boolean',
        'browser_lockdown' => 'boolean',
        'disable_copy_paste' => 'boolean',
        'shuffle_questions' => 'boolean',
        'shuffle_answers' => 'boolean',
        'auto_submit' => 'boolean',
    ];

    /**
     * Get the course that owns the exam.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the instructor that created the exam.
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * Get the questions for the exam.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(ExamQuestion::class);
    }

    /**
     * Get the attempts for the exam.
     */
    public function attempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class);
    }

    public function groups()
    {
        return $this->belongsToMany(CourseGroup::class, 'exam_group', 'exam_id', 'course_group_id');
    }

    /**
     * Check if the exam is currently active.
     */
    public function isActive(): bool
    {
        if ($this->status !== 'published') {
            return false;
        }

        $now = now();

        if ($this->start_datetime && $now->lt($this->start_datetime)) {
            return false;
        }

        if ($this->end_datetime && $now->gt($this->end_datetime)) {
            return false;
        }

        return true;
    }

    /**
     * Check if the exam has ended.
     */
    public function hasEnded(): bool
    {
        return $this->end_datetime && now()->gt($this->end_datetime);
    }

    /**
     * Check if the exam has started.
     */
    public function hasStarted(): bool
    {
        return !$this->start_datetime || now()->gte($this->start_datetime);
    }

    /**
     * Get the time remaining for the exam in minutes.
     */
    public function getTimeRemainingAttribute(): ?int
    {
        if (!$this->end_datetime) {
            return null;
        }

        $remaining = now()->diffInMinutes($this->end_datetime, false);
        return $remaining > 0 ? $remaining : 0;
    }

    /**
     * Get the duration in a human readable format.
     */
    public function getDurationFormattedAttribute(): string
    {
        $hours = floor($this->duration / 60);
        $minutes = $this->duration % 60;

        if ($hours > 0) {
            return $hours . 'h ' . $minutes . 'm';
        }

        return $minutes . 'm';
    }

    /**
     * Scope to get published exams.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope to get draft exams.
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope to get active exams.
     */
    public function scopeActive($query)
    {
        return $query->published()
            ->where(function ($q) {
                $q->whereNull('start_datetime')
                    ->orWhere('start_datetime', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('end_datetime')
                    ->orWhere('end_datetime', '>=', now());
            });
    }

    /**
     * Scope to get completed exams.
     */
    public function scopeCompleted($query)
    {
        return $query->published()
            ->where('end_datetime', '<', now());
    }

    /**
     * Get exam attempt for a specific student.
     */
    public function getAttemptForStudent($studentId)
    {
        return $this->attempts()->where('student_id', $studentId)->latest()->first();
    }

    /**
     * Check if a student has completed this exam.
     */
    public function isCompletedByStudent($studentId): bool
    {
        $attempt = $this->getAttemptForStudent($studentId);
        return $attempt && $attempt->is_submitted;
    }

    /**
     * Get the total marks for this exam.
     */
    public function getTotalMarksAttribute()
    {
        return $this->total_points ?? $this->questions->sum('points') ?? 100;
    }

    /**
     * Check if a student can start this exam.
     */
    public function canStudentStart($student): bool
    {
        // Check basic eligibility
        if ($this->status !== 'published') {
            return false;
        }

        // Check enrollment
        if (!$student->courses()->where('courses.id', $this->course_id)->exists()) {
            return false;
        }

        // Check time window
        $now = now();
        if ($this->start_datetime && $now->lt($this->start_datetime)) {
            return false;
        }
        if ($this->end_datetime && $now->gt($this->end_datetime)) {
            return false;
        }

        // Check cohort restriction
        if ($this->access_control === 'cohort_only' && $this->groups()->exists()) {
            $studentGroupIds = \App\Models\CourseGroup::where('course_id', $this->course_id)
                ->whereHas('students', function ($q) use ($student) { 
                    $q->where('users.id', $student->id); 
                })
                ->pluck('id');
            
            if (!$this->groups()->whereIn('course_group_id', $studentGroupIds)->exists()) {
                return false;
            }
        }

        // Check attempt limit
        if ($this->max_attempts > 0) {
            $attemptCount = $this->attempts()->where('student_id', $student->id)->count();
            if ($attemptCount >= $this->max_attempts) {
                return false;
            }
        }

        return true;
    }

    /**
     * Enhanced eligibility check that returns both boolean and reason code/message.
     * @return array{allowed:bool, reason:string, message:string}
     */
    public function startEligibility($student): array
    {
        $tz = config('app.timezone');
        $now = now();
        
        // Convert stored UTC times to app timezone for comparison
        $start = $this->start_datetime ? $this->start_datetime->copy()->setTimezone($tz) : null;
        $end = $this->end_datetime ? $this->end_datetime->copy()->setTimezone($tz) : null;
        $nowLocal = $now->copy()->setTimezone($tz);
        
        // Display strings
        $startDisp = $start ? $start->toDateTimeString() : 'N/A';
        $endDisp = $end ? $end->toDateTimeString() : 'N/A';
        $nowDisp = $nowLocal->toDateTimeString();

        if ($this->status !== 'published') {
            return [
                'allowed' => false,
                'reason' => 'not_published',
                'message' => 'Exam is not published yet.'
            ];
        }

        if (!$student->courses()->where('courses.id', $this->course_id)->exists()) {
            return [
                'allowed' => false,
                'reason' => 'not_enrolled',
                'message' => 'You are not enrolled in the related course.'
            ];
        }

        // Use local timezone comparison instead of UTC
        if ($start && $nowLocal->lt($start)) {
            return [
                'allowed' => false,
                'reason' => 'before_start',
                'message' => 'Exam has not started yet. Start: ' . $startDisp . ' Now: ' . $nowDisp . ' TZ:' . $tz
            ];
        }
        if ($end && $nowLocal->gt($end)) {
            return [
                'allowed' => false,
                'reason' => 'after_end',
                'message' => 'Exam time window has ended. End: ' . $endDisp . ' Now: ' . $nowDisp . ' TZ:' . $tz
            ];
        }        if ($this->access_control === 'cohort_only' && $this->groups()->exists()) {
            $studentGroupIds = \App\Models\CourseGroup::where('course_id', $this->course_id)
                ->whereHas('students', function ($q) use ($student) {
                    $q->where('users.id', $student->id);
                })
                ->pluck('id');
            if (!$this->groups()->whereIn('course_group_id', $studentGroupIds)->exists()) {
                return [
                    'allowed' => false,
                    'reason' => 'cohort_restricted',
                    'message' => 'You are not in the permitted cohort for this exam.'
                ];
            }
        }

        if ($this->max_attempts > 0) {
            $attemptCount = $this->attempts()->where('student_id', $student->id)->count();
            if ($attemptCount >= $this->max_attempts) {
                return [
                    'allowed' => false,
                    'reason' => 'attempt_limit_reached',
                    'message' => 'You have reached the maximum number of attempts.'
                ];
            }
        }

        return [
            'allowed' => true,
            'reason' => 'ok',
            'message' => 'Eligible to start. Start: ' . $startDisp . ' End: ' . $endDisp . ' Now: ' . $nowDisp . ' TZ:' . $tz
        ];
    }

    /**
     * Auto-grade MCQ answers for an attempt.
     */
    public function gradeMcqAnswers(array $submittedAnswers): float
    {
        $autoScore = 0;
        
        foreach ($this->questions()->where('type', 'multiple_choice')->get() as $question) {
            $questionKey = 'question_' . $question->id;
            $selectedAnswer = $submittedAnswers[$questionKey] ?? null;
            
            if ($selectedAnswer !== null && $selectedAnswer == $question->correct_answer) {
                $autoScore += $question->points;
            }
        }
        
        return $autoScore;
    }

    /**
     * Check if results should be visible to students.
     */
    public function areResultsVisible(): bool
    {
        return !$this->release_results_at || now()->gte($this->release_results_at);
    }

    /**
     * Release results immediately.
     */
    public function releaseResults(): void
    {
        $this->update(['release_results_at' => now()]);
    }
}
