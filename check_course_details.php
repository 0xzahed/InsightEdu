<?php

echo "Course Details Functionality Check\n";
echo "===================================\n\n";

// Check if CourseController details method exists
$controllerPath = 'app/Http/Controllers/CourseController.php';
if (file_exists($controllerPath)) {
    $content = file_get_contents($controllerPath);
    if (strpos($content, 'public function details') !== false) {
        echo "✓ CourseController details method exists\n";
    } else {
        echo "✗ CourseController details method not found\n";
    }
} else {
    echo "✗ CourseController not found\n";
}

// Check if course details view exists
$viewPath = 'resources/views/courses/details.blade.php';
if (file_exists($viewPath)) {
    echo "✓ Course details view exists\n";
} else {
    echo "✗ Course details view not found\n";
}

// Check route definition
$routePath = 'routes/web.php';
if (file_exists($routePath)) {
    $content = file_get_contents($routePath);
    if (strpos($content, 'course.details') !== false) {
        echo "✓ Course details route defined\n";
    } else {
        echo "✗ Course details route not found\n";
    }
} else {
    echo "✗ Routes file not found\n";
}

echo "\nStudent Interface Check:\n";
echo "========================\n";

// Check my-courses view
$myCoursesPath = 'resources/views/courses/my-courses.blade.php';
if (file_exists($myCoursesPath)) {
    $content = file_get_contents($myCoursesPath);
    if (strpos($content, 'course.details') !== false) {
        echo "✓ My-courses page links to course details\n";
    } else {
        echo "✗ My-courses page doesn't link to course details\n";
    }
    
    if (strpos($content, 'Browse') === false && strpos($content, 'browse') === false) {
        echo "✓ Browse functionality removed from my-courses\n";
    } else {
        echo "⚠ Some browse functionality may still exist in my-courses\n";
    }
} else {
    echo "✗ My-courses view not found\n";
}

// Check student dashboard
$dashboardPath = 'resources/views/dashboard/student-professional.blade.php';
if (file_exists($dashboardPath)) {
    $content = file_get_contents($dashboardPath);
    
    if (strpos($content, 'Browse More') === false && strpos($content, 'courses.enrollment') === false) {
        echo "✓ Browse functionality removed from student dashboard\n";
    } else {
        echo "⚠ Some browse functionality may still exist in student dashboard\n";
    }
} else {
    echo "✗ Student dashboard view not found\n";
}

echo "\nCheck Complete!\n";
echo "===============\n";
