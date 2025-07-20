<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseMaterial;
use App\Services\GoogleDriveService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;

class MaterialController extends Controller
{
    protected $googleDriveService;

    public function __construct(GoogleDriveService $googleDriveService)
    {
        $this->googleDriveService = $googleDriveService;
    }

    /**
     * Upload course material
     */
    public function upload(Request $request, Course $course)
    {
        // Only allow instructors to upload materials for their courses
        if (Auth::user()->role !== 'instructor' || $course->instructor_id !== Auth::user()->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $request->validate([
                'file' => 'required|file|max:102400', // 100MB max
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'storage_type' => 'required|in:local,google_drive',
                'is_public' => 'boolean'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'message' => 'Validation failed', 'errors' => $e->errors()], 422);
        }

        $file = $request->file('file');
        $storageType = $request->input('storage_type', 'local');
        $isPublic = $request->boolean('is_public', false);

        try {
            $materialData = [
                'course_id' => $course->id,
                'instructor_id' => Auth::user()->id,
                'title' => $request->title,
                'description' => $request->description,
                'file_name' => $file->getClientOriginalName(),
                'original_name' => $file->getClientOriginalName(),
                'file_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'storage_type' => $storageType,
                'is_public' => $isPublic,
            ];

            if ($storageType === 'google_drive') {
                // Check if Google Drive is properly configured
                if (!config('services.google.refresh_token') || config('services.google.refresh_token') === 'your_refresh_token_here') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Google Drive is not configured. Please authorize Google Drive access first.',
                        'auth_url' => route('google.authorize')
                    ], 400);
                }

                // Get or create course folder in Google Drive
                $folderResult = $this->googleDriveService->getOrCreateCourseFolder(
                    $course->code,
                    $course->title
                );

