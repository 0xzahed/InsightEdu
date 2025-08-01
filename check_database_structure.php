<?php

require_once 'vendor/autoload.php';

// Set up Laravel app
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== DATABASE STRUCTURE DETAILED CHECK ===\n\n";

try {
    // Get all tables in the database
    $tables = DB::select("SHOW TABLES");
    $dbName = DB::select("SELECT DATABASE() as db")[0]->db;
    
    echo "Database: {$dbName}\n";
    echo "Total tables: " . count($tables) . "\n\n";

    foreach ($tables as $table) {
        $tableName = array_values((array)$table)[0];
        echo "TABLE: {$tableName}\n";
        echo str_repeat("-", 50) . "\n";
        
        // Get table structure
        $columns = DB::select("DESCRIBE {$tableName}");
        
        foreach ($columns as $column) {
            $null = $column->Null === 'YES' ? 'NULL' : 'NOT NULL';
            $key = $column->Key ? " [{$column->Key}]" : '';
            $default = $column->Default !== null ? " DEFAULT '{$column->Default}'" : '';
            $extra = $column->Extra ? " {$column->Extra}" : '';
            
            echo sprintf("  %-20s %-15s %s%s%s%s\n", 
                $column->Field, 
                $column->Type, 
                $null, 
                $key, 
                $default, 
                $extra
            );
        }
        
        // Get row count
        try {
            $count = DB::table($tableName)->count();
            echo "  Records: {$count}\n";
        } catch (Exception $e) {
            echo "  Records: Error getting count\n";
        }
        
        echo "\n";
    }

    // Check foreign key constraints
    echo "FOREIGN KEY CONSTRAINTS:\n";
    echo str_repeat("=", 50) . "\n";
    
    $constraints = DB::select("
        SELECT 
            TABLE_NAME,
            COLUMN_NAME,
            CONSTRAINT_NAME,
            REFERENCED_TABLE_NAME,
            REFERENCED_COLUMN_NAME
        FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
        WHERE REFERENCED_TABLE_SCHEMA = DATABASE()
        AND REFERENCED_TABLE_NAME IS NOT NULL
        ORDER BY TABLE_NAME, COLUMN_NAME
    ");

    foreach ($constraints as $constraint) {
        echo "{$constraint->TABLE_NAME}.{$constraint->COLUMN_NAME} -> ";
        echo "{$constraint->REFERENCED_TABLE_NAME}.{$constraint->REFERENCED_COLUMN_NAME}\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
