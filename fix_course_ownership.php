<?php

require_once 'vendor/autoload.php';

// Initialize Laravel app
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Course;

echo "🔧 Fixing Course Ownership\n";
echo "=========================\n\n";

try {
    $course = Course::find(1);
    if ($course) {
        $oldInstructor = $course->instructor_id;
        $course->update(['instructor_id' => 5]);
        echo "✅ Course ownership updated!\n";
        echo "   - Course: " . $course->title . "\n";
        echo "   - Old instructor ID: " . $oldInstructor . "\n"; 
        echo "   - New instructor ID: 5\n";
    } else {
        echo "❌ Course not found!\n";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
