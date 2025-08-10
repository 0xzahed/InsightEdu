@extends('layouts.dashboard')

@section('title', 'Students Dashboard - InsightEdu')

@section('additional-styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Inter', sans-serif;
    }

    .student-card {
        transition: all 0.3s ease;
    }

    .student-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: all 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }

    .fade-in {
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .student-row {
        transition: all 0.3s ease;
    }

    .student-row:hover {
        background-color: #f8fafc;
        transform: translateX(4px);
    }

    .filter-btn {
        transition: all 0.3s ease;
    }

    .filter-btn.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .action-btn {
        transition: all 0.2s ease;
    }

    .action-btn:hover {
        transform: scale(1.05);
    }
</style>
@endsection

@section('content')
<div id="studentsPage" class="space-y-6" data-total-students="{{ $totalStudents ?? ($students->total() ?? $students->count()) }}">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 fade-in">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-users text-indigo-600 mr-3"></i>
                    Students Dashboard
                </h1>
                <p class="text-gray-600 mt-2">Manage and monitor all your students across all courses</p>
            </div>
            <div class="flex items-center space-x-3">
                <button onclick="exportAllStudents()" class="bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition-colors flex items-center">
                    <i class="fas fa-download mr-2"></i>Export All
                </button>
                <button onclick="sendBulkMessage()" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors flex items-center">
                    <i class="fas fa-envelope mr-2"></i>Send Message
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 fade-in">
        <div class="stats-card text-white rounded-xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-100 text-sm font-medium">Total Students</p>
                    <p class="text-3xl font-bold">{{ $totalStudents ?? 0 }}</p>
                    <p class="text-indigo-200 text-xs mt-1">Across all courses</p>
                </div>
                <div class="bg-indigo-400 bg-opacity-30 rounded-full p-3">
                    <i class="fas fa-users text-2xl text-indigo-100"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Active Students</p>
                    <p class="text-3xl font-bold">{{ $activeStudents ?? 0 }}</p>
                    <p class="text-green-200 text-xs mt-1">Currently enrolled</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 rounded-full p-3">
                    <i class="fas fa-user-check text-2xl text-green-100"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Average GPA</p>
                    <p class="text-3xl font-bold">{{ number_format($averageGrade ?? 0, 1) }}</p>
                    <p class="text-yellow-200 text-xs mt-1">Overall performance</p>
                </div>
                <div class="bg-yellow-400 bg-opacity-30 rounded-full p-3">
                    <i class="fas fa-chart-line text-2xl text-yellow-100"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium">Total Courses</p>
                    <p class="text-3xl font-bold">{{ $instructorCourses->count() ?? 0 }}</p>
                    <p class="text-red-200 text-xs mt-1">Your courses</p>
                </div>
                <div class="bg-red-400 bg-opacity-30 rounded-full p-3">
                    <i class="fas fa-book text-2xl text-red-100"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="student-card bg-white rounded-xl p-6 shadow-sm border border-gray-200 fade-in">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
            <div class="flex flex-wrap gap-2">
                <button onclick="filterStudents('all')" class="filter-btn active px-4 py-2 rounded-lg font-medium transition-all">
                    All Students
                </button>
                <button onclick="filterStudents('active')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                    Active
                </button>
                <button onclick="filterStudents('at-risk')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                    At Risk
                </button>
                <button onclick="filterStudents('honor-roll')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                    Honor Roll
                </button>
                <button onclick="filterStudents('graduated')" class="filter-btn px-4 py-2 rounded-lg font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-all">
                    Graduated
                </button>
            </div>

            <div class="flex gap-4">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Search students..."
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition-colors w-64">
                </div>
                <select id="courseFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition-colors">
                    <option value="">All Courses</option>
                    @if(isset($instructorCourses) && $instructorCourses->count() > 0)
                    @foreach($instructorCourses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                    @endforeach
                    @else
                    <option disabled>No courses available</option>
                    @endif
                </select>
                <select id="semesterFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 transition-colors">
                    <option>All Semesters</option>
                    <option>Spring 2024</option>
                    <option>Fall 2023</option>
                    <option>Summer 2023</option>
                </select>
            </div>
        </div>

        <!-- Bulk Actions -->
        <div class="flex items-center gap-4">
            <label class="flex items-center">
                <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="mr-2">
                <span class="text-sm text-gray-700">Select All</span>
            </label>
            <div class="gap-2 hidden" id="bulkActions">
                <button onclick="bulkMessage()" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700 transition-colors">
                    <i class="fas fa-envelope mr-1"></i>Message Selected
                </button>
                <button onclick="bulkExport()" class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700 transition-colors">
                    <i class="fas fa-download mr-1"></i>Export Selected
                </button>
            </div>
        </div>
    </div>

    <!-- Students Table -->
    <div class="student-card bg-white rounded-xl shadow-lg border border-gray-100 fade-in">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-xl font-bold text-gray-800">Student List</h3>
            <p class="text-gray-600 text-sm">Showing {{ $students->count() }} of {{ $totalStudents ?? $students->count() }} students</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left">
                            <input type="checkbox" id="selectAllHeader" onchange="toggleSelectAll()" class="mr-2">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Courses</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enrolled</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($students as $student)
                    <tr class="student-row">
                        <td class="px-6 py-4">
                            <input type="checkbox" class="student-checkbox" value="{{ $student->id }}">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-{{ ['green', 'blue', 'purple', 'pink', 'yellow', 'indigo'][($student->id % 6)] }}-100 rounded-full flex items-center justify-center">
                                    <span class="text-{{ ['green', 'blue', 'purple', 'pink', 'yellow', 'indigo'][($student->id % 6)] }}-600 font-semibold text-lg">
                                        {{ strtoupper(substr($student->first_name,0,1)) }}{{ strtoupper(substr($student->last_name,0,1)) }}
                                    </span>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</div>
                                    <div class="text-sm text-gray-500">{{ $student->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">ID-{{ $student->id }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $student->courses_count ?? 0 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $student->created_at?->format('M d, Y') }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <a href="#" class="text-indigo-600 hover:text-indigo-900">View</a>
                            <a href="#" class="text-blue-600 hover:text-blue-900">Message</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-sm text-gray-500">No students found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($students, 'links'))
        <div class="px-6 py-4 border-t border-gray-100">{{ $students->links() }}</div>
        @endif
    </div>

    <!-- Any additional content blocks could go here -->
</div>
@endsection

@section('scripts')
@vite('resources/js/pages/students-index.js')
@endsection