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
        Schema::table('exams', function (Blueprint $table) {
            $table->enum('exam_type', ['mcq', 'file', 'text'])->nullable()->after('description');
            $table->string('file_path')->nullable()->after('exam_type');
            $table->string('file_type')->nullable()->after('file_path');
            $table->string('file_name')->nullable()->after('file_type');
            $table->longText('exam_content')->nullable()->after('file_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            $table->dropColumn(['exam_type', 'file_path', 'file_type', 'file_name', 'exam_content']);
        });
    }
};
