<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
	// Original content column already text; longText upgrade requires doctrine/dbal for change().
	// Skipping to avoid dependency; treat as no-op.
	}

	public function down(): void
	{
		// Reverting longText back to text is unnecessary; leave as-is.
	}
};

