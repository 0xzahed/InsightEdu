<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Testing database connection and table structure...\n\n";

try {
    // Test database connection
    $result = DB::select('SELECT 1 as test');
    echo "✓ Database connection successful\n\n";

    // Check if course_materials table exists
    $tables = DB::select("SHOW TABLES LIKE 'course_materials'");
    if (empty($tables)) {
        echo "✗ course_materials table does not exist\n";
        exit;
    }
    echo "✓ course_materials table exists\n\n";

    // Get table structure
    $columns = DB::select("DESCRIBE course_materials");
    echo "Table structure:\n";
    foreach ($columns as $column) {
        echo "- " . $column->Field . " (" . $column->Type . ")" . ($column->Null === 'NO' ? ' NOT NULL' : ' NULL') . "\n";
    }

    echo "\nChecking for specific columns:\n";
    $requiredColumns = ['content', 'section', 'type'];
    foreach ($requiredColumns as $reqCol) {
        $found = false;
        foreach ($columns as $column) {
            if ($column->Field === $reqCol) {
                echo "✓ " . $reqCol . " - EXISTS\n";
                $found = true;
                break;
            }
        }
        if (!$found) {
            echo "✗ " . $reqCol . " - MISSING\n";
        }
    }

} catch (Exception $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
}
