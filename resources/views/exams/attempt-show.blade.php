@extends('layouts.dashboard')

@section('title', 'Attempt Review')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-5xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Attempt Review</h1>
                <p class="text-gray-600">{{ $exam->title }} • Student: <span class="font-semibold">{{ $attempt->student->name ?? ('User #'.$attempt->student_id) }}</span></p>
            </div>
            <a href="{{ route('exams.attempts', $exam) }}" class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium">
                <i class="fas fa-arrow-left"></i> Back to Attempts
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6">
        <!-- Answers -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Submission</h2>
            </div>
            <div class="p-6 space-y-4">
                @if($exam->exam_type === 'mcq')
                    @forelse($exam->questions as $q)
                        @php
                            $key = 'question_'.$q->id;
                            $selected = $answers[$key] ?? null;
                        @endphp
                        <div class="bg-gray-50 rounded-lg p-4">
                            <div class="font-medium text-gray-900 mb-1">Q{{ $loop->iteration }}. {{ $q->question }}</div>
                            <div class="text-sm">
                                <span class="text-gray-600">Selected:</span>
                                <span class="font-semibold text-gray-800">{{ $selected !== null ? $selected : '—' }}</span>
                            </div>
                            <div class="text-sm mt-1">
                                <span class="text-gray-600">Correct:</span>
                                <span class="font-semibold text-green-700">{{ $q->correct_answer }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-gray-600">No questions found.</div>
                    @endforelse
                @elseif($exam->exam_type === 'file')
                    @php $filePath = $answers['answer_file'] ?? null; @endphp
                    @if($filePath)
                        <div>
                            <div class="mb-2 text-gray-700">Uploaded file:</div>
                            <a href="{{ asset('storage/'.$filePath) }}" target="_blank" class="text-blue-600 hover:underline inline-flex items-center gap-2">
                                <i class="fas fa-file"></i> {{ $answers['file_name'] ?? basename($filePath) }}
                            </a>
                        </div>
                    @else
                        <div class="text-gray-600">No file uploaded.</div>
                    @endif
                @elseif($exam->exam_type === 'text')
                    <div class="prose max-w-none">
                        <div class="text-gray-700 whitespace-pre-line">{{ $answers['text_answer'] ?? 'No answer provided.' }}</div>
                    </div>
                @else
                    <div class="text-gray-600">Unsupported exam type.</div>
                @endif
            </div>
        </div>

        <!-- Grading -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Grade</h2>
            </div>
            <div class="p-6">
                <form action="{{ route('exams.grade-attempt', [$exam, $attempt]) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-6 gap-4 items-end">
                    @csrf
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Score</label>
                        <div class="flex items-center gap-2">
                            <input type="number" name="score" step="0.01" min="0" max="{{ $exam->total_points }}" value="{{ old('score', $attempt->score) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
                            <span class="text-gray-500 text-sm">/ {{ $exam->total_points }}</span>
                        </div>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Feedback (optional)</label>
                        <input type="text" name="feedback" value="{{ old('feedback', $attempt->feedback) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" />
                    </div>
                    <div class="sm:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">&nbsp;</label>
                        <button class="w-full inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                            <i class="fas fa-check"></i> Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
@vite('resources/js/pages/exams-attempt-show.js')
@endsection
