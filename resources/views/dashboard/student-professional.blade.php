@extends('layouts.dashboard')

@section('title', 'Student Dashboard')

@section('additional-styles')
<style>
    /* Enhanced Professional Styling for Students */
    .gradient-card {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    }

    .gradient-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    }

    .gradient-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    }

    .gradient-purple {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .progress-ring {
        transform: rotate(-90deg);
    }

    .progress-ring-circle {
        stroke: #e5e7eb;
        fill: transparent;
        stroke-width: 8;
        stroke-linecap: round;
        transition: stroke-dasharray 0.5s ease-in-out;
    }

    .progress-ring-progress {
        stroke: #3b82f6;
        stroke-dasharray: 0 100;
        transition: stroke-dasharray 0.5s ease-in-out;
    }

    .assignment-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-left: 4px solid transparent;
    }

    .assignment-card:hover {
        transform: translateX(8px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        border-left-color: #3b82f6;
    }

    .course-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.7));
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }

    .course-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6);
    }

    .course-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .floating-card {
        transform: translateY(0);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .floating-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
    }

    .metric-icon {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .welcome-gradient {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f0f4ff 100%);
    }

    .text-gradient {
        background: linear-gradient(135deg, #1e293b, #475569);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .calendar-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        position: absolute;
        bottom: 4px;
        right: 4px;
    }

    .notification-badge {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        animation: pulse-glow 2s infinite;
    }

    @keyframes pulse-glow {

        0%,
        100% {
            transform: scale(1);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        }

        50% {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.6);
        }
    }
