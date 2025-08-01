<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseMaterial extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'section_name',
        'material_type',
        'content',
        'file_name',
        'file_type',
        'file_size',
        'created_by'
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'is_private' => 'boolean',
        'file_size' => 'integer',
    ];

    /**
     * Get the course that owns the material
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the instructor who uploaded the material
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * Get formatted file size
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get download URL based on storage type
     */
    public function getDownloadUrlAttribute(): string
    {
        if ($this->storage_type === 'google_drive') {
            return route('materials.download.google', $this->id);
        }

        return route('materials.download.local', $this->id);
    }
}
