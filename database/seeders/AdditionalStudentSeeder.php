<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Hash;

class AdditionalStudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['Ahmed', 'Rahman', 'ahmed.rahman@example.com'],
            ['Fatima', 'Khan', 'fatima.khan@example.com'],
            ['Mohammad', 'Islam', 'mohammad.islam@example.com'],
            ['Ayesha', 'Begum', 'ayesha.begum@example.com'],
            ['Rahim', 'Uddin', 'rahim.uddin@example.com'],
            ['Nasir', 'Ahmed', 'nasir.ahmed@example.com'],
        ];

        $course = Course::first();

        foreach ($students as [$firstName, $lastName, $email]) {
            $student = User::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);

            // Enroll in the course
            if ($course) {
                $course->students()->attach($student->id);
            }

            $this->command->info("Created student: {$firstName} {$lastName}");
        }
    }
}
