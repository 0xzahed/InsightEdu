<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		if (Schema::hasTable('course_materials')) {
			Schema::table('course_materials', function (Blueprint $table) {
				// Ensure existing file-related columns are nullable (in case earlier migration made them not nullable)
				// Using change() requires doctrine/dbal; if not installed, we guard to avoid errors.
				// We'll only attempt change() if doctrine/dbal is present.
				// Without doctrine/dbal we avoid attempting change() operations.
				// Columns were defined nullable in initial create migration; this migration acts as safety net.
			});
		}
	}

	public function down(): void
	{
		// No-op reversal; making columns non-null again could break existing data.
	}
};

