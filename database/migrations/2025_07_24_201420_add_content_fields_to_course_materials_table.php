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
        Schema::table('course_materials', function (Blueprint $table) {
            $table->string('section')->nullable()->after('is_public');
            $table->enum('type', ['text', 'file', 'link'])->default('file')->after('section');
            $table->text('content')->nullable()->after('type');
            $table->string('url')->nullable()->after('content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('course_materials', function (Blueprint $table) {
            $table->dropColumn(['section', 'type', 'content', 'url']);
        });
    }
};
