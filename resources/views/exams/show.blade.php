@extends('layouts.app')

@section('title', 'Exam Details - ' . $exam->title)

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center space-x-4 mb-4">
                <a href="{{ route('exams.index') }}" class="text-gray-600 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $exam->title }}</h1>
                    <p class="text-gray-600">{{ $exam->course->title }}</p>
                </div>
            </div>
        </div>

        <!-- Exam Details -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Basic Info -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Exam Information</h3>
                        <dl class="space-y-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-600">Course</dt>
                                <dd class="text-sm text-gray-900">{{ $exam->course->title }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-600">Instructor</dt>
                                <dd class="text-sm text-gray-900">{{ $exam->instructor->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-600">Total Points</dt>
                                <dd class="text-sm text-gray-900">{{ $exam->total_points }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-600">Passing Score</dt>
                                <dd class="text-sm text-gray-900">{{ $exam->passing_score }}%</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-600">Duration</dt>
                                <dd class="text-sm text-gray-900">{{ $exam->duration_formatted }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-600">Status</dt>
                                <dd class="text-sm">
                                    @if($exam->status === 'published')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Published
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Draft
                                        </span>
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Schedule -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Schedule</h3>
                        <dl class="space-y-3">
                            @if($exam->start_datetime)
                            <div>
                                <dt class="text-sm font-medium text-gray-600">Start Date & Time</dt>
                                <dd class="text-sm text-gray-900">{{ $exam->start_datetime->format('M d, Y g:i A') }}</dd>
                            </div>
                            @endif
                            @if($exam->end_datetime)
                            <div>
                                <dt class="text-sm font-medium text-gray-600">End Date & Time</dt>
                                <dd class="text-sm text-gray-900">{{ $exam->end_datetime->format('M d, Y g:i A') }}</dd>
                            </div>
                            @endif
                            <div>
                                <dt class="text-sm font-medium text-gray-600">Max Attempts</dt>
                                <dd class="text-sm text-gray-900">
                                    @if($exam->max_attempts === -1)
                                        Unlimited
                                    @else
                                        {{ $exam->max_attempts }}
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-600">Late Submissions</dt>
                                <dd class="text-sm text-gray-900">
                                    {{ $exam->allow_late_submission ? 'Allowed' : 'Not Allowed' }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Description -->
                @if($exam->description)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Description</h3>
                    <div class="prose max-w-none">
                        <p class="text-gray-700">{{ $exam->description }}</p>
                    </div>
                </div>
                @endif

                <!-- Questions -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Questions</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Total Questions</span>
                            <span class="font-medium text-gray-900">{{ $exam->questions()->count() }}</span>
                        </div>
                    </div>
                </div>

                <!-- Security Settings -->
                @if($exam->require_webcam || $exam->screen_recording || $exam->browser_lockdown || $exam->disable_copy_paste)
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Security Settings</h3>
                    <div class="space-y-2">
                        @if($exam->require_webcam)
                            <div class="flex items-center text-sm text-gray-700">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Webcam monitoring required
                            </div>
                        @endif
                        @if($exam->screen_recording)
                            <div class="flex items-center text-sm text-gray-700">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Screen recording enabled
                            </div>
                        @endif
                        @if($exam->browser_lockdown)
                            <div class="flex items-center text-sm text-gray-700">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Browser lockdown active
                            </div>
                        @endif
                        @if($exam->disable_copy_paste)
                            <div class="flex items-center text-sm text-gray-700">
                                <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                </svg>
                                Copy/paste disabled
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Actions -->
                <div class="flex justify-end space-x-4">
                    @if(auth()->user()->role === 'instructor' && $exam->instructor_id === auth()->id())
                        <a href="{{ route('exams.edit', $exam) }}" class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded-lg font-medium">
                            Edit Exam
                        </a>
                    @endif
                    
                    @if(auth()->user()->role === 'student' && $exam->isActive())
                        <a href="{{ route('exams.attempt', $exam) }}" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium">
                            Start Exam
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
