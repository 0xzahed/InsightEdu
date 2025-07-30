@extends('layouts.dashboard')

@section('title', 'Gradebook')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-7xl">
    <!-- Page Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Gradebook</h1>
                <p class="text-gray-600">Manage and track student grades across all your courses</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-2">
                <button onclick="exportGrades()"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
                    <i class="fas fa-download"></i>
                    Export Grades
                </button>
                <button onclick="importGrades()"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
                    <i class="fas fa-upload"></i>
                    Import Grades
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-200 hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Students</p>
                    <h3 class="text-2xl font-bold">{{ $students->count() }}</h3>
                </div>
                <div class="bg-blue-400/30 p-3 rounded-lg">
                    <i class="fas fa-users text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-200 hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Class Average</p>
                    <h3 class="text-2xl font-bold">{{ number_format($classAvg, 1) }}%</h3>
                </div>
                <div class="bg-green-400/30 p-3 rounded-lg">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-200 hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Assignments</p>
                    <h3 class="text-2xl font-bold">{{ $assignments->count() }}</h3>
                </div>
                <div class="bg-yellow-400/30 p-3 rounded-lg">
                    <i class="fas fa-clipboard-list text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-200 hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">At Risk Students</p>
                    <h3 class="text-2xl font-bold">{{ $studentsAtRisk->count() }}</h3>
                </div>
                <div class="bg-purple-400/30 p-3 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter and Course Selection -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center">
            <div class="flex-1">
                <label for="course-filter" class="block text-sm font-medium text-gray-700 mb-2">Filter by Course</label>
                <select id="course-filter" onchange="filterByCourse()"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Courses</option>
                    @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex-1">
                <label for="student-search" class="block text-sm font-medium text-gray-700 mb-2">Search Students</label>
                <input type="text" id="student-search" placeholder="Search by name or ID..."
                    onkeyup="searchStudents()"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="flex-1">
                <label for="assignment-filter" class="block text-sm font-medium text-gray-700 mb-2">Filter Assignment</label>
                <select id="assignment-filter" onchange="filterByAssignment()"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Assignments</option>
                    @foreach($assignments as $assignment)
                    <option value="{{ $assignment->id }}">{{ $assignment->title }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Gradebook Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">Student Grades</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full" id="gradebook-table">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="sticky left-0 bg-gray-50 px-6 py-4 text-left text-sm font-semibold text-gray-900 border-r border-gray-200 min-w-[200px]">
                            Student
                        </th>
                        <th class="px-4 py-4 text-center text-sm font-semibold text-gray-900 min-w-[100px]">
                            Course
                        </th>
                        @foreach($assignments as $assignment)
                        <th class="px-4 py-4 text-center text-sm font-semibold text-gray-900 min-w-[120px] assignment-header"
                            data-assignment-id="{{ $assignment->id }}" data-course-id="{{ $assignment->course_id }}">
                            <div class="flex flex-col">
                                <span class="truncate" title="{{ $assignment->title }}">{{ Str::limit($assignment->title, 15) }}</span>
                                <span class="text-xs text-gray-500 font-normal">{{ $assignment->points ?? 100 }}pts</span>
                            </div>
                        </th>
                        @endforeach
                        <th class="px-4 py-4 text-center text-sm font-semibold text-gray-900 min-w-[100px] bg-blue-50">
                            Average
                        </th>
                        <th class="px-4 py-4 text-center text-sm font-semibold text-gray-900 min-w-[100px] bg-green-50">
                            Letter Grade
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($students as $student)
                    <tr class="hover:bg-gray-50 student-row" data-student-id="{{ $student->id }}">
                        <td class="sticky left-0 bg-white px-6 py-4 border-r border-gray-200">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                                    {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $student->first_name }} {{ $student->last_name }}</p>
                                    <p class="text-sm text-gray-500">{{ $student->user_id }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="px-4 py-4 text-center">
                            @php
                            $studentCourses = $student->courses->pluck('title')->take(2);
                            @endphp
                            <div class="text-sm">
                                @foreach($studentCourses as $courseTitle)
                                <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs mb-1">
                                    {{ Str::limit($courseTitle, 10) }}
                                </span>
                                @endforeach
                            </div>
                        </td>

                        @foreach($assignments as $assignment)
                        @php
                        // Get submission for this student and assignment
                        $submission = $assignment->submissions->where('student_id', $student->id)->first();
                        $grade = $submission ? $submission->grade : null;
                        $maxPoints = $assignment->points ?? 100;
                        $percentage = $grade ? ($grade / $maxPoints) * 100 : null;
                        @endphp
                        <td class="px-4 py-4 text-center assignment-cell"
                            data-assignment-id="{{ $assignment->id }}"
                            data-course-id="{{ $assignment->course_id }}">
                            @if($percentage !== null)
                            <div class="grade-cell {{ getGradeColorClass($percentage) }}">
                                <input type="number"
                                    value="{{ $grade }}"
                                    max="{{ $maxPoints }}"
                                    min="0"
                                    step="0.1"
                                    class="grade-input w-16 text-center border border-gray-300 rounded px-2 py-1 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    onchange="updateGrade({{ $student->id }}, {{ $assignment->id }}, this.value, {{ $maxPoints }})"
                                    data-original="{{ $grade }}">
                                <div class="text-xs text-gray-500 mt-1">{{ number_format($percentage, 1) }}%</div>
                            </div>
                            @else
                            <div class="text-gray-400">
                                <input type="number"
                                    placeholder="-"
                                    max="{{ $maxPoints }}"
                                    min="0"
                                    step="0.1"
                                    class="grade-input w-16 text-center border border-gray-300 rounded px-2 py-1 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    onchange="updateGrade({{ $student->id }}, {{ $assignment->id }}, this.value, {{ $maxPoints }})">
                                <div class="text-xs text-gray-500 mt-1">-</div>
                            </div>
                            @endif
                        </td>
                        @endforeach

                        @php
                        // Calculate student average
                        $studentGrades = $assignments->map(function($assignment) use ($student) {
                        $submission = $assignment->submissions->where('student_id', $student->id)->first();
                        if ($submission && $submission->grade) {
                        return ($submission->grade / ($assignment->points ?? 100)) * 100;
                        }
                        return null;
                        })->filter();

                        $studentAverage = $studentGrades->count() > 0 ? $studentGrades->avg() : 0;
                        $letterGrade = getLetterGrade($studentAverage);
                        @endphp

                        <td class="px-4 py-4 text-center bg-blue-50">
                            <div class="font-semibold text-blue-900">{{ number_format($studentAverage, 1) }}%</div>
                        </td>

                        <td class="px-4 py-4 text-center bg-green-50">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ getLetterGradeClass($letterGrade) }}">
                                {{ $letterGrade }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Analytics Dashboard -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Grade Distribution Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Grade Distribution</h3>
            <div class="h-64">
                <canvas id="gradeDistributionChart"></canvas>
            </div>
        </div>

        <!-- Performance Trend Chart -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Class Performance Trend</h3>
            <div class="h-64">
                <canvas id="performanceTrendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Assignment Analysis -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Assignment Analysis</h3>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-semibold text-gray-900">Assignment</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Average</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Median</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Std Dev</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Difficulty</th>
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-900">Submissions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($assignmentAnalysis as $analysis)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $analysis['name'] }}</div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-semibold">{{ number_format($analysis['avg'], 1) }}%</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-semibold">{{ number_format($analysis['median'], 1) }}%</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-semibold">{{ number_format($analysis['stdDev'], 1) }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                                {{ $analysis['difficulty'] === 'Easy' ? 'bg-green-100 text-green-800' : 
                                   ($analysis['difficulty'] === 'Medium' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $analysis['difficulty'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-semibold">{{ $analysis['submissions'] }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@php
function getGradeColorClass($percentage) {
if ($percentage >= 90) return 'text-green-600 bg-green-50';
if ($percentage >= 80) return 'text-blue-600 bg-blue-50';
if ($percentage >= 70) return 'text-yellow-600 bg-yellow-50';
if ($percentage >= 60) return 'text-orange-600 bg-orange-50';
return 'text-red-600 bg-red-50';
}

function getLetterGrade($percentage) {
if ($percentage >= 97) return 'A+';
if ($percentage >= 93) return 'A';
if ($percentage >= 90) return 'A-';
if ($percentage >= 87) return 'B+';
if ($percentage >= 83) return 'B';
if ($percentage >= 80) return 'B-';
if ($percentage >= 77) return 'C+';
if ($percentage >= 73) return 'C';
if ($percentage >= 70) return 'C-';
if ($percentage >= 67) return 'D+';
if ($percentage >= 65) return 'D';
return 'F';
}

function getLetterGradeClass($grade) {
if (in_array($grade, ['A+', 'A', 'A-'])) return 'bg-green-100 text-green-800';
if (in_array($grade, ['B+', 'B', 'B-'])) return 'bg-blue-100 text-blue-800';
if (in_array($grade, ['C+', 'C', 'C-'])) return 'bg-yellow-100 text-yellow-800';
if (in_array($grade, ['D+', 'D'])) return 'bg-orange-100 text-orange-800';
return 'bg-red-100 text-red-800';
}
@endphp
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Grade Distribution Chart
    const gradeDistCtx = document.getElementById('gradeDistributionChart').getContext('2d');
    const gradeDistChart = new Chart(gradeDistCtx, {
        type: 'doughnut',
        data: {
            labels: {
                !!json_encode($gradeDistribution['labels']) !!
            },
            datasets: [{
                data: {
                    !!json_encode($gradeDistribution['values']) !!
                },
                backgroundColor: [
                    '#10b981', '#059669', '#3b82f6', '#2563eb',
                    '#f59e0b', '#d97706', '#ef4444', '#dc2626'
                ],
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

    // Performance Trend Chart
    const perfTrendCtx = document.getElementById('performanceTrendChart').getContext('2d');
    const perfTrendChart = new Chart(perfTrendCtx, {
        type: 'line',
        data: {
            labels: {
                !!json_encode($performanceTrend['labels']) !!
            },
            datasets: [{
                label: 'Class Average',
                data: {
                    !!json_encode($performanceTrend['values']) !!
                },
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 70,
                    max: 100
                }
            }
        }
    });

    // Filter Functions
    function filterByCourse() {
        const courseId = document.getElementById('course-filter').value;
        const assignmentHeaders = document.querySelectorAll('.assignment-header');
        const assignmentCells = document.querySelectorAll('.assignment-cell');

        assignmentHeaders.forEach(header => {
            const headerCourseId = header.dataset.courseId;
            if (!courseId || headerCourseId === courseId) {
                header.style.display = '';
            } else {
                header.style.display = 'none';
            }
        });

        assignmentCells.forEach(cell => {
            const cellCourseId = cell.dataset.courseId;
            if (!courseId || cellCourseId === courseId) {
                cell.style.display = '';
            } else {
                cell.style.display = 'none';
            }
        });
    }

    function searchStudents() {
        const searchTerm = document.getElementById('student-search').value.toLowerCase();
        const studentRows = document.querySelectorAll('.student-row');

        studentRows.forEach(row => {
            const studentName = row.querySelector('td .font-medium').textContent.toLowerCase();
            const studentId = row.querySelector('td .text-gray-500').textContent.toLowerCase();

            if (studentName.includes(searchTerm) || studentId.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function filterByAssignment() {
        const assignmentId = document.getElementById('assignment-filter').value;
        const assignmentHeaders = document.querySelectorAll('.assignment-header');
        const assignmentCells = document.querySelectorAll('.assignment-cell');

        if (!assignmentId) {
            assignmentHeaders.forEach(header => header.style.display = '');
            assignmentCells.forEach(cell => cell.style.display = '');
            return;
        }

        assignmentHeaders.forEach(header => {
            const headerAssignmentId = header.dataset.assignmentId;
            if (headerAssignmentId === assignmentId) {
                header.style.display = '';
            } else {
                header.style.display = 'none';
            }
        });

        assignmentCells.forEach(cell => {
            const cellAssignmentId = cell.dataset.assignmentId;
            if (cellAssignmentId === assignmentId) {
                cell.style.display = '';
            } else {
                cell.style.display = 'none';
            }
        });
    }

    // Grade Update Function
    function updateGrade(studentId, assignmentId, grade, maxPoints) {
        if (grade === '' || isNaN(grade)) return;

        const data = {
            student_id: studentId,
            assignment_id: assignmentId,
            grade: parseFloat(grade)
        };

        fetch('{{ route("gradebook.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update percentage display
                    const percentage = (grade / maxPoints) * 100;
                    const cell = event.target.closest('.assignment-cell');
                    const percentageDiv = cell.querySelector('.text-xs');
                    if (percentageDiv) {
                        percentageDiv.textContent = percentage.toFixed(1) + '%';
                    }

                    // Show success indicator
                    showToast('Grade updated successfully', 'success');
                } else {
                    showToast('Failed to update grade', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error updating grade', 'error');
            });
    }

    // Export/Import Functions
    function exportGrades() {
        showToast('Exporting grades...', 'info');
        // Implement export functionality
    }

    function importGrades() {
        showToast('Import feature coming soon...', 'info');
        // Implement import functionality
    }

    // Toast Notification Function
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg text-white font-medium transition-all duration-300 transform translate-x-full`;

        switch (type) {
            case 'success':
                toast.className += ' bg-green-600';
                break;
            case 'error':
                toast.className += ' bg-red-600';
                break;
            case 'info':
                toast.className += ' bg-blue-600';
                break;
        }

        toast.textContent = message;
        document.body.appendChild(toast);

        // Show toast
        setTimeout(() => {
            toast.classList.remove('translate-x-full');
        }, 100);

        // Hide toast
        setTimeout(() => {
            toast.classList.add('translate-x-full');
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }
</script>
@endsection