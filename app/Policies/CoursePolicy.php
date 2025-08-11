<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Course;

class CoursePolicy
{
    public function create(User $user): bool
    {
        return $user->role === 'instructor';
    }
    public function view(User $user, Course $course): bool
    {
        if ($user->role === 'instructor' && $course->instructor_id === $user->id) return true;
        if ($user->role === 'student') {
            return $course->students()->where('users.id',$user->id)->exists();
        }
        return false;
    }

    public function update(User $user, Course $course): bool
    {
        return $user->role === 'instructor' && $course->instructor_id === $user->id;
    }

    public function delete(User $user, Course $course): bool
    {
        return $this->update($user, $course);
    }

    public function manage(User $user, Course $course): bool
    {
        return $this->update($user, $course);
    }

    public function enroll(User $user): bool
    {
        return $user->role === 'student';
    }
}
