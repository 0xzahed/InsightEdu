<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'assignment_id',
        'assignment_type',
        'grade',
        'max_points',
    ];

    protected $casts = [
        'grade' => 'decimal:2',
        'max_points' => 'decimal:2'
    ];

    // Relationship with student
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // Relationship with instructor
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    // Relationship with course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Relationship with assignment
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }
}
