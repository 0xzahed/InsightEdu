<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentSubmission extends Model
{
    protected $fillable = [
        'assignment_id',
        'student_id',
        'submission_text',
        'submission_files',
        'submission_urls',
        'comments',
        'status',
        'submitted_at',
        'grade',
        'feedback',
        'graded_at',
        'graded_by',
        'attempt_number'
    ];

    protected $casts = [
        'submission_files' => 'array',
        'submission_urls' => 'array',
        'submitted_at' => 'datetime',
        'graded_at' => 'datetime',
        'grade' => 'decimal:2'
    ];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function gradedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'graded_by');
    }

    public function isSubmitted(): bool
    {
        return $this->status === 'submitted' || $this->status === 'graded';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function isGraded(): bool
    {
        return $this->status === 'graded';
    }
}
