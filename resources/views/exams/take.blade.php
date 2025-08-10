@extends('layouts.dashboard')

@section('title', 'Take Exam - ' . $exam->title)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Exam Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $exam->title }}</h1>
                <p class="text-gray-600 mb-4">{{ $exam->course->name }}</p>
                @if($exam->description)
                    <p class="text-gray-700 mb-4">{{ $exam->description }}</p>
                @endif
            </div>
            
            <!-- Timer -->
            @if($exam->duration)
            @php
                // Unified authoritative remaining time using model helper
                $currentAttempt = $attempt ?? $ongoingAttempt ?? null;
                $timeLeftSeconds = $exam->duration * 60;
                if ($currentAttempt) {
                    // Use model method if available (safer & reusable)
                    if (method_exists($currentAttempt, 'getRemainingSeconds')) {
                        $calc = $currentAttempt->getRemainingSeconds();
                    } else {
                        $durationSeconds = $exam->duration * 60;
                        $startedAt = \Carbon\Carbon::parse($currentAttempt->started_at);
                        $elapsed = now()->diffInSeconds($startedAt);
                        $calc = max(0, $durationSeconds - $elapsed);
                    }
                    // Clamp in case of any anomaly (e.g., negative elapsed / timezone skew producing > duration)
                    $timeLeftSeconds = min($exam->duration * 60, max(0, $calc));
                }

                // Defensive: never exceed declared duration
                if ($timeLeftSeconds > $exam->duration * 60) {
                    $timeLeftSeconds = $exam->duration * 60;
                }

                $minutes = intdiv($timeLeftSeconds, 60);
                $seconds = $timeLeftSeconds % 60;
                $timeDisplay = sprintf('%d:%02d', $minutes, $seconds);

                $warningClass = '';
                $containerClass = '';
                if ($timeLeftSeconds <= 300) {
                    $warningClass = 'text-red-600';
                    $containerClass = 'bg-red-50 border border-red-200';
                } elseif ($timeLeftSeconds <= 600) {
                    $warningClass = 'text-orange-600';
                    $containerClass = 'bg-orange-50 border border-orange-200';
                } else {
                    $warningClass = 'text-green-600';
                    $containerClass = 'bg-green-50 border border-green-200';
                }
            @endphp
            <div class="{{ $containerClass }} rounded-lg p-4">
                <div class="text-gray-800 font-semibold">Time Remaining</div>
                <div id="timer" class="text-2xl font-bold {{ $warningClass }} {{ $timeLeftSeconds <= 300 ? 'timer-warning' : '' }}">
                    {{ $timeDisplay }}
                </div>
                @if($timeLeftSeconds <= 300)
                <div class="text-sm text-red-600 mt-1">⚠️ Less than 5 minutes left!</div>
                @endif
            </div>
            @endif
        </div>

        <!-- Exam Info -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6 pt-6 border-t">
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $exam->total_points }}</div>
                <div class="text-sm text-gray-600">Total Points</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ $exam->duration }}</div>
                <div class="text-sm text-gray-600">Minutes</div>
            </div>
            <div class="text-center">
                @php
                    $questionCount = 0;
                    if ($exam->exam_content) {
                        $examContent = is_string($exam->exam_content) ? json_decode($exam->exam_content, true) : $exam->exam_content;
                        $questionCount = count($examContent ?? []);
                    } else {
                        $questionCount = $exam->questions->count();
                    }
                @endphp
                <div class="text-2xl font-bold text-purple-600">{{ $questionCount }}</div>
                <div class="text-sm text-gray-600">Questions</div>
            </div>
        </div>
    </div>

    <!-- Exam Content -->
    <form id="examForm" method="POST" action="{{ route('exams.submit', $exam->id) }}" enctype="multipart/form-data">
        @csrf
        @if(isset($attempt))
            <input type="hidden" name="attempt_id" value="{{ $attempt->id }}">
        @elseif(isset($ongoingAttempt))
            <input type="hidden" name="attempt_id" value="{{ $ongoingAttempt->id }}">
        @endif

        @if($exam->exam_type === 'mcq' || $exam->exam_type === 'text')
            <!-- Mixed Questions (MCQ + Short Answer) -->
            @php
                // Check if questions are stored in exam_content JSON field (enhanced exam)
                $questions = [];
                if ($exam->exam_content) {
                    $examContent = is_string($exam->exam_content) ? json_decode($exam->exam_content, true) : $exam->exam_content;
                    $questions = $examContent ?? [];
                } else {
                    // Fallback to relationship questions (legacy)
                    $questions = $exam->questions->toArray();
                }
                // Debug: Log questions count
                \Log::info('Exam Questions Debug', ['count' => count($questions), 'questions' => $questions]);
            @endphp
            
            @if(empty($questions))
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="text-center py-8">
                        <div class="text-gray-500 text-lg">No questions available for this exam.</div>
                        <p class="text-gray-400 mt-2">Please contact your instructor.</p>
                    </div>
                </div>
            @else
                @foreach($questions as $index => $question)
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">
                            Question {{ $index + 1 }}
                            @if(($question['type'] ?? '') === 'multiple_choice')
                                <span class="text-sm font-normal text-blue-600 ml-2">(Multiple Choice)</span>
                            @elseif(($question['type'] ?? '') === 'short_answer')
                                <span class="text-sm font-normal text-green-600 ml-2">(Short Answer)</span>
                            @endif
                        </h3>
                        <span class="bg-blue-100 text-blue-800 text-sm font-medium px-2.5 py-0.5 rounded">
                            {{ $question['points'] ?? 0 }} marks
                        </span>
                    </div>
                    
                    <p class="text-gray-700 mb-4">{{ $question['question'] ?? '' }}</p>
                    
                    @if(($question['type'] ?? '') === 'multiple_choice')
                        <div class="space-y-2">
                            @php
                                $options = $question['options'] ?? [];
                                $questionId = $question['id'] ?? $index + 1;
                                $savedAnswer = isset($ongoingAttempt) ? (($ongoingAttempt->answers)['question_' . $questionId] ?? null) : null;
                            @endphp
                            
                            @foreach($options as $optionIndex => $option)
                            <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="radio" 
                                       name="question_{{ $questionId }}" 
                                       value="{{ $optionIndex }}"
                                       {{ $savedAnswer == $optionIndex ? 'checked' : '' }}
                                       class="mr-3 text-blue-600 focus:ring-blue-500">
                                <span class="text-gray-700">{{ $option }}</span>
                            </label>
                            @endforeach
                        </div>
                    @elseif(($question['type'] ?? '') === 'short_answer')
                        <div>
                            @php
                                $questionId = $question['id'] ?? $index + 1;
                                $savedText = isset($ongoingAttempt) ? (($ongoingAttempt->answers)['question_' . $questionId] ?? '') : '';
                            @endphp
                            <textarea name="question_{{ $questionId }}" 
                                      rows="6" 
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 resize-vertical"
                                      placeholder="Type your answer here...">{{ $savedText }}</textarea>
                            <p class="text-sm text-gray-500 mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                This question will be manually graded by your instructor.
                            </p>
                        </div>
                    @endif
                </div>
                @endforeach
            @endif

        @elseif($exam->exam_type === 'file')
            <!-- File-based Exam -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Exam Materials</h3>
                
                @if($exam->file_type === 'google_drive')
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-2"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m14 6 6 6-6 6"></path>
                            </svg>
                            <div>
                                <p class="font-medium text-blue-800">Exam File (Google Drive)</p>
                                <a href="{{ $exam->file_path }}" target="_blank" class="text-blue-600 hover:text-blue-800 underline">
                                    Open Exam File
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <div>
                                <p class="font-medium text-green-800">{{ $exam->file_name ?? 'Exam File' }}</p>
                                <a href="{{ asset('storage/' . $exam->file_path) }}" target="_blank" class="text-green-600 hover:text-green-800 underline">
                                    Download Exam File
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="mt-6">
                    <label for="answer_file" class="block text-sm font-medium text-gray-700 mb-2">
                        Upload Your Answer File
                    </label>
                    <input type="file" 
                           id="answer_file" 
                           name="answer_file" 
                           accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="mt-2 text-sm text-gray-500">
                        Accepted formats: PDF, DOC, DOCX, TXT, JPG, JPEG, PNG (Max: 10MB)
                    </p>
                </div>
            </div>

        @elseif($exam->exam_type === 'text')
            <!-- Text-based Exam -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Exam Instructions</h3>
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
                    <p class="text-gray-700 whitespace-pre-line">{{ $exam->exam_content }}</p>
                </div>

                <div>
                    <label for="text_answer" class="block text-sm font-medium text-gray-700 mb-2">
                        Your Answer
                    </label>
                    <textarea id="text_answer" 
                              name="text_answer" 
                              rows="10" 
                              class="block w-full border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Write your answer here...">{{ isset($ongoingAttempt) ? (($ongoingAttempt->answers)['text_answer'] ?? '') : '' }}</textarea>
                </div>
            </div>
        @endif

        <!-- Submit Section -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center">
                <div>
                    <button type="button" id="saveProgress" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded-lg">
                        Save Progress
                    </button>
                </div>
                <div>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg">
                        Submit Exam
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@if($exam->duration)
@php
    // Calculate remaining time for meta data only
    $timeLeftSeconds = $exam->duration * 60;
    $currentAttempt = $attempt ?? $ongoingAttempt ?? null;
    if ($currentAttempt) {
        $startedAt = \Carbon\Carbon::parse($currentAttempt->started_at);
        $elapsedSeconds = now()->diffInSeconds($startedAt);
        $timeLeftSeconds = max(0, ($exam->duration * 60) - $elapsedSeconds);
        
        // Auto-redirect if time is up
        if ($timeLeftSeconds <= 0) {
            echo '<script>
                alert("Time is up! Redirecting to submit...");
                window.location.href = "' . route('exams.submit', $exam->id) . '";
            </script>';
        }
    }
