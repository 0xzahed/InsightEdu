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
        Schema::table('courses', function (Blueprint $table) {
            if (!Schema::hasColumn('courses', 'google_drive_folder_id')) {
                $table->string('google_drive_folder_id')->nullable()->after('prerequisites');
            }
            if (!Schema::hasColumn('courses', 'google_drive_folder_link')) {
                $table->string('google_drive_folder_link')->nullable()->after('google_drive_folder_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['google_drive_folder_id', 'google_drive_folder_link']);
        });
    }
};
