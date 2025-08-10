<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		if (Schema::hasTable('course_materials') && !Schema::hasColumn('course_materials', 'uploaded_by')) {
			Schema::table('course_materials', function (Blueprint $table) {
				$table->foreignId('uploaded_by')->nullable()->after('file_type')->constrained('users')->nullOnDelete();
			});
		}
	}

	public function down(): void
	{
		if (Schema::hasTable('course_materials') && Schema::hasColumn('course_materials', 'uploaded_by')) {
			Schema::table('course_materials', function (Blueprint $table) {
				$table->dropForeign(['uploaded_by']);
				$table->dropColumn('uploaded_by');
			});
		}
	}
};

