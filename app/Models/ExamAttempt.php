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
        'percentage',
        'started_at',
        'submitted_at',
        'time_spent',
        'status',
        'feedback'
    ];

    protected $casts = [
        'answers' => 'array',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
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
}
