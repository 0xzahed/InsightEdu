<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grade;
use App\Models\User;
use App\Models\Course;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get students and courses
        $students = User::where('role', 'student')->get();
        $courses = Course::all();

        if ($students->isEmpty() || $courses->isEmpty()) {
            $this->command->info('No students or courses found. Skipping grade seeding.');
            return;
        }

        $assignmentTypes = [
            'midterm' => 25,
            'final' => 35,
            'quiz1' => 10,
            'quiz2' => 10,
            'assignment1' => 10,
            'assignment2' => 10
        ];

        foreach ($students as $student) {
            // Enroll student in 2-3 random courses
            $studentCourses = $courses->random(rand(2, 3));

            foreach ($studentCourses as $course) {
                // Create course enrollment if not exists
                $student->courses()->syncWithoutDetaching([$course->id]);

                // Create grades for different assignment types
                foreach ($assignmentTypes as $type => $maxPoints) {
                    // Generate realistic grades (70-95%)
                    $percentage = rand(70, 95);
                    $grade = round(($percentage / 100) * $maxPoints, 2);

                    Grade::updateOrCreate(
                        [
                            'student_id' => $student->id,
                            'course_id' => $course->id,
                            'assignment_type' => $type,
                        ],
                        [
                            'grade' => $grade,
                            'max_points' => $maxPoints,
                        ]
                    );
                }
            }
        }

        $this->command->info('Grades seeded successfully!');
    }
}
