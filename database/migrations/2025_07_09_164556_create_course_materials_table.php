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
        if (!Schema::hasTable('course_materials')) {
            Schema::create('course_materials', function (Blueprint $table) {
                $table->id();
                $table->foreignId('course_id')->constrained()->onDelete('cascade');
                $table->foreignId('instructor_id')->constrained('users')->onDelete('cascade');
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('file_name');
                $table->string('original_name');
                $table->string('file_type');
                $table->integer('file_size'); // in bytes
                $table->string('google_drive_id')->nullable(); // Google Drive file ID
                $table->string('storage_type')->default('local'); // 'local' or 'google_drive'
                $table->string('file_path')->nullable(); // Local file path if stored locally
                $table->boolean('is_public')->default(false);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_materials');
    }
};
