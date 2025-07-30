<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use App\Models\Grade;

class GradebookTestSeeder extends Seeder
{
    public function run()
    {
        // Get or create instructor
        $instructor = User::where('role', 'instructor')->first();
        if (!$instructor) {
            $instructor = User::create([
                'first_name' => 'John',
                'last_name' => 'Instructor',
                'email' => 'instructor@diu.edu.bd',
                'password' => bcrypt('password'),
                'role' => 'instructor',
                'employee_id' => 'INS001'
            ]);
        }

        // Get or create course
        $course = Course::where('instructor_id', $instructor->id)->first();
        if (!$course) {
            $course = Course::create([
                'title' => 'Web Engineering',
                'code' => 'CSE101',
                'description' => 'Introduction to Web Development',
                'instructor_id' => $instructor->id,
                'credits' => 3,
                'semester' => 'Fall 2024'
            ]);
        }

        // Create students if they don't exist
        $students = [];
        $studentData = [
            ['Abu', 'Zahed', 'abu.zahed@student.diu.edu.bd', 'STU001'],
            ['Nurjahan', 'Mim', 'nurjahan.mim@student.diu.edu.bd', 'STU002'],
            ['Fahim', 'Ahmed', 'fahim.ahmed@student.diu.edu.bd', 'STU003'],
        ];

        foreach ($studentData as $data) {
            $student = User::where('email', $data[2])->first();
            if (!$student) {
                $student = User::create([
                    'first_name' => $data[0],
                    'last_name' => $data[1],
                    'email' => $data[2],
                    'password' => bcrypt('password'),
                    'role' => 'student',
                    'employee_id' => $data[3]
                ]);
            }
            $students[] = $student;
        }

        // Attach students to course
        foreach ($students as $student) {
            $course->students()->syncWithoutDetaching([$student->id]);
        }

        // Create sample grades
        $assignmentTypes = ['midterm', 'final', 'quiz1', 'quiz2', 'quiz3', 'assignment', 'presentation', 'attendance'];
        $maxPoints = [25, 40, 15, 15, 15, 5, 8, 7];

        foreach ($students as $student) {
            foreach ($assignmentTypes as $index => $type) {
                Grade::updateOrCreate([
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                    'assignment_type' => $type,
                ], [
                    'grade' => rand(60, 100) / 100 * $maxPoints[$index], // Random grade
                    'max_points' => $maxPoints[$index],
                ]);
            }
        }

        echo "Sample data created successfully!\n";
        echo "Instructor: {$instructor->first_name} {$instructor->last_name}\n";
        echo "Course: {$course->title}\n";
        echo "Students: " . count($students) . "\n";
        echo "Grades created for all students\n";
    }
}
