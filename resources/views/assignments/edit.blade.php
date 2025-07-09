@extends('layouts.app')

@section('title', 'Edit Assignment - ' . $assignment->title)

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center space-x-4 mb-4">
                <a href="{{ route('assignments.index') }}" class="text-gray-600 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Assignment</h1>
                    <p class="text-gray-600">Update assignment details and settings</p>
                </div>
            </div>
        </div>

        <!-- Assignment Edit Form -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <form id="assignment-form" method="POST" action="{{ route('assignments.update', $assignment) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <!-- Progress Steps -->
                <div class="border-b border-gray-200 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-8">
                            <div class="flex items-center space-x-2 text-blue-600">
                                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white text-sm font-medium">1</div>
                                <span class="font-medium">Basic Info</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-400">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 text-sm font-medium">2</div>
                                <span class="font-medium">Settings</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-400">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 text-sm font-medium">3</div>
                                <span class="font-medium">Grading</span>
                            </div>
                            <div class="flex items-center space-x-2 text-gray-400">
                                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 text-sm font-medium">4</div>
                                <span class="font-medium">Review</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <!-- Step 1: Basic Information -->
                    <div id="step-1" class="step-content">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6">Basic Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Assignment Title *</label>
                                <input type="text" id="title" name="title" required
                                       value="{{ old('title', $assignment->title) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Enter assignment title">
                                @error('title')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="short_description" class="block text-sm font-medium text-gray-700 mb-2">Short Description *</label>
                                <input type="text" id="short_description" name="short_description" required
                                       value="{{ old('short_description', $assignment->short_description) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="Brief description of the assignment">
                                @error('short_description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="course_id" class="block text-sm font-medium text-gray-700 mb-2">Course *</label>
                                <select id="course_id" name="course_id" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="">Select a course</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" {{ old('course_id', $assignment->course_id) == $course->id ? 'selected' : '' }}>
                                            {{ $course->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="assignment_type" class="block text-sm font-medium text-gray-700 mb-2">Assignment Type *</label>
                                <select id="assignment_type" name="assignment_type" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="homework" {{ old('assignment_type', $assignment->assignment_type) == 'homework' ? 'selected' : '' }}>Homework</option>
                                    <option value="project" {{ old('assignment_type', $assignment->assignment_type) == 'project' ? 'selected' : '' }}>Project</option>
                                    <option value="quiz" {{ old('assignment_type', $assignment->assignment_type) == 'quiz' ? 'selected' : '' }}>Quiz</option>
                                    <option value="lab" {{ old('assignment_type', $assignment->assignment_type) == 'lab' ? 'selected' : '' }}>Lab</option>
                                    <option value="essay" {{ old('assignment_type', $assignment->assignment_type) == 'essay' ? 'selected' : '' }}>Essay</option>
                                </select>
                                @error('assignment_type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="assign_date" class="block text-sm font-medium text-gray-700 mb-2">Assign Date *</label>
                                <input type="datetime-local" id="assign_date" name="assign_date" required
                                       value="{{ old('assign_date', $assignment->assign_date ? $assignment->assign_date->format('Y-m-d\TH:i') : '') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @error('assign_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="due_date" class="block text-sm font-medium text-gray-700 mb-2">Due Date *</label>
                                <input type="datetime-local" id="due_date" name="due_date" required
                                       value="{{ old('due_date', $assignment->due_date ? $assignment->due_date->format('Y-m-d\TH:i') : '') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @error('due_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="points" class="block text-sm font-medium text-gray-700 mb-2">Total Points *</label>
                                <input type="number" id="points" name="points" required min="1" max="1000"
                                       value="{{ old('points', $assignment->points) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       placeholder="100">
                                @error('points')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="submission_type" class="block text-sm font-medium text-gray-700 mb-2">Submission Type *</label>
                                <select id="submission_type" name="submission_type" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="file" {{ old('submission_type', $assignment->submission_type) == 'file' ? 'selected' : '' }}>File Upload</option>
                                    <option value="text" {{ old('submission_type', $assignment->submission_type) == 'text' ? 'selected' : '' }}>Text Entry</option>
                                    <option value="url" {{ old('submission_type', $assignment->submission_type) == 'url' ? 'selected' : '' }}>URL Submission</option>
                                    <option value="both" {{ old('submission_type', $assignment->submission_type) == 'both' ? 'selected' : '' }}>File + Text</option>
                                </select>
                                @error('submission_type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="instructions" class="block text-sm font-medium text-gray-700 mb-2">Instructions *</label>
                                <textarea id="instructions" name="instructions" rows="6" required
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Provide detailed instructions for the assignment...">{{ old('instructions', $assignment->instructions) }}</textarea>
                                @error('instructions')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Detailed Description</label>
                                <textarea id="description" name="description" rows="4"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Optional detailed description...">{{ old('description', $assignment->description) }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="flex justify-end mt-8">
                            <button type="button" onclick="nextStep(2)" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">
                                Next: Settings
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Settings -->
                    <div id="step-2" class="step-content hidden">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6">Assignment Settings</h3>
                        
                        <div class="space-y-6">
                            <!-- Late Submission Settings -->
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="font-medium text-gray-900 mb-4">Late Submission Policy</h4>
                                <div class="space-y-4">
                                    <div class="flex items-center">
                                        <input type="checkbox" id="allow_late_submission" name="allow_late_submission" value="1" 
                                               {{ old('allow_late_submission', $assignment->allow_late_submission) ? 'checked' : '' }}
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                        <label for="allow_late_submission" class="ml-2 text-sm text-gray-700">Allow late submissions</label>
                                    </div>
                                    
                                    <div id="late-penalty-section" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label for="late_penalty_per_day" class="block text-sm font-medium text-gray-700 mb-2">Penalty per day (%)</label>
                                            <input type="number" id="late_penalty_per_day" name="late_penalty_per_day" min="0" max="100"
                                                   value="{{ old('late_penalty_per_day', $assignment->late_penalty_per_day) }}"
                                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- File Upload Settings -->
                            <div id="file-settings" class="bg-gray-50 rounded-lg p-6">
                                <h4 class="font-medium text-gray-900 mb-4">File Upload Settings</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="max_file_size_mb" class="block text-sm font-medium text-gray-700 mb-2">Max file size (MB)</label>
                                        <input type="number" id="max_file_size_mb" name="max_file_size_mb" min="1" max="100"
                                               value="{{ old('max_file_size_mb', $assignment->max_file_size_mb) }}"
                                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    
                                    <div>
                                        <label for="allowed_file_types" class="block text-sm font-medium text-gray-700 mb-2">Allowed file types</label>
                                        <div class="space-y-2">
                                            @php
                                                $allowedTypes = old('allowed_file_types', $assignment->allowed_file_types ?? []);
                                            @endphp
                                            @foreach(['pdf', 'doc', 'docx', 'txt', 'jpg', 'png', 'zip'] as $type)
                                            <label class="flex items-center">
                                                <input type="checkbox" name="allowed_file_types[]" value="{{ $type }}"
                                                       {{ in_array($type, $allowedTypes) ? 'checked' : '' }}
                                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                                <span class="ml-2 text-sm text-gray-700">{{ strtoupper($type) }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Attempt Settings -->
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="font-medium text-gray-900 mb-4">Attempt Settings</h4>
                                <div class="space-y-4">
                                    <div class="flex items-center">
                                        <input type="checkbox" id="limit_attempts" name="limit_attempts" value="1"
                                               {{ old('limit_attempts', $assignment->limit_attempts) ? 'checked' : '' }}
                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                        <label for="limit_attempts" class="ml-2 text-sm text-gray-700">Limit number of attempts</label>
                                    </div>
                                    
                                    <div id="max-attempts-section">
                                        <label for="max_attempts" class="block text-sm font-medium text-gray-700 mb-2">Maximum attempts</label>
                                        <input type="number" id="max_attempts" name="max_attempts" min="1" max="10"
                                               value="{{ old('max_attempts', $assignment->max_attempts) }}"
                                               class="w-32 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-between mt-8">
                            <button type="button" onclick="prevStep(1)" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium">
                                Previous
                            </button>
                            <button type="button" onclick="nextStep(3)" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">
                                Next: Grading
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Grading -->
                    <div id="step-3" class="step-content hidden">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6">Grading & Feedback</h3>
                        
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="grading_type" class="block text-sm font-medium text-gray-700 mb-2">Grading Type</label>
                                    <select id="grading_type" name="grading_type"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="points" {{ old('grading_type', $assignment->grading_type) == 'points' ? 'selected' : '' }}>Points</option>
                                        <option value="percentage" {{ old('grading_type', $assignment->grading_type) == 'percentage' ? 'selected' : '' }}>Percentage</option>
                                        <option value="letter_grade" {{ old('grading_type', $assignment->grading_type) == 'letter_grade' ? 'selected' : '' }}>Letter Grade</option>
                                        <option value="pass_fail" {{ old('grading_type', $assignment->grading_type) == 'pass_fail' ? 'selected' : '' }}>Pass/Fail</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="grade_display" class="block text-sm font-medium text-gray-700 mb-2">Grade Display</label>
                                    <select id="grade_display" name="grade_display"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="immediately" {{ old('grade_display', $assignment->grade_display) == 'immediately' ? 'selected' : '' }}>Immediately after grading</option>
                                        <option value="after_due_date" {{ old('grade_display', $assignment->grade_display) == 'after_due_date' ? 'selected' : '' }}>After due date</option>
                                        <option value="manual" {{ old('grade_display', $assignment->grade_display) == 'manual' ? 'selected' : '' }}>Manual release</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Notification Settings -->
                            <div class="bg-gray-50 rounded-lg p-6">
                                <h4 class="font-medium text-gray-900 mb-4">Notifications</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="space-y-3">
                                        <div class="flex items-center">
                                            <input type="checkbox" id="notify_on_assign" name="notify_on_assign" value="1"
                                                   {{ old('notify_on_assign', $assignment->notify_on_assign) ? 'checked' : '' }}
                                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                            <label for="notify_on_assign" class="ml-2 text-sm text-gray-700">Notify when assigned</label>
                                        </div>
                                        
                                        <div class="flex items-center">
                                            <input type="checkbox" id="notify_on_submission" name="notify_on_submission" value="1"
                                                   {{ old('notify_on_submission', $assignment->notify_on_submission) ? 'checked' : '' }}
                                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                            <label for="notify_on_submission" class="ml-2 text-sm text-gray-700">Notify on submission</label>
                                        </div>
                                    </div>
                                    
                                    <div class="space-y-3">
                                        <div class="flex items-center">
                                            <input type="checkbox" id="send_reminders" name="send_reminders" value="1"
                                                   {{ old('send_reminders', $assignment->send_reminders) ? 'checked' : '' }}
                                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                            <label for="send_reminders" class="ml-2 text-sm text-gray-700">Send reminders</label>
                                        </div>
                                        
                                        <div class="flex items-center">
                                            <input type="checkbox" id="notify_late_submission" name="notify_late_submission" value="1"
                                                   {{ old('notify_late_submission', $assignment->notify_late_submission) ? 'checked' : '' }}
                                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                            <label for="notify_late_submission" class="ml-2 text-sm text-gray-700">Notify on late submission</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-between mt-8">
                            <button type="button" onclick="prevStep(2)" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium">
                                Previous
                            </button>
                            <button type="button" onclick="nextStep(4)" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">
                                Next: Review
                            </button>
                        </div>
                    </div>

                    <!-- Step 4: Review -->
                    <div id="step-4" class="step-content hidden">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6">Review & Update</h3>
                        
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <p class="text-gray-700 mb-4">Please review all the assignment details before updating:</p>
                            <div id="review-content" class="space-y-3 text-sm text-gray-600">
                                <!-- Review content will be populated by JavaScript -->
                            </div>
                        </div>

                        <div class="flex justify-between">
                            <button type="button" onclick="prevStep(3)" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium">
                                Previous
                            </button>
                            <div class="space-x-4">
                                <button type="submit" name="status" value="draft" class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-lg font-medium">
                                    Save as Draft
                                </button>
                                <button type="submit" name="status" value="published" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium">
                                    Update Assignment
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentStep = 1;

function showStep(step) {
    // Hide all steps
    document.querySelectorAll('.step-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Show current step
    document.getElementById(`step-${step}`).classList.remove('hidden');
    
    // Update progress indicators
    document.querySelectorAll('.flex.items-center.space-x-2').forEach((indicator, index) => {
        const stepNumber = index + 1;
        const circle = indicator.querySelector('div');
        const text = indicator.querySelector('span');
        
        if (stepNumber <= step) {
            circle.classList.remove('bg-gray-200', 'text-gray-600');
            circle.classList.add('bg-blue-600', 'text-white');
            text.classList.remove('text-gray-400');
            text.classList.add('text-blue-600');
        } else {
            circle.classList.remove('bg-blue-600', 'text-white');
            circle.classList.add('bg-gray-200', 'text-gray-600');
            text.classList.remove('text-blue-600');
            text.classList.add('text-gray-400');
        }
    });
    
    currentStep = step;
}

function nextStep(step) {
    if (validateCurrentStep()) {
        showStep(step);
        if (step === 4) {
            updateReviewContent();
        }
    }
}

function prevStep(step) {
    showStep(step);
}

function validateCurrentStep() {
    const currentStepElement = document.getElementById(`step-${currentStep}`);
    const requiredFields = currentStepElement.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('border-red-500');
            isValid = false;
        } else {
            field.classList.remove('border-red-500');
        }
    });
    
    if (!isValid) {
        alert('Please fill in all required fields before proceeding.');
    }
    
    return isValid;
}

function updateReviewContent() {
    const reviewContent = document.getElementById('review-content');
    const formData = new FormData(document.getElementById('assignment-form'));
    
    let content = '';
    content += `<div><strong>Title:</strong> ${formData.get('title')}</div>`;
    content += `<div><strong>Course:</strong> ${document.getElementById('course_id').selectedOptions[0]?.text}</div>`;
    content += `<div><strong>Type:</strong> ${formData.get('assignment_type')}</div>`;
    content += `<div><strong>Points:</strong> ${formData.get('points')}</div>`;
    content += `<div><strong>Due Date:</strong> ${formData.get('due_date')}</div>`;
    content += `<div><strong>Submission Type:</strong> ${formData.get('submission_type')}</div>`;
    
    if (formData.get('allow_late_submission')) {
        content += `<div><strong>Late Submissions:</strong> Allowed (${formData.get('late_penalty_per_day')}% penalty per day)</div>`;
    }
    
    reviewContent.innerHTML = content;
}

// Initialize form
document.addEventListener('DOMContentLoaded', function() {
    showStep(1);
    
    // Handle conditional sections
    const allowLateSubmission = document.getElementById('allow_late_submission');
    const latePenaltySection = document.getElementById('late-penalty-section');
    
    function toggleLatePenalty() {
        if (allowLateSubmission.checked) {
            latePenaltySection.style.display = 'grid';
        } else {
            latePenaltySection.style.display = 'none';
        }
    }
    
    allowLateSubmission.addEventListener('change', toggleLatePenalty);
    toggleLatePenalty();
    
    const limitAttempts = document.getElementById('limit_attempts');
    const maxAttemptsSection = document.getElementById('max-attempts-section');
    
    function toggleMaxAttempts() {
        if (limitAttempts.checked) {
            maxAttemptsSection.style.display = 'block';
        } else {
            maxAttemptsSection.style.display = 'none';
        }
    }
    
    limitAttempts.addEventListener('change', toggleMaxAttempts);
    toggleMaxAttempts();
});
</script>
@endsection
