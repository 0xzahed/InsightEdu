@extends('layouts.dashboard')

@section('title', 'Gradebook')

@section('content')
<style>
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

<div class="px-4 py-8 sm:px-6 lg:px-8">
    <!-- Page Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Gradebook</h1>
                <div class="flex items-center gap-2 mt-1">
                    <select id="courseSelect" onchange="changeCourse()"
                        class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 text-sm font-medium">
                        @if(isset($courses) && $courses->count() > 0)
                        @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                        @else
                        <option value="web">Web Engineering</option>
                        <option value="iot">IoT</option>
                        <option value="software">Software Engineering</option>
                        @endif
                    </select>
                    <p id="courseSession" class="text-sm text-gray-500">- Fall 2024</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-2">
                <!-- Quick Stats -->
                <div class="flex items-center space-x-6 text-sm">
                    <div class="text-center">
                        <div class="font-bold text-gray-800">{{ isset($students) ? $students->count() : '32' }}</div>
                        <div class="text-gray-500">Students</div>
                    </div>
                    <div class="text-center">
                        <div class="font-bold text-gray-800">{{ isset($assignments) ? $assignments->count() : '15' }}</div>
                        <div class="text-gray-500">Assignments</div>
                    </div>
                    <div class="text-center">
                        <div class="font-bold text-green-600">{{ isset($classAvg) ? number_format($classAvg, 1) : '78.5' }}%</div>
                        <div class="text-gray-500">Class Avg</div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <button onclick="exportGrades()"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition-colors">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
            </div>
        </div>
    </div>

    <!-- Filters and Controls -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-3 w-full sm:flex-row sm:items-center sm:gap-4">
                <!-- Search Students -->
                <div class="relative w-full sm:w-auto">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" id="studentSearch" placeholder="Search students..."
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 w-full sm:w-64"
                        oninput="filterStudents()">
                </div>
                <!-- Grade Range Filter -->
                <select id="gradeFilter" onchange="filterByGrade()"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 w-full sm:w-auto">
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
                    class="bg-gradient-to-r from-purple-600 to-purple-700 text-white px-3 py-2 rounded-lg text-sm font-medium w-full sm:w-auto">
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

    <!-- Main Content -->
    <div class="space-y-6">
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
                    <div class="assignment-category category-homework bg-white px-3 py-2 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Assignment (5 marks)</span>
                    </div>
                    <div class="assignment-category category-participation bg-white px-3 py-2 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">Attendance (7 marks)</span>
                    </div>
                    <div class="assignment-category category-project bg-white px-3 py-2 rounded-lg">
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

                            <!-- Exam Columns -->
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-red-50">
                                <div class="assignment-header">
                                    <div class="font-semibold">Midterm</div>
                                    <div class="text-xs text-gray-500">/25</div>
                                </div>
                            </th>
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-red-50">
                                <div class="assignment-header">
                                    <div class="font-semibold">Final</div>
                                    <div class="text-xs text-gray-500">/40</div>
                                </div>
                            </th>

                            <!-- Quiz Columns -->
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-yellow-50">
                                <div class="assignment-header">
                                    <div class="font-semibold">Quiz 1</div>
                                    <div class="text-xs text-gray-500">/15</div>
                                </div>
                            </th>
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-yellow-50">
                                <div class="assignment-header">
                                    <div class="font-semibold">Quiz 2</div>
                                    <div class="text-xs text-gray-500">/15</div>
                                </div>
                            </th>
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-yellow-50">
                                <div class="assignment-header">
                                    <div class="font-semibold">Quiz 3</div>
                                    <div class="text-xs text-gray-500">/15</div>
                                </div>
                            </th>

                            <!-- Other Columns -->
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-blue-50">
                                <div class="assignment-header">
                                    <div class="font-semibold">Assignment</div>
                                    <div class="text-xs text-gray-500">/5</div>
                                </div>
                            </th>
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-purple-50">
                                <div class="assignment-header">
                                    <div class="font-semibold">Presentation</div>
                                    <div class="text-xs text-gray-500">/8</div>
                                </div>
                            </th>
                            <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-green-50">
                                <div class="assignment-header">
                                    <div class="font-semibold">Attendance</div>
                                    <div class="text-xs text-gray-500">/7</div>
                                </div>
                            </th>

                            <!-- Actions -->
                            <th class="px-4 py-3 text-center font-semibold text-gray-700 min-w-32">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="gradebookBody">
                        @if(isset($students) && $students->count() > 0)
                        @foreach($students as $student)
                        @php
                        // Get selected course ID (using first course for now, can be enhanced with JavaScript)
                        $selectedCourseId = $courses->first()->id ?? null;

                        // Get existing grades for this student
                        $studentGrades = $grades->where('student_id', $student->id)
                        ->where('course_id', $selectedCourseId)
                        ->keyBy('assignment_type');
                        @endphp
                        <tr class="student-row border-b border-gray-100">
                            <td class="sticky-column px-4 py-3">
                                <div class="flex items-center">
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</div>
                                        <div class="text-sm text-gray-500">{{ $student->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="{{ $student->id }}"
                                    data-course-id="{{ $selectedCourseId }}"
                                    data-assignment-type="midterm"
                                    value="{{ $studentGrades->get('midterm')?->grade ?? '' }}"
                                    min="0" max="25" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="{{ $student->id }}"
                                    data-course-id="{{ $selectedCourseId }}"
                                    data-assignment-type="final"
                                    value="{{ $studentGrades->get('final')?->grade ?? '' }}"
                                    min="0" max="40" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="{{ $student->id }}"
                                    data-course-id="{{ $selectedCourseId }}"
                                    data-assignment-type="quiz1"
                                    value="{{ $studentGrades->get('quiz1')?->grade ?? '' }}"
                                    min="0" max="15" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="{{ $student->id }}"
                                    data-course-id="{{ $selectedCourseId }}"
                                    data-assignment-type="quiz2"
                                    value="{{ $studentGrades->get('quiz2')?->grade ?? '' }}"
                                    min="0" max="15" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="{{ $student->id }}"
                                    data-course-id="{{ $selectedCourseId }}"
                                    data-assignment-type="quiz3"
                                    value="{{ $studentGrades->get('quiz3')?->grade ?? '' }}"
                                    min="0" max="15" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="{{ $student->id }}"
                                    data-course-id="{{ $selectedCourseId }}"
                                    data-assignment-type="assignment"
                                    value="{{ $studentGrades->get('assignment')?->grade ?? '' }}"
                                    min="0" max="5" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="{{ $student->id }}"
                                    data-course-id="{{ $selectedCourseId }}"
                                    data-assignment-type="presentation"
                                    value="{{ $studentGrades->get('presentation')?->grade ?? '' }}"
                                    min="0" max="8" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="{{ $student->id }}"
                                    data-course-id="{{ $selectedCourseId }}"
                                    data-assignment-type="attendance"
                                    value="{{ $studentGrades->get('attendance')?->grade ?? '' }}"
                                    min="0" max="7" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center gap-1">
                                    <button class="text-blue-600 hover:text-blue-800 p-1" title="Email Student">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                    <button class="text-green-600 hover:text-green-800 p-1" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="text-yellow-600 hover:text-yellow-800 p-1" title="Add Comment">
                                        <i class="fas fa-comment"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @else
                        <!-- Sample data if no backend data available -->
                        <tr class="student-row border-b border-gray-100">
                            <td class="sticky-column px-4 py-3">
                                <div class="flex items-center">
                                    <div>
                                        <div class="font-medium text-gray-900">Abu Zahed</div>
                                        <div class="text-sm text-gray-500">abu.zahed@diu.edu.bd</div>
                                    </div>
                                </div>
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="1"
                                    data-assignment-type="midterm"
                                    value="22" min="0" max="25" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="1"
                                    data-assignment-type="final"
                                    value="32" min="0" max="40" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="1"
                                    data-assignment-type="quiz1"
                                    value="12" min="0" max="15" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="1"
                                    data-assignment-type="quiz2"
                                    value="13" min="0" max="15" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="1"
                                    data-assignment-type="quiz3"
                                    value="12" min="0" max="15" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="1"
                                    data-assignment-type="assignment"
                                    value="4" min="0" max="5" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="1"
                                    data-assignment-type="presentation"
                                    value="6" min="0" max="8" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="1"
                                    data-assignment-type="attendance"
                                    value="5" min="0" max="7" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center gap-1">
                                    <button class="text-blue-600 hover:text-blue-800 p-1" title="Email Student">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                    <button class="text-green-600 hover:text-green-800 p-1" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="text-yellow-600 hover:text-yellow-800 p-1" title="Add Comment">
                                        <i class="fas fa-comment"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Sample Row 2 -->
                        <tr class="student-row border-b border-gray-100">
                            <td class="sticky-column px-4 py-3">
                                <div class="flex items-center">
                                    <div>
                                        <div class="font-medium text-gray-900">Nurjahan Akther Mim</div>
                                        <div class="text-sm text-gray-500">nurjahan.mim@diu.edu.bd</div>
                                    </div>
                                </div>
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="2"
                                    data-assignment-type="midterm"
                                    value="24" min="0" max="25" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="2"
                                    data-assignment-type="final"
                                    value="35" min="0" max="40" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="2"
                                    data-assignment-type="quiz1"
                                    value="14" min="0" max="15" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="2"
                                    data-assignment-type="quiz2"
                                    value="15" min="0" max="15" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="2"
                                    data-assignment-type="quiz3"
                                    value="13" min="0" max="15" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="2"
                                    data-assignment-type="assignment"
                                    value="5" min="0" max="5" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="2"
                                    data-assignment-type="presentation"
                                    value="7" min="0" max="8" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="grade-cell px-2 py-3 text-center">
                                <input type="number" class="grade-input"
                                    data-student-id="2"
                                    data-assignment-type="attendance"
                                    value="6" min="0" max="7" placeholder="-"
                                    onchange="autoSaveGrade(this)">
                            </td>
                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center gap-1">
                                    <button class="text-blue-600 hover:text-blue-800 p-1" title="Email Student">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                    <button class="text-green-600 hover:text-green-800 p-1" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="text-yellow-600 hover:text-yellow-800 p-1" title="Add Comment">
                                        <i class="fas fa-comment"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Analytics View -->
        <div id="analyticsView" class="hidden space-y-6">
            <div class="flex items-center justify-center h-64">
                <span class="text-gray-500 text-lg font-semibold">Analytics view - Coming soon</span>
            </div>
        </div>
    </div>
</div>

<script>
    // Get CSRF token for Laravel requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Auto-save grade function
    function autoSaveGrade(input) {
        const studentId = input.getAttribute('data-student-id');
        const assignmentType = input.getAttribute('data-assignment-type');
        const grade = input.value;
        const courseId = document.getElementById('courseSelect').value;

        // Show loading indicator
        input.style.borderColor = '#f59e0b';
        input.style.backgroundColor = '#fef3c7';

        // Send AJAX request to save grade
        fetch('{{ route("gradebook.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    student_id: studentId,
                    assignment_type: assignmentType,
                    grade: grade,
                    course_id: courseId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Success feedback
                    input.style.borderColor = '#10b981';
                    input.style.backgroundColor = '#dcfce7';

                    // Reset style after 2 seconds
                    setTimeout(() => {
                        input.style.borderColor = '';
                        input.style.backgroundColor = '';
                    }, 2000);

                    console.log('Grade saved successfully');
                } else {
                    // Error feedback
                    input.style.borderColor = '#ef4444';
                    input.style.backgroundColor = '#fecaca';

                    // Reset style after 3 seconds
                    setTimeout(() => {
                        input.style.borderColor = '';
                        input.style.backgroundColor = '';
                    }, 3000);

                    console.error('Failed to save grade:', data.message);
                }
            })
            .catch(error => {
                // Network error feedback
                input.style.borderColor = '#ef4444';
                input.style.backgroundColor = '#fecaca';

                // Reset style after 3 seconds
                setTimeout(() => {
                    input.style.borderColor = '';
                    input.style.backgroundColor = '';
                }, 3000);

                console.error('Network error:', error);
            });
    }

    // Basic functionality for the gradebook
    function changeCourse() {
        const select = document.getElementById('courseSelect');
        const session = document.getElementById('courseSession');

        // Update session text based on selected course
        switch (select.value) {
            case 'web':
                session.textContent = '- Fall 2024';
                break;
            case 'iot':
                session.textContent = '- Spring 2025';
                break;
            case 'software':
                session.textContent = '- Summer 2025';
                break;
            default:
                session.textContent = '- Fall 2024';
        }
    }

    function filterStudents() {
        const searchTerm = document.getElementById('studentSearch').value.toLowerCase();
        const rows = document.querySelectorAll('.student-row');

        rows.forEach(row => {
            const studentName = row.querySelector('.font-medium').textContent.toLowerCase();
            const studentEmail = row.querySelector('.text-gray-500').textContent.toLowerCase();

            if (studentName.includes(searchTerm) || studentEmail.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function filterByGrade() {
        // Grade filtering logic can be implemented here
        console.log('Grade filter functionality');
    }

    function toggleView(view) {
        const tableView = document.getElementById('tableView');
        const analyticsView = document.getElementById('analyticsView');
        const tableBtn = document.getElementById('tableViewBtn');
        const analyticsBtn = document.getElementById('analyticsViewBtn');

        if (view === 'table') {
            tableView.classList.remove('hidden');
            analyticsView.classList.add('hidden');
            tableBtn.className = 'bg-gradient-to-r from-purple-600 to-purple-700 text-white px-3 py-2 rounded-lg text-sm font-medium w-full sm:w-auto';
            analyticsBtn.className = 'bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors w-full sm:w-auto';
        } else {
            tableView.classList.add('hidden');
            analyticsView.classList.remove('hidden');
            tableBtn.className = 'bg-gray-200 text-gray-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors w-full sm:w-auto';
            analyticsBtn.className = 'bg-gradient-to-r from-purple-600 to-purple-700 text-white px-3 py-2 rounded-lg text-sm font-medium w-full sm:w-auto';
        }
    }

    function toggleSelectAll() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const studentCheckboxes = document.querySelectorAll('.student-checkbox');

        studentCheckboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
        });
    }

    function toggleBulkActions() {
        console.log('Bulk actions functionality');
    }

    function exportGrades() {
        console.log('Export grades functionality');
    }

    function sortBy(column) {
        console.log('Sort by', column);
    }

    // Initialize the page
    document.addEventListener('DOMContentLoaded', function() {
        // Set initial course session
        changeCourse();
    });
</script>

@endsection