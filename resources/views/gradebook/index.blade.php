@php
function getGradeClass($grade) {
if ($grade >= 90) return 'grade-a';
if ($grade >= 80) return 'grade-b';
if ($grade >= 70) return 'grade-c';
if ($grade >= 60) return 'grade-d';
return 'grade-f';
}
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gradebook - {{ $user->first_name }} {{ $user->last_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        .gradebook-table {
            font-size: 0.875rem;
        }

        .grade-cell {
            transition: all 0.2s ease;
            min-width: 80px;
        }

        .grade-cell:hover {
            background-color: #f0f9ff;
            transform: scale(1.02);
        }

        .grade-input {
            width: 60px;
            text-align: center;
            border: 1px solid transparent;
            background: transparent;
            border-radius: 4px;
            padding: 2px 4px;
        }

        .grade-input:focus {
            border-color: #3b82f6;
            background: white;
            outline: none;
        }

        .student-row:hover {
            background-color: #f8fafc;
        }

        .grade-a {
            background-color: #dcfce7;
            color: #166534;
        }

        .grade-b {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .grade-c {
            background-color: #fef3c7;
            color: #92400e;
        }

        .grade-d {
            background-color: #fed7aa;
            color: #c2410c;
        }

        .grade-f {
            background-color: #fecaca;
            color: #dc2626;
        }

        .assignment-header {
            min-width: 80px;
            height: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            white-space: normal;
        }

        .sticky-column {
            position: sticky;
            left: 0;
            background: white;
            z-index: 10;
            box-shadow: 2px 0 4px rgba(0, 0, 0, 0.1);
        }

        .sticky-header {
            position: sticky;
            top: 0;
            background: white;
            z-index: 20;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        .stats-card {
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .filter-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .grade-trend-up {
            color: #10b981;
        }

        .grade-trend-down {
            color: #ef4444;
        }

        .assignment-category {
            border-left: 4px solid;
        }

        .category-exam {
            border-left-color: #dc2626;
        }

        .category-quiz {
            border-left-color: #f59e0b;
        }

        .category-homework {
            border-left-color: #3b82f6;
        }

        .category-project {
            border-left-color: #10b981;
        }

        .category-participation {
            border-left-color: #8b5cf6;
        }

        /* Mobile responsive overrides */
        @media (max-width: 640px) {
            .max-w-7xl {
                max-width: 100vw !important;
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }

            .gradebook-table {
                font-size: 0.75rem;
            }

            .assignment-header {
                min-width: 60px;
                font-size: 0.75rem;
                padding: 0.5rem 0.25rem;
            }

            .grade-cell {
                min-width: 60px;
                padding: 0.5rem 0.25rem;
            }

            .sticky-column {
                min-width: 120px;
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }

            .stats-card {
                padding: 1rem;
                font-size: 0.85rem;
            }
        }
    </style>
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Centered Page Container -->
    <div class="w-full min-h-screen flex flex-col items-center justify-start">
        <!-- Header -->
        <div class="bg-white shadow-lg border-b border-gray-200 w-full flex justify-center">
            <div class="max-w-7xl w-full">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center w-full">
                        <div class="flex items-center">
                            <a href="{{ route('instructor.dashboard') }}"
                                class="mr-2 text-indigo-600 hover:text-indigo-800 focus:outline-none"
                                title="Back to Dashboard">
                                <i class="fas fa-arrow-left text-lg"></i>
                            </a>
                            <div
                                class="w-10 h-10 bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-500 rounded-xl flex items-center justify-center">
                                <i class="fas fa-chart-line text-white text-lg"></i>
                            </div>
                        </div>
                        <div class="ml-3 flex flex-col">
                            <span class="text-lg font-bold text-gray-800">Gradebook</span>
                            <div class="flex items-center gap-2 mt-1">
                                @if($courses->count() > 0)
                                <select id="courseSelect" onchange="changeCourse()"
                                    class="px-2 py-1 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 text-xs font-medium">
                                    @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                                    @endforeach
                                </select>
                                @endif
                                <p id="courseSession" class="text-xs text-gray-500 -mt-1">- {{ date('F Y') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Quick Stats -->
                        <div class="flex items-center space-x-6 text-sm">
                            <div class="text-center">
                                <div class="font-bold text-gray-800">{{ $students->count() }}</div>
                                <div class="text-gray-500">Students</div>
                            </div>
                            <div class="text-center">
                                <div class="font-bold text-gray-800">{{ $assignments->count() }}</div>
                                <div class="text-gray-500">Assignments</div>
                            </div>
                            <div class="text-center">
                                <div class="font-bold text-green-600">{{ $classAvg ? number_format($classAvg, 1) : '0.0' }}%</div>
                                <div class="text-gray-500">Class Avg</div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-2">
                            <button onclick="exportGrades()"
                                class="bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition-colors">
                                <i class="fas fa-download mr-2"></i>Export
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Controls -->
        <div class="max-w-7xl w-full py-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex flex-col gap-3 w-full sm:flex-row sm:items-center sm:gap-4">
                        <!-- Search Students -->
                        <div class="relative w-full sm:w-auto">
                            <i
                                class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" id="studentSearch" placeholder="Search students..."
                                class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 w-full sm:w-64"
                                oninput="filterStudents()">
                        </div>
                        <!-- Grade Range Filter -->
                        <select id="gradeFilter" onchange="filterByGrade()"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 w-full sm:w-auto">
                            <option value="">All Grades</option>
                            <option value="A">A (90-100%)</option>
                            <option value="B">B (80-89%)</option>
                            <option value="C">C (70-79%)</option>
                            <option value="D">D (60-69%)</option>
                            <option value="F">F (Below 60%)</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-2 w-full sm:flex-row sm:items-center sm:gap-2 sm:w-auto">
                        <!-- View Options -->
                        <button onclick="toggleView('table')" id="tableViewBtn"
                            class="filter-badge text-white px-3 py-2 rounded-lg text-sm font-medium w-full sm:w-auto">
                            <i class="fas fa-table mr-1"></i>Table
                        </button>
                        <button onclick="toggleView('analytics')" id="analyticsViewBtn"
                            class="bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors w-full sm:w-auto">
                            <i class="fas fa-chart-bar mr-1"></i>Analytics
                        </button>
                        <!-- Bulk Actions -->
                        <button onclick="toggleBulkActions()"
                            class="bg-yellow-600 text-white px-3 py-2 rounded-lg text-sm font-medium hover:bg-yellow-700 transition-colors w-full sm:w-auto">
                            <i class="fas fa-edit mr-1"></i>Bulk Edit
                        </button>
                    </div>
                </div>
                <!-- Active Filters -->
                <div id="activeFilters" class="mt-3 flex flex-wrap gap-2" style="display: none;">
                    <!-- Active filter badges will appear here -->
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-7xl w-full pb-4">
            <!-- Table View -->
            <div id="tableView" class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
                <!-- Assignment Categories Summary -->
                <div class="p-4 bg-gray-50 border-b border-gray-200">
                    <div class="flex flex-wrap gap-4">
                        <div class="assignment-category category-exam bg-white px-3 py-2 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">Midterm (25 marks)</span>
                        </div>
                        <div class="assignment-category category-exam bg-white px-3 py-2 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">Final (40 marks)</span>
                        </div>
                        <div class="assignment-category category-quiz bg-white px-3 py-2 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">Quiz (15 marks)</span>
                        </div>
                        <div class="assignment-category category-assignment bg-white px-3 py-2 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">Assignment (5 marks)</span>
                        </div>
                        <div class="assignment-category category-attendance bg-white px-3 py-2 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">Attendance (7 marks)</span>
                        </div>
                        <div class="assignment-category category-presentation bg-white px-3 py-2 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">Presentation (8 marks)</span>
                        </div>
                    </div>
                </div>

                <!-- Gradebook Table -->
                <div class="overflow-x-auto">
                    <table class="gradebook-table w-full">
                        <thead class="sticky-header bg-gray-100">
                            <tr>
                                <th class="sticky-column px-4 py-3 text-left font-semibold text-gray-700 min-w-48">
                                    <div class="flex items-center">
                                        <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="mr-2">
                                        Student Name
                                        <button onclick="sortBy('name')" class="ml-2 text-gray-400 hover:text-gray-600">
                                            <i class="fas fa-sort"></i>
                                        </button>
                                    </div>
                                </th>

                                <!-- Dynamic Assignment Columns -->
                                @foreach($assignments as $assignment)
                                <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-blue-50">
                                    <div class="assignment-header">
                                        <div class="font-semibold">{{ $assignment->title }}</div>
                                        <div class="text-xs text-gray-500">{{ $assignment->points ?? 100 }} pts</div>
                                    </div>
                                </th>
                                @endforeach

                                <!-- Static Grade Columns -->
                                <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-red-50">
                                    <div class="assignment-header">
                                        <div class="font-semibold">Midterm</div>
                                        <div class="text-xs text-gray-500">25 pts</div>
                                    </div>
                                </th>
                                <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-red-50">
                                    <div class="assignment-header">
                                        <div class="font-semibold">Final</div>
                                        <div class="text-xs text-gray-500">40 pts</div>
                                    </div>
                                </th>
                                <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-yellow-50">
                                    <div class="assignment-header">
                                        <div class="font-semibold">Quiz Avg</div>
                                        <div class="text-xs text-gray-500">15 pts</div>
                                    </div>
                                </th>
                                <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-green-50">
                                    <div class="assignment-header">
                                        <div class="font-semibold">Assignment</div>
                                        <div class="text-xs text-gray-500">5 pts</div>
                                    </div>
                                </th>
                                <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-purple-50">
                                    <div class="assignment-header">
                                        <div class="font-semibold">Presentation</div>
                                        <div class="text-xs text-gray-500">8 pts</div>
                                    </div>
                                </th>
                                <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-blue-50">
                                    <div class="assignment-header">
                                        <div class="font-semibold">Attendance</div>
                                        <div class="text-xs text-gray-500">7 pts</div>
                                    </div>
                                </th>

                                <!-- Actions -->
                                <th class="px-4 py-3 text-center font-semibold text-gray-700 min-w-32">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="gradebookBody">
                            @foreach($students as $student)
                            <tr class="student-row border-b border-gray-100" data-student-id="{{ $student->id }}">
                                <td class="sticky-column px-4 py-3">
                                    <div class="flex items-center">
                                        <input type="checkbox" class="student-checkbox mr-3" value="{{ $student->id }}" onchange="toggleStudentSelection({{ $student->id }})">
                                        <div>
                                            <div class="font-medium text-gray-900 student-name">{{ $student->name }}</div>
                                            <div class="text-sm text-gray-500 student-email">{{ $student->email }}</div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Dynamic Assignment Grade Cells -->
                                @foreach($assignments as $assignment)
                                <td class="grade-cell px-2 py-3 text-center">
                                    <input type="number" class="grade-input"
                                        value=""
                                        min="0"
                                        max="{{ $assignment->points ?? 100 }}"
                                        placeholder="-"
                                        onchange="updateGrade({{ $student->id }}, {{ $assignment->id }}, this.value)">
                                </td>
                                @endforeach

                                <!-- Static Grade Cells -->
                                <td class="grade-cell px-2 py-3 text-center">
                                    <input type="number" class="grade-input" value="" min="0" max="25" placeholder="-">
                                </td>
                                <td class="grade-cell px-2 py-3 text-center">
                                    <input type="number" class="grade-input" value="" min="0" max="40" placeholder="-">
                                </td>
                                <td class="grade-cell px-2 py-3 text-center">
                                    <input type="number" class="grade-input" value="" min="0" max="15" placeholder="-">
                                </td>
                                <td class="grade-cell px-2 py-3 text-center">
                                    <input type="number" class="grade-input" value="" min="0" max="5" placeholder="-">
                                </td>
                                <td class="grade-cell px-2 py-3 text-center">
                                    <input type="number" class="grade-input" value="" min="0" max="8" placeholder="-">
                                </td>
                                <td class="grade-cell px-2 py-3 text-center">
                                    <input type="number" class="grade-input" value="" min="0" max="7" placeholder="-">
                                </td>

                                <td class="px-4 py-3 text-center">
                                    <div class="flex justify-center gap-1">
                                        <button onclick="emailStudent({{ $student->id }})" class="text-blue-600 hover:text-blue-800" title="Email Student">
                                            <i class="fas fa-envelope"></i>
                                        </button>
                                        <button onclick="viewStudentDetails({{ $student->id }})" class="text-gray-600 hover:text-gray-800" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button onclick="addComment({{ $student->id }})" class="text-green-600 hover:text-green-800" title="Add Comment">
                                            <i class="fas fa-comment"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Analytics View -->
            <div id="analyticsView" class="hidden space-y-6">
                <!-- Analytics Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <!-- Class Average -->
                    <div class="stats-card bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Class Average</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $classAvg ? number_format($classAvg, 1) : '0.0' }}%</p>
                                <p class="text-xs text-green-600">
                                    <i class="fas fa-arrow-up mr-1"></i>{{ isset($classTrend['change']) ? $classTrend['change'] : '+0.0' }}% from last week
                                </p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Highest Grade -->
                    <div class="stats-card bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Highest Grade</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $highestGrade ? number_format($highestGrade['grade'], 1) : '0.0' }}%</p>
                                <p class="text-xs text-gray-500">{{ $highestGrade ? $highestGrade['student_name'] : 'N/A' }}</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-trophy text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Students at Risk -->
                    <div class="stats-card bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Students at Risk</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $studentsAtRisk->count() }}</p>
                                <p class="text-xs text-red-600">Below 60%</p>
                            </div>
                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Latest Assignment Average -->
                    <div class="stats-card bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Assignment Avg</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $latestAssignmentAvg ? number_format($latestAssignmentAvg, 1) : '0.0' }}%</p>
                                <p class="text-xs text-gray-500">Latest assignment</p>
                            </div>
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-tasks text-purple-600 text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Grade Distribution Chart -->
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Grade Distribution</h3>
                        <div class="chart-container">
                            <canvas id="gradeDistributionChart"></canvas>
                        </div>
                    </div>

                    <!-- Performance Trend Chart -->
                    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Performance Trend</h3>
                        <div class="chart-container">
                            <canvas id="performanceTrendChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Assignment Analysis -->
                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Assignment Analysis</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left py-3 px-4 font-medium text-gray-600">Assignment</th>
                                    <th class="text-center py-3 px-4 font-medium text-gray-600">Average</th>
                                    <th class="text-center py-3 px-4 font-medium text-gray-600">Median</th>
                                    <th class="text-center py-3 px-4 font-medium text-gray-600">Std Dev</th>
                                    <th class="text-center py-3 px-4 font-medium text-gray-600">Difficulty</th>
                                    <th class="text-center py-3 px-4 font-medium text-gray-600">Submissions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assignmentAnalysis as $analysis)
                                <tr class="border-b border-gray-100">
                                    <td class="py-3 px-4 font-medium text-gray-900">{{ $analysis['name'] ?? 'Assignment' }}</td>
                                    <td class="py-3 px-4 text-center">{{ isset($analysis['avg']) ? number_format($analysis['avg'], 1) : 'N/A' }}%</td>
                                    <td class="py-3 px-4 text-center">{{ isset($analysis['median']) ? number_format($analysis['median'], 1) : 'N/A' }}%</td>
                                    <td class="py-3 px-4 text-center">{{ isset($analysis['stdDev']) ? number_format($analysis['stdDev'], 1) : 'N/A' }}</td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="px-2 py-1 rounded-full text-xs 
                                        @if(isset($analysis['difficulty']))
                                            @if($analysis['difficulty'] === 'Easy') bg-green-100 text-green-800
                                            @elseif($analysis['difficulty'] === 'Medium') bg-yellow-100 text-yellow-800
                                            @elseif($analysis['difficulty'] === 'Hard') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800
                                            @endif
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                            {{ $analysis['difficulty'] ?? 'Unknown' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-center">{{ $analysis['submissions'] ?? 'N/A' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Laravel data passed to JavaScript
        const laravelData = {
            students: @json($students),
            assignments: @json($assignments),
            courses: @json($courses),
            classAvg: {
                {
                    $classAvg ?? 0
                }
            },
            gradeDistribution: @json($gradeDistribution),
            performanceTrend: @json($performanceTrend)
        };

        let currentView = 'table';
        let selectedStudents = [];

        // Initialize charts
        function initializeCharts() {
            // Grade Distribution Chart
            const gradeCtx = document.getElementById('gradeDistributionChart');
            if (gradeCtx) {
                new Chart(gradeCtx, {
                    type: 'doughnut',
                    data: {
                        labels: @json($gradeDistribution['labels']),
                        datasets: [{
                            data: @json($gradeDistribution['values']),
                            backgroundColor: [
                                '#10b981', '#3b82f6', '#f59e0b', '#ef4444',
                                '#8b5cf6', '#06b6d4', '#f97316', '#84cc16'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            }

            // Performance Trend Chart
            const trendCtx = document.getElementById('performanceTrendChart');
            if (trendCtx) {
                new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: @json($performanceTrend['labels']),
                        datasets: [{
                            label: 'Class Average',
                            data: @json($performanceTrend['values']),
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });
            }
        }

        // Filter functions
        function filterStudents() {
            const searchTerm = document.getElementById('studentSearch').value.toLowerCase();
            const rows = document.querySelectorAll('.student-row');

            rows.forEach(row => {
                const studentName = row.querySelector('.student-name').textContent.toLowerCase();
                const studentEmail = row.querySelector('.student-email').textContent.toLowerCase();

                if (studentName.includes(searchTerm) || studentEmail.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function filterByGrade() {
            // Implement grade filtering logic
            updateActiveFilters();
        }

        function updateActiveFilters() {
            const activeFilters = document.getElementById('activeFilters');
            const filters = [];

            const search = document.getElementById('studentSearch').value;
            const grade = document.getElementById('gradeFilter').value;

            if (search) filters.push(`Search: "${search}"`);
            if (grade) filters.push(`Grade: ${grade}`);

            if (filters.length > 0) {
                activeFilters.style.display = 'flex';
                activeFilters.innerHTML = filters.map(filter =>
                    `<span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">${filter}</span>`
                ).join('');
            } else {
                activeFilters.style.display = 'none';
            }
        }

        // View toggle
        function toggleView(view) {
            currentView = view;
            if (view === 'table') {
                document.getElementById('tableView').classList.remove('hidden');
                document.getElementById('analyticsView').classList.add('hidden');
                document.getElementById('tableViewBtn').className = 'filter-badge text-white px-3 py-2 rounded-lg text-sm font-medium';
                document.getElementById('analyticsViewBtn').className = 'bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors';
            } else {
                document.getElementById('tableView').classList.add('hidden');
                document.getElementById('analyticsView').classList.remove('hidden');
                document.getElementById('analyticsViewBtn').className = 'filter-badge text-white px-3 py-2 rounded-lg text-sm font-medium';
                document.getElementById('tableViewBtn').className = 'bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors';
                initializeCharts();
            }
        }

        // Student selection
        function toggleSelectAll() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.student-checkbox');

            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
                toggleStudentSelection(parseInt(checkbox.value), false);
            });
        }

        function toggleStudentSelection(studentId, updateSelectAll = true) {
            if (selectedStudents.includes(studentId)) {
                selectedStudents = selectedStudents.filter(id => id !== studentId);
            } else {
                selectedStudents.push(studentId);
            }

            if (updateSelectAll) {
                const selectAll = document.getElementById('selectAll');
                const visibleCheckboxes = document.querySelectorAll('.student-checkbox:not([style*="display: none"])');
                selectAll.checked = selectedStudents.length === visibleCheckboxes.length;
            }
        }

        // Grade update function
        function updateGrade(studentId, assignmentId, grade) {
            // AJAX call to update grade in database
            fetch('{{ route("gradebook.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        student_id: studentId,
                        assignment_id: assignmentId,
                        grade: grade
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Grade updated successfully');
                    } else {
                        console.error('Failed to update grade');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        // Student action functions
        function emailStudent(studentId) {
            alert(`Email student ${studentId}`);
        }

        function viewStudentDetails(studentId) {
            alert(`View details for student ${studentId}`);
        }

        function addComment(studentId) {
            alert(`Add comment for student ${studentId}`);
        }

        function exportGrades() {
            alert('Export grades functionality');
        }

        function toggleBulkActions() {
            alert('Bulk actions functionality');
        }

        function sortBy(column) {
            alert(`Sort by ${column}`);
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Set initial view
            toggleView('table');
        });
    </script>
</body>

</html>

.grade-input:focus {
border-color: #3b82f6;
background: white;
outline: none;
}

.student-row:hover {
background-color: #f8fafc;
}

.grade-a {
background-color: #dcfce7;
color: #166534;
}

.grade-b {
background-color: #dbeafe;
color: #1e40af;
}

.grade-c {
background-color: #fef3c7;
color: #92400e;
}

.grade-d {
background-color: #fed7aa;
color: #c2410c;
}

.grade-f {
background-color: #fecaca;
color: #dc2626;
}

.assignment-header {
writing-mode: vertical-rl;
text-orientation: mixed;
min-width: 80px;
height: 120px;
}

.sticky-column {
position: sticky;
left: 0;
background: white;
z-index: 10;
box-shadow: 2px 0 4px rgba(0, 0, 0, 0.1);
}

.sticky-header {
position: sticky;
top: 0;
background: white;
z-index: 20;
box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.chart-container {
position: relative;
height: 300px;
}

.stats-card {
transition: all 0.3s ease;
}

.stats-card:hover {
transform: translateY(-2px);
box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.filter-badge {
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.grade-trend-up {
color: #10b981;
}

.grade-trend-down {
color: #ef4444;
}

.assignment-category {
border-left: 4px solid;
}

.category-exam {
border-left-color: #dc2626;
}

.category-quiz {
border-left-color: #f59e0b;
}

.category-homework {
border-left-color: #3b82f6;
}

.category-project {
border-left-color: #10b981;
}

.category-participation {
border-left-color: #8b5cf6;
}
</style>
</head>

<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <!-- Back Arrow -->
                    <button onclick="history.back()" class="mr-4 p-2 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition-colors">
                        <i class="fas fa-arrow-left text-lg"></i>
                    </button>

                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-chart-line text-white text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <span class="text-lg font-bold text-gray-800">Gradebook</span>
                        <p class="text-xs text-gray-500 -mt-1">Data Structures & Algorithms - Fall 2024</p>
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Quick Stats -->
                    <div class="flex items-center space-x-6 text-sm">
                        <div class="text-center">
                            <div class="font-bold text-gray-800">{{ $students->count() }}</div>
                            <div class="text-gray-500">Students</div>
                        </div>
                        <div class="text-center">
                            <div class="font-bold text-gray-800">{{ $assignments->count() }}</div>
                            <div class="text-gray-500">Assignments</div>
                        </div>
                        <div class="text-center">
                            <div class="font-bold text-green-600">{{ $classAvg ? number_format($classAvg, 1) : '0.0' }}%</div>
                            <div class="text-gray-500">Class Avg</div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2 items-center">
                        <!-- Save Status -->
                        <div id="saveStatus" class="text-sm text-gray-600 mr-3"></div>

                        <button onclick="exportGrades()" class="bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition-colors">
                            <i class="fas fa-download mr-2"></i>Export
                        </button>
                        <button onclick="showAddAssignment()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-indigo-700 transition-colors">
                            <i class="fas fa-plus mr-2"></i>Add Assignment
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Controls -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <!-- Search Students -->
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="studentSearch" placeholder="Search students..."
                            class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 w-64"
                            oninput="filterStudents()">
                    </div>

                    <!-- Category Filter -->
                    <select id="categoryFilter" onchange="filterByCategory()"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                        <option value="">All Categories</option>
                        <option value="exam">Exams</option>
                        <option value="quiz">Quizzes</option>
                        <option value="homework">Homework</option>
                        <option value="project">Projects</option>
                        <option value="participation">Participation</option>
                    </select>

                    <!-- Grade Range Filter -->
                    <select id="gradeFilter" onchange="filterByGrade()"
                        class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                        <option value="">All Grades</option>
                        <option value="A">A (90-100%)</option>
                        <option value="B">B (80-89%)</option>
                        <option value="C">C (70-79%)</option>
                        <option value="D">D (60-69%)</option>
                        <option value="F">F (Below 60%)</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <!-- View Options -->
                    <button onclick="toggleView('table')" id="tableViewBtn" class="filter-badge text-white px-3 py-2 rounded-lg text-sm font-medium">
                        <i class="fas fa-table mr-1"></i>Table
                    </button>
                    <button onclick="toggleView('analytics')" id="analyticsViewBtn" class="bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors">
                        <i class="fas fa-chart-bar mr-1"></i>Analytics
                    </button>

                    <!-- Bulk Actions -->
                    <div class="relative">
                        <button onclick="toggleBulkActions()" class="bg-yellow-600 text-white px-3 py-2 rounded-lg text-sm font-medium hover:bg-yellow-700 transition-colors">
                            <i class="fas fa-edit mr-1"></i>Bulk Edit
                        </button>
                    </div>
                </div>
            </div>

            <!-- Active Filters -->
            <div id="activeFilters" class="mt-3 flex-wrap gap-2 hidden">
                <!-- Active filter badges will appear here -->
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
        <!-- Table View -->
        <div id="tableView" class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
            <!-- Assignment Categories Summary -->
            <div class="p-4 bg-gray-50 border-b border-gray-200">
                <div class="flex flex-wrap gap-4">
                    <div class="assignment-category category-exam bg-white px-3 py-2 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Exams (40%)</span>
                        <span class="text-xs text-gray-500 ml-2">3 assignments</span>
                    </div>
                    <div class="assignment-category category-quiz bg-white px-3 py-2 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Quizzes (25%)</span>
                        <span class="text-xs text-gray-500 ml-2">6 assignments</span>
                    </div>
                    <div class="assignment-category category-homework bg-white px-3 py-2 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Homework (20%)</span>
                        <span class="text-xs text-gray-500 ml-2">4 assignments</span>
                    </div>
                    <div class="assignment-category category-project bg-white px-3 py-2 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Projects (10%)</span>
                        <span class="text-xs text-gray-500 ml-2">1 assignment</span>
                    </div>
                    <div class="assignment-category category-participation bg-white px-3 py-2 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Participation (5%)</span>
                        <span class="text-xs text-gray-500 ml-2">1 assignment</span>
                    </div>
                </div>
            </div>

            <!-- Gradebook Table -->
            <div class="overflow-x-auto">
                <table class="gradebook-table w-full">
                    <thead class="sticky-header bg-gray-100">
                        <tr>
                            <th class="sticky-column px-4 py-3 text-left font-semibold text-gray-700 min-w-48">
                                <div class="flex items-center">
                                    <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="mr-2">
                                    Student Name
                                    <button onclick="sortBy('name')" class="ml-2 text-gray-400 hover:text-gray-600">
                                        <i class="fas fa-sort"></i>
                                    </button>
                                </div>
                            </th>

                            <!-- Exam Columns -->
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-red-50">
                                <div class="assignment-header">
                                    <div class="transform rotate-180">Midterm Exam</div>
                                    <div class="text-xs text-gray-500 mt-1">100pts</div>
                                </div>
                            </th>
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-red-50">
                                <div class="assignment-header">
                                    <div class="transform rotate-180">Final Exam</div>
                                    <div class="text-xs text-gray-500 mt-1">150pts</div>
                                </div>
                            </th>

                            <!-- Quiz Columns -->
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-yellow-50">
                                <div class="assignment-header">
                                    <div class="transform rotate-180">Quiz 1</div>
                                    <div class="text-xs text-gray-500 mt-1">25pts</div>
                                </div>
                            </th>
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-yellow-50">
                                <div class="assignment-header">
                                    <div class="transform rotate-180">Quiz 2</div>
                                    <div class="text-xs text-gray-500 mt-1">25pts</div>
                                </div>
                            </th>
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-yellow-50">
                                <div class="assignment-header">
                                    <div class="transform rotate-180">Quiz 3</div>
                                    <div class="text-xs text-gray-500 mt-1">25pts</div>
                                </div>
                            </th>

                            <!-- Homework Columns -->
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-blue-50">
                                <div class="assignment-header">
                                    <div class="transform rotate-180">HW 1</div>
                                    <div class="text-xs text-gray-500 mt-1">50pts</div>
                                </div>
                            </th>
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-blue-50">
                                <div class="assignment-header">
                                    <div class="transform rotate-180">HW 2</div>
                                    <div class="text-xs text-gray-500 mt-1">50pts</div>
                                </div>
                            </th>

                            <!-- Project Column -->
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-green-50">
                                <div class="assignment-header">
                                    <div class="transform rotate-180">Final Project</div>
                                    <div class="text-xs text-gray-500 mt-1">200pts</div>
                                </div>
                            </th>

                            <!-- Overall Grade -->
                            <th class="grade-cell px-4 py-3 text-center font-semibold text-gray-700 bg-indigo-50 min-w-24">
                                <div class="flex flex-col items-center">
                                    <span>Overall</span>
                                    <span class="text-xs text-gray-500">Grade</span>
                                    <button onclick="sortBy('overall')" class="mt-1 text-gray-400 hover:text-gray-600">
                                        <i class="fas fa-sort"></i>
                                    </button>
                                </div>
                            </th>

                            <!-- Actions -->
                            <th class="px-4 py-3 text-center font-semibold text-gray-700 min-w-32">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="gradebookBody">
                        @foreach($students as $student)
                        <tr class="student-row border-b border-gray-100" data-student-id="{{ $student->id }}">
                            <td class="sticky-column px-4 py-3">
                                <div class="flex items-center">
                                    <input type="checkbox" class="student-checkbox mr-3" value="{{ $student->id }}" onchange="toggleStudentSelection({{ $student->id }})">
                                    <div>
                                        <div class="font-medium text-gray-900 student-name">{{ $student->name }}</div>
                                        <div class="text-sm text-gray-500 student-email">{{ $student->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Grade Input Columns -->
                            <td class="grade-cell text-center px-2 py-3">
                                @php
                                $midtermGrade = $grades->where('student_id', $student->id)->where('assignment_type', 'midterm')->first();
                                @endphp
                                <input type="number" class="grade-input" placeholder="-"
                                    value="{{ $midtermGrade ? $midtermGrade->grade : '' }}"
                                    min="0" max="100"
                                    onchange="updateGrade({{ $student->id }}, 'midterm', this.value)">
                            </td>
                            <td class="grade-cell text-center px-2 py-3">
                                @php
                                $finalGrade = $grades->where('student_id', $student->id)->where('assignment_type', 'final')->first();
                                @endphp
                                <input type="number" class="grade-input" placeholder="-"
                                    value="{{ $finalGrade ? $finalGrade->grade : '' }}"
                                    min="0" max="150"
                                    onchange="updateGrade({{ $student->id }}, 'final', this.value)">
                            </td>
                            <td class="grade-cell text-center px-2 py-3">
                                @php
                                $quiz1Grade = $grades->where('student_id', $student->id)->where('assignment_type', 'quiz1')->first();
                                @endphp
                                <input type="number" class="grade-input" placeholder="-"
                                    value="{{ $quiz1Grade ? $quiz1Grade->grade : '' }}"
                                    min="0" max="25"
                                    onchange="updateGrade({{ $student->id }}, 'quiz1', this.value)">
                            </td>
                            <td class="grade-cell text-center px-2 py-3">
                                @php
                                $quiz2Grade = $grades->where('student_id', $student->id)->where('assignment_type', 'quiz2')->first();
                                @endphp
                                <input type="number" class="grade-input" placeholder="-"
                                    value="{{ $quiz2Grade ? $quiz2Grade->grade : '' }}"
                                    min="0" max="25"
                                    onchange="updateGrade({{ $student->id }}, 'quiz2', this.value)">
                            </td>
                            <td class="grade-cell text-center px-2 py-3">
                                @php
                                $quiz3Grade = $grades->where('student_id', $student->id)->where('assignment_type', 'quiz3')->first();
                                @endphp
                                <input type="number" class="grade-input" placeholder="-"
                                    value="{{ $quiz3Grade ? $quiz3Grade->grade : '' }}"
                                    min="0" max="25"
                                    onchange="updateGrade({{ $student->id }}, 'quiz3', this.value)">
                            </td>
                            <td class="grade-cell text-center px-2 py-3">
                                @php
                                $hw1Grade = $grades->where('student_id', $student->id)->where('assignment_type', 'hw1')->first();
                                @endphp
                                <input type="number" class="grade-input" placeholder="-"
                                    value="{{ $hw1Grade ? $hw1Grade->grade : '' }}"
                                    min="0" max="50"
                                    onchange="updateGrade({{ $student->id }}, 'hw1', this.value)">
                            </td>
                            <td class="grade-cell text-center px-2 py-3">
                                @php
                                $hw2Grade = $grades->where('student_id', $student->id)->where('assignment_type', 'hw2')->first();
                                @endphp
                                <input type="number" class="grade-input" placeholder="-"
                                    value="{{ $hw2Grade ? $hw2Grade->grade : '' }}"
                                    min="0" max="50"
                                    onchange="updateGrade({{ $student->id }}, 'hw2', this.value)">
                            </td>
                            <td class="grade-cell text-center px-2 py-3">
                                @php
                                $projectGrade = $grades->where('student_id', $student->id)->where('assignment_type', 'project')->first();
                                @endphp
                                <input type="number" class="grade-input" placeholder="-"
                                    value="{{ $projectGrade ? $projectGrade->grade : '' }}"
                                    min="0" max="200"
                                    onchange="updateGrade({{ $student->id }}, 'project', this.value)">
                            </td>

                            <td class="text-center px-4 py-3">
                                @php
                                $overallGrade = $overallGrades->where('student_id', $student->id)->first();
                                $overall = $overallGrade ? $overallGrade->overall_grade : 0;
                                @endphp
                                <div class="flex items-center justify-center">
                                    <span class="font-bold overall-grade {{ getGradeClass($overall) }}">{{ number_format($overall, 1) }}%</span>
                                    <span class="ml-2 text-xs text-gray-500">
                                        <i class="fas fa-minus"></i>
                                    </span>
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center space-x-2">
                                    <button onclick="emailStudent({{ $student->id }})" class="text-blue-600 hover:text-blue-800" title="Email Student">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                    <button onclick="viewStudentDetails({{ $student->id }})" class="text-gray-600 hover:text-gray-800" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button onclick="addComment({{ $student->id }})" class="text-green-600 hover:text-green-800" title="Add Comment">
                                        <i class="fas fa-comment"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Analytics View -->
        <div id="analyticsView" class="hidden space-y-6">
            <!-- Class Performance Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="stats-card bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Class Average</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $classAvg ? number_format($classAvg, 1) : '0.0' }}%</p>
                            <p class="text-xs text-green-600 grade-trend-up">
                                <i class="fas fa-arrow-up mr-1"></i>{{ isset($classTrend['change']) ? $classTrend['change'] : '+0.0' }}% from last week
                            </p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stats-card bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Highest Grade</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $highestGrade ? number_format($highestGrade['grade'], 1) : '0.0' }}%</p>
                            <p class="text-xs text-gray-500">{{ $highestGrade ? $highestGrade['student_name'] : 'N/A' }}</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-trophy text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stats-card bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Students at Risk</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $studentsAtRisk->count() }}</p>
                            <p class="text-xs text-red-600">Below 60%</p>
                        </div>
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stats-card bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Assignment Avg</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $latestAssignmentAvg ? number_format($latestAssignmentAvg, 1) : '0.0' }}%</p>
                            <p class="text-xs text-gray-500">Latest assignment</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-tasks text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Grade Distribution</h3>
                    <div class="chart-container">
                        <canvas id="gradeDistributionChart"></canvas>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Assignment Performance Trends</h3>
                    <div class="chart-container">
                        <canvas id="performanceTrendChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Detailed Analytics -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Assignment Analysis</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 font-semibold text-gray-700">Assignment</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-700">Average</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-700">Median</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-700">Std Dev</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-700">Difficulty</th>
                                <th class="text-center py-3 px-4 font-semibold text-gray-700">Submissions</th>
                            </tr>
                        </thead>
                        <tbody id="assignmentAnalysis">
                            @foreach($assignmentAnalysis as $analysis)
                            <tr class="border-b border-gray-100">
                                <td class="py-3 px-4 font-medium text-gray-900">{{ $analysis['name'] ?? 'Assignment' }}</td>
                                <td class="py-3 px-4 text-center">{{ isset($analysis['avg']) ? number_format($analysis['avg'], 1) : 'N/A' }}%</td>
                                <td class="py-3 px-4 text-center">{{ isset($analysis['median']) ? number_format($analysis['median'], 1) : 'N/A' }}%</td>
                                <td class="py-3 px-4 text-center">{{ isset($analysis['stdDev']) ? number_format($analysis['stdDev'], 1) : 'N/A' }}</td>
                                <td class="py-3 px-4 text-center">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                        @if(isset($analysis['difficulty']))
                                            @if($analysis['difficulty'] === 'Easy') bg-green-100 text-green-800
                                            @elseif($analysis['difficulty'] === 'Medium') bg-yellow-100 text-yellow-800
                                            @elseif($analysis['difficulty'] === 'Hard') bg-red-100 text-red-800
                                            @else bg-gray-100 text-gray-800
                                            @endif
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        {{ $analysis['difficulty'] ?? 'Unknown' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-center">{{ $analysis['submissions'] ?? 'N/A' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Assignment Modal -->
    <div id="addAssignmentModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl shadow-2xl max-w-md w-full">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-xl font-bold text-gray-800">Add New Assignment</h3>
                </div>
                <div class="p-6">
                    <form id="addAssignmentForm">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Assignment Name</label>
                                <input type="text" id="assignmentName" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                                <select id="assignmentCategory" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                                    <option value="">Select Category</option>
                                    <option value="exam">Exam</option>
                                    <option value="quiz">Quiz</option>
                                    <option value="homework">Homework</option>
                                    <option value="project">Project</option>
                                    <option value="participation">Participation</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Total Points</label>
                                <input type="number" id="assignmentPoints" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Due Date</label>
                                <input type="date" id="assignmentDueDate" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                            </div>
                        </div>
                        <div class="flex gap-4 mt-6">
                            <button type="button" onclick="closeAddAssignment()" class="flex-1 bg-gray-600 text-white py-2 px-4 rounded-lg font-medium hover:bg-gray-700 transition-colors">
                                Cancel
                            </button>
                            <button type="submit" class="flex-1 bg-indigo-600 text-white py-2 px-4 rounded-lg font-medium hover:bg-indigo-700 transition-colors">
                                Add Assignment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // JavaScript for UI interactivity only - all data comes from backend
        let filteredStudents = []; // Will be populated from DOM
        let currentView = 'table';
        let selectedStudents = [];

        // Initialize the gradebook
        function initializeGradebook() {
            renderGradebookTable();
            initializeCharts();
            renderAssignmentAnalysis();
        }

        function renderGradebookTable() {
            // Gradebook table is now rendered directly from backend data
            // This function is kept for compatibility but does nothing
        }

        function calculateOverallGrade(grades) {
            // Weighted calculation: Exams 40%, Quizzes 25%, Homework 20%, Projects 10%, Participation 5%
            const weights = {
                exams: 0.40,
                quizzes: 0.25,
                homework: 0.20,
                projects: 0.10,
                participation: 0.05
            };

            let examAvg = 0,
                examCount = 0;
            if (grades.midterm) {
                examAvg += grades.midterm;
                examCount++;
            }
            if (grades.final) {
                examAvg += (grades.final / 150) * 100;
                examCount++;
            }
            if (examCount > 0) examAvg /= examCount;

            let quizAvg = 0,
                quizCount = 0;
            if (grades.quiz1) {
                quizAvg += (grades.quiz1 / 25) * 100;
                quizCount++;
            }
            if (grades.quiz2) {
                quizAvg += (grades.quiz2 / 25) * 100;
                quizCount++;
            }
            if (grades.quiz3) {
                quizAvg += (grades.quiz3 / 25) * 100;
                quizCount++;
            }
            if (quizCount > 0) quizAvg /= quizCount;

            let hwAvg = 0,
                hwCount = 0;
            if (grades.hw1) {
                hwAvg += (grades.hw1 / 50) * 100;
                hwCount++;
            }
            if (grades.hw2) {
                hwAvg += (grades.hw2 / 50) * 100;
                hwCount++;
            }
            if (hwCount > 0) hwAvg /= hwCount;

            let projectAvg = 0;
            if (grades.project) projectAvg = (grades.project / 200) * 100;

            return (examAvg * weights.exams) + (quizAvg * weights.quizzes) +
                (hwAvg * weights.homework) + (projectAvg * weights.projects) +
                (85 * weights.participation); // Assuming 85% participation
        }

        function getGradeClass(grade) {
            if (grade >= 90) return 'grade-a';
            if (grade >= 80) return 'grade-b';
            if (grade >= 70) return 'grade-c';
            if (grade >= 60) return 'grade-d';
            return 'grade-f';
        }

        function getGradeTrend(studentId) {
            // Grade trend data should come from backend
            return {
                class: 'text-gray-500',
                icon: 'fa-minus',
                text: 'No change'
            };

            function updateGrade(studentId, assignment, value) {
                // Show saving indicator
                document.getElementById('saveStatus').textContent = 'Saving...';

                // Send AJAX request to save grade
                fetch('/gradebook/update-grade', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            student_id: studentId,
                            assignment: assignment,
                            grade: value
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('saveStatus').textContent = 'Auto-saved';
                            // Update overall grade if provided
                            if (data.overall_grade) {
                                const overallCell = document.querySelector(`tr[data-student-id="${studentId}"] .overall-grade`);
                                if (overallCell) {
                                    overallCell.textContent = data.overall_grade + '%';
                                }
                            }
                        } else {
                            document.getElementById('saveStatus').textContent = 'Save failed';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        document.getElementById('saveStatus').textContent = 'Save failed';
                    });

                // Clear status after 3 seconds
                setTimeout(() => {
                    document.getElementById('saveStatus').textContent = '';
                }, 3000);
            }

            // Filter functions
            function filterStudents() {
                const searchTerm = document.getElementById('studentSearch').value.toLowerCase();
                const rows = document.querySelectorAll('#gradebookTableBody tr');

                rows.forEach(row => {
                    const studentName = row.querySelector('.student-name')?.textContent.toLowerCase() || '';
                    const studentEmail = row.querySelector('.student-email')?.textContent.toLowerCase() || '';

                    if (studentName.includes(searchTerm) || studentEmail.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
                updateActiveFilters();
            }

            function filterByCategory() {
                const category = document.getElementById('categoryFilter').value;
                // This would filter assignments by category in a real implementation
                updateActiveFilters();
            }

            function filterByGrade() {
                const gradeRange = document.getElementById('gradeFilter').value;
                if (!gradeRange) {
                    filteredStudents = [...students];
                } else {
                    filteredStudents = students.filter(student => {
                        const overall = calculateOverallGrade(student.grades);
                        switch (gradeRange) {
                            case 'A':
                                return overall >= 90;
                            case 'B':
                                return overall >= 80 && overall < 90;
                            case 'C':
                                return overall >= 70 && overall < 80;
                            case 'D':
                                return overall >= 60 && overall < 70;
                            case 'F':
                                return overall < 60;
                            default:
                                return true;
                        }
                    });
                }
                renderGradebookTable();
                updateActiveFilters();
            }

            function updateActiveFilters() {
                const activeFilters = document.getElementById('activeFilters');
                const filters = [];

                const search = document.getElementById('studentSearch').value;
                const category = document.getElementById('categoryFilter').value;
                const grade = document.getElementById('gradeFilter').value;

                if (search) filters.push(`Search: "${search}"`);
                if (category) filters.push(`Category: ${category}`);
                if (grade) filters.push(`Grade: ${grade}`);

                if (filters.length > 0) {
                    activeFilters.classList.remove('hidden');
                    activeFilters.classList.add('flex');
                    activeFilters.innerHTML = filters.map(filter =>
                        `<span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm">${filter}</span>`
                    ).join('');
                } else {
                    activeFilters.classList.remove('flex');
                    activeFilters.classList.add('hidden');
                }
            }

            // View toggle
            function toggleView(view) {
                currentView = view;

                if (view === 'table') {
                    document.getElementById('tableView').classList.remove('hidden');
                    document.getElementById('analyticsView').classList.add('hidden');
                    document.getElementById('tableViewBtn').className = 'filter-badge text-white px-3 py-2 rounded-lg text-sm font-medium';
                    document.getElementById('analyticsViewBtn').className = 'bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors';
                } else {
                    document.getElementById('tableView').classList.add('hidden');
                    document.getElementById('analyticsView').classList.remove('hidden');
                    document.getElementById('analyticsViewBtn').className = 'filter-badge text-white px-3 py-2 rounded-lg text-sm font-medium';
                    document.getElementById('tableViewBtn').className = 'bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors';
                    updateCharts();
                }
            }

            // Charts
            function initializeCharts() {
                // Grade Distribution Chart - using backend data
                const gradeCtx = document.getElementById('gradeDistributionChart').getContext('2d');
                new Chart(gradeCtx, {
                    type: 'doughnut',
                    data: {
                        labels: @json($gradeDistribution['labels']),
                        datasets: [{
                            data: @json($gradeDistribution['values']),
                            backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#f97316', '#ef4444'],
                            borderWidth: 2,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });

                // Performance Trend Chart - using backend data
                const trendCtx = document.getElementById('performanceTrendChart').getContext('2d');
                new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: @json($performanceTrend['labels']),
                        datasets: [{
                            label: 'Class Average',
                            data: @json($performanceTrend['values']),
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100
                            }
                        }
                    }
                });
            }

            function updateCharts() {
                // Update charts with current data
                // This would recalculate and update the chart data
            }

            function renderAssignmentAnalysis() {
                // Assignment analysis is now rendered directly from backend data
                // This function is kept for compatibility but does nothing
            }

            function getDifficultyClass(difficulty) {
                switch (difficulty) {
                    case 'Easy':
                        return 'bg-green-100 text-green-800';
                    case 'Medium':
                        return 'bg-yellow-100 text-yellow-800';
                    case 'Hard':
                        return 'bg-red-100 text-red-800';
                    default:
                        return 'bg-gray-100 text-gray-800';
                }
            }

            // Student selection
            function toggleSelectAll() {
                const selectAll = document.getElementById('selectAll');
                const checkboxes = document.querySelectorAll('.student-checkbox');

                checkboxes.forEach(checkbox => {
                    checkbox.checked = selectAll.checked;
                    toggleStudentSelection(parseInt(checkbox.value), false);
                });
            }

            function toggleStudentSelection(studentId, updateSelectAll = true) {
                if (selectedStudents.includes(studentId)) {
                    selectedStudents = selectedStudents.filter(id => id !== studentId);
                } else {
                    selectedStudents.push(studentId);
                }

                if (updateSelectAll) {
                    const selectAll = document.getElementById('selectAll');
                    selectAll.checked = selectedStudents.length === filteredStudents.length;
                }
            }

            // Actions
            function exportGrades() {
                alert('📊 Exporting gradebook data...\n\n✅ CSV file will be downloaded\n📧 Email copy sent to instructor\n📋 Includes all current grades and statistics');
            }

            function showAddAssignment() {
                document.getElementById('addAssignmentModal').classList.remove('hidden');
            }

            function closeAddAssignment() {
                document.getElementById('addAssignmentModal').classList.add('hidden');
                document.getElementById('addAssignmentForm').reset();
            }

            function emailStudent(studentId) {
                // Find student name from DOM
                const studentRow = document.querySelector(`tr[data-student-id="${studentId}"]`);
                const studentName = studentRow ? studentRow.querySelector('.student-name')?.textContent : 'Student';
                alert(`📧 Composing email to ${studentName}\n\n✉️ Grade notification ready\n📊 Current grade will be calculated from backend\n📝 Add personal message and send`);
            }

            function viewStudentDetails(studentId) {
                // Find student info from DOM
                const studentRow = document.querySelector(`tr[data-student-id="${studentId}"]`);
                const studentName = studentRow ? studentRow.querySelector('.student-name')?.textContent : 'Student';
                const studentEmail = studentRow ? studentRow.querySelector('.student-email')?.textContent : 'N/A';
                alert(`👤 Student Details: ${studentName}\n\n📊 Overall Grade: Will be calculated from backend\n📧 Email: ${studentEmail}\n📈 Recent Performance: Improving\n📝 Comments: Active participant\n🎯 Recommendations: Continue current pace`);
            }

            function addComment(studentId) {
                // Find student name from DOM
                const studentRow = document.querySelector(`tr[data-student-id="${studentId}"]`);
                const studentName = studentRow ? studentRow.querySelector('.student-name')?.textContent : 'Student';
                const comment = prompt(`Add comment for ${studentName}:`);
                if (comment) {
                    alert(`💬 Comment added for ${studentName}:\n"${comment}"\n\n✅ Saved to student record\n📧 Student will be notified`);
                }
            }

            function sortBy(column) {
                // Implement sorting functionality
                alert(`🔄 Sorting by ${column}...`);
            }

            function toggleBulkActions() {
                if (selectedStudents.length === 0) {
                    alert('⚠️ Please select students first');
                    return;
                }

                alert(`🔧 Bulk Actions for ${selectedStudents.length} students:\n\n📧 Send grade notifications\n📊 Apply grade curve\n📝 Add bulk comments\n📋 Export selected data`);
            }

            // Form submission
            document.getElementById('addAssignmentForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const name = document.getElementById('assignmentName').value;
                const category = document.getElementById('assignmentCategory').value;
                const points = document.getElementById('assignmentPoints').value;
                const dueDate = document.getElementById('assignmentDueDate').value;

                alert(`✅ Assignment Added Successfully!\n\n📝 Name: ${name}\n📂 Category: ${category}\n🎯 Points: ${points}\n📅 Due: ${dueDate}\n\n🔄 Gradebook will be updated`);

                closeAddAssignment();
            });

            // Initialize on page load
            document.addEventListener('DOMContentLoaded', initializeGradebook);
    </script>
    <script>
        (function() {
            function c() {
                var b = a.contentDocument || a.contentWindow.document;
                if (b) {
                    var d = b.createElement('script');
                    d.innerHTML = "window.__CF$cv$params={r:'95cf1867420a4e9f',t:'MTc1MjE0MDM4MS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
                    b.getElementsByTagName('head')[0].appendChild(d)
                }
            }
            if (document.body) {
                var a = document.createElement('iframe');
                a.height = 1;
                a.width = 1;
                a.style.position = 'absolute';
                a.style.top = 0;
                a.style.left = 0;
                a.style.border = 'none';
                a.style.visibility = 'hidden';
                document.body.appendChild(a);
                if ('loading' !== document.readyState) c();
                else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c);
                else {
                    var e = document.onreadystatechange || function() {};
                    document.onreadystatechange = function(b) {
                        e(b);
                        'loading' !== document.readyState && (document.onreadystatechange = e, c())
                    }
                }
            }
        })();
    </script>
</body>

</html>