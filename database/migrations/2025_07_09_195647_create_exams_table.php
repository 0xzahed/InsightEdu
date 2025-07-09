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
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade');
            $table->integer('total_points')->default(100);
            $table->integer('passing_score')->default(60); // Percentage
            $table->datetime('start_datetime')->nullable();
            $table->datetime('end_datetime')->nullable();
            $table->integer('duration'); // Duration in minutes
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            
            // Submission settings
            $table->boolean('allow_late_submission')->default(false);
            
            // Access control
            $table->enum('access_control', ['all_students', 'selected_students', 'password_required', 'ip_restriction'])->default('all_students');
            $table->string('exam_password')->nullable();
            
            // Proctoring settings
            $table->boolean('require_webcam')->default(false);
            $table->boolean('screen_recording')->default(false);
            $table->boolean('browser_lockdown')->default(false);
            $table->boolean('disable_copy_paste')->default(false);
            
            // Attempt settings
            $table->integer('max_attempts')->default(1); // -1 for unlimited
            $table->enum('grade_calculation', ['highest', 'latest', 'average', 'first'])->default('highest');
            
            // Display settings
            $table->enum('question_display', ['all', 'one'])->default('all');
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('shuffle_answers')->default(false);
            $table->boolean('auto_submit')->default(true);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
