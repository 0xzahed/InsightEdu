@extends('layouts.dashboard')

@section('title', 'Create Assignment')

@section('content')
<div class="container mx-auto px-4 py-6 max-w-4xl">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b border-gray-200 rounded-lg mb-6">
        <div class="px-6 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center">
                    <a href="{{ route('instructor.dashboard') }}"
                        class="mr-4 p-2 text-gray-600 hover:text-gray-800 rounded-lg hover:bg-gray-100"
                        title="Back to Dashboard">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <i class="fas fa-tasks text-2xl text-indigo-600 mr-3"></i>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Create Assignment</h1>
                        <p class="text-sm text-gray-500">Create new assignment for your students</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <button type="button" onclick="saveDraft()"
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                        <i class="fas fa-save mr-2"></i>Save Draft
                    </button>
                    <button type="button" onclick="publishAssignment()"
                        class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                        <i class="fas fa-paper-plane mr-2"></i>Publish
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Assignment Form -->
    <form id="assignmentForm" method="POST" action="{{ route('assignments.store') }}" enctype="multipart/form-data">
        @csrf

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
                        <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Assignment Title -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Assignment Title *</label>
                        <input type="text" name="title" id="assignmentTitle" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                            placeholder="Enter assignment title">
                    </div>

                    <!-- Assignment Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Type *</label>
                        <select name="assignment_type" id="assignmentType" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                            <option value="homework">Homework</option>
                            <option value="project">Project</option>
                            <option value="quiz">Quiz</option>
                            <option value="exam">Exam</option>
                        </select>
                    </div>
                </div>

                <!-- Short Description -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
                    <input type="text" name="short_description" id="shortDescription"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                        placeholder="Brief description (optional)">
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
                        value="{{ now()->format('Y-m-d\TH:i') }}">
                </div>

                <!-- Due Date -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Due Date *</label>
                    <input type="datetime-local" name="due_date" id="dueDate" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                        value="{{ now()->addDays(7)->format('Y-m-d\TH:i') }}">
                </div>

                <!-- Marks -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Marks *</label>
                    <input type="number" name="marks" id="marks" required min="1" max="1000" value="100"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                        placeholder="100">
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
                    placeholder="Provide detailed instructions for the assignment..."></textarea>
            </div>
        </div>

        <!-- Instructor Files -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-paperclip text-indigo-600 mr-2"></i>
                Assignment Files (Optional)
            </h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Attach Files</label>
                <p class="text-sm text-gray-500 mb-3">Upload any files that students might need (templates, resources, etc.)</p>
                <input type="file" name="instructor_files[]" id="instructorFiles" multiple
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500"
                    accept=".pdf,.doc,.docx,.txt,.zip,.rar">
                <p class="text-xs text-gray-400 mt-1">Supported: PDF, DOC, DOCX, TXT, ZIP, RAR (Max 10MB each)</p>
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
                        <option value="both" selected>Files + Text</option>
                        <option value="file">Files Only</option>
                        <option value="text">Text Only</option>
                        <option value="url">URL Only</option>
                    </select>
                </div>

                <!-- File Settings -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Max File Size (MB)</label>
                        <input type="number" name="max_file_size_mb" id="maxFileSize" min="1" max="50" value="10"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Max Attempts</label>
                        <input type="number" name="max_attempts" id="maxAttempts" min="1" max="10" value="1"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>

                <!-- Allowed File Types -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Allowed File Types</label>
                    <div class="flex flex-wrap gap-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="allowed_file_types[]" value="pdf" checked class="rounded mr-2">
                            <span class="text-sm">PDF</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="allowed_file_types[]" value="doc" checked class="rounded mr-2">
                            <span class="text-sm">DOC</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="allowed_file_types[]" value="docx" checked class="rounded mr-2">
                            <span class="text-sm">DOCX</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="allowed_file_types[]" value="txt" class="rounded mr-2">
                            <span class="text-sm">TXT</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="allowed_file_types[]" value="zip" class="rounded mr-2">
                            <span class="text-sm">ZIP</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="allowed_file_types[]" value="jpg" class="rounded mr-2">
                            <span class="text-sm">JPG</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="allowed_file_types[]" value="png" class="rounded mr-2">
                            <span class="text-sm">PNG</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Settings -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-cog text-indigo-600 mr-2"></i>
                Additional Settings
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Late Submission -->
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="allow_late_submission" class="rounded mr-3">
                        <span class="text-sm font-medium text-gray-700">Allow Late Submission</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1">Students can submit after due date</p>
                </div>

                <!-- Notifications -->
                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="notify_on_assign" checked class="rounded mr-3">
                        <span class="text-sm font-medium text-gray-700">Notify Students</span>
                    </label>
                    <p class="text-xs text-gray-500 mt-1">Send email notification when published</p>
                </div>

                <!-- Grading Type -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Grading Type</label>
                    <select name="grading_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="points">Points</option>
                        <option value="percentage">Percentage</option>
                        <option value="letter">Letter Grade</option>
                    </select>
                </div>

                <!-- Grade Display -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Grade Display</label>
                    <select name="grade_display" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                        <option value="immediately">Immediately</option>
                        <option value="after_due">After Due Date</option>
                        <option value="manual">Manual Release</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Hidden Fields -->
        <input type="hidden" name="assign_to" value="all">
        <input type="hidden" name="status" id="assignmentStatus" value="draft">

        <!-- Action Buttons -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex justify-between items-center">
                <a href="{{ route('assignments.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
                <div class="space-x-3">
                    <button type="button" onclick="saveDraft()" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                        <i class="fas fa-save mr-2"></i>Save Draft
                    </button>
                    <button type="button" onclick="publishAssignment()" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                        <i class="fas fa-paper-plane mr-2"></i>Publish Assignment
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('assignmentForm');
        const statusInput = document.getElementById('assignmentStatus');

        // Save as draft
        window.saveDraft = function() {
            statusInput.value = 'draft';
            submitForm('draft');
        };

        // Publish assignment
        window.publishAssignment = function() {
            if (validateForm()) {
                statusInput.value = 'published';
                submitForm('publish');
            }
        };

        function validateForm() {
            const requiredFields = ['course_id', 'title', 'assign_date', 'due_date', 'marks', 'instructions'];

            for (let field of requiredFields) {
                const element = document.getElementsByName(field)[0];
                if (!element || !element.value.trim()) {
                    showToast(`Please fill in the ${field.replace('_', ' ')} field`, 'error');
                    element.focus();
                    return false;
                }
            }

            // Validate dates
            const assignDate = new Date(document.getElementsByName('assign_date')[0].value);
            const dueDate = new Date(document.getElementsByName('due_date')[0].value);

            if (dueDate <= assignDate) {
                showToast('Due date must be after assign date', 'error');
                return false;
            }

            return true;
        }

        function submitForm(action) {
            const formData = new FormData(form);
            formData.append('action', action);

            // Show loading
            const submitBtn = event.target;
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
            submitBtn.disabled = true;

            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        if (data.redirect) {
                            setTimeout(() => {
                                window.location.href = data.redirect;
                            }, 1500);
                        }
                    } else {
                        showToast(data.message || 'An error occurred', 'error');
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred while saving', 'error');
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
        }

        function showToast(message, type) {
            const toast = document.createElement('div');
            toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${
            type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
        }`;
            toast.innerHTML = `
            <div class="flex items-center">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
                ${message}
            </div>
        `;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.remove();
            }, 5000);
        }
    });
</script>
@endsection