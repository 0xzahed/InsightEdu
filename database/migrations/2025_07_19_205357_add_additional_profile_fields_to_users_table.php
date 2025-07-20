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
        Schema::table('users', function (Blueprint $table) {
            // Student specific fields
            $table->string('student_id')->nullable();
            $table->string('year_of_study')->nullable();
            $table->decimal('gpa', 3, 2)->nullable();
            $table->text('academic_interests')->nullable();

            // Instructor specific fields
            $table->string('title')->nullable(); // Dr., Prof., etc.
            $table->text('education')->nullable();
            $table->text('specializations')->nullable();
            $table->text('research_interests')->nullable();
            $table->string('website')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('office_location')->nullable();
            $table->string('office_hours')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'student_id',
                'year_of_study',
                'gpa',
                'academic_interests',
                'title',
                'education',
                'specializations',
                'research_interests',
                'website',
                'linkedin',
                'office_location',
                'office_hours'
            ]);
        });
    }
};