                if (!$folderResult['success']) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to create course folder: ' . $folderResult['error']
                    ], 500);
                }

                // Update course with Google Drive folder info if newly created
                if ($folderResult['created'] || !$course->google_drive_folder_id) {
                    $course->update([
                        'google_drive_folder_id' => $folderResult['folder_id'],
                        'google_drive_folder_link' => $folderResult['web_view_link']
                    ]);
                }

                // Upload file to the course folder
                $result = $this->googleDriveService->uploadFile(
                    $file,
                    $materialData['file_name'],
                    $folderResult['folder_id']
                );

                if (!$result['success']) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to upload to Google Drive: ' . $result['error']
                    ], 500);
                }

                $materialData['google_drive_id'] = $result['file_id'];

                // Make file public if requested
                if ($isPublic) {
                    $this->googleDriveService->makeFilePublic($result['file_id']);
                }
            } else {
                // Upload to local storage in course-specific folder
                $path = $file->store('course_materials/' . $course->code . '_' . $course->id, 'public');
                $materialData['file_path'] = $path;
            }

            $material = CourseMaterial::create($materialData);

            return response()->json([
                'success' => true,
                'message' => 'Material uploaded successfully',
                'material' => $material->load('course', 'instructor'),
                'folder_info' => $storageType === 'google_drive' ? [
                    'folder_id' => $course->google_drive_folder_id,
                    'folder_link' => $course->google_drive_folder_link
                ] : null
            ]);
        } catch (\Exception $e) {
            Log::error('Upload failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created material from course details page form
     */
    public function store(Request $request, Course $course)
    {
        // Check if user is instructor of this course
        if (!Auth::check() || Auth::user()->id !== $course->instructor_id) {
            return redirect()->back()->with('error', 'Unauthorized access');
        }

        try {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string|max:1000',
                'file' => 'required|file|max:10240', // 10MB max
                'storage_type' => 'in:local,google_drive',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->validator)->withInput();
        }

        $file = $request->file('file');
        $storageType = $request->input('storage_type', 'local');

        try {
            $materialData = [
                'course_id' => $course->id,
                'instructor_id' => Auth::user()->id,
                'title' => $request->title,
                'description' => $request->description,
                'file_name' => $file->getClientOriginalName(),
                'original_name' => $file->getClientOriginalName(),
                'file_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
                'storage_type' => $storageType,
                'is_public' => true,
            ];

            if ($storageType === 'google_drive') {
                // Handle Google Drive upload
                $folderResult = $this->googleDriveService->getOrCreateCourseFolder($course->course_code, $course->title);

                if (!$folderResult['success']) {
                    return redirect()->back()->with('error', 'Failed to create course folder: ' . $folderResult['error']);
                }

                // Update course with Google Drive folder info if newly created
                if ($folderResult['created'] || !$course->google_drive_folder_id) {
                    $course->update([
                        'google_drive_folder_id' => $folderResult['folder_id'],
                        'google_drive_folder_link' => $folderResult['web_view_link']
                    ]);
                }

                // Upload file to the course folder
                $result = $this->googleDriveService->uploadFile(
                    $file,
                    $materialData['file_name'],
                    $folderResult['folder_id']
                );

                if (!$result['success']) {
                    return redirect()->back()->with('error', 'Google Drive upload failed: ' . $result['error']);
                }

                $materialData['google_drive_id'] = $result['file_id'];
                $materialData['google_drive_link'] = $result['web_view_link'];
            } else {
                // Store file locally
                $path = $file->store('materials', 'public');
                $materialData['file_path'] = $path;
            }

            // Create material record
            $material = CourseMaterial::create($materialData);

            return redirect()->back()->with('success', 'Material uploaded successfully to ' . ($storageType === 'google_drive' ? 'Google Drive' : 'local storage'));
        } catch (\Exception $e) {
            Log::error('Material upload failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->with('error', 'Upload failed: ' . $e->getMessage());
        }
    }

    /**
     * Download material from Google Drive
     */
    public function downloadFromGoogleDrive(CourseMaterial $material)
    {
        if ($material->storage_type !== 'google_drive' || !$material->google_drive_id) {
            return response()->json(['success' => false, 'message' => 'File not found'], 404);
        }

        $result = $this->googleDriveService->downloadFile($material->google_drive_id);

        if (!$result['success']) {
            return response()->json(['success' => false, 'message' => $result['error']], 500);
        }

        return response($result['content'])
            ->header('Content-Type', $material->file_type)
            ->header('Content-Disposition', 'attachment; filename="' . $material->original_name . '"');
    }

    /**
     * Download material from local storage
     */
    public function downloadFromLocal(CourseMaterial $material)
    {
        if ($material->storage_type !== 'local' || !$material->file_path) {
            return response()->json(['success' => false, 'message' => 'File not found'], 404);
        }

        if (!Storage::disk('public')->exists($material->file_path)) {
            return response()->json(['success' => false, 'message' => 'File not found'], 404);
        }

        $filePath = Storage::disk('public')->path($material->file_path);
        return response()->download($filePath, $material->original_name);
    }

    /**
     * Delete course material
     */
    public function destroy(CourseMaterial $material)
    {
        // Only allow instructors to delete their own materials
        if (Auth::user()->role !== 'instructor' || $material->instructor_id !== Auth::user()->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            // Delete from storage
            if ($material->storage_type === 'google_drive' && $material->google_drive_id) {
                $this->googleDriveService->deleteFile($material->google_drive_id);
            } elseif ($material->storage_type === 'local' && $material->file_path) {
                Storage::disk('public')->delete($material->file_path);
            }

            // Delete from database
            $material->delete();

            return response()->json([
                'success' => true,
                'message' => 'Material deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Delete failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get course materials
     */
    public function index(Course $course)
    {
        $materials = $course->materials()
            ->with('instructor')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'materials' => $materials
        ]);
    }

    /**
     * Get Google Drive authorization URL
     */
    public function authorize()
    {
        try {
            $authUrl = $this->googleDriveService->getAuthUrl();
            return redirect($authUrl);
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to get authorization URL: ' . $e->getMessage());
        }
    }

    /**
     * Handle Google Drive authorization callback
     */
    public function callback(Request $request)
    {
        if (!$request->has('code')) {
            return redirect()->route('courses.index')->with('error', 'Authorization failed: No code received');
        }

        try {
            $result = $this->googleDriveService->handleCallback($request->code);

            if (!$result['success']) {
                return redirect()->route('courses.index')->with('error', 'Authorization failed: ' . $result['error']);
            }

            // Display the refresh token so you can copy it to .env
            return view('google-auth-success', [
                'refresh_token' => $result['refresh_token'],
                'message' => 'Google Drive authorization successful! Copy the refresh token below to your .env file.'
            ]);
        } catch (\Exception $e) {
            return redirect()->route('courses.index')->with('error', 'Authorization failed: ' . $e->getMessage());
        }
    }
}
