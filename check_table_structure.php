<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "Checking course_materials table structure...\n\n";

try {
    // Check if table exists
    if (Schema::hasTable('course_materials')) {
        echo "✓ course_materials table exists\n\n";
        
        // Get table columns
        $columns = Schema::getColumnListing('course_materials');
        echo "Columns in course_materials table:\n";
        foreach ($columns as $column) {
            echo "- " . $column . "\n";
        }
        
        echo "\nChecking for required columns:\n";
        $requiredColumns = ['id', 'course_id', 'title', 'description', 'content', 'section', 'type', 'file_path', 'file_name', 'file_size', 'file_type', 'uploaded_by', 'created_at', 'updated_at'];
        
        foreach ($requiredColumns as $column) {
            if (Schema::hasColumn('course_materials', $column)) {
                echo "✓ " . $column . " - EXISTS\n";
            } else {
                echo "✗ " . $column . " - MISSING\n";
            }
        }
        
    } else {
        echo "✗ course_materials table does not exist\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
