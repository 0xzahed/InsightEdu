<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseGroupController extends Controller
{
    /**
     * Return course cohorts (groups) as JSON with student counts.
     */
    public function index(Course $course, Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }

        if ($user->role === 'instructor' && $course->instructor_id !== $user->id) {
            abort(403);
        }

        $groups = $course->groups()->withCount('students')->orderBy('name')->get(['id','name']);
        return response()->json($groups);
    }
}
