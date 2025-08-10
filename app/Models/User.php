<?php

namespace App\Models;

use App\Models\Course;
use App\Models\AssignmentSubmission;
use App\Models\ExamAttempt;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'email_verified',
        'password',
        'role',
        'user_id',
        'student_id_update_count',
        'google_id',
        'github_id',
        'github_username',
        'phone',
        'department',
        'bio',
        'profile_photo',
    'profile_photo_drive_id',
    'profile_photo_url',
        'preferences',
        'course_settings',
        'date_of_birth',
        'gender',
        'specialization',
        // Student specific fields
        'student_id',
        'year_of_study',
        'gpa',
        'academic_interests',
        'email_notifications',
        'assignment_reminders',
        // Instructor specific fields
        'employee_id',
        'title',
        'education',
        'specializations',
        'research_interests',
        'website',
        'linkedin',
        'office_location',
        'office_hours',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'preferences' => 'array',
            'course_settings' => 'array',
        ];
    }

    /**
     * Get the user's full name.
     */
    public function getNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Unified accessor for displaying the user's profile photo.
     * Priority: explicit URL stored (profile_photo_url) > local stored file (profile_photo) > null.
     */
    public function getProfilePhotoDisplayUrlAttribute(): ?string
    {
        if ($this->profile_photo_url) {
            return $this->profile_photo_url;
        }
        if ($this->profile_photo) {
            try {
                // Build public URL for stored profile photo (avoid dynamic method for static analysis)
                return asset('storage/' . ltrim($this->profile_photo, '/'));
            } catch (\Exception $e) {
                return null;
            }
        }
        return null;
    }

    public function courses()
    {
        if ($this->role === 'instructor') {
            return $this->coursesAsInstructor();
        }
        return $this->coursesAsStudent();
    }

    public function coursesAsStudent(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_student', 'student_id', 'course_id');
    }

    public function coursesAsInstructor(): HasMany
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    public function assignmentSubmissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class, 'student_id');
    }

    public function examAttempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class, 'student_id');
    }

    /**
     * Get enrolled courses for students
     */
    public function enrolledCourses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_student', 'student_id', 'course_id');
    }
}
