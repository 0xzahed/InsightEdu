@extends('layouts.dashboard')

@section('title', 'Course Analytics - InsightEdu')

@section('content')
<div class="px-4 py-8 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Course Analytics</h1>
                <p class="text-gray-600 mt-2">Comprehensive insights into course performance and student engagement</p>
            </div>
            <div class="flex items-center space-x-4">
                <select class="bg-white border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
                    <option value="">All Courses</option>
                    @if(isset($instructorCourses))
                    @foreach($instructorCourses as $course)
                    <option value="{{ $course->id }}">{{ $course->course_code }} - {{ $course->title }}</option>
                    @endforeach
                    @endif
                </select>
                <select class="bg-white border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
                    <option>Last 30 Days</option>
                    <option>Last 7 Days</option>
                    <option>Last 90 Days</option>
                    <option>This Semester</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Overview Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow card-hover p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Students</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $analytics['totalStudents'] ?? 0 }}</p>
                    <p class="text-sm text-green-600 flex items-center mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+{{ $analytics['studentGrowth'] ?? 0 }}% from last month
                    </p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <i class="fas fa-users text-2xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow card-hover p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Assignment Submissions</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $analytics['totalSubmissions'] ?? 0 }}</p>
                    <p class="text-sm text-green-600 flex items-center mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+{{ $analytics['submissionGrowth'] ?? 0 }}% from last month
                    </p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <i class="fas fa-graduation-cap text-2xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow card-hover p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Avg. Grade</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $analytics['averageGrade'] ?? 'N/A' }}</p>
                    <p class="text-sm text-green-600 flex items-center mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+{{ $analytics['gradeImprovement'] ?? 0 }} from last month
                    </p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <i class="fas fa-star text-2xl text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow card-hover p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Active Courses</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $analytics['activeCourses'] ?? 0 }}</p>
                    <p class="text-sm text-green-600 flex items-center mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>+{{ $analytics['courseGrowth'] ?? 0 }} this semester
                    </p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <i class="fas fa-chart-line text-2xl text-purple-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Enrollment Trends -->
        <div class="bg-white rounded-lg shadow card-hover p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Enrollment Trends</h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-sm bg-purple-100 text-purple-600 rounded-full">Week</button>
                    <button class="px-3 py-1 text-sm text-gray-600 hover:bg-gray-100 rounded-full">Month</button>
                    <button class="px-3 py-1 text-sm text-gray-600 hover:bg-gray-100 rounded-full">Year</button>
                </div>
            </div>
            <div class="h-64 flex items-end justify-between space-x-2">
                <div class="flex flex-col items-center">
                    <div class="w-8 bg-gradient-to-t from-purple-600 to-purple-400 rounded-t" style="height: 80%"></div>
                    <span class="text-xs text-gray-600 mt-2">Mon</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-8 bg-gradient-to-t from-purple-600 to-purple-400 rounded-t" style="height: 65%"></div>
                    <span class="text-xs text-gray-600 mt-2">Tue</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-8 bg-gradient-to-t from-purple-600 to-purple-400 rounded-t" style="height: 90%"></div>
                    <span class="text-xs text-gray-600 mt-2">Wed</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-8 bg-gradient-to-t from-purple-600 to-purple-400 rounded-t" style="height: 70%"></div>
                    <span class="text-xs text-gray-600 mt-2">Thu</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-8 bg-gradient-to-t from-purple-600 to-purple-400 rounded-t" style="height: 85%"></div>
                    <span class="text-xs text-gray-600 mt-2">Fri</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-8 bg-gradient-to-t from-purple-600 to-purple-400 rounded-t" style="height: 45%"></div>
                    <span class="text-xs text-gray-600 mt-2">Sat</span>
                </div>
                <div class="flex flex-col items-center">
                    <div class="w-8 bg-gradient-to-t from-purple-600 to-purple-400 rounded-t" style="height: 35%"></div>
                    <span class="text-xs text-gray-600 mt-2">Sun</span>
                </div>
            </div>
        </div>

        <!-- Grade Distribution -->
        <div class="bg-white rounded-lg shadow card-hover p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Grade Distribution</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-600">A (90-100%)</span>
                    <div class="flex items-center space-x-3">
                        <div class="w-32 bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: 35%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">35%</span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-600">B (80-89%)</span>
                    <div class="flex items-center space-x-3">
                        <div class="w-32 bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: 40%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">40%</span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-600">C (70-79%)</span>
                    <div class="flex items-center space-x-3">
                        <div class="w-32 bg-gray-200 rounded-full h-2">
                            <div class="bg-yellow-500 h-2 rounded-full" style="width: 18%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">18%</span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-600">D (60-69%)</span>
                    <div class="flex items-center space-x-3">
                        <div class="w-32 bg-gray-200 rounded-full h-2">
                            <div class="bg-orange-500 h-2 rounded-full" style="width: 5%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">5%</span>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-gray-600">F (Below 60%)</span>
                    <div class="flex items-center space-x-3">
                        <div class="w-32 bg-gray-200 rounded-full h-2">
                            <div class="bg-red-500 h-2 rounded-full" style="width: 2%"></div>
                        </div>
                        <span class="text-sm font-medium text-gray-900">2%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Performance Table -->
    <div class="bg-white rounded-lg shadow card-hover p-6 mb-8">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Course Performance Overview</h3>
            <button class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition-all duration-300">
                <i class="fas fa-download mr-2"></i>Export Report
            </button>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Course</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Students</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Completion Rate</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Avg. Grade</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Engagement</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Status</th>
                        <th class="text-left py-3 px-4 font-medium text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="py-4 px-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-code text-purple-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Advanced Web Development</p>
                                    <p class="text-sm text-gray-600">CSE 425</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-gray-900">342</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: 92%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">92%</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm font-medium">A-</span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-blue-500 h-2 rounded-full" style="width: 89%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">89%</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-check-circle mr-1"></i>Active
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <button class="text-purple-600 hover:text-purple-800 mr-3">
                                <i class="fas fa-chart-bar"></i>
                            </button>
                            <button class="text-blue-600 hover:text-blue-800 mr-3">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-gray-600 hover:text-gray-800">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="py-4 px-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-database text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Database Management</p>
                                    <p class="text-sm text-gray-600">CSE 335</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-gray-900">298</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-yellow-500 h-2 rounded-full" style="width: 78%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">78%</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm font-medium">B+</span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-blue-500 h-2 rounded-full" style="width: 76%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">76%</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-check-circle mr-1"></i>Active
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <button class="text-purple-600 hover:text-purple-800 mr-3">
                                <i class="fas fa-chart-bar"></i>
                            </button>
                            <button class="text-blue-600 hover:text-blue-800 mr-3">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-gray-600 hover:text-gray-800">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="py-4 px-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-cogs text-green-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">Software Engineering</p>
                                    <p class="text-sm text-gray-600">CSE 415</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-gray-900">156</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: 95%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">95%</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm font-medium">A</span>
                        </td>
                        <td class="py-4 px-4">
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                    <div class="bg-blue-500 h-2 rounded-full" style="width: 93%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">93%</span>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm font-medium">
                                <i class="fas fa-check-circle mr-1"></i>Active
                            </span>
                        </td>
                        <td class="py-4 px-4">
                            <button class="text-purple-600 hover:text-purple-800 mr-3">
                                <i class="fas fa-chart-bar"></i>
                            </button>
                            <button class="text-blue-600 hover:text-blue-800 mr-3">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-gray-600 hover:text-gray-800">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Student Engagement Insights -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Performing Students -->
        <div class="bg-white rounded-lg shadow card-hover p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Top Performing Students</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-green-50 to-green-100 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold mr-3">
                            AK
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Ahmed Khan</p>
                            <p class="text-sm text-gray-600">CSE 425 - Advanced Web Development</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">98.5%</p>
                        <p class="text-sm text-gray-600">Grade A+</p>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-blue-50 to-blue-100 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold mr-3">
                            SR
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Sakib Rahman</p>
                            <p class="text-sm text-gray-600">CSE 415 - Software Engineering</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-blue-600">96.2%</p>
                        <p class="text-sm text-gray-600">Grade A</p>
                    </div>
                </div>
                <div class="flex items-center justify-between p-3 bg-gradient-to-r from-purple-50 to-purple-100 rounded-lg">
                    <div class="flex items-center">
                        <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center text-white font-bold mr-3">
                            FA
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Fatima Ahmed</p>
                            <p class="text-sm text-gray-600">CSE 335 - Database Management</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-purple-600">94.8%</p>
                        <p class="text-sm text-gray-600">Grade A</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-lg shadow card-hover p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Recent Activity</h3>
            <div class="space-y-4">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-green-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Assignment submitted</p>
                        <p class="text-xs text-gray-600">Ahmed Khan submitted "React Component Design" assignment</p>
                        <p class="text-xs text-gray-500 mt-1">2 minutes ago</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-comments text-blue-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">New discussion post</p>
                        <p class="text-xs text-gray-600">Question posted in "Database Normalization" forum</p>
                        <p class="text-xs text-gray-500 mt-1">15 minutes ago</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-star text-yellow-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Assignment graded</p>
                        <p class="text-xs text-gray-600">Mobile App Project - Grade: A+ (98/100)</p>
                        <p class="text-xs text-gray-500 mt-1">1 hour ago</p>
                    </div>
                </div>
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-purple-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">New enrollment</p>
                        <p class="text-xs text-gray-600">5 new students enrolled in Software Engineering</p>
                        <p class="text-xs text-gray-500 mt-1">3 hours ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection