@extends('layouts.dashboard')

@section('title', 'Edit Assignment - ' . $assignment->title)

@section('content')
<div class="container mx-auto px-4 py-6 max-w-4xl">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200 rounded-lg mb-6">
        <div class="px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <a href="{{ route('assignments.show', $assignment) }}"
                        class="mr-4 p-2 text-gray-600 hover:text-gray-800 rounded-lg hover:bg-gray-100"
                        title="Back to Assignment">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <i class="fas fa-edit text-2xl text-indigo-600 mr-3"></i>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Edit Assignment</h1>
                        <p class="text-sm text-gray-500">{{ $assignment->title }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <button type="button" onclick="saveDraft()"
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                        <i class="fas fa-save mr-2"></i>Save Draft
                    </button>
                    <button type="button" onclick="updateAssignment()"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                        <i class="fas fa-check mr-2"></i>Update
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Assignment Form -->
    <form id="assignmentForm" method="POST" action="{{ route('assignments.update', $assignment) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Basic Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-info-circle text-indigo-600 mr-2"></i>
                Assignment Details
            </h3>

            <div class="space-y-4">
                <!-- Course Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Course *</label>
                    <select name="course_id" id="courseId" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="">Choose a course...</option>
                        @foreach($courses as $course)
                        <option value="{{ $course->id }}" {{ $assignment->course_id == $course->id ? 'selected' : '' }}>
                            {{ $course->code }} - {{ $course->title }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Assignment Title -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Assignment Title *</label>
                        <input type="text" name="title" id="assignmentTitle" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                            placeholder="Enter assignment title" value="{{ $assignment->title }}">
                    </div>

                    <!-- Assignment Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type *</label>
                        <select name="assignment_type" id="assignmentType" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="homework" {{ $assignment->assignment_type == 'homework' ? 'selected' : '' }}>Homework</option>
                            <option value="project" {{ $assignment->assignment_type == 'project' ? 'selected' : '' }}>Assignment</option>
                        </select>
                    </div>
                </div>

                <!-- Short Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
                    <input type="text" name="short_description" id="shortDescription"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                        placeholder="Brief description (optional)" value="{{ $assignment->short_description }}">
                </div>
            </div>
        </div>

        <!-- Dates and Points -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-calendar-alt text-indigo-600 mr-2"></i>
                Dates & Points
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Assign Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Assign Date *</label>
                    <input type="datetime-local" name="assign_date" id="assignDate" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                        value="{{ $assignment->assign_date ? $assignment->assign_date->format('Y-m-d\TH:i') : '' }}">
                </div>

                <!-- Due Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Due Date *</label>
                    <input type="datetime-local" name="due_date" id="dueDate" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                        value="{{ $assignment->due_date ? $assignment->due_date->format('Y-m-d\TH:i') : '' }}">
                </div>

                <!-- Marks -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Marks *</label>
                    <input type="number" name="marks" id="marks" min="1" max="1000" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                        value="{{ $assignment->marks }}">
                </div>
            </div>
        </div>

        <!-- Instructions -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-clipboard-list text-indigo-600 mr-2"></i>
                Instructions
            </h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Assignment Instructions *</label>
                <textarea name="instructions" id="instructions" rows="6" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                    placeholder="Provide detailed instructions for the assignment...">{{ $assignment->instructions }}</textarea>
            </div>
        </div>

        <!-- Submission Settings -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-upload text-indigo-600 mr-2"></i>
                Student Submission Settings
            </h3>

            <div class="space-y-4">
                <!-- Submission Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Students Can Submit *</label>
                    <select name="submission_type" id="submissionType" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="both" {{ $assignment->submission_type == 'both' ? 'selected' : '' }}>Files + Text</option>
                        <option value="file" {{ $assignment->submission_type == 'file' ? 'selected' : '' }}>Files Only</option>
                        <option value="text" {{ $assignment->submission_type == 'text' ? 'selected' : '' }}>Text Only</option>
                    </select>
                </div>

                <!-- File Settings (shown when file submission enabled) -->
                <div id="fileSettings" style="{{ $assignment->submission_type == 'text' ? 'display: none;' : '' }}">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Max File Size (MB)</label>
                            <input type="number" name="max_file_size_mb" id="maxFileSize" min="1" max="100"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                                value="{{ $assignment->max_file_size_mb ?? 10 }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Allowed File Types</label>
                            <div class="flex flex-wrap gap-2">
                                @php
                                $allowedTypes = $assignment->allowed_file_types ?? ['pdf', 'doc', 'docx'];
                                @endphp
                                <label class="flex items-center">
                                    <input type="checkbox" name="allowed_file_types[]" value="pdf"
                                        {{ in_array('pdf', $allowedTypes) ? 'checked' : '' }} class="rounded mr-1">
                                    <span class="text-sm">PDF</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="allowed_file_types[]" value="doc"
                                        {{ in_array('doc', $allowedTypes) ? 'checked' : '' }} class="rounded mr-1">
                                    <span class="text-sm">DOC</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="allowed_file_types[]" value="docx"
                                        {{ in_array('docx', $allowedTypes) ? 'checked' : '' }} class="rounded mr-1">
                                    <span class="text-sm">DOCX</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="allowed_file_types[]" value="txt"
                                        {{ in_array('txt', $allowedTypes) ? 'checked' : '' }} class="rounded mr-1">
                                    <span class="text-sm">TXT</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="allowed_file_types[]" value="zip"
                                        {{ in_array('zip', $allowedTypes) ? 'checked' : '' }} class="rounded mr-1">
                                    <span class="text-sm">ZIP</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Late Submission -->
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Allow Late Submission</label>
                        <p class="text-xs text-gray-500">Students can submit after due date with penalty</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="allow_late_submission" class="sr-only peer"
                            {{ $assignment->allow_late_submission ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Hidden Fields with Default Values -->
        <input type="hidden" name="grading_type" value="{{ $assignment->grading_type ?? 'points' }}">
        <input type="hidden" name="grade_display" value="{{ $assignment->grade_display ?? 'immediately' }}">
        <input type="hidden" name="assign_to" value="{{ $assignment->assign_to ?? 'all' }}">
        <input type="hidden" name="late_penalty_per_day" value="{{ $assignment->late_penalty_per_day ?? 10 }}">
        <input type="hidden" name="notify_on_assign" value="{{ $assignment->notify_on_assign ? '1' : '0' }}">
        <input type="hidden" name="send_reminders" value="{{ $assignment->send_reminders ? '1' : '0' }}">
        <input type="hidden" name="notify_on_submission" value="{{ $assignment->notify_on_submission ? '1' : '0' }}">
        <input type="hidden" name="notify_late_submission" value="{{ $assignment->notify_late_submission ? '1' : '0' }}">
        <input type="hidden" name="require_password" value="{{ $assignment->require_password ? '1' : '0' }}">
        <input type="hidden" name="limit_attempts" value="{{ $assignment->limit_attempts ? '1' : '0' }}">
        <input type="hidden" name="max_attempts" value="{{ $assignment->max_attempts ?? 3 }}">

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-4">
            <a href="{{ route('assignments.show', $assignment) }}"
                class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                Cancel
            </a>
            <button type="button" onclick="saveDraft()"
                class="px-6 py-3 border border-indigo-600 text-indigo-600 rounded-lg hover:bg-indigo-50 font-medium">
                Save Draft
            </button>
            <button type="button" onclick="updateAssignment()"
                class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                Update Assignment
            </button>
        </div>
    </form>
</div>

<!-- Loading Modal -->
<div id="loadingModal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 max-w-sm w-full mx-4">
        <div class="flex items-center justify-center mb-4">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-indigo-600"></div>
        </div>
        <p class="text-center text-gray-700 font-medium">Updating Assignment...</p>
    </div>
</div>

<!-- Success Toast -->
<div id="successToast" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg z-50 hidden">
    <div class="flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        <span id="successMessage">Assignment updated successfully!</span>
    </div>
</div>

<!-- Error Toast -->
<div id="errorToast" class="fixed top-4 right-4 bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg z-50 hidden">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>
        <span id="errorMessage">An error occurred!</span>
    </div>
</div>

<script>
    // Toggle file settings based on submission type
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('submissionType').addEventListener('change', function() {
            const fileSettings = document.getElementById('fileSettings');
            if (this.value === 'text') {
                fileSettings.style.display = 'none';
            } else {
                fileSettings.style.display = 'block';
            }
        });
    });

    function saveDraft() {
        submitForm('draft');
    }

    function updateAssignment() {
        if (validateForm()) {
            submitForm('publish');
        }
    }

    function validateForm() {
        const requiredFields = ['course_id', 'title', 'assign_date', 'due_date', 'marks', 'instructions'];
        let isValid = true;

        requiredFields.forEach(fieldName => {
            const field = document.querySelector(`[name="${fieldName}"]`);
            if (!field.value.trim()) {
                field.classList.add('border-red-500');
                isValid = false;
            } else {
                field.classList.remove('border-red-500');
            }
        });

        if (!isValid) {
            showToast('error', 'Please fill in all required fields.');
            return false;
        }

        // Validate dates
        const assignDate = new Date(document.getElementById('assignDate').value);
        const dueDate = new Date(document.getElementById('dueDate').value);

        if (dueDate <= assignDate) {
            showToast('error', 'Due date must be after assign date.');
            return false;
        }

        return true;
    }

    function submitForm(action) {
        const form = document.getElementById('assignmentForm');

        // Add action to form data
        const formData = new FormData(form);
        formData.append('action', action);

        // Show loading
        showLoadingModal();

        // Submit via AJAX
        fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                hideLoadingModal();

                if (data.success) {
                    // Show success toast
                    showToast('success', data.message);

                    // Redirect after a short delay
                    setTimeout(() => {
                        window.location.href = '{{ route("assignments.show", $assignment) }}';
                    }, 1500);
                } else {
                    // Show error toast
                    let errorMessage = data.message || 'An error occurred while updating the assignment.';

                    // Add validation errors if any
                    if (data.errors) {
                        const firstError = Object.values(data.errors)[0][0];
                        errorMessage = firstError;
                    }

                    showToast('error', errorMessage);
                }
            })
            .catch(error => {
                hideLoadingModal();
                console.error('Error:', error);
                showToast('error', 'An error occurred while updating the assignment. Please try again.');
            });
    }

    function showToast(type, message) {
        const toast = document.getElementById(type + 'Toast');
        const messageElement = document.getElementById(type + 'Message');

        messageElement.textContent = message;
        toast.classList.remove('hidden');

        // Hide toast after 5 seconds
        setTimeout(() => {
            toast.classList.add('hidden');
        }, 5000);
    }

    function showLoadingModal() {
        document.getElementById('loadingModal').style.display = 'flex';
    }

    function hideLoadingModal() {
        document.getElementById('loadingModal').style.display = 'none';
    }
</script>
@endsection