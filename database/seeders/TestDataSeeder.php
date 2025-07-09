<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Assignment;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Create test instructor
        $instructor = User::create([
            'name' => 'John Instructor',
            'email' => 'instructor@test.com',
            'password' => Hash::make('password'),
            'role' => 'instructor'
        ]);

        // Create test student
        $student = User::create([
            'name' => 'Jane Student',
            'email' => 'student@test.com',
            'password' => Hash::make('password'),
            'role' => 'student'
        ]);

        // Create test course
        $course = Course::create([
            'name' => 'Web Development Fundamentals',
            'code' => 'CSE 4101',
            'description' => 'Learn the basics of web development',
            'instructor_id' => $instructor->id,
            'semester' => 'Fall 2024',
            'credits' => 3,
            'max_students' => 30,
            'enrollment_status' => 'open'
        ]);

        // Enroll student in course
        $course->students()->attach($student->id);

        // Create test assignment
        $assignment = Assignment::create([
            'course_id' => $course->id,
            'instructor_id' => $instructor->id,
            'title' => 'React Project Submission',
            'description' => 'Create a complete React application with components, state management, and API integration. This project will demonstrate your understanding of modern React development practices.',
            'submission_type' => 'both',
            'assign_date' => now(),
            'due_date' => now()->addWeeks(2),
            'max_points' => 100,
            'max_file_size_mb' => 50,
            'allowed_file_types' => json_encode(['zip', 'rar', 'js', 'jsx', 'html', 'css', 'json', 'md', 'txt']),
            'requirements' => 'Create at least 5 functional components\nUse useState and useEffect hooks\nFetch data from external API\nMobile-friendly layout\nClean, commented code',
            'rubric_criteria' => json_encode([
                ['name' => 'Functionality', 'points' => 40],
                ['name' => 'Code Quality', 'points' => 25],
                ['name' => 'Design & UI', 'points' => 20],
                ['name' => 'Documentation', 'points' => 10],
                ['name' => 'Creativity', 'points' => 5]
            ]),
            'allow_late_submission' => false,
            'limit_attempts' => false,
            'max_attempts' => 1,
            'status' => 'published',
            'published_at' => now()
        ]);

        echo "Test data created successfully!\n";
        echo "Assignment ID: {$assignment->id}\n";
        echo "Student ID: {$student->id}\n";
        echo "Instructor ID: {$instructor->id}\n";
    }
}
