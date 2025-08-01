<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Log;

Route::get('/debug-enrollment/{courseId}', function($courseId) {
    $course = Course::find($courseId);
    
    if (!$course) {
        return response()->json(['error' => 'Course not found']);
    }
    
    return response()->json([
        'course_id' => $course->id,
        'course_title' => $course->title,
        'has_password' => !empty($course->password),
        'password_length' => $course->password ? strlen($course->password) : 0,
        'capacity' => $course->capacity,
        'enrolled_students' => $course->enrolled_students,
        'current_enrollments' => $course->students()->count(),
        'instructor' => $course->instructor ? $course->instructor->name : 'No instructor'
    ]);
});

Route::post('/debug-enrollment/{courseId}/test', function(Request $request, $courseId) {
    Log::info('Debug enrollment test started', [
        'course_id' => $courseId,
        'request_data' => $request->all()
    ]);
    
    $course = Course::find($courseId);
    
    if (!$course) {
        return response()->json(['error' => 'Course not found']);
    }
    
    $password = $request->input('password');
    
    $result = [
        'course_found' => true,
        'course_id' => $course->id,
        'course_title' => $course->title,
        'course_has_password' => !empty($course->password),
        'course_password_length' => $course->password ? strlen($course->password) : 0,
        'provided_password' => $password ? '[PROVIDED]' : '[NOT PROVIDED]',
        'provided_password_length' => $password ? strlen($password) : 0,
        'password_match' => $course->password ? ($password === $course->password) : 'N/A',
        'trimmed_password_match' => $course->password ? (trim($password) === trim($course->password)) : 'N/A'
    ];
    
    Log::info('Debug enrollment test result', $result);
    
    return response()->json($result);
});
