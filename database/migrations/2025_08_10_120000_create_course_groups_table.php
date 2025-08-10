<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('course_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();
            $table->unique(['course_id','name']);
        });

        Schema::create('course_group_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_group_id')->constrained('course_groups')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['course_group_id','student_id']);
        });

        Schema::create('exam_group', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('course_group_id')->constrained('course_groups')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['exam_id','course_group_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_group');
        Schema::dropIfExists('course_group_student');
        Schema::dropIfExists('course_groups');
    }
};
