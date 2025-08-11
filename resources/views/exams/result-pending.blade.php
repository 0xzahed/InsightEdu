@extends('layouts.dashboard')

@section('title', 'Exam Results - ' . $exam->title)

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    
    <!-- Main Card -->
    <div class="bg-white rounded-lg shadow-sm border p-8 text-center">
        
        <!-- Icon -->
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check-circle text-3xl text-blue-600"></i>
        </div>
        
        <!-- Title -->
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Exam Submitted Successfully</h1>
        <p class="text-gray-600 mb-6">{{ $exam->title }}</p>
        
        <!-- Status -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
            <div class="text-yellow-800 font-medium mb-1">Results Pending</div>
            @if($exam->release_results_at)
                <p class="text-yellow-700 text-sm">
                    Results will be available on {{ $exam->release_results_at->format('M d, Y \a\t g:i A') }}
                </p>
            @else
                <p class="text-yellow-700 text-sm">Results will be available once grading is complete</p>
            @endif
        </div>
        
        <!-- Basic Info -->
        <div class="grid grid-cols-2 gap-4 mb-8 text-sm">
            <div class="bg-gray-50 rounded p-3">
                <div class="text-gray-500">Total Points</div>
                <div class="font-semibold">{{ $exam->total_points }}</div>
            </div>
            <div class="bg-gray-50 rounded p-3">
                <div class="text-gray-500">Duration</div>
                <div class="font-semibold">{{ $exam->duration }} min</div>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="space-y-3">
            <a href="{{ route('exams.index') }}" 
               class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg font-medium inline-block transition-colors">
                Back to Exams
            </a>
            <a href="{{ route('dashboard') }}" 
               class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 py-3 px-4 rounded-lg font-medium inline-block transition-colors">
                Go to Dashboard
            </a>
        </div>
        
    </div>
    
</div>

<!-- Simple auto-refresh -->
<script>
// Check for results every 3 minutes
setInterval(() => {
    fetch(window.location.href)
        .then(response => response.text())
        .then(html => {
            if (!html.includes('Results Pending')) {
                location.reload();
            }
        });
}, 180000);
</script>
@endsection
