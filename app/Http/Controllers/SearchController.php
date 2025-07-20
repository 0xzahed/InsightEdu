<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\User;
use App\Models\CourseMaterial;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    /**
     * Handle search requests
     */
    public function index(Request $request)
    {
        $query = $request->get('q', '');
        $results = [];

        if (strlen($query) >= 2) {
            $user = Auth::user();

            // Search courses
            $courses = Course::where('title', 'LIKE', "%{$query}%")
                ->orWhere('description', 'LIKE', "%{$query}%")
                ->orWhere('course_code', 'LIKE', "%{$query}%")
                ->take(10)
                ->get();

            // Search assignments
            $assignments = Assignment::where('title', 'LIKE', "%{$query}%")
                ->orWhere('description', 'LIKE', "%{$query}%")
                ->with('course')
                ->take(10)
                ->get();

            // Search course materials
            $materials = CourseMaterial::where('title', 'LIKE', "%{$query}%")
                ->orWhere('description', 'LIKE', "%{$query}%")
                ->with('course')
                ->take(10)
                ->get();

            $results = [
                'courses' => $courses,
                'assignments' => $assignments,
                'materials' => $materials,
                'query' => $query,
            ];
        }

        return view('search.results', compact('results', 'query'));
    }
}
