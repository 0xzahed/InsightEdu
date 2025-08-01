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
        Schema::table('assignments', function (Blueprint $table) {
            // Check if marks column doesn't exist and points exists, then rename points to marks
            if (Schema::hasColumn('assignments', 'points') && !Schema::hasColumn('assignments', 'marks')) {
                $table->renameColumn('points', 'marks');
            }
            // If neither exists, add marks column
            elseif (!Schema::hasColumn('assignments', 'marks') && !Schema::hasColumn('assignments', 'points')) {
                $table->integer('marks')->default(100)->after('due_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            // Reverse the operation - rename marks back to points if it exists
            if (Schema::hasColumn('assignments', 'marks')) {
                $table->renameColumn('marks', 'points');
            }
        });
    }
};
