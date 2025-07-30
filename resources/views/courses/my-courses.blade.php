@extends('layouts.dashboard')

@section('title', 'My Courses')

@section('content')
<!-- Page Header -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">📚 My Courses</h1>
            <p class="text-gray-600 mt-1">Manage your enrolled courses and track your progress</p>
        </div>
    </div>
</div>

<!-- Statistics Overview -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Total Courses</p>
                <p class="text-3xl font-bold">{{ $stats['enrolledCourses'] ?? 0 }}</p>
            </div>
            <i class="fas fa-book text-3xl text-blue-200"></i>
        </div>
    </div>

    <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm font-medium">Total Credits</p>
                <p class="text-3xl font-bold">{{ $stats['totalCredits'] ?? 0 }}</p>
            </div>
            <i class="fas fa-graduation-cap text-3xl text-green-200"></i>
        </div>
    </div>

    <div class="bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-xl p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm font-medium">Assignments</p>
                <p class="text-3xl font-bold">{{ $stats['totalAssignments'] ?? 0 }}</p>
            </div>
            <i class="fas fa-tasks text-3xl text-purple-200"></i>
        </div>
    </div>

    <div class="bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-xl p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-orange-100 text-sm font-medium">Exams</p>
                <p class="text-3xl font-bold">{{ $stats['totalExams'] ?? 0 }}</p>
            </div>
            <i class="fas fa-clipboard-check text-3xl text-orange-200"></i>
        </div>
    </div>
</div>

<!-- Courses Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($enrolledCourses ?? [] as $course)
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition-shadow duration-300">
        <div class="p-6">
            <div class="flex items-start justify-between mb-4">
                <div class="flex-1">
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $course->title }}</h3>
                    <p class="text-sm text-gray-600 mb-2">{{ $course->course_code }}</p>
                    <p class="text-sm text-gray-500">{{ Str::limit($course->description, 100) }}</p>
                </div>
            </div>

            <div class="flex items-center justify-between text-sm text-gray-600 mb-4">
                <span class="flex items-center">
                    <i class="fas fa-user mr-1"></i>
                    {{ $course->instructor->name ?? 'TBA' }}
                </span>
                <span class="flex items-center">
                    <i class="fas fa-credit-card mr-1"></i>
                    {{ $course->credits }} credits
                </span>
            </div>

            <div class="flex justify-between items-center">
                <a href="{{ route('courses.show', $course->id) }}"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition-colors">
                    View Course
                </a>
                <span class="text-xs text-gray-500">
                    {{ $course->students_count ?? 0 }} students
                </span>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-12">
        <i class="fas fa-book-open text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-bold text-gray-500 mb-2">No courses enrolled</h3>
        <p class="text-gray-400">You haven't enrolled in any courses yet.</p>
    </div>
    @endforelse
</div>
@endsection