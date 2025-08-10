<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		if (Schema::hasTable('course_materials')) {
			Schema::table('course_materials', function (Blueprint $table) {
				if (!Schema::hasColumn('course_materials', 'section')) {
					$table->string('section')->nullable()->after('content');
				}
				if (!Schema::hasColumn('course_materials', 'type')) {
					$table->string('type')->default('text')->after('section');
				}
			});
		}
	}

	public function down(): void
	{
		if (Schema::hasTable('course_materials')) {
			Schema::table('course_materials', function (Blueprint $table) {
				if (Schema::hasColumn('course_materials', 'type')) {
					$table->dropColumn('type');
				}
				if (Schema::hasColumn('course_materials', 'section')) {
					$table->dropColumn('section');
				}
			});
		}
	}
};

