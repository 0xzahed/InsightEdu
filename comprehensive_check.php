<?php

require_once 'vendor/autoload.php';

// Set up Laravel app
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Course;
use App\Models\User;
use App\Models\CourseMaterial;
use App\Models\Assignment;
use App\Models\AssignmentSubmission;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\ExamQuestion;
use App\Models\Grade;
use App\Models\Announcement;
use App\Models\EmailVerification;

echo "=== COMPREHENSIVE DATABASE & FUNCTIONALITY CHECK ===\n\n";

$allGood = true;

try {
    // 1. Database Connection Test
    echo "1. TESTING DATABASE CONNECTION\n";
    echo "   " . str_repeat("-", 40) . "\n";
    try {
        $pdo = DB::connection()->getPdo();
        $dbName = $pdo->query('SELECT DATABASE()')->fetchColumn();
        echo "   ✓ Database connected successfully\n";
        echo "   ✓ Current database: {$dbName}\n";
    } catch (Exception $e) {
        echo "   ✗ Database connection failed: " . $e->getMessage() . "\n";
        $allGood = false;
    }

    // 2. Table Structure Check
    echo "\n2. CHECKING TABLE STRUCTURE\n";
    echo "   " . str_repeat("-", 40) . "\n";
    
    $requiredTables = [
        'users',
        'courses', 
        'course_student',
        'course_materials',
        'assignments',
        'assignment_submissions',
        'exams',
        'exam_attempts',
        'exam_questions',
        'grades',
        'announcements',
        'email_verifications',
        'sessions'
    ];

    foreach ($requiredTables as $table) {
        if (Schema::hasTable($table)) {
            $count = DB::table($table)->count();
            echo "   ✓ Table '{$table}' exists ({$count} records)\n";
        } else {
            echo "   ✗ Table '{$table}' MISSING\n";
            $allGood = false;
        }
    }

    // 3. Model Functionality Test
    echo "\n3. TESTING ELOQUENT MODELS\n";
    echo "   " . str_repeat("-", 40) . "\n";
    
    $models = [
        'User' => User::class,
        'Course' => Course::class,
        'CourseMaterial' => CourseMaterial::class,
        'Assignment' => Assignment::class,
        'AssignmentSubmission' => AssignmentSubmission::class,
        'Exam' => Exam::class,
        'ExamAttempt' => ExamAttempt::class,
        'ExamQuestion' => ExamQuestion::class,
        'Grade' => Grade::class,
        'Announcement' => Announcement::class,
        'EmailVerification' => EmailVerification::class
    ];

    foreach ($models as $name => $class) {
        try {
            $count = $class::count();
            echo "   ✓ {$name} model working ({$count} records)\n";
        } catch (Exception $e) {
            echo "   ✗ {$name} model error: " . $e->getMessage() . "\n";
            $allGood = false;
        }
    }

    // 4. Relationship Tests
    echo "\n4. TESTING MODEL RELATIONSHIPS\n";
    echo "   " . str_repeat("-", 40) . "\n";
    
    try {
        // Test Course relationships
        $course = Course::first();
        if ($course) {
            $studentsCount = $course->students()->count();
            $materialsCount = $course->materials()->count();
            $assignmentsCount = $course->assignments()->count();
            $examsCount = $course->exams()->count();
            
            echo "   ✓ Course->students relationship ({$studentsCount} students)\n";
            echo "   ✓ Course->materials relationship ({$materialsCount} materials)\n";
            echo "   ✓ Course->assignments relationship ({$assignmentsCount} assignments)\n";
            echo "   ✓ Course->exams relationship ({$examsCount} exams)\n";
            
            // Test instructor relationship
            $instructor = $course->instructor;
            echo "   ✓ Course->instructor relationship (" . ($instructor ? $instructor->name : 'none') . ")\n";
        } else {
            echo "   ! No courses found to test relationships\n";
        }

        // Test User relationships
        $user = User::first();
        if ($user) {
            if ($user->role === 'instructor') {
                $coursesCount = $user->coursesAsInstructor()->count();
                echo "   ✓ User->coursesAsInstructor relationship ({$coursesCount} courses)\n";
            } elseif ($user->role === 'student') {
                $coursesCount = $user->coursesAsStudent()->count();
                echo "   ✓ User->coursesAsStudent relationship ({$coursesCount} courses)\n";
            }
        }

    } catch (Exception $e) {
        echo "   ✗ Relationship test error: " . $e->getMessage() . "\n";
        $allGood = false;
    }

    // 5. Critical Functionality Tests
    echo "\n5. TESTING CRITICAL FUNCTIONALITY\n";
    echo "   " . str_repeat("-", 40) . "\n";
    
    // Test enrollment query (the one that was causing issues)
    try {
        $course = Course::first();
        $student = User::where('role', 'student')->first();
        
        if ($course && $student) {
            $isEnrolled = $course->students()->wherePivot('student_id', $student->id)->exists();
            echo "   ✓ Enrollment query working (fixed SQL ambiguity issue)\n";
        } else {
            echo "   ! Need course and student to test enrollment\n";
        }
    } catch (Exception $e) {
        echo "   ✗ Enrollment query failed: " . $e->getMessage() . "\n";
        $allGood = false;
    }

    // Test material creation
    try {
        $course = Course::first();
        $instructor = User::where('role', 'instructor')->first();
        
        if ($course && $instructor) {
            // Try to create a test material
            $testMaterial = [
                'course_id' => $course->id,
                'instructor_id' => $instructor->id,
                'title' => 'Database Test Material',
                'description' => 'Test material for database check',
                'section' => 'Test',
                'type' => 'text',
                'content' => 'This is test content',
                'is_public' => true,
                'is_private' => false,
            ];
            
            $material = CourseMaterial::create($testMaterial);
            echo "   ✓ Material creation working (created test material ID: {$material->id})\n";
            
            // Clean up test material
            $material->delete();
            echo "   ✓ Material deletion working (cleaned up test material)\n";
        } else {
            echo "   ! Need course and instructor to test material creation\n";
        }
    } catch (Exception $e) {
        echo "   ✗ Material creation failed: " . $e->getMessage() . "\n";
        $allGood = false;
    }

    // 6. Data Integrity Check
    echo "\n6. CHECKING DATA INTEGRITY\n";
    echo "   " . str_repeat("-", 40) . "\n";
    
    // Check for orphaned records
    try {
        // Check course_student table integrity
        $orphanedEnrollments = DB::table('course_student')
            ->leftJoin('courses', 'course_student.course_id', '=', 'courses.id')
            ->leftJoin('users', 'course_student.student_id', '=', 'users.id')
            ->whereNull('courses.id')
            ->orWhereNull('users.id')
            ->count();
            
        if ($orphanedEnrollments > 0) {
            echo "   ⚠ Found {$orphanedEnrollments} orphaned enrollment records\n";
        } else {
            echo "   ✓ No orphaned enrollment records\n";
        }

        // Check course_materials integrity
        $orphanedMaterials = DB::table('course_materials')
            ->leftJoin('courses', 'course_materials.course_id', '=', 'courses.id')
            ->leftJoin('users', 'course_materials.instructor_id', '=', 'users.id')
            ->whereNull('courses.id')
            ->orWhereNull('users.id')
            ->count();
            
        if ($orphanedMaterials > 0) {
            echo "   ⚠ Found {$orphanedMaterials} orphaned material records\n";
        } else {
            echo "   ✓ No orphaned material records\n";
        }

    } catch (Exception $e) {
        echo "   ✗ Data integrity check failed: " . $e->getMessage() . "\n";
        $allGood = false;
    }

    // 7. Configuration Check
    echo "\n7. CHECKING CONFIGURATION\n";
    echo "   " . str_repeat("-", 40) . "\n";
    
    $configs = [
        'Database Driver' => config('database.default'),
        'Database Name' => config('database.connections.mysql.database'),
        'App Environment' => config('app.env'),
        'App Debug' => config('app.debug') ? 'enabled' : 'disabled',
        'Google Client ID' => config('services.google.client_id') ? 'configured' : 'missing',
        'Mail Driver' => config('mail.default'),
    ];

    foreach ($configs as $key => $value) {
        echo "   ✓ {$key}: {$value}\n";
    }

    // 8. Storage Check
    echo "\n8. CHECKING STORAGE DIRECTORIES\n";
    echo "   " . str_repeat("-", 40) . "\n";
    
    $storageDirectories = [
        'storage/app' => storage_path('app'),
        'storage/logs' => storage_path('logs'),
        'storage/framework' => storage_path('framework'),
        'public/storage' => public_path('storage'),
    ];

    foreach ($storageDirectories as $name => $path) {
        if (is_dir($path) && is_writable($path)) {
            echo "   ✓ {$name} exists and writable\n";
        } else {
            echo "   ⚠ {$name} issue (check permissions)\n";
        }
    }

    // Final Summary
    echo "\n" . str_repeat("=", 60) . "\n";
    if ($allGood) {
        echo "🎉 ALL CHECKS PASSED! Database and functionality are working properly.\n";
    } else {
        echo "⚠️  SOME ISSUES FOUND! Check the details above.\n";
    }
    echo str_repeat("=", 60) . "\n";

} catch (Exception $e) {
    echo "\nFATAL ERROR during system check:\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . " (Line: " . $e->getLine() . ")\n";
    echo "\nStack trace:\n" . $e->getTraceAsString() . "\n";
}
