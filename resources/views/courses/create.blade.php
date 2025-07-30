@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 bg-gray-50">
    <!-- Create Course Modal -->
    <div id="createCourseModal" class="w-full max-w-4xl bg-white rounded-xl shadow-lg max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-xl font-semibold text-gray-800">Create New Course</h3>
                <a href="{{ route('courses.manage') }}" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </a>
            </div>
        </div>
        <form action="{{ route('courses.store') }}" method="POST" class="p-6 space-y-6">
            @csrf
            <!-- Course Name and Code -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Course Name</label>
                    <input type="text" name="title" placeholder="e.g., Data Structures & Algorithms" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Course Code</label>
                    <input type="text" name="code" placeholder="e.g., CSE 201" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                </div>
            </div>

            <!-- Prerequisites and Capacity -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Prerequisite Courses</label>
                    <input type="text" name="prerequisites" placeholder="e.g., CSE 101, MATH 205" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    <p class="text-sm text-gray-500 mt-1">Enter prerequisite course codes separated by commas</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Student Capacity</label>
                    <input type="number" name="capacity" placeholder="50" min="1" max="200" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                </div>
            </div>

            <!-- Course Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Course Password</label>
                <input type="text" name="password" placeholder="Enter password for course enrollment" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500" required>
                <p class="text-sm text-gray-500 mt-1">Students will need this password to enroll in the course</p>
            </div>
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('courses.manage') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                    <i class="fas fa-save mr-2"></i>Create Course
                </button>
            </div>
        </form>
    </div>
</div>
@endsection