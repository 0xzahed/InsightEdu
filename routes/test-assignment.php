<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Models\Assignment;

Route::get('/test-assignment-table', function () {
    // Check if assignments table exists and what columns it has
    $columns = Schema::getColumnListing('assignments');

    return response()->json([
        'table_exists' => Schema::hasTable('assignments'),
        'columns' => $columns,
        'has_marks' => in_array('marks', $columns),
        'has_points' => in_array('points', $columns),
        'assignment_fillable' => (new Assignment())->getFillable()
    ]);
});
