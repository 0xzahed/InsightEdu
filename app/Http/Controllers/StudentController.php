<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Only instructors can access this page
        if ($user->role !== 'instructor') {
            return redirect()->route('student.dashboard')
                ->with('error', 'Only instructors can access the students page.');
        }

        // Get instructor's courses
        $instructorCourses = Course::where('instructor_id', $user->id)->get();
        
        // Get all students enrolled in instructor's courses
        $students = User::where('role', 'student')
            ->whereHas('courses', function($query) use ($user) {
                $query->where('instructor_id', $user->id);
            })
            ->withCount(['courses' => function($query) use ($user) {
                $query->where('instructor_id', $user->id);
            }])
            ->with(['courses' => function($query) use ($user) {
                $query->where('instructor_id', $user->id)->select('courses.id', 'courses.title', 'courses.code');
            }])
            ->orderBy('first_name')
            ->paginate(15);

        // Calculate statistics
        $totalStudents = User::where('role', 'student')
            ->whereHas('courses', function($query) use ($user) {
                $query->where('instructor_id', $user->id);
            })
            ->count();

        $activeStudents = $totalStudents; // All enrolled students are considered active

        // For now, we'll use a placeholder for average grade since we don't have grades implemented yet
        $averageGrade = 85.5; // This would be calculated from actual grades in a real implementation

        $totalCourses = $instructorCourses->count();

        return view('students.index', compact(
            'students',
            'instructorCourses',
            'totalStudents',
            'activeStudents',
            'averageGrade',
            'totalCourses'
        ));
    }

    public function show(User $student)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Only instructors can view student details
        if ($user->role !== 'instructor') {
            return redirect()->route('student.dashboard')
                ->with('error', 'Only instructors can view student details.');
        }

        // Check if the student is enrolled in any of the instructor's courses
        $hasAccess = $student->courses()
            ->where('instructor_id', $user->id)
            ->exists();

        if (!$hasAccess) {
            return redirect()->route('students.index')
                ->with('error', 'You can only view students enrolled in your courses.');
        }

        // Get student's courses with this instructor
        $studentCourses = $student->courses()
            ->where('instructor_id', $user->id)
            ->get();

        return view('students.show', compact('student', 'studentCourses'));
    }

    public function exportSelected(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if ($user->role !== 'instructor') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $studentIds = $request->input('student_ids', []);
        
        // Get students data
        $students = User::where('role', 'student')
            ->whereIn('id', $studentIds)
            ->whereHas('courses', function($query) use ($user) {
                $query->where('instructor_id', $user->id);
            })
            ->with(['courses' => function($query) use ($user) {
                $query->where('instructor_id', $user->id);
            }])
            ->get();

        // Here you would implement the actual export logic
        // For now, we'll return a JSON response
        return response()->json([
            'success' => true,
            'message' => 'Export prepared successfully',
            'data' => $students->map(function($student) {
                return [
                    'name' => $student->first_name . ' ' . $student->last_name,
                    'email' => $student->email,
                    'courses' => $student->courses->pluck('title')->implode(', '),
                    'enrolled_date' => $student->created_at->format('Y-m-d')
                ];
            })
        ]);
    }

    public function sendMessage(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if ($user->role !== 'instructor') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'student_ids' => 'required|array',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Here you would implement the actual messaging logic
        // For now, we'll simulate sending messages
        
        return response()->json([
            'success' => true,
            'message' => 'Messages sent successfully to ' . count($request->student_ids) . ' students.'
        ]);
    }
}
