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
            $table->string('title')->after('name');
            $table->integer('credits')->default(3)->after('code');
            $table->integer('capacity')->default(50)->after('credits');
            $table->string('semester')->nullable()->after('capacity');
            $table->string('schedule')->nullable()->after('semester');
            $table->string('days')->nullable()->after('schedule');
            $table->string('time')->nullable()->after('days');
            $table->string('room')->nullable()->after('time');
            $table->text('description')->nullable()->after('room');
            $table->string('prerequisites')->nullable()->after('description');
            $table->integer('enrolled_students')->default(0)->after('prerequisites');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'credits',
                'capacity',
                'semester',
                'schedule',
                'days',
                'time',
                'room',
                'description',
                'prerequisites',
                'enrolled_students'
            ]);
        });
    }
};
