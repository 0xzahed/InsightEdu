@extends('layouts.dashboard')

@section('title', $exam->title)

@section('content')
<div class="container mx-auto px-4 py-6 max-w-7xl">
    <!-- Page Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3 mb-4">
                    <a href="{{ route('exams.index') }}"
                        class="text-gray-600 hover:text-gray-900 transition-colors">
                        <i class="fas fa-arrow-left text-lg"></i>
                    </a>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 truncate">{{ $exam->title }}</h1>
                </div>

                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                        {{ $exam->course->title ?? 'General' }}
                    </span>
                    <span class="px-3 py-1 text-sm font-medium rounded-full 
                        {{ $exam->status === 'published' ? 'bg-green-100 text-green-800' : 
                           ($exam->status === 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ ucfirst($exam->status) }}
                    </span>

                    @php
                    $now = now();
                    $isActive = $exam->status === 'published' &&
                    (!$exam->start_datetime || $exam->start_datetime <= $now) &&
                        (!$exam->end_datetime || $exam->end_datetime >= $now);
                        $isUpcoming = $exam->start_datetime && $exam->start_datetime > $now;
                        $isExpired = $exam->end_datetime && $exam->end_datetime < $now;
                            @endphp

                            @if($isActive)
                            <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">
                            <i class="fas fa-play mr-1"></i>Active
                            </span>
                            @elseif($isUpcoming)
                            <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                                <i class="fas fa-clock mr-1"></i>Upcoming
                            </span>
                            @elseif($isExpired)
                            <span class="bg-red-100 text-red-800 text-sm font-medium px-3 py-1 rounded-full">
                                <i class="fas fa-times-circle mr-1"></i>Expired
                            </span>
                            @endif
                </div>

                <p class="text-gray-600 text-lg">{{ $exam->description }}</p>
            </div>

            <!-- Exam Actions -->
            <div class="w-full lg:w-auto flex flex-col gap-2">
                @if(auth()->user()->role === 'instructor')
                <div class="flex flex-col sm:flex-row gap-2">
                    <a href="{{ route('exams.edit', $exam) }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-edit"></i>
                        Edit Exam
                    </a>
                    <a href="{{ route('exams.attempts', $exam) }}"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-list"></i>
                        View Attempts ({{ $exam->attempts->count() }})
                    </a>
                </div>
                @else
                @php
                $userAttempt = $exam->getAttemptForStudent(auth()->user()->id);
                $canTake = $isActive && (!$userAttempt || !$userAttempt->is_submitted);
                @endphp
                @if($canTake)
                <a href="{{ route('exams.take', $exam) }}"
                    class="bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-lg flex items-center justify-center gap-2">
                    <i class="fas fa-play"></i>
                    {{ $userAttempt ? 'Resume Exam' : 'Start Exam' }}
                </a>
                @elseif($userAttempt && $userAttempt->is_submitted)
                <a href="{{ route('exams.result', $exam) }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center justify-center gap-2">
                    <i class="fas fa-chart-bar"></i>
                    View Results
                </a>
                @endif
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Exam Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Exam Information -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Exam Information</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-clock text-blue-500"></i>
                            <span class="font-medium text-gray-700">Duration</span>
                        </div>
                        <p class="text-gray-900 font-semibold">{{ $exam->duration ?? 60 }} minutes</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-question-circle text-green-500"></i>
                            <span class="font-medium text-gray-700">Questions</span>
                        </div>
                        <p class="text-gray-900 font-semibold">{{ $exam->questions->count() }}</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-star text-yellow-500"></i>
                            <span class="font-medium text-gray-700">Total Points</span>
                        </div>
                        <p class="text-gray-900 font-semibold">{{ $exam->total_points ?? 100 }}</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-percentage text-purple-500"></i>
                            <span class="font-medium text-gray-700">Passing Score</span>
                        </div>
                        <p class="text-gray-900 font-semibold">{{ $exam->passing_score ?? 60 }}%</p>
                    </div>
                </div>

                @if($exam->start_datetime || $exam->end_datetime)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    @if($exam->start_datetime)
                    <div class="bg-blue-50 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-calendar-plus text-blue-500"></i>
                            <span class="font-medium text-blue-700">Start Time</span>
                        </div>
                        <p class="text-blue-900 font-semibold">{{ $exam->start_datetime->format('M j, Y \a\t g:i A') }}</p>
                    </div>
                    @endif

                    @if($exam->end_datetime)
                    <div class="bg-red-50 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-calendar-times text-red-500"></i>
                            <span class="font-medium text-red-700">End Time</span>
                        </div>
                        <p class="text-red-900 font-semibold">{{ $exam->end_datetime->format('M j, Y \a\t g:i A') }}</p>
                    </div>
                    @endif
                </div>
                @endif

                <!-- Exam Settings -->
                @if($exam->max_attempts || $exam->shuffle_questions || $exam->shuffle_answers)
                <div class="border-t border-gray-200 pt-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Exam Settings</h3>
                    <div class="space-y-2 text-sm">
                        @if($exam->max_attempts)
                        <div class="flex items-center gap-2">
                            <i class="fas fa-redo text-orange-500"></i>
                            <span class="text-gray-600">Maximum attempts: <strong>{{ $exam->max_attempts }}</strong></span>
                        </div>
                        @endif

                        @if($exam->shuffle_questions)
                        <div class="flex items-center gap-2">
                            <i class="fas fa-random text-purple-500"></i>
                            <span class="text-gray-600">Questions are shuffled</span>
                        </div>
                        @endif

                        @if($exam->shuffle_answers)
                        <div class="flex items-center gap-2">
                            <i class="fas fa-shuffle text-indigo-500"></i>
                            <span class="text-gray-600">Answer choices are shuffled</span>
                        </div>
                        @endif

                        @if($exam->auto_submit)
                        <div class="flex items-center gap-2">
                            <i class="fas fa-clock text-red-500"></i>
                            <span class="text-gray-600">Auto-submit when time expires</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <!-- Security Settings (if any) -->
            @if($exam->require_webcam || $exam->screen_recording || $exam->browser_lockdown || $exam->disable_copy_paste)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Security Requirements</h3>
                <div class="space-y-3 text-sm">
                    @if($exam->require_webcam)
                    <div class="flex items-center gap-2 text-orange-600">
                        <i class="fas fa-video"></i>
                        <span>Webcam monitoring is required</span>
                    </div>
                    @endif

                    @if($exam->screen_recording)
                    <div class="flex items-center gap-2 text-red-600">
                        <i class="fas fa-desktop"></i>
                        <span>Screen recording is enabled</span>
                    </div>
                    @endif

                    @if($exam->browser_lockdown)
                    <div class="flex items-center gap-2 text-purple-600">
                        <i class="fas fa-lock"></i>
                        <span>Browser lockdown is active</span>
                    </div>
                    @endif

                    @if($exam->disable_copy_paste)
                    <div class="flex items-center gap-2 text-blue-600">
                        <i class="fas fa-ban"></i>
                        <span>Copy/paste is disabled</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Student Progress / Instructor Stats -->
        <div class="space-y-6">
            @if(auth()->user()->role === 'student')
            <!-- Student Progress -->
            @php
            $userAttempt = $exam->getAttemptForStudent(auth()->user()->id);
            @endphp

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Progress</h3>

                @if($userAttempt)
                @if($userAttempt->is_submitted)
                <!-- Completed -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span class="font-medium text-green-800">Exam Completed</span>
                    </div>
                    <p class="text-green-700 text-sm">
                        Completed on {{ $userAttempt->completed_at ? $userAttempt->completed_at->format('M j, Y \a\t g:i A') : 'N/A' }}
                    </p>
                </div>

                @if($userAttempt->score !== null)
                <div class="mb-4">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-gray-700 font-medium">Your Score</span>
                        <span class="text-2xl font-bold text-green-600">{{ number_format($userAttempt->score, 1) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-green-500 h-3 rounded-full transition-all duration-300"
                            style="width: {{ min($userAttempt->score ?? 0, 100) }}%"></div>
                    </div>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ $userAttempt->marks_obtained ?? 0 }} out of {{ $exam->total_points ?? 100 }} points
                    </p>
                </div>

                @if($userAttempt->score >= ($exam->passing_score ?? 60))
                <div class="bg-green-100 text-green-800 p-3 rounded-lg text-center">
                    <i class="fas fa-trophy mr-2"></i>
                    <strong>Congratulations! You passed!</strong>
                </div>
                @else
                <div class="bg-red-100 text-red-800 p-3 rounded-lg text-center">
                    <i class="fas fa-times-circle mr-2"></i>
                    <strong>You did not meet the passing score.</strong>
                </div>
                @endif
                @endif
                @else
                <!-- In Progress -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fas fa-clock text-yellow-500"></i>
                        <span class="font-medium text-yellow-800">Exam In Progress</span>
                    </div>
                    <p class="text-yellow-700 text-sm">
                        Started on {{ $userAttempt->started_at ? $userAttempt->started_at->format('M j, Y \a\t g:i A') : 'N/A' }}
                    </p>
                </div>
                @endif
                @else
                <!-- Not Started -->
                @if($canTake)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center">
                    <div class="flex items-center justify-center gap-2 mb-2">
                        <i class="fas fa-play-circle text-blue-500 text-2xl"></i>
                    </div>
                    <p class="font-medium text-blue-800">Ready to Start</p>
                    <p class="text-blue-600 text-sm">Click "Start Exam" to begin</p>
                </div>
                @else
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-center">
                    <div class="flex items-center justify-center gap-2 mb-2">
                        <i class="fas fa-lock text-gray-400 text-2xl"></i>
                    </div>
                    <p class="font-medium text-gray-600">Not Available</p>
                    <p class="text-gray-500 text-sm">
                        @if($isUpcoming)
                        Exam will be available on {{ $exam->start_datetime->format('M j, Y \a\t g:i A') }}
                        @elseif($isExpired)
                        Exam ended on {{ $exam->end_datetime->format('M j, Y \a\t g:i A') }}
                        @else
                        Exam is not currently active
                        @endif
                    </p>
                </div>
                @endif
                @endif

                <!-- Attempt Information -->
                @if($exam->max_attempts)
                <div class="mt-4 text-sm text-gray-600">
                    <div class="flex justify-between">
                        <span>Attempts:</span>
                        <span>{{ $userAttempt ? 1 : 0 }} / {{ $exam->max_attempts }}</span>
                    </div>
                </div>
                @endif
            </div>
            @else
            <!-- Instructor Statistics -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Exam Statistics</h3>

                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                        <span class="text-blue-700 font-medium">Total Attempts</span>
                        <span class="text-blue-900 font-bold">{{ $exam->attempts->count() }}</span>
                    </div>

                    <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                        <span class="text-green-700 font-medium">Completed</span>
                        <span class="text-green-900 font-bold">{{ $exam->attempts->where('is_submitted', true)->count() }}</span>
                    </div>

                    <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg">
                        <span class="text-yellow-700 font-medium">In Progress</span>
                        <span class="text-yellow-900 font-bold">{{ $exam->attempts->where('is_submitted', false)->count() }}</span>
                    </div>

                    @if($exam->attempts->where('is_submitted', true)->count() > 0)
                    <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                        <span class="text-purple-700 font-medium">Average Score</span>
                        <span class="text-purple-900 font-bold">
                            {{ number_format($exam->attempts->where('is_submitted', true)->avg('score') ?? 0, 1) }}%
                        </span>
                    </div>
                    @endif
                </div>

                <a href="{{ route('exams.attempts', $exam) }}"
                    class="block w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-lg font-medium transition-colors">
                    View All Attempts
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection