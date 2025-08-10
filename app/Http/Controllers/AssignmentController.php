<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->role === 'instructor') {
            $assignments = Assignment::where('instructor_id', $user->id)
                ->with(['course.students', 'submissions'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            // Calculate stats for instructor
            $totalAssignments = Assignment::where('instructor_id', $user->id)->count();
            $activeAssignments = Assignment::where('instructor_id', $user->id)
                ->where('status', 'published')
                ->where('due_date', '>=', now())
                ->count();
            $draftAssignments = Assignment::where('instructor_id', $user->id)
                ->where('status', 'draft')
                ->count();
            $closedAssignments = Assignment::where('instructor_id', $user->id)
                ->where('due_date', '<', now())
                ->count();
        } else {
            // For students, get assignments from enrolled courses
            $assignments = Assignment::whereIn('course_id', $user->courses()->pluck('courses.id'))
                ->with(['course', 'instructor'])
                ->where('status', 'published')
                ->orderBy('due_date', 'asc')
                ->get();

            // Add submission status to each assignment
            $assignments->each(function ($assignment) use ($user) {
                $assignment->submission_status = $assignment->getSubmissionStatusForStudent($user->id);
            });

            // Calculate stats for student
            $courseIds = $user->courses()->pluck('courses.id');
            $totalAssignments = Assignment::whereIn('course_id', $courseIds)
                ->where('status', 'published')
                ->count();
            $activeAssignments = Assignment::whereIn('course_id', $courseIds)
                ->where('status', 'published')
                ->where('due_date', '>=', now())
                ->count();
            $draftAssignments = 0; // Students don't see drafts
            $closedAssignments = Assignment::whereIn('course_id', $courseIds)
                ->where('status', 'published')
                ->where('due_date', '<', now())
                ->count();
        }

        $stats = [
            'total' => $totalAssignments,
            'active' => $activeAssignments,
            'drafts' => $draftAssignments,
            'closed' => $closedAssignments
        ];

        return view('assignments.index', compact('assignments', 'stats'));
    }

    public function show(Assignment $assignment)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Check permission
        if ($user->role === 'instructor') {
            if ($assignment->instructor_id !== $user->id) {
                return redirect()->route('assignments.index')
                    ->with('error', 'You can only view your own assignments.');
            }
        } else {
            // For students, check if they're enrolled in the course
            if (!$user->courses()->where('course_id', $assignment->course_id)->exists()) {
                return redirect()->route('assignments.index')
                    ->with('error', 'You are not enrolled in this course.');
            }
        }

        $assignment->load(['course', 'instructor']);

    return view('assignments.show', compact('assignment'));
    }
}
