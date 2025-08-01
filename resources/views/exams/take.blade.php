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
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="text-red-800 font-semibold">Time Remaining</div>
                <div id="timer" class="text-2xl font-bold text-red-600">
                    {{ $exam->duration }}:00
                </div>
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
                <div class="text-2xl font-bold text-purple-600">{{ $exam->questions->count() }}</div>
                <div class="text-sm text-gray-600">Questions</div>
            </div>
        </div>
    </div>

    <!-- Exam Content -->
    <form id="examForm" method="POST" action="{{ route('exams.submit', $exam->id) }}">
        @csrf
        @if(isset($attempt))
            <input type="hidden" name="attempt_id" value="{{ $attempt->id }}">
        @elseif(isset($ongoingAttempt))
            <input type="hidden" name="attempt_id" value="{{ $ongoingAttempt->id }}">
        @endif

        @if($exam->exam_type === 'mcq')
            <!-- MCQ Questions -->
            @foreach($exam->questions as $index => $question)
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Question {{ $index + 1 }}
                    </h3>
                    <span class="bg-blue-100 text-blue-800 text-sm font-medium px-2.5 py-0.5 rounded">
                        {{ $question->points }} points
                    </span>
                </div>
                
                <p class="text-gray-700 mb-4">{{ $question->question_text }}</p>
                
                <div class="space-y-2">
                    @php
                        $options = json_decode($question->options, true);
                        $savedAnswer = isset($ongoingAttempt) ? json_decode($ongoingAttempt->answers, true)['question_' . $question->id] ?? null : null;
                    @endphp
                    
                    @foreach($options as $optionIndex => $option)
                    <label class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" 
                               name="question_{{ $question->id }}" 
                               value="{{ $optionIndex }}"
                               {{ $savedAnswer == $optionIndex ? 'checked' : '' }}
                               class="mr-3 text-blue-600 focus:ring-blue-500">
                        <span class="text-gray-700">{{ $option }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            @endforeach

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
                              placeholder="Write your answer here...">{{ isset($ongoingAttempt) ? json_decode($ongoingAttempt->answers, true)['text_answer'] ?? '' : '' }}</textarea>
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
<script>
// Timer functionality
let timeLeft = {{ $exam->duration * 60 }}; // Convert minutes to seconds

// If there's an ongoing attempt, adjust time
@if(isset($ongoingAttempt))
    const startedAt = new Date('{{ $ongoingAttempt->started_at }}');
    const now = new Date();
    const elapsedSeconds = Math.floor((now - startedAt) / 1000);
    timeLeft = Math.max(0, timeLeft - elapsedSeconds);
@endif

function updateTimer() {
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    
    document.getElementById('timer').textContent = 
        `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
    
    if (timeLeft <= 0) {
        alert('Time is up! Your exam will be submitted automatically.');
        document.getElementById('examForm').submit();
        return;
    }
    
    timeLeft--;
}

// Update timer every second
const timerInterval = setInterval(updateTimer, 1000);

// Auto-submit when time runs out
window.addEventListener('beforeunload', function() {
    clearInterval(timerInterval);
});
</script>
@endif

<script>
// Save progress functionality
document.getElementById('saveProgress')?.addEventListener('click', function() {
    const formData = new FormData(document.getElementById('examForm'));
    
    fetch('{{ route('exams.save-progress', $exam->id) }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Progress saved successfully!');
        } else {
            alert('Error saving progress. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error saving progress. Please try again.');
    });
});

// Confirm before leaving page
window.addEventListener('beforeunload', function(e) {
    e.preventDefault();
    e.returnValue = '';
});
</script>
@endsection
