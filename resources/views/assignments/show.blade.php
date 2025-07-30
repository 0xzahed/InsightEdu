@extends('layouts.app')

@section('title', $assignment->title . ' - InsightEdu')

@section('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Inter', sans-serif;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .status-published {
        background-color: #d1fae5;
        color: #065f46;
    }

    .status-draft {
        background-color: #fef3c7;
        color: #92400e;
    }

    .status-closed {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .priority-high {
        color: #dc2626;
    }

    .priority-medium {
        color: #d97706;
    }

    .priority-low {
        color: #059669;
    }

    .section-content {
        transition: all 0.3s ease;
    }

    .section-content:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('assignments.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 transition-colors duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Assignments
                    </a>
                </div>
                @if(auth()->user()->role === 'instructor' && $assignment->instructor_id === auth()->id())
                <div class="flex items-center space-x-3">
                    <a href="{{ route('assignments.edit', $assignment) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white font-medium rounded-lg hover:bg-yellow-700 transition-colors duration-200">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Assignment
                    </a>
                    @if($assignment->status === 'draft')
                    <button onclick="publishAssignment({{ $assignment->id }})" class="inline-flex items-center px-4 py-2 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Publish
                    </button>
                    @endif
                </div>
                @endif
            </div>

            <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
                <div class="flex items-start justify-between mb-6">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3 mb-3">
                            <h1 class="text-3xl font-bold text-gray-900">{{ $assignment->title }}</h1>
                            <span class="status-badge status-{{ $assignment->status }}">
                                {{ ucfirst($assignment->status) }}
                            </span>
                            @if($assignment->priority)
                            <span class="priority-{{ $assignment->priority }}">
                                <i class="fas fa-flag"></i>
                                {{ ucfirst($assignment->priority) }}
                            </span>
                            @endif
                        </div>
                        <p class="text-lg text-gray-600 mb-4">{{ $assignment->description }}</p>
                        <div class="flex flex-wrap items-center text-sm text-gray-500 space-x-6">
                            <span class="flex items-center">
                                <i class="fas fa-book mr-1"></i>
                                {{ $assignment->course->title }}
                            </span>
                            @if(auth()->user()->role === 'student')
                            <span class="flex items-center">
                                <i class="fas fa-user mr-1"></i>
                                {{ $assignment->course->instructor->first_name }} {{ $assignment->course->instructor->last_name }}
                            </span>
                            @endif
                            <span class="flex items-center">
                                <i class="fas fa-calendar mr-1"></i>
                                Assigned: {{ $assignment->assign_date ? $assignment->assign_date->format('M j, Y') : $assignment->created_at->format('M j, Y') }}
                            </span>
                            @if($assignment->due_date)
                            <span class="flex items-center {{ $assignment->due_date->isPast() ? 'text-red-600' : 'text-blue-600' }}">
                                <i class="fas fa-clock mr-1"></i>
                                Due: {{ $assignment->due_date->format('M j, Y g:i A') }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Assignment Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    @if($assignment->assignment_type)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-tag text-blue-600 mr-2"></i>
                            <span class="font-medium text-gray-700">Type</span>
                        </div>
                        <p class="text-gray-900">{{ ucfirst(str_replace('_', ' ', $assignment->assignment_type)) }}</p>
                    </div>
                    @endif

                    @if($assignment->total_points)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-trophy text-yellow-600 mr-2"></i>
                            <span class="font-medium text-gray-700">Points</span>
                        </div>
                        <p class="text-gray-900">{{ $assignment->total_points }}</p>
                    </div>
                    @endif

                    @if($assignment->submission_method)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-upload text-green-600 mr-2"></i>
                            <span class="font-medium text-gray-700">Submission</span>
                        </div>
                        <p class="text-gray-900">{{ ucfirst(str_replace('_', ' ', $assignment->submission_method)) }}</p>
                    </div>
                    @endif

                    @if($assignment->grading_method)
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-chart-line text-purple-600 mr-2"></i>
                            <span class="font-medium text-gray-700">Grading</span>
                        </div>
                        <p class="text-gray-900">{{ ucfirst(str_replace('_', ' ', $assignment->grading_method)) }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Instructions -->
                @if($assignment->instructions)
                <div class="section-content bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-list-alt text-blue-600 mr-3"></i>
                        Instructions
                    </h2>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($assignment->instructions)) !!}
                    </div>
                </div>
                @endif

                <!-- Assignment Resources -->
                @if($assignment->resources)
                <div class="section-content bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-paperclip text-green-600 mr-3"></i>
                        Resources
                    </h2>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($assignment->resources)) !!}
                    </div>
                </div>
                @endif

                <!-- Grading Rubric -->
                @if($assignment->rubric_criteria)
                <div class="section-content bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-clipboard-check text-purple-600 mr-3"></i>
                        Grading Rubric
                    </h2>
                    @if(is_array($assignment->rubric_criteria))
                    <div class="space-y-4">
                        @foreach($assignment->rubric_criteria as $criteria)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="font-medium text-gray-900">{{ $criteria['name'] ?? 'Criteria' }}</h3>
                                <span class="text-sm text-gray-600">{{ $criteria['points'] ?? 0 }} points</span>
                            </div>
                            @if(isset($criteria['description']))
                            <p class="text-gray-700 text-sm">{{ $criteria['description'] }}</p>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-gray-700">
                        {!! nl2br(e($assignment->rubric_criteria)) !!}
                    </div>
                    @endif
                </div>
                @endif

                <!-- Student Submission Section (for students) -->
                @if(auth()->user()->role === 'student' && $assignment->status === 'published')
                <div class="section-content bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-upload text-blue-600 mr-3"></i>
                        Submit Assignment
                    </h2>

                    @if($assignment->due_date && $assignment->due_date->isPast())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-4">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        This assignment is past due. Late submissions may not be accepted.
                    </div>
                    @endif

                    <div class="space-y-4">
                        @if(in_array($assignment->submission_method, ['file', 'both']))
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Upload File</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-3xl mb-2"></i>
                                <p class="text-gray-600">Click to upload or drag and drop your file here</p>
                                <input type="file" class="hidden" id="file-upload">
                                <button type="button" onclick="document.getElementById('file-upload').click()" class="mt-2 inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                    <i class="fas fa-upload mr-2"></i>
                                    Choose File
                                </button>
                            </div>
                            @if($assignment->allowed_file_types)
                            <p class="text-sm text-gray-500 mt-2">
                                Allowed file types: {{ is_array($assignment->allowed_file_types) ? implode(', ', $assignment->allowed_file_types) : $assignment->allowed_file_types }}
                            </p>
                            @endif
                        </div>
                        @endif

                        @if(in_array($assignment->submission_method, ['text', 'both']))
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Text Submission</label>
                            <textarea rows="6" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter your submission text here..."></textarea>
                        </div>
                        @endif

                        @if($assignment->submission_method === 'url')
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Submission URL</label>
                            <input type="url" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="https://...">
                        </div>
                        @endif

                        <div class="flex justify-end space-x-3">
                            <button type="button" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                                Save Draft
                            </button>
                            <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                Submit Assignment
                            </button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Assignment Details -->
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Assignment Details</h3>
                    <div class="space-y-3">
                        @if($assignment->assign_date)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Assigned:</span>
                            <span class="text-gray-900">{{ $assignment->assign_date->format('M j, Y') }}</span>
                        </div>
                        @endif

                        @if($assignment->due_date)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Due:</span>
                            <span class="text-gray-900 {{ $assignment->due_date->isPast() ? 'text-red-600' : '' }}">
                                {{ $assignment->due_date->format('M j, Y g:i A') }}
                            </span>
                        </div>
                        @endif

                        @if($assignment->total_points)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Points:</span>
                            <span class="text-gray-900">{{ $assignment->total_points }}</span>
                        </div>
                        @endif

                        @if($assignment->attempts_allowed)
                        <div class="flex justify-between">
                            <span class="text-gray-600">Attempts:</span>
                            <span class="text-gray-900">{{ $assignment->attempts_allowed === -1 ? 'Unlimited' : $assignment->attempts_allowed }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Course Information -->
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Course Information</h3>
                    <div class="space-y-3">
                        <div>
                            <span class="text-gray-600">Course:</span>
                            <p class="text-gray-900 font-medium">{{ $assignment->course->title }}</p>
                        </div>
                        @if($assignment->course->code)
                        <div>
                            <span class="text-gray-600">Course Code:</span>
                            <p class="text-gray-900">{{ $assignment->course->code }}</p>
                        </div>
                        @endif
                        @if(auth()->user()->role === 'student')
                        <div>
                            <span class="text-gray-600">Instructor:</span>
                            <p class="text-gray-900">{{ $assignment->course->instructor->first_name }} {{ $assignment->course->instructor->last_name }}</p>
                        </div>
                        @endif
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('course.details', $assignment->course) }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 transition-colors">
                            <i class="fas fa-external-link-alt mr-2"></i>
                            View Course
                        </a>
                    </div>
                </div>

                @if(auth()->user()->role === 'instructor' && $assignment->instructor_id === auth()->id())
                <!-- Instructor Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                    <div class="space-y-3">
                        @if($assignment->status === 'draft')
                        <button onclick="publishAssignment({{ $assignment->id }})" class="w-full flex items-center justify-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Publish Assignment
                        </button>
                        @elseif($assignment->status === 'published')
                        <button onclick="closeAssignment({{ $assignment->id }})" class="w-full flex items-center justify-center px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors">
                            <i class="fas fa-lock mr-2"></i>
                            Close Assignment
                        </button>
                        @endif

                        <button onclick="duplicateAssignment({{ $assignment->id }})" class="w-full flex items-center justify-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-copy mr-2"></i>
                            Duplicate
                        </button>

                        <button onclick="deleteAssignment({{ $assignment->id }})" class="w-full flex items-center justify-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash mr-2"></i>
                            Delete
                        </button>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->role === 'instructor')
<script>
    function publishAssignment(assignmentId) {
        if (confirm('Are you sure you want to publish this assignment? Students will be able to see it.')) {
            fetch(`/assignments/${assignmentId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        status: 'published'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error publishing assignment: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error publishing assignment');
                });
        }
    }

    function closeAssignment(assignmentId) {
        if (confirm('Are you sure you want to close this assignment? Students will no longer be able to submit.')) {
            fetch(`/assignments/${assignmentId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        status: 'closed'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error closing assignment: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error closing assignment');
                });
        }
    }

    function duplicateAssignment(assignmentId) {
        if (confirm('Are you sure you want to duplicate this assignment?')) {
            fetch(`/assignments/${assignmentId}/duplicate`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        } else {
                            location.reload();
                        }
                    } else {
                        alert('Error duplicating assignment: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error duplicating assignment');
                });
        }
    }

    function deleteAssignment(assignmentId) {
        if (confirm('Are you sure you want to delete this assignment? This action cannot be undone.')) {
            fetch(`/assignments/${assignmentId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        window.location.href = '{{ route('
                        assignments.index ') }}';
                    } else {
                        alert('Error deleting assignment: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting assignment');
                });
        }
    }
</script>
@endif
@endsection