</style>
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50">
    <!-- Enhanced Welcome Header -->
    <div class="welcome-gradient px-6 py-8 mb-8">
        <div class="max-w-7xl mx-auto">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
                <div>
                    <div class="flex items-center gap-4 mb-3">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center text-white font-bold text-xl shadow-lg">
                            {{ strtoupper(substr(Auth::user()->first_name, 0, 1)) }}{{ strtoupper(substr(Auth::user()->last_name, 0, 1)) }}
                        </div>
                        <div>
                            <h1 class="text-4xl font-bold text-gradient mb-1">
                                Welcome back, {{ Auth::user()->first_name }}! 🎓
                            </h1>
                            <p class="text-slate-600 text-lg">Ready to continue your learning journey?</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 mt-4">
                        <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-full shadow-sm">
                            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-sm font-medium text-slate-700">Active</span>
                        </div>
                        <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-full shadow-sm">
                            <i class="fas fa-calendar text-blue-500 text-sm"></i>
                            <span class="text-sm font-medium text-slate-700">{{ now()->format('l, F j, Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-full shadow-sm">
                            <i class="fas fa-clock text-purple-500 text-sm"></i>
                            <span class="text-sm font-medium text-slate-700">{{ now()->format('g:i A') }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button onclick="window.location='{{ route('student.gradebook') }}'" class="bg-white hover:bg-gray-50 px-6 py-3 rounded-xl font-medium text-slate-700 hover:text-slate-900 shadow-md hover:shadow-lg transition-all">
                        <i class="fas fa-chart-bar mr-2"></i>
                        My Grades
                    </button>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-medium shadow-md hover:shadow-lg transition-all">
                        <i class="fas fa-search mr-2"></i>
                        Browse Courses
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 pb-12">
        <!-- Enhanced Progress Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Enrolled Courses -->
            <div class="floating-card glass-card rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-purple-600"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-600 text-sm font-medium mb-1">Enrolled Courses</p>
                        <h3 class="text-3xl font-bold text-slate-800">{{ $enrolledCourses }}</h3>
                        <div class="flex items-center gap-1 mt-2">
                            <span class="text-blue-600 text-sm font-medium">Active</span>
                        </div>
                    </div>
                    <div class="w-14 h-14 gradient-card rounded-2xl flex items-center justify-center metric-icon">
                        <i class="fas fa-book text-white text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Current GPA -->
            <div class="floating-card glass-card rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-green-500 to-emerald-600"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-600 text-sm font-medium mb-1">Current GPA</p>
                        <h3 class="text-3xl font-bold text-slate-800">{{ number_format($currentGPA, 2) }}</h3>
                        <div class="flex items-center gap-1 mt-2">
                            <span class="text-green-600 text-sm font-medium">+0.15</span>
                            <span class="text-slate-500 text-sm">this semester</span>
                        </div>
                    </div>
                    <div class="w-14 h-14 gradient-success rounded-2xl flex items-center justify-center metric-icon">
                        <i class="fas fa-trophy text-white text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Pending Assignments -->
            <div class="floating-card glass-card rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-orange-500 to-red-500"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-600 text-sm font-medium mb-1">Due Soon</p>
                        <h3 class="text-3xl font-bold text-slate-800">{{ $pendingAssignments }}</h3>
                        <div class="flex items-center gap-1 mt-2">
                            <span class="text-orange-600 text-sm font-medium">{{ $dueTomorrow }} tomorrow</span>
                        </div>
                    </div>
                    <div class="w-14 h-14 gradient-warning rounded-2xl flex items-center justify-center metric-icon">
                        <i class="fas fa-clock text-white text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Study Streak -->
            <div class="floating-card glass-card rounded-2xl p-6 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-purple-500 to-pink-500"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-600 text-sm font-medium mb-1">Study Streak</p>
                        <h3 class="text-3xl font-bold text-slate-800">{{ $studyStreak ?? 7 }}</h3>
                        <div class="flex items-center gap-1 mt-2">
                            <span class="text-purple-600 text-sm font-medium">days</span>
                            <i class="fas fa-fire text-orange-500 text-sm"></i>
                        </div>
                    </div>
                    <div class="w-14 h-14 gradient-purple rounded-2xl flex items-center justify-center metric-icon">
                        <i class="fas fa-chart-line text-white text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <!-- Left Column: Courses & Progress -->
            <div class="xl:col-span-2 space-y-8">
                <!-- Enrolled Courses -->
                <div class="glass-card rounded-2xl p-8 floating-card">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-2xl font-bold text-slate-800 mb-2">My Courses</h2>
                            <p class="text-slate-600">Track your progress across all enrolled courses</p>
                        </div>
                        <a href="{{ route('courses.enrollment') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                            Browse More →
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @forelse($recentCourses ?? [] as $course)
                        <div class="course-card rounded-xl p-6 group cursor-pointer">
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                                    {{ strtoupper(substr($course->title ?? 'CS', 0, 2)) }}
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">
                                        {{ $course->status ?? 'Active' }}
                                    </span>
                                </div>
                            </div>

                            <h3 class="font-bold text-slate-800 mb-2 group-hover:text-blue-600 transition-colors">
                                {{ $course->title ?? 'Computer Science Fundamentals' }}
                            </h3>
                            <p class="text-slate-600 text-sm mb-4">
                                {{ $course->instructor ?? 'Dr. Smith' }} • {{ $course->code ?? 'CS101' }}
                            </p>

                            <div class="space-y-3">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-slate-600">Progress</span>
                                    <span class="font-medium text-slate-800">{{ $course->progress ?? rand(60, 95) }}%</span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-2 rounded-full transition-all duration-500"
                                        style="width: {{ $course->progress ?? rand(60, 95) }}%"></div>
                                </div>
                                <div class="flex items-center justify-between text-xs text-slate-500">
                                    <span>{{ $course->completed ?? rand(8, 15) }}/{{ $course->total ?? rand(16, 20) }} modules</span>
                                    <span>{{ $course->next_deadline ?? 'Assignment due Monday' }}</span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-2 text-center py-12">
                            <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-graduation-cap text-slate-400 text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-semibold text-slate-800 mb-2">No courses enrolled</h3>
                            <p class="text-slate-600 mb-6">Start your learning journey by enrolling in a course</p>
                            <button class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                Browse Courses
                            </button>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Assignments -->
                <div class="glass-card rounded-2xl p-8 floating-card">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-slate-800">Recent Assignments</h2>
                        <a href="{{ route('assignments.index') }}" class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                            View All →
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse($recentAssignments ?? [] as $assignment)
                        <div class="assignment-card bg-white rounded-xl p-4 border border-slate-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center text-white font-bold text-sm">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-slate-800">{{ $assignment->title ?? 'Data Structures Project' }}</h3>
                                        <p class="text-sm text-slate-600">{{ $assignment->course ?? 'Computer Science' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="flex items-center gap-2 mb-1">
                                        @if(($assignment->status ?? 'pending') === 'submitted')
                                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-medium">Submitted</span>
                                        @elseif(($assignment->status ?? 'pending') === 'graded')
                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">Graded</span>
                                        @else
                                        <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-medium">Due Soon</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500">{{ $assignment->due_date ?? 'Due Monday' }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-tasks text-slate-400 text-xl"></i>
                            </div>
                            <p class="text-slate-600">No assignments at the moment</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-8">
                <!-- Study Progress Ring -->
                <div class="glass-card rounded-2xl p-6 floating-card text-center">
                    <h3 class="text-xl font-bold text-slate-800 mb-4">Today's Progress</h3>
                    <div class="relative inline-flex items-center justify-center">
                        <svg class="w-32 h-32 progress-ring" viewBox="0 0 42 42">
                            <circle class="progress-ring-circle" cx="21" cy="21" r="15.91549430918954"></circle>
                            <circle class="progress-ring-progress" cx="21" cy="21" r="15.91549430918954"
                                style="stroke-dasharray: 75 100;"></circle>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-slate-800">75%</div>
                                <div class="text-sm text-slate-600">Complete</div>
                            </div>
                        </div>
                    </div>
                    <p class="text-slate-600 mt-4">3 of 4 tasks completed today</p>
                </div>

                <!-- Quick Actions -->
                <div class="glass-card rounded-2xl p-6 floating-card">
                    <h3 class="text-xl font-bold text-slate-800 mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        <button class="w-full flex items-center gap-3 p-3 bg-white rounded-xl border border-slate-200 hover:border-blue-300 hover:shadow-md transition-all group text-left">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition-colors">
                                <i class="fas fa-search text-blue-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">Browse Courses</p>
                                <p class="text-xs text-slate-600">Find new courses</p>
                            </div>
                        </button>

                        <button onclick="window.location='{{ route('student.gradebook') }}'" class="w-full flex items-center gap-3 p-3 bg-white rounded-xl border border-slate-200 hover:border-purple-300 hover:shadow-md transition-all group text-left">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                                <i class="fas fa-chart-bar text-purple-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">View Grades</p>
                                <p class="text-xs text-slate-600">Check performance</p>
                            </div>
                        </button>

                        <button class="w-full flex items-center gap-3 p-3 bg-white rounded-xl border border-slate-200 hover:border-green-300 hover:shadow-md transition-all group text-left">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition-colors">
                                <i class="fas fa-calendar text-green-600"></i>
                            </div>
                            <div>
                                <p class="font-medium text-slate-800">Schedule</p>
                                <p class="text-xs text-slate-600">View calendar</p>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Upcoming Deadlines -->
                <div class="glass-card rounded-2xl p-6 floating-card">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-slate-800">Upcoming</h3>
                        <span class="notification-badge text-white text-xs px-2 py-1 rounded-full">{{ $upcomingCount ?? 3 }}</span>
                    </div>
                    <div class="space-y-3">
                        @forelse($upcomingDeadlines ?? [] as $deadline)
                        <div class="flex items-center gap-3 p-3 bg-white rounded-lg border border-slate-200">
                            <div class="w-3 h-8 bg-gradient-to-b from-red-400 to-orange-400 rounded-full"></div>
                            <div class="flex-1">
                                <p class="font-medium text-slate-800 text-sm">{{ $deadline['title'] ?? 'Math Assignment' }}</p>
                                <p class="text-xs text-slate-600">{{ $deadline['course'] ?? 'Calculus I' }}</p>
                                <p class="text-xs text-red-600 font-medium">{{ $deadline['time'] ?? 'Due in 2 days' }}</p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-6">
                            <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-calendar-check text-slate-400"></i>
                            </div>
                            <p class="text-slate-600 text-sm">No upcoming deadlines</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Study Tips -->
                <div class="glass-card rounded-2xl p-6 floating-card">
                    <h3 class="text-xl font-bold text-slate-800 mb-4">💡 Study Tip</h3>
                    <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-4">
                        <p class="text-slate-700 text-sm leading-relaxed">
                            "Use the Pomodoro Technique: Study for 25 minutes, then take a 5-minute break. This helps maintain focus and productivity!"
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animate cards on load
        const cards = document.querySelectorAll('.floating-card');
        cards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.offsetHeight; // Trigger reflow
                card.style.transition = 'all 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 150);
        });

        // Animate progress ring
        setTimeout(() => {
            const progressRing = document.querySelector('.progress-ring-progress');
            if (progressRing) {
                progressRing.style.strokeDasharray = '75 100';
            }
        }, 1000);

        // Animate progress bars in course cards
        setTimeout(() => {
            const progressBars = document.querySelectorAll('.course-card .bg-gradient-to-r');
            progressBars.forEach(bar => {
                const width = bar.style.width;
                bar.style.width = '0%';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        }, 1500);
    });
</script>
@endsection