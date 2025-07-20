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
            $table->string('phone')->nullable()->after('email');
            $table->string('department')->nullable()->after('phone');
            $table->text('bio')->nullable()->after('department');
            $table->string('profile_photo')->nullable()->after('bio');
            $table->json('preferences')->nullable()->after('profile_photo');
            $table->json('course_settings')->nullable()->after('preferences');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'department',
                'bio',
                'profile_photo',
                'preferences',
                'course_settings'
            ]);
        });
    }
};
