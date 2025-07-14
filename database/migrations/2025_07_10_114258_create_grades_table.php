<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('grades')) {
            Schema::create('grades', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('course_id')->constrained()->onDelete('cascade');
                $table->string('assignment_type'); // 'midterm', 'final', 'quiz1', 'quiz2', etc.
                $table->decimal('grade', 5, 2)->nullable(); // Allow null for no grade yet
                $table->decimal('max_points', 5, 2)->default(100); // Maximum points for this assignment
                $table->timestamps();
                
                // Unique constraint to prevent duplicate grades for same student/assignment
                $table->unique(['student_id', 'course_id', 'assignment_type']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
