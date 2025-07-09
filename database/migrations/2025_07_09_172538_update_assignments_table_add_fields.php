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
        Schema::table('assignments', function (Blueprint $table) {
            $table->text('short_description')->nullable()->after('description');
            $table->string('assignment_type')->default('homework')->after('short_description');
            $table->datetime('assign_date')->nullable()->after('assignment_type');
            $table->integer('points')->default(100)->after('due_date');
            $table->boolean('allow_late_submission')->default(false)->after('points');
            $table->integer('late_penalty_per_day')->default(10)->after('allow_late_submission');
            $table->text('instructions')->nullable()->after('late_penalty_per_day');
            $table->string('submission_type')->default('file')->after('instructions');
            $table->integer('max_file_size_mb')->default(10)->after('submission_type');
            $table->json('allowed_file_types')->nullable()->after('max_file_size_mb');
            $table->string('grading_type')->default('points')->after('allowed_file_types');
            $table->string('grade_display')->default('immediately')->after('grading_type');
            $table->json('rubric_criteria')->nullable()->after('grade_display');
            $table->string('assign_to')->default('all')->after('rubric_criteria');
            $table->string('access_password')->nullable()->after('assign_to');
            $table->boolean('limit_attempts')->default(false)->after('access_password');
            $table->integer('max_attempts')->default(3)->after('limit_attempts');
            $table->boolean('notify_on_assign')->default(true)->after('max_attempts');
            $table->boolean('notify_on_submission')->default(false)->after('notify_on_assign');
            $table->boolean('send_reminders')->default(true)->after('notify_on_submission');
            $table->boolean('notify_late_submission')->default(false)->after('send_reminders');
            $table->json('reminder_schedule')->nullable()->after('notify_late_submission');
            $table->string('status')->default('draft')->after('reminder_schedule');
            $table->datetime('published_at')->nullable()->after('status');
            $table->unsignedBigInteger('instructor_id')->after('course_id');

            $table->foreign('instructor_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropForeign(['instructor_id']);
            $table->dropColumn([
                'short_description', 'assignment_type', 'assign_date', 'points',
                'allow_late_submission', 'late_penalty_per_day', 'instructions',
                'submission_type', 'max_file_size_mb', 'allowed_file_types',
                'grading_type', 'grade_display', 'rubric_criteria', 'assign_to',
                'access_password', 'limit_attempts', 'max_attempts',
                'notify_on_assign', 'notify_on_submission', 'send_reminders',
                'notify_late_submission', 'reminder_schedule', 'status',
                'published_at', 'instructor_id'
            ]);
        });
    }
};
