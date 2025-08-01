<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'short_description',
        'course_id',
        'instructor_id',
        'assignment_type',
        'assign_date',
        'due_date',
        'marks',
        'allow_late_submission',
        'late_penalty_per_day',
        'instructions',
        'submission_type',
        'max_file_size_mb',
        'allowed_file_types',
        'grading_type',
        'grade_display',
        'rubric_criteria',
        'assign_to',
        'access_password',
        'limit_attempts',
        'max_attempts',
        'notify_on_assign',
        'notify_on_submission',
        'send_reminders',
        'notify_late_submission',
        'reminder_schedule',
        'status',
        'published_at',
        'instructor_files'
    ];

    protected $casts = [
        'assign_date' => 'datetime',
        'due_date' => 'datetime',
        'published_at' => 'datetime',
        'allow_late_submission' => 'boolean',
        'limit_attempts' => 'boolean',
        'notify_on_assign' => 'boolean',
        'notify_on_submission' => 'boolean',
        'send_reminders' => 'boolean',
        'notify_late_submission' => 'boolean',
        'allowed_file_types' => 'array',
        'rubric_criteria' => 'array',
        'reminder_schedule' => 'array',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    public function getSubmissionForStudent($studentId)
    {
        return $this->submissions()->where('student_id', $studentId)->latest()->first();
    }

    public function hasSubmissionFromStudent($studentId): bool
    {
        return $this->submissions()->where('student_id', $studentId)->exists();
    }

    public function getSubmissionStatusForStudent($studentId): string
    {
        $submission = $this->getSubmissionForStudent($studentId);

        if ($submission) {
            return 'submitted';
        }

        if ($this->due_date && now()->gt($this->due_date)) {
            return 'overdue';
        }

        return 'pending';
    }

    public function isOverdue(): bool
    {
        return $this->due_date && now()->gt($this->due_date);
    }
}
