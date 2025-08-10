<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamQuestion extends Model
{
    protected $fillable = [
        'exam_id',
        'question',
        'type',
        'options',
        'correct_answer',
        'points',
        'order',
        'section',
        'explanation'
    ];

    protected $casts = [
        'options' => 'array',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function getOptionsArray(): array
    {
        if ($this->type === 'multiple_choice' && $this->options) {
            return $this->options;
        }
        
        if ($this->type === 'true_false') {
            return ['True', 'False'];
        }
        
        return [];
    }
}
