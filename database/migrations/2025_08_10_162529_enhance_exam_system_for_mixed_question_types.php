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
        // Enhance exams table
        Schema::table('exams', function (Blueprint $table) {
            if (!Schema::hasColumn('exams', 'release_results_at')) {
                $table->timestamp('release_results_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('exams', 'exam_content')) {
                $table->longText('exam_content')->nullable()->after('description');
            }
            if (!Schema::hasColumn('exams', 'allow_late_submission')) {
                $table->boolean('allow_late_submission')->default(false)->after('status');
            }
            if (!Schema::hasColumn('exams', 'access_control')) {
                $table->enum('access_control', ['all_students', 'cohort_only'])->default('all_students')->after('allow_late_submission');
            }
        });

        // Enhance exam_attempts table
        Schema::table('exam_attempts', function (Blueprint $table) {
            if (!Schema::hasColumn('exam_attempts', 'auto_score')) {
                $table->decimal('auto_score', 8, 2)->nullable()->after('score');
            }
            if (!Schema::hasColumn('exam_attempts', 'manual_score')) {
                $table->decimal('manual_score', 8, 2)->nullable()->after('auto_score');
            }
            if (!Schema::hasColumn('exam_attempts', 'is_submitted')) {
                $table->boolean('is_submitted')->default(false)->after('status');
            }
            
            // Update status enum to include 'expired' (keeping existing constraint for now)
            if (Schema::hasColumn('exam_attempts', 'status')) {
                $table->enum('status', ['in_progress', 'submitted', 'graded', 'expired'])->default('in_progress')->change();
            }
        });

        // Enhance exam_questions table to support mixed question types
        Schema::table('exam_questions', function (Blueprint $table) {
            if (!Schema::hasColumn('exam_questions', 'explanation')) {
                $table->text('explanation')->nullable()->after('correct_answer');
            }
            
            // Update type enum to include 'short_answer'
            if (Schema::hasColumn('exam_questions', 'type')) {
                $table->enum('type', ['multiple_choice', 'true_false', 'short_answer', 'essay'])->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn(['release_results_at', 'exam_content', 'allow_late_submission', 'access_control']);
        });

        Schema::table('exam_attempts', function (Blueprint $table) {
            $table->dropColumn(['auto_score', 'manual_score', 'is_submitted']);
            $table->enum('status', ['in_progress', 'submitted', 'graded'])->default('in_progress')->change();
        });

        Schema::table('exam_questions', function (Blueprint $table) {
            $table->dropColumn(['explanation']);
            $table->enum('type', ['multiple_choice', 'true_false', 'essay'])->change();
        });
    }
};
