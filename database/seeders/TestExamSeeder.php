<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exam;
use App\Models\Course;
use App\Models\User;

class TestExamSeeder extends Seeder
{
    public function run(): void
    {
        // Get first course and instructor
        $course = Course::first();
        $instructor = User::where('role', 'instructor')->first();

        if (!$course || !$instructor) {
            $this->command->info('No course or instructor found. Please create them first.');
            return;
        }

        // Create a mixed question type exam
        $exam = Exam::create([
            'title' => 'Enhanced Test Exam - Mixed Questions',
            'description' => 'Test exam with MCQ and Short Answer questions to verify our enhanced system',
            'course_id' => $course->id,
            'instructor_id' => $instructor->id,
            'exam_type' => 'mcq', // This supports mixed questions now
            'duration' => 15, // 15 minutes for testing
            'total_points' => 100,
            'exam_content' => json_encode([
                [
                    'id' => 1,
                    'type' => 'multiple_choice',
                    'question' => 'What is the capital of France?',
                    'options' => ['London', 'Berlin', 'Paris', 'Madrid'],
                    'correct_answer' => 2,
                    'points' => 25
                ],
                [
                    'id' => 2,
                    'type' => 'multiple_choice',
                    'question' => 'Which programming language is Laravel built with?',
                    'options' => ['JavaScript', 'Python', 'PHP', 'Java'],
                    'correct_answer' => 2,
                    'points' => 25
                ],
                [
                    'id' => 3,
                    'type' => 'short_answer',
                    'question' => 'Explain the concept of MVC architecture in web development.',
                    'points' => 30
                ],
                [
                    'id' => 4,
                    'type' => 'short_answer',
                    'question' => 'Describe the benefits of using Laravel framework for web development.',
                    'points' => 20
                ]
            ]),
            'access_control' => 'all_students', // Use enum value instead of JSON
            'release_results_at' => now()->addHours(2), // Results available in 2 hours
            'status' => 'published'
        ]);

        $this->command->info("Created test exam with ID: {$exam->id}");
        $this->command->info("Exam URL: http://127.0.0.1:8000/exams/{$exam->id}");
    }
}
