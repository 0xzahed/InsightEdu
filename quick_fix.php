<?php

echo "🔧 Fixing Course Ownership (MySQL)\n";
echo "=================================\n\n";

try {
    // MySQL connection from .env
    $host = '127.0.0.1';
    $port = '3306';
    $database = 'course_management';
    $username = 'root';
    $password = '';
    
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check current course
    $stmt = $pdo->prepare("SELECT id, title, instructor_id FROM courses WHERE id = 1");
    $stmt->execute();
    $course = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($course) {
        echo "📋 Current course info:\n";
        echo "   - ID: " . $course['id'] . "\n";
        echo "   - Title: " . $course['title'] . "\n";
        echo "   - Instructor ID: " . $course['instructor_id'] . "\n\n";
        
        // Update instructor
        $stmt = $pdo->prepare("UPDATE courses SET instructor_id = 5 WHERE id = 1");
        $result = $stmt->execute();
        
        if ($result) {
            echo "✅ Course ownership updated to user ID 5!\n";
            echo "🎯 Now you can add materials to this course!\n";
        } else {
            echo "❌ Failed to update course!\n";
        }
    } else {
        echo "❌ Course not found!\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "📝 Make sure MySQL is running and credentials are correct!\n";
}
