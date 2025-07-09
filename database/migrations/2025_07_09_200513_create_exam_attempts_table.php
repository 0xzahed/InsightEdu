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
        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
            $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
            $table->json('answers')->nullable(); // Store student's answers as JSON
            $table->integer('score')->nullable(); // Final score (percentage or points)
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->integer('time_spent')->nullable(); // Time spent in seconds
            $table->enum('status', ['in_progress', 'submitted', 'graded'])->default('in_progress');
            $table->text('feedback')->nullable(); // Optional feedback from instructor
            $table->timestamps();
            
            // Ensure one attempt per student per exam (if we want to limit attempts)
            $table->unique(['exam_id', 'student_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_attempts');
    }
};
