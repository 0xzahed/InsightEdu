<?php
// Simple script to create the database
$host = '127.0.0.1';
$username = 'root';
$password = '';
$database = 'course_management';

try {
    // Connect to MySQL server without specifying database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $pdo->exec($sql);
    
    echo "Database '$database' created successfully!\n";
    
    // Test connection to the new database
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    echo "Successfully connected to database '$database'!\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
