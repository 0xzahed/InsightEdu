<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exam;
use App\Models\ExamQuestion;

class ExamQuestionSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Get an existing exam or create one for demo
        $exam = Exam::first();
        
        if (!$exam) {
            // Create a demo exam first
            $exam = Exam::create([
                'title' => 'JavaScript Fundamentals Quiz',
                'description' => 'A comprehensive quiz covering JavaScript basics',
                'course_id' => 1, // Assuming course ID 1 exists
                'instructor_id' => 1, // Assuming instructor ID 1 exists
                'total_points' => 100,
                'passing_score' => 70,
                'start_datetime' => now(),
                'end_datetime' => now()->addHours(2),
                'duration' => 30, // 30 minutes
                'status' => 'published',
            ]);
        }

        // Sample questions
        $questions = [
            [
                'question' => 'What is the correct way to declare a variable in JavaScript?',
                'type' => 'multiple_choice',
                'options' => ['var myVariable;', 'variable myVariable;', 'v myVariable;', 'declare myVariable;'],
                'correct_answer' => 'var myVariable;',
                'points' => 5,
                'order' => 1,
            ],
            [
                'question' => 'Which of the following is NOT a JavaScript data type?',
                'type' => 'multiple_choice',
                'options' => ['String', 'Boolean', 'Float', 'Number'],
                'correct_answer' => 'Float',
                'points' => 5,
                'order' => 2,
            ],
            [
                'question' => 'JavaScript is case-sensitive.',
                'type' => 'true_false',
                'correct_answer' => 'True',
                'points' => 5,
                'order' => 3,
            ],
            [
                'question' => 'What does DOM stand for?',
                'type' => 'multiple_choice',
                'options' => ['Document Object Model', 'Data Object Management', 'Dynamic Object Method', 'Document Oriented Model'],
                'correct_answer' => 'Document Object Model',
                'points' => 5,
                'order' => 4,
            ],
            [
                'question' => 'What method is used to add an element to the end of an array in JavaScript?',
                'type' => 'short_answer',
                'correct_answer' => 'push',
                'points' => 10,
                'order' => 5,
            ]
        ];

        foreach ($questions as $questionData) {
            ExamQuestion::create([
                'exam_id' => $exam->id,
                'question' => $questionData['question'],
                'type' => $questionData['type'],
                'options' => $questionData['options'] ?? null,
                'correct_answer' => $questionData['correct_answer'],
                'points' => $questionData['points'],
                'order' => $questionData['order'],
            ]);
        }
    }
}
