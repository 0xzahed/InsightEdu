<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== CHECKING NOTIFICATIONS ===\n";

$notifications = DB::table('notifications')->orderBy('created_at', 'desc')->get();
echo "Total notifications: " . count($notifications) . "\n\n";

foreach ($notifications as $notification) {
    echo "ID: {$notification->id}\n";
    echo "User ID: {$notification->notifiable_id}\n";
    echo "Type: {$notification->type}\n";
    echo "Data: {$notification->data}\n";
    echo "Created: {$notification->created_at}\n";
    echo "Read: " . ($notification->read_at ? $notification->read_at : 'Unread') . "\n";
    echo "---\n";
}

echo "\n=== CHECKING COURSE ENROLLMENTS ===\n";
$enrollments = DB::table('course_enrollments')
    ->join('users', 'course_enrollments.user_id', '=', 'users.id')
    ->join('courses', 'course_enrollments.course_id', '=', 'courses.id')
    ->select('users.first_name', 'users.last_name', 'courses.title as course_title', 'course_enrollments.status')
    ->get();

foreach ($enrollments as $enrollment) {
    echo "Student: {$enrollment->first_name} {$enrollment->last_name}\n";
    echo "Course: {$enrollment->course_title}\n";
    echo "Status: {$enrollment->status}\n";
    echo "---\n";
}
