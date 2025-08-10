<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamAttempt extends Model
{
    protected $fillable = [
        'exam_id',
        'student_id',
        'answers',
        'score',
        'auto_score',
        'manual_score',
        'percentage',
        'started_at',
        'submitted_at',
        'time_spent',
        'status',
        'feedback',
        'is_submitted'
    ];

    protected $casts = [
        'answers' => 'array',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'is_submitted' => 'boolean',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function getTimeSpentFormatted(): string
    {
        if (!$this->time_spent) {
            return '0m 0s';
        }

        $minutes = floor($this->time_spent / 60);
        $seconds = $this->time_spent % 60;
        
        return "{$minutes}m {$seconds}s";
    }

    public function getScorePercentage(): float
    {
        if (isset($this->percentage)) {
            return $this->percentage;
        }
        
        if (!$this->score || !$this->exam) {
            return 0;
        }

        return ($this->score / $this->exam->total_points) * 100;
    }

    /**
     * Calculate remaining time in seconds.
     */
    public function getRemainingSeconds(): int
    {
        if (!$this->exam || !$this->started_at) {
            return 0;
        }

        $durationSeconds = $this->exam->duration * 60;
        $elapsedSeconds = now()->diffInSeconds($this->started_at);
        
        return max(0, $durationSeconds - $elapsedSeconds);
    }

    /**
     * Check if the attempt has expired.
     */
    public function hasExpired(): bool
    {
        return $this->getRemainingSeconds() <= 0 || 
               ($this->exam->end_datetime && now()->gt($this->exam->end_datetime));
    }

    /**
     * Compute final score from auto and manual components.
     */
    public function computeFinalScore(): void
    {
        $finalScore = ($this->auto_score ?? 0) + ($this->manual_score ?? 0);
        $totalPoints = $this->exam->total_points ?? $this->exam->questions->sum('points') ?? 1;
        
        $this->update([
            'score' => $finalScore,
            'percentage' => ($finalScore / $totalPoints) * 100
        ]);
    }
}
