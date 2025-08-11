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

<div id="gradebookRoot" class="px-4 py-8 sm:px-6 lg:px-8" data-update-url="{{ route('gradebook.update') }}" data-course-endpoint="{{ route('gradebook.course-data') }}">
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
                        <option value="{{ $course->id }}" @if(isset($selectedCourseId) && $selectedCourseId == $course->id) selected @endif>{{ $course->title }}</option>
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
                    @if(isset($assignments) && $assignments->count() > 0)
                        @foreach($assignments as $assignment)
                            <div class="assignment-category category-{{ strtolower($assignment->assignment_type) }} bg-white px-3 py-2 rounded-lg">
                                <span class="text-sm font-medium text-gray-700">{{ $assignment->title }} ({{ $assignment->marks }} marks)</span>
                            </div>
                        @endforeach
                    @else
                        <div class="assignment-category bg-white px-3 py-2 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">No assignments found</span>
                        </div>
                    @endif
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

                            <!-- Fixed Category Columns -->
                            @if(isset($assignmentTypes) && count($assignmentTypes))
                                @foreach($assignmentTypes as $type => $max)
                                    @php
                                        $label = match($type) {
                                            'quiz1' => 'Quiz 1',
                                            'quiz2' => 'Quiz 2',
                                            'quiz3' => 'Quiz 3',
                                            default => ucfirst($type)
                                        };
                                    @endphp
                                    <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-indigo-50">
                                        <div class="assignment-header">
                                            <div class="font-semibold">{{ $label }}</div>
                                            <div class="text-xs text-gray-500">/{{ $max }}</div>
                                        </div>
                                    </th>
                                @endforeach
                            @endif

                            <!-- Actual Assignment Columns -->
                            @if(isset($assignments) && $assignments->count() > 0)
                                @foreach($assignments as $assignment)
                                    <th class="grade-cell px-2 py-3 text-center font-semibold text-gray-700 bg-blue-50">
                                        <div class="assignment-header">
                                            <div class="font-semibold text-xs">{{ $assignment->title }}</div>
                                            <div class="text-xs text-gray-500">/{{ $assignment->marks }}</div>
                                        </div>
                                    </th>
                                @endforeach
                            @endif

                            <!-- Actions -->
                            <th class="px-4 py-3 text-center font-semibold text-gray-700 min-w-32">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="gradebookBody">
                        @if(isset($students) && $students->count() > 0)
                        @foreach($students as $student)
                        @php
                        // Get selected course ID (using first course for now, can be enhanced with JavaScript)
                        // selected course id now provided by controller
                        $selectedCourseId = $selectedCourseId ?? ($courses->first()->id ?? null);

                        // Get existing grades for this student
                        $studentGrades = $grades->where('student_id', $student->id)
                        ->where('course_id', $selectedCourseId)
                        ->whereNotNull('assignment_id')
                        ->keyBy('assignment_id');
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
                            
                            <!-- Fixed Category Grade Cells -->
                            @if(isset($assignmentTypes) && count($assignmentTypes))
                                @php
                                    $fixedGrades = $grades->where('student_id', $student->id)
                                        ->where('course_id', $selectedCourseId)
                                        ->whereNull('assignment_id')
                                        ->keyBy('assignment_type');
                                @endphp
                                @foreach($assignmentTypes as $type => $max)
                                    @php
                                        $gradeEntry = $fixedGrades->get($type);
                                        $fixedValue = $gradeEntry?->grade ?? '';
                                    @endphp
                                    <td class="grade-cell px-2 py-3 text-center">
                                        <input type="number" class="grade-input"
                                            data-student-id="{{ $student->id }}"
                                            data-course-id="{{ $selectedCourseId }}"
                                            data-assignment-type="{{ $type }}"
                                            value="{{ $fixedValue }}"
                                            min="0" max="{{ $max }}" placeholder="-"
                                            onchange="autoSaveGrade(this)">
                                    </td>
                                @endforeach
                            @endif

                            <!-- Actual Assignment Grade Cells -->
                            @if(isset($assignments) && $assignments->count() > 0)
                                @foreach($assignments as $assignment)
                                    @php
                                        $assignmentGrade = $studentGrades->get($assignment->id);
                                        $assignmentValue = $assignmentGrade?->grade ?? '';
                                    @endphp
                                    <td class="grade-cell px-2 py-3 text-center">
                                        <input type="number" class="grade-input"
                                            data-student-id="{{ $student->id }}"
                                            data-course-id="{{ $selectedCourseId }}"
                                            data-assignment-id="{{ $assignment->id }}"
                                            data-assignment-type="assignment"
                                            value="{{ $assignmentValue }}"
                                            min="0" max="{{ $assignment->marks }}" placeholder="-"
                                            onchange="autoSaveGrade(this)">
                                    </td>
                                @endforeach
                            @endif
                            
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
                            
                            <!-- Sample Assignment Grades for Actual Assignments -->
                            @if(isset($assignments) && $assignments->count() > 0)
                                @foreach($assignments as $assignment)
                                    <td class="grade-cell px-2 py-3 text-center">
                                        <input type="number" class="grade-input"
                                            data-student-id="1"
                                            data-assignment-id="{{ $assignment->id }}"
                                            data-assignment-type="assignment"
                                            value="" min="0" max="{{ $assignment->marks }}" placeholder="-"
                                            onchange="autoSaveGrade(this)">
                                    </td>
                                @endforeach
                            @endif
                            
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
                            
                            <!-- Sample Assignment Grades for Actual Assignments (Student 2) -->
                            @if(isset($assignments) && $assignments->count() > 0)
                                @foreach($assignments as $assignment)
                                    <td class="grade-cell px-2 py-3 text-center">
                                        <input type="number" class="grade-input"
                                            data-student-id="2"
                                            data-assignment-id="{{ $assignment->id }}"
                                            data-assignment-type="assignment"
                                            value="" min="0" max="{{ $assignment->marks }}" placeholder="-"
                                            onchange="autoSaveGrade(this)">
                                    </td>
                                @endforeach
                            @endif
                            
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

@section('scripts')
    <script type="application/json" id="assignment-types-json">@json($assignmentTypes ?? [])</script>
    @vite('resources/js/pages/gradebook-index.js')
@endsection

@endsection