<?php

namespace App\Models;

use App\Models\Course;
use App\Models\AssignmentSubmission;
use App\Models\ExamAttempt;
// Storage not required directly; uploads handled elsewhere.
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
        // Core identity & auth
        'first_name','last_name','email','email_verified','password','role',
        // IDs & counters
        'user_id','student_id_update_count','student_id','employee_id',
        // Social / OAuth
        'google_id','github_id','github_username',
        // Contact / profile basics
        'phone','department','bio','profile_photo','profile_photo_drive_id','profile_photo_url',
        // Profile extended
        'date_of_birth','gender','preferences','course_settings',
        // Student specific academic
        'year_of_study','gpa','academic_interests','email_notifications','assignment_reminders',
        // Instructor specific academic / professional
        'title','education','specializations','research_interests','website','linkedin','office_location','office_hours',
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
            'email_verified' => 'boolean',
            'email_notifications' => 'boolean',
            'assignment_reminders' => 'boolean',
            'gpa' => 'float',
            'preferences' => 'array',
            'course_settings' => 'array',
            'date_of_birth' => 'date',
            'password' => 'hashed',
        ];
    }

    /**
     * Append helpful virtual attributes automatically.
     * @var string[]
     */
    protected $appends = [
        'name',
        'profile_photo_display_url',
    ];

    /**
     * Get the user's full name.
     */
    public function getNameAttribute(): string
    {
        return trim(($this->first_name ?? '') . ' ' . ($this->last_name ?? ''));
    }

    /**
     * Unified accessor for displaying the user's profile photo.
     * Priority: explicit URL stored (profile_photo_url) > local stored file (profile_photo) > null.
     */
    public function getProfilePhotoDisplayUrlAttribute(): ?string
    {
        if (!empty($this->profile_photo_url)) return $this->profile_photo_url;
        if (!empty($this->profile_photo)) return asset('storage/' . ltrim($this->profile_photo,'/'));
        return null;
    }

    /**
     * Backward compatibility layer: some code references singular specialization.
     * We store only 'specializations' (text / possibly JSON in future). Provide virtual proxy.
     */
    public function getSpecializationAttribute(): ?string
    {
        // If the plural field contains JSON list, return first item; else return raw text.
        $value = $this->attributes['specializations'] ?? null;
        if (!$value) return null;
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded[0] ?? null;
        }
        return $value; // plain string
    }

    public function setSpecializationAttribute($value): void
    {
        // Do not persist as its own column; merge into specializations if empty.
        if (is_null($value) || $value === '') return;
        $current = $this->attributes['specializations'] ?? null;
        $list = [];
        if ($current) {
            $decoded = json_decode($current, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $list = $decoded;
            } else {
                $list = [$current];
            }
        }
        if (!in_array($value, $list, true)) $list[] = $value;
        // Store as JSON for future flexibility.
        $this->attributes['specializations'] = json_encode($list);
    }

    /**
     * Convenience dynamic courses relation returning the appropriate relationship
     * instance based on role (read-only wrapper).
     */
    public function courses()
    {
        return $this->role === 'instructor' ? $this->coursesAsInstructor() : $this->coursesAsStudent();
    }

    // --- Relationships ---

    public function coursesAsStudent(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_student', 'student_id', 'course_id')
                    ->withTimestamps();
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
        return $this->belongsToMany(Course::class, 'course_student', 'student_id', 'course_id')
                    ->withTimestamps();
    }
}