@endphp
<div id="examMeta"
     data-time-left="{{ $timeLeftSeconds }}"
     data-save-url="{{ route('exams.save-progress', $exam->id) }}"
     data-exam-id="{{ $exam->id }}"
     data-attempt-id="{{ $currentAttempt->id ?? '' }}">
</div>

<!-- Server-side timer display with auto-refresh -->
<meta http-equiv="refresh" content="60">
<style>
    .timer-warning { animation: pulse 2s infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.7; } }
</style>
@endif

@section('scripts')
@parent
<!-- Use server-side timer instead of JavaScript for better security -->
<script>
// Simplified JavaScript - only for UX, not for actual timing
document.addEventListener('DOMContentLoaded', function() {
    // Page leave warning
    window.addEventListener('beforeunload', function(e) {
        if (!document.querySelector('#examForm').submitted) {
            e.preventDefault();
            e.returnValue = 'Are you sure you want to leave? Your progress may be lost.';
            return e.returnValue;
        }
    });
    
    // Auto-refresh every 60 seconds to sync with server
    setTimeout(function() {
        location.reload();
    }, 60000);
    
    // Submit confirmation
    const examForm = document.getElementById('examForm');
    if (examForm) {
        examForm.addEventListener('submit', function() {
            this.submitted = true;
        });
    }
});
</script>
@endsection
@endsection
