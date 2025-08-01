<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use App\Models\CourseMaterial;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

// Test enrollment SQL issue
Route::get('/test-enrollment-sql/{courseId}', function($courseId) {
    try {
        $course = Course::find($courseId);
        if (!$course) {
            return response()->json(['error' => 'Course not found']);
        }
        
        // Test the problematic query
        $user = User::where('role', 'student')->first();
        if (!$user) {
            return response()->json(['error' => 'No student user found']);
        }
        
        // This should work now with the fix
        $isEnrolled = $course->students()->wherePivot('student_id', $user->id)->exists();
        
        return response()->json([
            'success' => true,
            'course_id' => $course->id,
            'course_title' => $course->title,
            'test_user_id' => $user->id,
            'is_enrolled' => $isEnrolled,
            'sql_test' => 'PASSED'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'SQL Test failed: ' . $e->getMessage(),
            'sql_test' => 'FAILED'
        ]);
    }
});

// Test material creation
Route::post('/test-material-creation/{courseId}', function(Request $request, $courseId) {
    try {
        $course = Course::find($courseId);
        if (!$course) {
            return response()->json(['error' => 'Course not found']);
        }
        
        $instructor = User::where('role', 'instructor')->first();
        if (!$instructor) {
            return response()->json(['error' => 'No instructor found']);
        }
        
        // Test creating a simple text material
        $materialData = [
            'course_id' => $course->id,
            'instructor_id' => $instructor->id,
            'title' => 'Test Material ' . date('Y-m-d H:i:s'),
            'description' => 'This is a test material',
            'section' => 'Test',
            'type' => 'text',
            'content' => 'Test content for debugging',
            'is_public' => true,
            'is_private' => false,
        ];
        
        $material = CourseMaterial::create($materialData);
        
        return response()->json([
            'success' => true,
            'material_id' => $material->id,
            'material_title' => $material->title,
            'creation_test' => 'PASSED'
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Material creation test failed: ' . $e->getMessage(),
            'creation_test' => 'FAILED',
            'stack_trace' => $e->getTraceAsString()
        ]);
    }
});

// Combined system status test
Route::get('/test-system-status', function() {
    $status = [
        'database' => 'UNKNOWN',
        'courses' => 'UNKNOWN',
        'users' => 'UNKNOWN',
        'materials' => 'UNKNOWN',
        'enrollment_query' => 'UNKNOWN',
        'material_creation' => 'UNKNOWN'
    ];
    
    try {
        // Test database
        DB::connection()->getPdo();
        $status['database'] = 'OK';
        
        // Test models
        $courseCount = Course::count();
        $status['courses'] = "OK ({$courseCount} courses)";
        
        $userCount = User::count();
        $status['users'] = "OK ({$userCount} users)";
        
        $materialCount = CourseMaterial::count();
        $status['materials'] = "OK ({$materialCount} materials)";
        
        // Test enrollment query
        $course = Course::first();
        $user = User::where('role', 'student')->first();
        if ($course && $user) {
            $isEnrolled = $course->students()->wherePivot('student_id', $user->id)->exists();
            $status['enrollment_query'] = 'OK';
        }
        
        $status['material_creation'] = 'Ready for testing';
        
    } catch (\Exception $e) {
        $status['error'] = $e->getMessage();
    }
    
    return response()->json($status);
});
