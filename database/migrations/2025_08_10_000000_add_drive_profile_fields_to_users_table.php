<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'profile_photo_drive_id')) {
                $table->string('profile_photo_drive_id')->nullable()->after('profile_photo');
            }
            if (!Schema::hasColumn('users', 'profile_photo_url')) {
                $table->string('profile_photo_url')->nullable()->after('profile_photo_drive_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'profile_photo_drive_id')) {
                $table->dropColumn('profile_photo_drive_id');
            }
            if (Schema::hasColumn('users', 'profile_photo_url')) {
                $table->dropColumn('profile_photo_url');
            }
        });
    }
};
