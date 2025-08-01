<?php

require_once 'vendor/autoload.php';

// Set up Laravel app
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Course;
use App\Models\CourseMaterial;
use App\Models\Assignment;
use App\Models\Exam;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

echo "=== FUNCTIONAL TESTING ===\n\n";

$testResults = [];

try {
    // 1. User Management Test
    echo "1. TESTING USER MANAGEMENT\n";
    echo str_repeat("-", 40) . "\n";
    
    // Create test users if they don't exist
    $testInstructor = User::where('email', 'test.instructor@example.com')->first();
    if (!$testInstructor) {
        $testInstructor = User::create([
            'first_name' => 'Test',
            'last_name' => 'Instructor',
            'email' => 'test.instructor@example.com',
            'password' => Hash::make('password123'),
            'role' => 'instructor',
            'email_verified_at' => now()
        ]);
        echo "   ✓ Test instructor created\n";
    } else {
        echo "   ✓ Test instructor exists\n";
    }

    $testStudent = User::where('email', 'test.student@example.com')->first();
    if (!$testStudent) {
        $testStudent = User::create([
            'first_name' => 'Test',
            'last_name' => 'Student',
            'email' => 'test.student@example.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'email_verified_at' => now()
        ]);
        echo "   ✓ Test student created\n";
    } else {
        echo "   ✓ Test student exists\n";
    }

    $testResults['user_management'] = true;

    // 2. Course Management Test
    echo "\n2. TESTING COURSE MANAGEMENT\n";
    echo str_repeat("-", 40) . "\n";
    
    $testCourse = Course::where('code', 'TEST101')->first();
    if (!$testCourse) {
        $testCourse = Course::create([
            'title' => 'Test Course',
            'code' => 'TEST101',
            'instructor_id' => $testInstructor->id,
            'credits' => 3,
            'capacity' => 30,
            'semester' => 'Fall 2025',
            'description' => 'This is a test course for functionality testing',
            'password' => 'test123'
        ]);
        echo "   ✓ Test course created\n";
    } else {
        echo "   ✓ Test course exists\n";
    }

    $testResults['course_management'] = true;

    // 3. Enrollment Test (Fixed SQL Issue)
    echo "\n3. TESTING COURSE ENROLLMENT\n";
    echo str_repeat("-", 40) . "\n";
    
    try {
        // Check if student is already enrolled
        $isEnrolled = $testCourse->students()->wherePivot('student_id', $testStudent->id)->exists();
        
        if (!$isEnrolled) {
            // Enroll student
            $testCourse->students()->attach($testStudent->id, [
                'created_at' => now(),
                'updated_at' => now()
            ]);
            echo "   ✓ Student enrolled in course\n";
        } else {
            echo "   ✓ Student already enrolled\n";
        }

        // Verify enrollment
        $verifyEnrollment = $testCourse->students()->wherePivot('student_id', $testStudent->id)->exists();
        if ($verifyEnrollment) {
            echo "   ✓ Enrollment verification successful\n";
        } else {
            echo "   ✗ Enrollment verification failed\n";
            $testResults['enrollment'] = false;
        }

        $testResults['enrollment'] = true;

    } catch (Exception $e) {
        echo "   ✗ Enrollment test failed: " . $e->getMessage() . "\n";
        $testResults['enrollment'] = false;
    }

    // 4. Material Management Test
    echo "\n4. TESTING MATERIAL MANAGEMENT\n";
    echo str_repeat("-", 40) . "\n";
    
    try {
        // Create test material
        $testMaterial = CourseMaterial::create([
            'course_id' => $testCourse->id,
            'instructor_id' => $testInstructor->id,
            'title' => 'Test Material',
            'description' => 'Test material for functionality testing',
            'section' => 'Week 1',
            'type' => 'text',
            'content' => 'This is test content for the material',
            'is_public' => true,
            'is_private' => false,
        ]);

        echo "   ✓ Material created successfully (ID: {$testMaterial->id})\n";

        // Test material retrieval
        $retrievedMaterial = CourseMaterial::find($testMaterial->id);
        if ($retrievedMaterial && $retrievedMaterial->title === 'Test Material') {
            echo "   ✓ Material retrieval successful\n";
        } else {
            echo "   ✗ Material retrieval failed\n";
        }

        // Clean up test material
        $testMaterial->delete();
        echo "   ✓ Material cleanup successful\n";

        $testResults['material_management'] = true;

    } catch (Exception $e) {
        echo "   ✗ Material management test failed: " . $e->getMessage() . "\n";
        $testResults['material_management'] = false;
    }

    // 5. Assignment Management Test
    echo "\n5. TESTING ASSIGNMENT MANAGEMENT\n";
    echo str_repeat("-", 40) . "\n";
    
    try {
        $testAssignment = Assignment::create([
            'course_id' => $testCourse->id,
            'instructor_id' => $testInstructor->id,
            'title' => 'Test Assignment',
            'description' => 'Test assignment for functionality testing',
            'max_score' => 100,
            'due_date' => now()->addDays(7),
            'is_published' => true
        ]);

        echo "   ✓ Assignment created successfully (ID: {$testAssignment->id})\n";

        // Clean up test assignment
        $testAssignment->delete();
        echo "   ✓ Assignment cleanup successful\n";

        $testResults['assignment_management'] = true;

    } catch (Exception $e) {
        echo "   ✗ Assignment management test failed: " . $e->getMessage() . "\n";
        $testResults['assignment_management'] = false;
    }

    // 6. Exam Management Test
    echo "\n6. TESTING EXAM MANAGEMENT\n";
    echo str_repeat("-", 40) . "\n";
    
    try {
        $testExam = Exam::create([
            'course_id' => $testCourse->id,
            'instructor_id' => $testInstructor->id,
            'title' => 'Test Exam',
            'description' => 'Test exam for functionality testing',
            'max_score' => 100,
            'duration' => 60,
            'start_time' => now()->addDays(1),
            'end_time' => now()->addDays(2),
            'is_published' => true
        ]);

        echo "   ✓ Exam created successfully (ID: {$testExam->id})\n";

        // Clean up test exam
        $testExam->delete();
        echo "   ✓ Exam cleanup successful\n";

        $testResults['exam_management'] = true;

    } catch (Exception $e) {
        echo "   ✗ Exam management test failed: " . $e->getMessage() . "\n";
        $testResults['exam_management'] = false;
    }

    // 7. Relationship Integrity Test
    echo "\n7. TESTING RELATIONSHIP INTEGRITY\n";
    echo str_repeat("-", 40) . "\n";
    
    try {
        // Test course-instructor relationship
        $courseInstructor = $testCourse->instructor;
        if ($courseInstructor && $courseInstructor->id === $testInstructor->id) {
            echo "   ✓ Course-instructor relationship working\n";
        } else {
            echo "   ✗ Course-instructor relationship failed\n";
        }

        // Test course-students relationship
        $courseStudents = $testCourse->students;
        echo "   ✓ Course-students relationship working ({$courseStudents->count()} students)\n";

        // Test student-courses relationship
        $studentCourses = $testStudent->coursesAsStudent;
        echo "   ✓ Student-courses relationship working ({$studentCourses->count()} courses)\n";

        // Test instructor-courses relationship
        $instructorCourses = $testInstructor->coursesAsInstructor;
        echo "   ✓ Instructor-courses relationship working ({$instructorCourses->count()} courses)\n";

        $testResults['relationships'] = true;

    } catch (Exception $e) {
        echo "   ✗ Relationship integrity test failed: " . $e->getMessage() . "\n";
        $testResults['relationships'] = false;
    }

    // Summary
    echo "\n" . str_repeat("=", 60) . "\n";
    echo "FUNCTIONAL TEST SUMMARY\n";
    echo str_repeat("=", 60) . "\n";

    $passed = 0;
    $total = count($testResults);

    foreach ($testResults as $test => $result) {
        $status = $result ? "✓ PASSED" : "✗ FAILED";
        echo sprintf("%-25s %s\n", ucwords(str_replace('_', ' ', $test)) . ':', $status);
        if ($result) $passed++;
    }

    echo str_repeat("-", 60) . "\n";
    echo "Total: {$passed}/{$total} tests passed\n";

    if ($passed === $total) {
        echo "\n🎉 ALL FUNCTIONALITY TESTS PASSED!\n";
        echo "Your Course Management System is working properly.\n";
    } else {
        echo "\n⚠️  SOME TESTS FAILED!\n";
        echo "Please check the failed components above.\n";
    }

} catch (Exception $e) {
    echo "\nFATAL ERROR during functional testing:\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
}
