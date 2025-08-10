@extends('layouts.dashboard')

@section('title', 'My Grades')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-7xl">
    <!-- Page Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">My Grades</h1>
                <p class="text-gray-600">Track your academic performance across all courses</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-2">
                <button onclick="downloadTranscript()"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200 flex items-center gap-2">
                    <i class="fas fa-download"></i>
                    Download Transcript
                </button>
                <button onclick="printGrades()"
                    class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center gap-2">
                    <i class="fas fa-print"></i>
                    Print
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Overall Average</p>
                    <h3 class="text-2xl font-bold">{{ number_format($overallAverage, 1) }}%</h3>
                    <p class="text-blue-100 text-xs mt-1">{{ getLetterGrade($overallAverage) }}</p>
                </div>
                <div class="bg-blue-400/30 p-3 rounded-lg">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-200">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Highest Grade</p>
                    <h3 class="text-2xl font-bold">{{ number_format($highestGrade, 1) }}%</h3>
                    <p class="text-green-100 text-xs mt-1">{{ getLetterGrade($highestGrade) }}</p>
                </div>
                <div class="bg-green-400/30 p-3 rounded-lg">
                    <i class="fas fa-trophy text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-200 hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Total Courses</p>
                    <h3 class="text-2xl font-bold">{{ $courses->count() }}</h3>
                    <p class="text-orange-100 text-xs mt-1">Enrolled</p>
                </div>
                <div class="bg-orange-400/30 p-3 rounded-lg">
                    <i class="fas fa-book text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-200 hover:-translate-y-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Assignments</p>
                    <h3 class="text-2xl font-bold">{{ $totalGrades->count() }}</h3>
                    <p class="text-purple-100 text-xs mt-1">Completed</p>
                </div>
                <div class="bg-purple-400/30 p-3 rounded-lg">
                    <i class="fas fa-clipboard-check text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Grades Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Course Performance -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Course Performance</h3>
            <div class="space-y-4">
                @foreach($courseGrades as $courseData)
                @php
                $course = $courseData['course'];
                $average = $courseData['average'];
                $letterGrade = getLetterGrade($average);
                @endphp
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="font-medium text-gray-900">{{ $course->title }}</h4>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ getLetterGradeClass($letterGrade) }}">
                            {{ $letterGrade }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-sm text-gray-600">
                        <span>{{ $course->instructor->first_name }} {{ $course->instructor->last_name }}</span>
                        <span class="font-semibold">{{ number_format($average, 1) }}%</span>
                    </div>
                    <div class="mt-2">
                        <div class="bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" data-width="{{ min($average, 100) }}"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Grade Distribution -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">My Grade Distribution</h3>
            <div class="h-64">
                <canvas id="gradeDistributionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Detailed Grades by Course -->
    @foreach($courseGrades as $courseData)
    @php
    $course = $courseData['course'];
    $assignments = $courseData['assignments'] ?? [];
    @endphp
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold">{{ $course->title }}</h2>
                    <p class="text-blue-100">{{ $course->instructor->first_name }} {{ $course->instructor->last_name }}</p>
                </div>
                <div class="text-right">
                    <p class="text-blue-100 text-sm">Course Average</p>
                    <p class="text-2xl font-bold">{{ number_format($courseData['average'], 1) }}%</p>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Assignment</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900">Due Date</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900">Points</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900">Grade</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900">Percentage</th>
                        <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($assignments as $assignmentData)
                    @php
                    $assignment = $assignmentData['assignment'];
                    $grade = $assignmentData['grade'];
                    $maxPoints = $assignmentData['max_points'];
                    $percentage = $assignmentData['percentage'];
                    $submission = $assignmentData['submission'];
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div>
                                <p class="font-medium text-gray-900">{{ $assignment->title }}</p>
                                <p class="text-sm text-gray-500">{{ Str::limit($assignment->description, 60) }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-600">
                            {{ $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('M d, Y') : 'No due date' }}
                        </td>
                        <td class="px-6 py-4 text-center text-sm font-medium text-gray-900">
                            {{ $grade ?? '-' }} / {{ $maxPoints }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($grade)
                            <span class="font-semibold text-lg {{ getGradeColorClass($percentage) }}">
                                {{ $grade }}
                            </span>
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($percentage)
                            <span class="font-semibold {{ getGradeColorClass($percentage) }}">
                                {{ number_format($percentage, 1) }}%
                            </span>
                            @else
                            <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($submission)
                            @if($grade)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-check mr-1"></i>
                                Graded
                            </span>
                            @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                <i class="fas fa-clock mr-1"></i>
                                Submitted
                            </span>
                            @endif
                            @else
                            @if($assignment->due_date && \Carbon\Carbon::parse($assignment->due_date)->isPast())
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                <i class="fas fa-times mr-1"></i>
                                Missing
                            </span>
                            @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-hourglass-half mr-1"></i>
                                Pending
                            </span>
                            @endif
                            @endif
                        </td>
                    </tr>
                    @endforeach
                    @php
                        // Aggregate simple exam/assignment style categories from fixed types if present in grades array
                        // courseGrades structure earlier contains fixed grade types (midterm, final, quiz1.. etc.)
                        $fixedGradeSet = collect($courseData['grades'] ?? []);
                        $examTotal = 0; $examEarned = 0; $assignmentTotal = 0; $assignmentEarned = 0;
                        $examKeys = ['midterm'=>25,'final'=>40,'quiz1'=>15,'quiz2'=>15,'quiz3'=>15,'presentation'=>8];
                        $assignmentKeys = ['assignment'=>5,'attendance'=>7];
                        foreach($examKeys as $k=>$max){
                            $examTotal += $max; $g=$fixedGradeSet->firstWhere('assignment_type',$k)['grade'] ?? null; if($g!==null){ $examEarned += $g; }
                        }
                        foreach($assignmentKeys as $k=>$max){
                            $assignmentTotal += $max; $g=$fixedGradeSet->firstWhere('assignment_type',$k)['grade'] ?? null; if($g!==null){ $assignmentEarned += $g; }
                        }
                        $examPct = $examTotal>0 ? ($examEarned/$examTotal)*100 : null;
                        $assignPct = $assignmentTotal>0 ? ($assignmentEarned/$assignmentTotal)*100 : null;
                    @endphp
                    <tr class="bg-gray-50">
                        <td class="px-6 py-4 font-semibold text-gray-700">Exam Summary</td>
                        <td class="px-6 py-4 text-center text-sm text-gray-500">—</td>
                        <td class="px-6 py-4 text-center text-sm font-medium text-gray-900">{{ $examEarned }} / {{ $examTotal }}</td>
                        <td class="px-6 py-4 text-center">@if($examEarned) <span class="font-semibold {{ getGradeColorClass($examPct) }}">{{ $examEarned }}</span> @else <span class="text-gray-400">-</span> @endif</td>
                        <td class="px-6 py-4 text-center">@if($examPct) <span class="font-semibold {{ getGradeColorClass($examPct) }}">{{ number_format($examPct,1) }}%</span> @else <span class="text-gray-400">-</span> @endif</td>
                        <td class="px-6 py-4 text-center text-sm text-gray-500">—</td>
                    </tr>
                    <tr class="bg-gray-50">
                        <td class="px-6 py-4 font-semibold text-gray-700">Assignment & Attendance Summary</td>
                        <td class="px-6 py-4 text-center text-sm text-gray-500">—</td>
                        <td class="px-6 py-4 text-center text-sm font-medium text-gray-900">{{ $assignmentEarned }} / {{ $assignmentTotal }}</td>
                        <td class="px-6 py-4 text-center">@if($assignmentEarned) <span class="font-semibold {{ getGradeColorClass($assignPct) }}">{{ $assignmentEarned }}</span> @else <span class="text-gray-400">-</span> @endif</td>
                        <td class="px-6 py-4 text-center">@if($assignPct) <span class="font-semibold {{ getGradeColorClass($assignPct) }}">{{ number_format($assignPct,1) }}%</span> @else <span class="text-gray-400">-</span> @endif</td>
                        <td class="px-6 py-4 text-center text-sm text-gray-500">—</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    @endforeach

    <!-- Performance Trend -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Performance Trend</h3>
        <div class="h-64">
            <canvas id="performanceTrendChart"></canvas>
        </div>
    </div>
</div>

<!-- Embedded JSON data for charts -->
<script id="grade-dist-data" type="application/json">{!! json_encode(array_values($gradeRanges)) !!}</script>
<script id="perf-labels-data" type="application/json">{!! json_encode($performanceTrend['labels']) !!}</script>
<script id="perf-values-data" type="application/json">{!! json_encode($performanceTrend['values']) !!}</script>

@php
function getGradeColorClass($percentage) {
if ($percentage >= 90) return 'text-green-600';
if ($percentage >= 80) return 'text-blue-600';
if ($percentage >= 70) return 'text-yellow-600';
if ($percentage >= 60) return 'text-orange-600';
return 'text-red-600';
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
@vite('resources/js/pages/gradebook-student.js')
@endsection