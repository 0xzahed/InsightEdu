@extends('layouts.dashboard')

@section('title', 'Exam Result - ' . $exam->title)

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $exam->title }}</h1>
                    <p class="text-gray-600">{{ $exam->course->title }}</p>
                </div>
                <a href="{{ route('exams.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    Back to Exams
                </a>
            </div>
        </div>

        <!-- Result Summary -->
        <div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Exam Results</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Score -->
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full 
                                {{ $attempt->getScorePercentage() >= $exam->passing_score ? 'bg-green-100' : 'bg-red-100' }} mb-4">
                        <span class="text-2xl font-bold 
                                     {{ $attempt->getScorePercentage() >= $exam->passing_score ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($attempt->getScorePercentage(), 1) }}%
                        </span>
                    </div>
                    <h3 class="font-semibold text-gray-900">Your Score</h3>
                    <p class="text-sm text-gray-600">{{ $attempt->score }} / {{ $exam->total_points }} points</p>
                </div>

                <!-- Status -->
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full 
                                {{ $attempt->getScorePercentage() >= $exam->passing_score ? 'bg-green-100' : 'bg-red-100' }} mb-4">
                        <svg class="w-8 h-8 {{ $attempt->getScorePercentage() >= $exam->passing_score ? 'text-green-600' : 'text-red-600' }}" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($attempt->getScorePercentage() >= $exam->passing_score)
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            @endif
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Status</h3>
                    <p class="text-sm {{ $attempt->getScorePercentage() >= $exam->passing_score ? 'text-green-600' : 'text-red-600' }}">
                        {{ $attempt->getScorePercentage() >= $exam->passing_score ? 'Passed' : 'Failed' }}
                    </p>
                </div>

                <!-- Time Spent -->
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-blue-100 mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Time Spent</h3>
                    <p class="text-sm text-gray-600">{{ $attempt->getTimeSpentFormatted() }}</p>
                </div>
            </div>
        </div>

        <!-- Exam Details -->
        <div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Exam Information</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-medium text-gray-900 mb-2">Submission Details</h4>
                    <dl class="space-y-1 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Submitted:</dt>
                            <dd class="text-gray-900">{{ $attempt->submitted_at->format('M j, Y g:i A') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Started:</dt>
                            <dd class="text-gray-900">{{ $attempt->started_at->format('M j, Y g:i A') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Status:</dt>
                            <dd class="text-gray-900 capitalize">{{ $attempt->status }}</dd>
                        </div>
                    </dl>
                </div>
                
                <div>
                    <h4 class="font-medium text-gray-900 mb-2">Exam Settings</h4>
                    <dl class="space-y-1 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Total Questions:</dt>
                            <dd class="text-gray-900">{{ $exam->questions()->count() }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Passing Score:</dt>
                            <dd class="text-gray-900">{{ $exam->passing_score }}%</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">Duration:</dt>
                            <dd class="text-gray-900">{{ $exam->duration_formatted }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Feedback -->
        @if($attempt->feedback)
        <div class="bg-white rounded-lg shadow-sm border p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Instructor Feedback</h3>
            <div class="prose max-w-none">
                <p class="text-gray-700">{{ $attempt->feedback }}</p>
            </div>
        </div>
        @endif

        <!-- Question Review (Optional - can be enabled/disabled by instructor) -->
        @if($exam->show_answers_after_submission ?? false)
        <div class="bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Question Review</h3>
            
            <div class="space-y-6">
                @foreach($exam->questions as $index => $question)
                <div class="border-b pb-6 last:border-b-0 last:pb-0">
                    <div class="flex items-start justify-between mb-3">
                        <h4 class="font-medium text-gray-900">Question {{ $index + 1 }}</h4>
                        <div class="flex items-center space-x-2">
                            @php
                                $studentAnswer = $attempt->answers[$question->id] ?? null;
                                $isCorrect = $studentAnswer === $question->correct_answer;
                            @endphp
                            
                            @if($isCorrect)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Correct
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                    </svg>
                                    Incorrect
                                </span>
                            @endif
                            <span class="text-sm text-gray-600">{{ $question->points }} pt{{ $question->points !== 1 ? 's' : '' }}</span>
                        </div>
                    </div>
                    
                    <p class="text-gray-900 mb-4">{{ $question->question }}</p>
                    
                    <div class="space-y-2">
                        <div>
                            <span class="text-sm font-medium text-gray-700">Your Answer:</span>
                            <span class="ml-2 text-sm {{ $isCorrect ? 'text-green-600' : 'text-red-600' }}">
                                {{ $studentAnswer ?: 'No answer provided' }}
                            </span>
                        </div>
                        
                        @if(!$isCorrect)
                        <div>
                            <span class="text-sm font-medium text-gray-700">Correct Answer:</span>
                            <span class="ml-2 text-sm text-green-600">{{ $question->correct_answer }}</span>
                        </div>
                        @endif
                        
                        @if($question->explanation)
                        <div class="mt-3 p-3 bg-blue-50 rounded-lg">
                            <span class="text-sm font-medium text-blue-900">Explanation:</span>
                            <p class="text-sm text-blue-800 mt-1">{{ $question->explanation }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
