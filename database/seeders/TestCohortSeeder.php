<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\CourseGroup;
use App\Models\User;

class TestCohortSeeder extends Seeder
{
    public function run(): void
    {
        // Get first course and some students
        $course = Course::first();
        $students = User::where('role', 'student')->take(6)->get();

        if (!$course || $students->count() < 4) {
            $this->command->info('Need at least one course and 4 students to create test cohorts.');
            return;
        }

        // Create cohorts/groups
        $sectionA = CourseGroup::create([
            'course_id' => $course->id,
            'name' => 'Section A - Morning Batch'
        ]);

        $sectionB = CourseGroup::create([
            'course_id' => $course->id,
            'name' => 'Section B - Evening Batch'
        ]);

        $group1 = CourseGroup::create([
            'course_id' => $course->id,
            'name' => 'Group 1 - Advanced'
        ]);

        // Assign students to cohorts
        $sectionA->students()->attach($students->take(3)->pluck('id'));
        $sectionB->students()->attach($students->skip(3)->take(3)->pluck('id'));
        $group1->students()->attach($students->take(2)->pluck('id'));

        $this->command->info("Created test cohorts:");
        $this->command->info("- {$sectionA->name}: {$sectionA->students()->count()} students");
        $this->command->info("- {$sectionB->name}: {$sectionB->students()->count()} students");
        $this->command->info("- {$group1->name}: {$group1->students()->count()} students");
    }
}
