<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\CourseMaterial;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'code',
        'instructor_id',
        'credits',
        'capacity',
        'semester',
        'schedule',
        'days',
        'time',
        'room',
        'description',
        'sections',
        'prerequisites',
        'enrolled_students',
        'google_drive_folder_id',
        'google_drive_folder_link',
        'password'
    ];

    protected $appends = ['students_count', 'course_code'];

    // Accessor for students count
    public function getStudentsCountAttribute()
    {
        return $this->students()->count();
    }

    // Accessor for course code (fallback if 'code' doesn't exist)
    public function getCourseCodeAttribute()
    {
        return $this->code ?? $this->title;
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'course_student', 'course_id', 'student_id')
                    ->withTimestamps();
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function materials()
    {
        return $this->hasMany(CourseMaterial::class);
    }

    public function exams()
    {
        return $this->hasMany(Exam::class);
    }

    public function groups()
    {
        return $this->hasMany(CourseGroup::class);
    }
}
