<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\CourseMaterial;

class MaterialController extends Controller
{
    // No need for GoogleDriveService dependency anymore

    /**
     * Store a new material (text to database, file to Google Drive)
     */
    public function store(Request $request, Course $course)
    {
        try {
            // Debug logging
            Log::info('Material store request received', [
                'course_id' => $course->id,
                'request_data' => $request->except(['file']),
                'has_file' => $request->hasFile('file'),
                'user_id' => Auth::id()
            ]);

            $user = Auth::user();
            if (!$user || $user->role !== 'instructor') {
                Log::warning('Unauthorized material creation attempt', [
                    'user_id' => $user->id ?? null,
                    'user_role' => $user->role ?? null
                ]);
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            if ($course->instructor_id !== $user->id) {
                Log::warning('Course access denied for material creation', [
                    'course_id' => $course->id,
                    'course_instructor' => $course->instructor_id,
                    'user_id' => $user->id
                ]);
                return response()->json(['error' => 'Course not found or unauthorized'], 403);
            }

            // Validate the request - Only text materials allowed
            $request->validate([
                'section_name' => 'required|string|max:255',
                'material_type' => 'required|in:text',
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'content' => 'required|string'
            ]);

            Log::info('Validation passed for material creation');

            $materialData = [
                'course_id' => $course->id,
                'section_name' => $request->section_name,
                'material_type' => $request->material_type,
                'title' => $request->title,
                'description' => $request->description,
                'created_by' => $user->id
            ];

            // Only handle text materials
            $materialData['content'] = $request->content;
            Log::info('Processing text material');

            // Create material in database
            Log::info('Creating material in database', [
                'data_keys' => array_keys($materialData),
                'content_length' => strlen($materialData['content'] ?? '')
            ]);
            
            $material = CourseMaterial::create($materialData);

            Log::info('Material created successfully', [
                'material_id' => $material->id,
                'type' => $request->material_type,
                'course_id' => $course->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Material added successfully!',
                'material' => $material
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'details' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating material', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to create material: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get materials for a course (enrollment-based access for students)
     */
    public function index(Request $request, Course $course)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            // Check access: instructor owns the course OR student is enrolled
            $hasAccess = ($user->role === 'instructor' && $course->instructor_id === $user->id) ||
                        ($user->role === 'student' && $course->enrollments()->where('user_id', $user->id)->exists());

            if (!$hasAccess) {
                return response()->json(['error' => 'Access denied'], 403);
            }

            // Get materials grouped by section
            $materials = CourseMaterial::where('course_id', $course->id)
                ->orderBy('section_name')
                ->orderBy('created_at')
                ->get()
                ->groupBy('section_name');

            return response()->json([
                'success' => true,
                'materials' => $materials,
                'course' => $course
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching materials', [
                'course_id' => $course->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'error' => 'Failed to fetch materials'
            ], 500);
        }
    }

    /**
     * Download a file material
     */
    public function download(Course $course, CourseMaterial $material)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            if ($material->material_type !== 'file') {
                return response()->json(['error' => 'Material is not a file'], 404);
            }

            // Check access
            $hasAccess = ($user->role === 'instructor' && $course->instructor_id === $user->id) ||
                        ($user->role === 'student' && $course->enrollments()->where('user_id', $user->id)->exists());

            if (!$hasAccess) {
                return response()->json(['error' => 'Access denied'], 403);
            }

            // Serve file from database
            if ($material->content && $material->file_name) {
                $fileContent = base64_decode($material->content);
                
                return response($fileContent)
                    ->header('Content-Type', $material->file_type ?? 'application/octet-stream')
                    ->header('Content-Disposition', 'attachment; filename="' . $material->file_name . '"')
                    ->header('Content-Length', strlen($fileContent));
            }

            return response()->json(['error' => 'File content not available'], 404);

        } catch (\Exception $e) {
            Log::error('Error downloading material', [
                'material_id' => $material->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'error' => 'Failed to download material'
            ], 500);
        }
    }

    /**
     * Delete a material (instructor only)
     */
    public function destroy(Course $course, CourseMaterial $material)
    {
        try {
            $user = Auth::user();
            if (!$user || $user->role !== 'instructor') {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            if ($course->instructor_id !== $user->id) {
                return response()->json(['error' => 'Unauthorized to delete this material'], 403);
            }

            // Delete from database only (no Google Drive cleanup needed)
            $material->delete();

            Log::info('Material deleted successfully', [
                'material_id' => $material->id,
                'course_id' => $course->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Material deleted successfully!'
            ]);

        } catch (\Exception $e) {
            Log::error('Error deleting material', [
                'material_id' => $material->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'error' => 'Failed to delete material: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a specific material (for editing)
     */
    public function show(CourseMaterial $material)
    {
        try {
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $course = $material->course;
            
            // Check access
            $hasAccess = ($user->role === 'instructor' && $course->instructor_id === $user->id) ||
                        ($user->role === 'student' && $course->enrollments()->where('user_id', $user->id)->exists());

            if (!$hasAccess) {
                return response()->json(['error' => 'Access denied'], 403);
            }

            return response()->json([
                'success' => true,
                'material' => $material
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching material', [
                'material_id' => $material->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'error' => 'Failed to fetch material'
            ], 500);
        }
    }

    /**
     * Update a material (instructor only)
     */
    public function update(Request $request, CourseMaterial $material)
    {
        try {
            $user = Auth::user();
            if (!$user || $user->role !== 'instructor') {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            $course = $material->course;
            if (!$course || $course->instructor_id !== $user->id) {
                return response()->json(['error' => 'Unauthorized to update this material'], 403);
            }

            // Validate based on material type
            $rules = [
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'section_name' => 'required|string|max:255'
            ];

            if ($material->material_type === 'text') {
                $rules['content'] = 'required|string';
            } elseif ($material->material_type === 'link') {
                $rules['content'] = 'required|url';
            }

            $request->validate($rules);

            // Update material
            $material->update([
                'title' => $request->title,
                'description' => $request->description,
                'section_name' => $request->section_name,
                'content' => $request->content ?? $material->content
            ]);

            Log::info('Material updated successfully', [
                'material_id' => $material->id,
                'course_id' => $course->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Material updated successfully!',
                'material' => $material
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'details' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating material', [
                'material_id' => $material->id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'error' => 'Failed to update material: ' . $e->getMessage()
            ], 500);
        }
    }
}
