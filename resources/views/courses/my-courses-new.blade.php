@extends('layouts.dashboard')

@section('title', 'My Courses')

@section('content')
<!-- Page Header -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">📚 My Courses</h1>
            <p class="text-gray-600 mt-1">Track your enrolled courses and academic progress</p>
        </div>
    </div>
</div>

<!-- Stats Overview -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium">Total Courses</p>
                <p class="text-3xl font-bold">{{ $stats['totalCourses'] ?? 0 }}</p>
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
<div class="space-y-6">
    @forelse($enrolledCourses as $course)
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
            <!-- Course Info -->
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-book text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">{{ $course->title }}</h3>
                        <p class="text-gray-600">{{ $course->course_code ?? 'Course Code' }}</p>
                    </div>
                </div>

                @if($course->description)
                <p class="text-gray-700 mb-4">{{ Str::limit($course->description, 150) }}</p>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-user mr-2 text-indigo-500"></i>
                        <span class="text-sm">{{ $course->instructor->name ?? 'Instructor' }}</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-credit-card mr-2 text-indigo-500"></i>
                        <span class="text-sm">{{ $course->credits ?? 3 }} Credits</span>
                    </div>
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-calendar mr-2 text-indigo-500"></i>
                        <span class="text-sm">{{ $stats['currentSemester'] ?? 'Current Semester' }}</span>
                    </div>
                </div>

                <!-- Course Stats -->
                <div class="flex items-center gap-6 text-sm">
                    <div class="flex items-center text-blue-600">
                        <i class="fas fa-tasks mr-2"></i>
                        <span>{{ $course->assignments->count() }} Assignments</span>
                    </div>
                    <div class="flex items-center text-green-600">
                        <i class="fas fa-clipboard-check mr-2"></i>
                        <span>{{ $course->exams->count() }} Exams</span>
                    </div>
                    <div class="flex items-center text-purple-600">
                        <i class="fas fa-users mr-2"></i>
                        <span>{{ $course->students()->count() }} Students</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col gap-2 lg:min-w-[200px]">
                <a href="{{ route('courses.show', $course) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition-colors text-center">
                    <i class="fas fa-eye mr-2"></i>View Course
                </a>
                <a href="{{ route('courses.materials.index', $course) }}" class="bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition-colors text-center">
                    <i class="fas fa-folder mr-2"></i>Materials
                </a>
                <a href="{{ route('assignments.index') }}?course={{ $course->id }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-purple-700 transition-colors text-center">
                    <i class="fas fa-tasks mr-2"></i>Assignments
                </a>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-12">
        <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
            <i class="fas fa-book text-3xl text-gray-400"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-500 mb-2">No courses enrolled</h3>
        <p class="text-gray-400 mb-6">You haven't enrolled in any courses yet. Browse available courses to get started.</p>
        <a href="{{ route('courses.enrollment') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-indigo-700 transition-colors inline-block">
            <i class="fas fa-plus mr-2"></i>Browse Courses
        </a>
    </div>
    @endforelse
</div>
@endsection