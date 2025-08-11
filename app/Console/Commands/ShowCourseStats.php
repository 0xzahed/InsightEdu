<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ShowCourseStats extends Command
{
    protected $signature = 'stats:courses';
    protected $description = 'Show course statistics and enrollment numbers';

    public function handle()
    {
        $this->info('📚 Course Statistics & Enrollments');
        $this->info(str_repeat('=', 60));

        // Get all courses
        $courses = DB::table('courses')
            ->select('id', 'title', 'instructor_id', 'created_at')
            ->orderBy('id')
            ->get();

        if ($courses->count() == 0) {
            $this->warn('No courses found in database!');
            return 0;
        }

        $totalStudents = 0;

        foreach ($courses as $course) {
            // Get enrolled students count
            $studentCount = DB::table('course_enrollments')
                ->join('users', 'course_enrollments.user_id', '=', 'users.id')
                ->where('course_enrollments.course_id', $course->id)
                ->where('users.role', 'student')
                ->count();

            // Get instructor name
            $instructor = DB::table('users')
                ->where('id', $course->instructor_id)
                ->select('first_name', 'last_name', 'email')
                ->first();

            $instructorName = $instructor 
                ? trim($instructor->first_name . ' ' . $instructor->last_name)
                : 'Unknown';

            $this->newLine();
            $this->info("📖 Course ID: {$course->id}");
            $this->line("   Title: {$course->title}");
            $this->line("   Instructor: {$instructorName}");
            $this->line("   👥 Enrolled Students: {$studentCount}");
            
            if ($studentCount > 0) {
                // Show enrolled student emails
                $students = DB::table('course_enrollments')
                    ->join('users', 'course_enrollments.user_id', '=', 'users.id')
                    ->where('course_enrollments.course_id', $course->id)
                    ->where('users.role', 'student')
                    ->select('first_name', 'last_name', 'email')
                    ->get();

                $this->line("   📧 Student Emails:");
                foreach ($students as $student) {
                    $name = trim($student->first_name . ' ' . $student->last_name);
                    $this->line("      → {$name} ({$student->email})");
                }
            }

            $this->line("   📅 Created: " . date('M j, Y', strtotime($course->created_at)));
            $this->line(str_repeat('-', 50));

            $totalStudents += $studentCount;
        }

        $this->newLine();
        $this->info('📊 Summary:');
        $this->info("   Total Courses: {$courses->count()}");
        $this->info("   Total Enrolled Students: {$totalStudents}");
        $this->info("   Email System: Ready (sends from zahed01x@gmail.com)");

        return 0;
    }
}
