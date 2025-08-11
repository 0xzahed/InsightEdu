<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Course;

class TestCourseStudents extends Command
{
    protected $signature = 'test:course-students';
    protected $description = 'Test if courses can see their enrolled students';

    public function handle()
    {
        $this->info('Testing Course-Student Relationships');
        $this->info(str_repeat('=', 50));

        $courses = Course::with('students')->get();

        foreach ($courses as $course) {
            $this->newLine();
            $this->info("📖 Course: {$course->title} (ID: {$course->id})");
            
            $students = $course->students;
            $this->line("   👥 Total Students: {$students->count()}");
            
            if ($students->count() > 0) {
                $this->line("   📧 Student Details:");
                foreach ($students as $student) {
                    $name = trim($student->first_name . ' ' . $student->last_name);
                    $this->line("      → {$name} ({$student->email})");
                }
            } else {
                $this->line("   ⚠️  No students found (relationship may be broken)");
            }
        }

        return 0;
    }
}
