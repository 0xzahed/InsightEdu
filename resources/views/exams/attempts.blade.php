@extends('layouts.dashboard')

@section('title', 'Exam Attempts')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-7xl">
    <!-- Page Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-1">Exam Attempts</h1>
                <p class="text-gray-600">{{ $exam->title }} • Total attempts: <span class="font-semibold text-gray-800">{{ $attempts->total() }}</span></p>
            </div>
                <a href="{{ route('exams.show', $exam) }}"
                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-arrow-left"></i>
                Back to Exam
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
    @if (session('info'))
        <div class="mb-4 bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg">
            {{ session('info') }}
        </div>
    @endif

    @if ($attempts->count() === 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <div class="max-w-md mx-auto">
                <i class="fas fa-users text-5xl text-gray-300 mb-3"></i>
                <h3 class="text-lg font-semibold text-gray-900 mb-1">No Attempts Yet</h3>
                <p class="text-gray-600">No students have attempted this exam so far.</p>
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Score</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Submitted</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($attempts as $i => $attempt)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $attempts->firstItem() + $i }}</td>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $attempt->student->name ?? ('User #' . $attempt->student_id) }}</td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                        @if($attempt->status === 'submitted') bg-green-100 text-green-800
                                        @elseif($attempt->status === 'in_progress') bg-blue-100 text-blue-800
                                        @elseif($attempt->status === 'graded') bg-purple-100 text-purple-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        <i class="fas fa-circle text-[8px] mr-2"></i>
                                        {{ ucfirst(str_replace('_', ' ', $attempt->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $attempt->score ?? 0 }} / {{ $exam->total_points }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ optional($attempt->submitted_at)->format('M d, Y H:i') ?? '—' }}</td>
                                <td class="px-6 py-4 text-sm">
                                    @if(auth()->user()->role === 'instructor')
                                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                                            <a href="{{ route('exams.attempt-show', [$exam, $attempt]) }}"
                                               class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded-lg font-medium transition-colors">
                                                <i class="fas fa-eye"></i>
                                                View
                                            </a>
                                            <form action="{{ route('exams.grade-attempt', [$exam, $attempt]) }}" method="POST" class="js-grade-form flex flex-col sm:flex-row items-stretch sm:items-center gap-2" data-attempt-id="{{ $attempt->id }}">
                                                @csrf
                                                <div class="flex items-center gap-2">
                                                    <input type="number" name="score" step="0.01" min="0" max="{{ $exam->total_points }}" value="{{ old('score', $attempt->score) }}"
                                                        class="w-28 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                        placeholder="Score" />
                                                    <span class="text-gray-500 text-sm">/ {{ $exam->total_points }}</span>
                                                </div>
                                                <input type="text" name="feedback" value="{{ old('feedback', $attempt->feedback) }}"
                                                    class="flex-1 min-w-[200px] px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                    placeholder="Feedback (optional)" />
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                                    <i class="fas fa-check"></i>
                                                    Save
                                                </button>
                                                <span class="js-saved-indicator text-green-600 text-xs hidden">Saved</span>
                                            </form>
                                        </div>
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $attempts->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
@vite('resources/js/pages/exams-attempts.js')
@endsection
