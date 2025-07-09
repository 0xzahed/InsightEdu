@extends('layouts.app')

@section('title', 'Exam Attempt - ' . $exam->title)

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-4 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('exams.index') }}" class="text-gray-600 hover:text-gray-900">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $exam->title }}</h1>
                        <p class="text-sm text-gray-600">{{ $exam->course->title }}</p>
                    </div>
                </div>
                
                <!-- Timer -->
                <div class="flex items-center space-x-4">
                    <div id="timer" class="bg-red-50 border border-red-200 rounded-lg px-4 py-2">
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span id="time-remaining" class="font-mono text-lg font-semibold text-red-600">
                                {{ $exam->duration }}:00
                            </span>
                        </div>
                        <p class="text-xs text-red-600">Time Remaining</p>
                    </div>
                    
                    <button id="submit-exam" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                        Submit Exam
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
            <div class="flex items-center justify-between text-sm text-gray-600 mb-2">
                <span>Progress</span>
                <span id="progress-text">0 of {{ $questions->count() }} questions answered</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div id="progress-bar" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
            </div>
        </div>
    </div>

    <!-- Exam Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form id="exam-form" method="POST" action="{{ route('exams.submit', $exam) }}">
            @csrf
            
            <div id="questions-container">
                @foreach($questions as $index => $question)
                <div class="question-card bg-white rounded-lg shadow-sm border p-6 mb-6 {{ $index === 0 ? 'active' : 'hidden' }}" data-question-id="{{ $question->id }}">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm font-medium">
                                    Question {{ $index + 1 }}
                                </span>
                                <span class="text-sm text-gray-600">{{ $question->points }} point{{ $question->points !== 1 ? 's' : '' }}</span>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">{{ $question->question }}</h3>
                        </div>
                    </div>

                    <div class="space-y-3">
                        @if($question->type === 'multiple_choice')
                            @foreach($question->getOptionsArray() as $optionIndex => $option)
                            <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="radio" name="question_{{ $question->id }}" value="{{ $option }}" 
                                       class="mr-3 text-blue-600 question-input" data-question-id="{{ $question->id }}">
                                <span class="text-gray-900">{{ $option }}</span>
                            </label>
                            @endforeach
                        @elseif($question->type === 'true_false')
                            <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="radio" name="question_{{ $question->id }}" value="True" 
                                       class="mr-3 text-blue-600 question-input" data-question-id="{{ $question->id }}">
                                <span class="text-gray-900">True</span>
                            </label>
                            <label class="flex items-center p-3 border rounded-lg hover:bg-gray-50 cursor-pointer">
                                <input type="radio" name="question_{{ $question->id }}" value="False" 
                                       class="mr-3 text-blue-600 question-input" data-question-id="{{ $question->id }}">
                                <span class="text-gray-900">False</span>
                            </label>
                        @elseif($question->type === 'short_answer')
                            <input type="text" name="question_{{ $question->id }}" 
                                   class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 question-input" 
                                   data-question-id="{{ $question->id }}" placeholder="Enter your answer...">
                        @elseif($question->type === 'essay')
                            <textarea name="question_{{ $question->id }}" rows="6" 
                                      class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 question-input" 
                                      data-question-id="{{ $question->id }}" placeholder="Enter your essay answer..."></textarea>
                        @endif
                    </div>

                    <!-- Navigation buttons -->
                    <div class="flex justify-between items-center mt-6 pt-4 border-t">
                        <button type="button" class="prev-question px-4 py-2 text-gray-600 hover:text-gray-900 disabled:opacity-50 disabled:cursor-not-allowed" 
                                {{ $index === 0 ? 'disabled' : '' }}>
                            ← Previous
                        </button>
                        
                        <span class="text-sm text-gray-600">{{ $index + 1 }} of {{ $questions->count() }}</span>
                        
                        @if($index === $questions->count() - 1)
                            <button type="button" id="final-submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-medium">
                                Submit Exam
                            </button>
                        @else
                            <button type="button" class="next-question bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                                Next →
                            </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </form>
    </div>

    <!-- Question Navigator Sidebar -->
    <div class="fixed right-4 top-1/2 transform -translate-y-1/2 bg-white rounded-lg shadow-lg border p-4 max-h-96 overflow-y-auto">
        <h4 class="font-semibold text-gray-900 mb-3">Questions</h4>
        <div class="grid grid-cols-5 gap-2">
            @foreach($questions as $index => $question)
            <button type="button" class="question-nav w-8 h-8 rounded border text-sm font-medium hover:bg-gray-100 
                                         {{ $index === 0 ? 'bg-blue-100 border-blue-300 text-blue-700' : 'text-gray-600' }}" 
                    data-question-index="{{ $index }}" data-question-id="{{ $question->id }}">
                {{ $index + 1 }}
            </button>
            @endforeach
        </div>
        <div class="mt-4 space-y-1 text-xs">
            <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-green-100 border border-green-300 rounded"></div>
                <span class="text-gray-600">Answered</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-blue-100 border border-blue-300 rounded"></div>
                <span class="text-gray-600">Current</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-gray-100 border border-gray-300 rounded"></div>
                <span class="text-gray-600">Unanswered</span>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="submit-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md mx-4">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Submit Exam?</h3>
        <p class="text-gray-600 mb-6">Are you sure you want to submit your exam? You cannot change your answers after submission.</p>
        <div class="flex space-x-3">
            <button type="button" id="cancel-submit" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                Cancel
            </button>
            <button type="button" id="confirm-submit" class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg">
                Submit Exam
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentQuestion = 0;
    const questions = document.querySelectorAll('.question-card');
    const totalQuestions = questions.length;
    const answers = {};
    let examStartTime = Date.now();
    let examDuration = {{ $exam->duration }} * 60; // Convert to seconds
    let timeRemaining = examDuration;
    
    // Initialize existing answers if any
    @if($attempt->answers)
        const existingAnswers = @json($attempt->answers);
        Object.assign(answers, existingAnswers);
        
        // Set form values for existing answers
        Object.keys(existingAnswers).forEach(questionId => {
            const input = document.querySelector(`[name="question_${questionId}"]`);
            if (input) {
                if (input.type === 'radio') {
                    const radioInput = document.querySelector(`[name="question_${questionId}"][value="${existingAnswers[questionId]}"]`);
                    if (radioInput) radioInput.checked = true;
                } else {
                    input.value = existingAnswers[questionId];
                }
            }
        });
    @endif
    
    // Timer functionality
    function updateTimer() {
        const hours = Math.floor(timeRemaining / 3600);
        const minutes = Math.floor((timeRemaining % 3600) / 60);
        const seconds = timeRemaining % 60;
        
        const display = hours > 0 
            ? `${hours}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`
            : `${minutes}:${seconds.toString().padStart(2, '0')}`;
            
        document.getElementById('time-remaining').textContent = display;
        
        if (timeRemaining <= 0) {
            submitExam(true); // Auto-submit when time runs out
            return;
        }
        
        timeRemaining--;
    }
    
    const timerInterval = setInterval(updateTimer, 1000);
    
    // Question navigation
    function showQuestion(index) {
        questions.forEach((q, i) => {
            q.classList.toggle('hidden', i !== index);
            q.classList.toggle('active', i === index);
        });
        
        // Update navigation buttons
        document.querySelectorAll('.question-nav').forEach((btn, i) => {
            btn.classList.remove('bg-blue-100', 'border-blue-300', 'text-blue-700');
            btn.classList.add('text-gray-600');
            
            if (i === index) {
                btn.classList.add('bg-blue-100', 'border-blue-300', 'text-blue-700');
                btn.classList.remove('text-gray-600');
            } else if (answers[btn.dataset.questionId]) {
                btn.classList.add('bg-green-100', 'border-green-300', 'text-green-700');
                btn.classList.remove('text-gray-600');
            }
        });
        
        currentQuestion = index;
        updateProgress();
    }
    
    function updateProgress() {
        const answeredCount = Object.keys(answers).length;
        const progressPercent = (answeredCount / totalQuestions) * 100;
        
        document.getElementById('progress-bar').style.width = progressPercent + '%';
        document.getElementById('progress-text').textContent = `${answeredCount} of ${totalQuestions} questions answered`;
    }
    
    // Navigation button handlers
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('next-question')) {
            if (currentQuestion < totalQuestions - 1) {
                showQuestion(currentQuestion + 1);
            }
        }
        
        if (e.target.classList.contains('prev-question')) {
            if (currentQuestion > 0) {
                showQuestion(currentQuestion - 1);
            }
        }
        
        if (e.target.classList.contains('question-nav')) {
            const index = parseInt(e.target.dataset.questionIndex);
            showQuestion(index);
        }
    });
    
    // Answer tracking
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('question-input')) {
            const questionId = e.target.dataset.questionId;
            answers[questionId] = e.target.value;
            
            // Save answer to backend
            saveAnswer(questionId, e.target.value);
            updateProgress();
            
            // Update navigation button appearance
            const navBtn = document.querySelector(`[data-question-id="${questionId}"]`);
            if (navBtn && !navBtn.classList.contains('bg-blue-100')) {
                navBtn.classList.add('bg-green-100', 'border-green-300', 'text-green-700');
                navBtn.classList.remove('text-gray-600');
            }
        }
    });
    
    // Save answer to backend
    function saveAnswer(questionId, answer) {
        fetch(`{{ route('exams.saveAnswer', $exam) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                question_id: questionId,
                answer: answer
            })
        });
    }
    
    // Submit functionality
    function submitExam(autoSubmit = false) {
        clearInterval(timerInterval);
        
        if (!autoSubmit) {
            document.getElementById('submit-modal').classList.remove('hidden');
        } else {
            document.getElementById('exam-form').submit();
        }
    }
    
    document.getElementById('submit-exam').addEventListener('click', () => submitExam());
    document.getElementById('final-submit').addEventListener('click', () => submitExam());
    
    document.getElementById('confirm-submit').addEventListener('click', function() {
        document.getElementById('exam-form').submit();
    });
    
    document.getElementById('cancel-submit').addEventListener('click', function() {
        document.getElementById('submit-modal').classList.add('hidden');
    });
    
    // Prevent accidental page leave
    window.addEventListener('beforeunload', function(e) {
        if (Object.keys(answers).length > 0) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
    
    // Initialize
    updateProgress();
});
</script>
@endsection
