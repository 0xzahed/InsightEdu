@extends('layouts.app')

@section('title', 'Submit Assignment - InsightEdu')

@section('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
    body { font-family: 'Inter', sans-serif; }
    .upload-area { transition: all 0.3s ease; }
    .upload-area.dragover { border-color: #4f46e5; background-color: #eef2ff; }
    .file-item { animation: slideIn 0.3s ease; }
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .countdown-timer { animation: pulse 2s infinite; }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.8; }
    }
</style>
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
    <!-- Navigation Header -->
    <nav class="bg-white shadow-lg border-b border-gray-200 sticky top-0 z-40">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Back Button & Assignment Title -->
                <div class="flex items-center">
                    <a href="{{ auth()->user()->role === 'student' ? route('student.dashboard') : route('instructor.dashboard') }}" 
                       class="p-2 rounded-md text-gray-600 hover:text-indigo-600 hover:bg-gray-100 mr-3"
                       title="Back to Dashboard">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <div class="flex items-center">
                        <i class="fas fa-tasks text-2xl text-indigo-600 mr-3"></i>
                        <div>
                            <h1 class="text-lg font-bold text-gray-800">Submit Assignment</h1>
                            <p class="text-xs text-gray-500">{{ $assignment->course->name }} • {{ $assignment->course->code }}</p>
                        </div>
                    </div>
                </div>

                <!-- Save & Submit Actions -->
                <div class="flex items-center space-x-3">
                    <button id="saveDraftBtn" type="button" class="px-4 py-2 text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium">
                        <i class="fas fa-save mr-2"></i>Save Draft
                    </button>
                    <button id="submitBtn" type="button" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium">
                        <i class="fas fa-paper-plane mr-2"></i>Submit Assignment
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="pt-6">
        <!-- Assignment Header -->
        <div class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                    <!-- Assignment Info -->
                    <div class="lg:col-span-3">
                        <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $assignment->title }}</h1>
                        <p class="text-gray-600 mb-4">{{ $assignment->description }}</p>
                        
                        <!-- Assignment Meta -->
                        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600">
                            <div class="flex items-center">
                                <i class="fas fa-calendar-alt mr-2 text-indigo-600"></i>
                                <span>Assigned: {{ $assignment->assign_date ? $assignment->assign_date->format('M j, Y') : 'N/A' }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-clock mr-2 text-red-600"></i>
                                <span>Due: {{ $assignment->due_date ? $assignment->due_date->format('M j, Y g:i A') : 'No due date' }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-star mr-2 text-yellow-600"></i>
                                <span>Max Points: {{ $assignment->max_points ?? 100 }}</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-users mr-2 text-green-600"></i>
                                <span>{{ $assignment->group_submission ? 'Group Assignment' : 'Individual Assignment' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Due Date Countdown -->
                    @if($assignment->due_date && $assignment->due_date->isFuture())
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                        <div class="text-center">
                            <i class="fas fa-exclamation-triangle text-red-500 text-2xl mb-2"></i>
                            <p class="text-sm text-red-700 font-medium mb-2">Time Remaining</p>
                            <div id="countdown" class="countdown-timer">
                                <div class="text-2xl font-bold text-red-600" data-due-date="{{ $assignment->due_date->toISOString() }}">
                                    Calculating...
                                </div>
                            </div>
                            <p class="text-xs text-red-600 mt-2">Due: {{ $assignment->due_date->format('M j, g:i A') }}</p>
                        </div>
                    </div>
                    @elseif($assignment->due_date && $assignment->due_date->isPast())
                    <div class="bg-red-100 border border-red-200 rounded-xl p-4">
                        <div class="text-center">
                            <i class="fas fa-exclamation-triangle text-red-600 text-2xl mb-2"></i>
                            <p class="text-sm text-red-700 font-medium mb-2">Assignment Overdue</p>
                            <div class="text-2xl font-bold text-red-600">OVERDUE</div>
                            <p class="text-xs text-red-600 mt-2">Was due: {{ $assignment->due_date->format('M j, g:i A') }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column - Submission Form -->
                <div class="lg:col-span-2 space-y-8">
                    <form id="submissionForm" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- File Upload Section -->
                        @if(in_array($assignment->submission_type, ['file', 'both']))
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="p-6 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800">Upload Your Files</h3>
                                <p class="text-sm text-gray-600 mt-1">Upload your project files ({{ implode(', ', json_decode($assignment->allowed_file_types, true) ?? ['All types']) }})</p>
                            </div>
                            <div class="p-6">
                                <!-- Upload Area -->
                                <div id="uploadArea" class="upload-area border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-indigo-400 hover:bg-indigo-50 cursor-pointer transition-all">
                                    <div class="space-y-4">
                                        <div class="mx-auto w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-cloud-upload-alt text-indigo-600 text-2xl"></i>
                                        </div>
                                        <div>
                                            <p class="text-lg font-medium text-gray-800">Drag and drop your files here</p>
                                            <p class="text-sm text-gray-600">or <span class="text-indigo-600 font-medium">browse to choose files</span></p>
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            <p>Supported formats: {{ implode(', ', json_decode($assignment->allowed_file_types, true) ?? ['ZIP', 'RAR', 'DOC', 'PDF']) }}</p>
                                            <p>Maximum file size: {{ $assignment->max_file_size_mb ?? 50 }}MB per file</p>
                                        </div>
                                    </div>
                                    <input type="file" 
                                           id="fileInput" 
                                           name="submission_files[]" 
                                           class="hidden" 
                                           multiple 
                                           accept="{{ implode(',', array_map(fn($type) => '.' . $type, json_decode($assignment->allowed_file_types, true) ?? [])) }}">
                                </div>

                                <!-- Uploaded Files List -->
                                <div id="filesList" class="mt-6 space-y-3 hidden">
                                    <h4 class="font-medium text-gray-800">Selected Files</h4>
                                    <div id="filesContainer" class="space-y-2">
                                        <!-- Files will be dynamically added here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Text Submission -->
                        @if(in_array($assignment->submission_type, ['text', 'both']))
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="p-6 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800">Text Submission</h3>
                                <p class="text-sm text-gray-600 mt-1">Write your response or describe your project</p>
                            </div>
                            <div class="p-6">
                                <textarea id="submissionText" 
                                          name="submission_text" 
                                          rows="8" 
                                          class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" 
                                          placeholder="Describe your project:
- What features did you implement?
- Which technologies did you use?
- Any challenges you faced?
- Instructions for running the project
- Any additional notes for the instructor">{{ $submission->submission_text ?? '' }}</textarea>
                                <div class="mt-2 flex justify-between items-center text-sm text-gray-500">
                                    <span>Optional but recommended</span>
                                    <span id="charCount">0/10000 characters</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Project URLs -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="p-6 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800">Project URLs</h3>
                                <p class="text-sm text-gray-600 mt-1">If you deployed your project or have it on GitHub, provide the URLs</p>
                            </div>
                            <div class="p-6">
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Live Demo URL</label>
                                        <input type="url" 
                                               id="liveUrl" 
                                               name="live_url" 
                                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" 
                                               placeholder="https://your-project.netlify.app"
                                               value="{{ $submission && $submission->submission_urls ? ($submission->submission_urls['live_url'] ?? '') : '' }}">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">GitHub Repository URL</label>
                                        <input type="url" 
                                               id="githubUrl" 
                                               name="github_url" 
                                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" 
                                               placeholder="https://github.com/username/project-name"
                                               value="{{ $submission && $submission->submission_urls ? ($submission->submission_urls['github_url'] ?? '') : '' }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Comments -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                            <div class="p-6 border-b border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800">Additional Comments</h3>
                                <p class="text-sm text-gray-600 mt-1">Any additional information for your instructor</p>
                            </div>
                            <div class="p-6">
                                <textarea id="comments" 
                                          name="comments" 
                                          rows="4" 
                                          class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" 
                                          placeholder="Optional: Any additional comments, special instructions, or notes for your instructor">{{ $submission->comments ?? '' }}</textarea>
                            </div>
                        </div>
                    </form>

                    <!-- Submission History -->
                    @if($submission)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Previous Submission</h3>
                            <p class="text-sm text-gray-600 mt-1">Your submission history for this assignment</p>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-4 bg-{{ $submission->isDraft() ? 'yellow' : 'green' }}-50 border border-{{ $submission->isDraft() ? 'yellow' : 'green' }}-200 rounded-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-{{ $submission->isDraft() ? 'edit' : 'check-circle' }} text-{{ $submission->isDraft() ? 'yellow' : 'green' }}-600 mr-3"></i>
                                        <div>
                                            <p class="font-medium text-gray-800">{{ $submission->isDraft() ? 'Draft Saved' : 'Submitted' }}</p>
                                            <p class="text-sm text-gray-600">{{ $submission->updated_at->format('M j, Y \a\t g:i A') }}</p>
                                        </div>
                                    </div>
                                    <span class="text-sm bg-{{ $submission->isDraft() ? 'yellow' : 'green' }}-100 text-{{ $submission->isDraft() ? 'yellow' : 'green' }}-700 px-3 py-1 rounded-full">
                                        {{ $submission->isDraft() ? 'Draft' : 'Submitted' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Right Column - Assignment Details -->
                <div class="space-y-6">
                    <!-- Assignment Requirements -->
                    @if($assignment->requirements)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Requirements</h3>
                        </div>
                        <div class="p-6">
                            <div class="prose prose-sm max-w-none">
                                {!! nl2br(e($assignment->requirements)) !!}
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Grading Rubric -->
                    @if($assignment->rubric_criteria)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Grading Rubric</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                @foreach(json_decode($assignment->rubric_criteria, true) ?? [] as $criterion)
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-700">{{ $criterion['name'] ?? 'Criterion' }}</span>
                                    <span class="font-medium text-gray-800">{{ $criterion['points'] ?? 0 }} points</span>
                                </div>
                                @endforeach
                                <hr class="my-2">
                                <div class="flex justify-between items-center font-semibold">
                                    <span class="text-gray-800">Total</span>
                                    <span class="text-gray-800">{{ $assignment->max_points ?? 100 }} points</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Submission Guidelines -->
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-blue-800 mb-4">
                            <i class="fas fa-info-circle mr-2"></i>Submission Guidelines
                        </h3>
                        <div class="space-y-3 text-sm text-blue-700">
                            <div class="flex items-start">
                                <i class="fas fa-dot-circle mr-2 mt-1 text-xs"></i>
                                <p>Make sure all required files are included</p>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-dot-circle mr-2 mt-1 text-xs"></i>
                                <p>Double-check your work before submitting</p>
                            </div>
                            <div class="flex items-start">
                                <i class="fas fa-dot-circle mr-2 mt-1 text-xs"></i>
                                <p>You can save drafts to work on later</p>
                            </div>
                            @if($assignment->allow_late_submission)
                            <div class="flex items-start">
                                <i class="fas fa-dot-circle mr-2 mt-1 text-xs"></i>
                                <p>Late submissions are allowed for this assignment</p>
                            </div>
                            @else
                            <div class="flex items-start">
                                <i class="fas fa-dot-circle mr-2 mt-1 text-xs"></i>
                                <p>Late submissions will not be accepted</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Submission Confirmation Modal -->
<div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6">
        <div class="text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-green-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Confirm Submission</h3>
            <p class="text-gray-600 mb-6">Are you sure you want to submit this assignment? You may not be able to make changes after submission.</p>
            <div class="flex space-x-3">
                <button id="cancelSubmit" type="button" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Cancel
                </button>
                <button id="confirmSubmit" type="button" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Submit Assignment
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // CSRF token for AJAX requests
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    
    // Assignment details
    const assignmentData = {
        id: {{ $assignment->id }},
        maxFileSize: {{ $assignment->max_file_size_mb ?? 50 }},
        allowedTypes: @json(json_decode($assignment->allowed_file_types, true) ?? []),
        dueDate: '{{ $assignment->due_date ? $assignment->due_date->toISOString() : '' }}',
        submissionType: '{{ $assignment->submission_type }}'
    };

    // File upload functionality
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const filesList = document.getElementById('filesList');
    const filesContainer = document.getElementById('filesContainer');
    let selectedFiles = [];

    if (uploadArea && fileInput) {
        // Click to upload
        uploadArea.addEventListener('click', () => {
            fileInput.click();
        });

        // Drag and drop functionality
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            const files = Array.from(e.dataTransfer.files);
            handleFiles(files);
        });

        // File input change
        fileInput.addEventListener('change', (e) => {
            const files = Array.from(e.target.files);
            handleFiles(files);
        });
    }

    // Handle file selection
    function handleFiles(files) {
        files.forEach(file => {
            if (file.size > assignmentData.maxFileSize * 1024 * 1024) {
                alert(`File ${file.name} is too large. Maximum size is ${assignmentData.maxFileSize}MB.`);
                return;
            }
            
            selectedFiles.push({
                file: file,
                id: Date.now() + Math.random(),
                name: file.name,
                size: file.size
            });
        });
        
        displayFiles();
    }

    // Display selected files
    function displayFiles() {
        if (selectedFiles.length > 0 && filesList) {
            filesList.classList.remove('hidden');
            filesContainer.innerHTML = '';
            
            selectedFiles.forEach((fileObj, index) => {
                const fileItem = document.createElement('div');
                fileItem.className = 'file-item flex items-center justify-between p-3 bg-gray-50 rounded-lg';
                
                const fileIcon = getFileIcon(fileObj.name);
                const fileSize = formatFileSize(fileObj.size);
                
                fileItem.innerHTML = `
                    <div class="flex items-center">
                        <i class="${fileIcon} mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-800">${fileObj.name}</p>
                            <p class="text-xs text-gray-500">${fileSize}</p>
                        </div>
                    </div>
                    <button type="button" onclick="removeFile(${index})" class="text-red-500 hover:text-red-700">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                
                filesContainer.appendChild(fileItem);
            });
        } else if (filesList) {
            filesList.classList.add('hidden');
        }
    }

    // Remove file
    window.removeFile = function(index) {
        selectedFiles.splice(index, 1);
        displayFiles();
        
        // Update file input
        const dt = new DataTransfer();
        selectedFiles.forEach(fileObj => {
            dt.items.add(fileObj.file);
        });
        if (fileInput) {
            fileInput.files = dt.files;
        }
    };

    // Get file icon
    function getFileIcon(filename) {
        const ext = filename.split('.').pop().toLowerCase();
        const icons = {
            'zip': 'fas fa-file-archive text-yellow-600',
            'rar': 'fas fa-file-archive text-yellow-600',
            'pdf': 'fas fa-file-pdf text-red-600',
            'doc': 'fas fa-file-word text-blue-600',
            'docx': 'fas fa-file-word text-blue-600',
            'txt': 'fas fa-file-alt text-gray-600',
            'js': 'fab fa-js-square text-yellow-500',
            'html': 'fab fa-html5 text-orange-500',
            'css': 'fab fa-css3-alt text-blue-500'
        };
        return icons[ext] || 'fas fa-file text-gray-500';
    }

    // Format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Character count for text submission
    const submissionText = document.getElementById('submissionText');
    const charCount = document.getElementById('charCount');

    if (submissionText && charCount) {
        submissionText.addEventListener('input', function() {
            const count = this.value.length;
            charCount.textContent = `${count}/10000 characters`;
            
            if (count > 10000) {
                charCount.classList.add('text-red-500');
                this.value = this.value.substring(0, 10000);
            } else {
                charCount.classList.remove('text-red-500');
            }
        });
        
        // Initialize character count
        submissionText.dispatchEvent(new Event('input'));
    }

    // Countdown timer
    function updateCountdown() {
        const countdownEl = document.getElementById('countdown');
        if (!countdownEl || !assignmentData.dueDate) return;
        
        const dueDate = new Date(assignmentData.dueDate);
        const now = new Date();
        const diff = dueDate - now;
        
        if (diff > 0) {
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            
            countdownEl.innerHTML = `<div class="text-2xl font-bold text-red-600">${days}d ${hours}h ${minutes}m</div>`;
        } else {
            countdownEl.innerHTML = `<div class="text-2xl font-bold text-red-600">OVERDUE</div>`;
        }
    }

    // Update countdown every minute
    if (assignmentData.dueDate) {
        updateCountdown();
        setInterval(updateCountdown, 60000);
    }

    // Save draft functionality
    const saveDraftBtn = document.getElementById('saveDraftBtn');
    if (saveDraftBtn) {
        saveDraftBtn.addEventListener('click', function() {
            submitForm(true);
        });
    }

    // Submit assignment functionality
    const submitBtn = document.getElementById('submitBtn');
    const confirmModal = document.getElementById('confirmModal');
    const cancelSubmit = document.getElementById('cancelSubmit');
    const confirmSubmit = document.getElementById('confirmSubmit');

    if (submitBtn) {
        submitBtn.addEventListener('click', function() {
            confirmModal.classList.remove('hidden');
        });
    }

    if (cancelSubmit) {
        cancelSubmit.addEventListener('click', function() {
            confirmModal.classList.add('hidden');
        });
    }

    if (confirmSubmit) {
        confirmSubmit.addEventListener('click', function() {
            confirmModal.classList.add('hidden');
            submitForm(false);
        });
    }

    // Submit form function
    function submitForm(isDraft) {
        const form = document.getElementById('submissionForm');
        const formData = new FormData(form);
        
        // Add files to form data
        selectedFiles.forEach((fileObj, index) => {
            formData.append(`submission_files[${index}]`, fileObj.file);
        });
        
        // Add draft flag
        if (isDraft) {
            formData.append('save_as_draft', '1');
        }

        const button = isDraft ? saveDraftBtn : submitBtn;
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>' + (isDraft ? 'Saving...' : 'Submitting...');
        button.disabled = true;

        fetch(`{{ route('assignments.processSubmission', $assignment) }}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                if (!isDraft) {
                    // Redirect to assignments page after successful submission
                    window.location.href = '{{ route('assignments.index') }}';
                } else {
                    // Show success state for draft
                    button.innerHTML = '<i class="fas fa-check mr-2"></i>' + (isDraft ? 'Draft Saved' : 'Submitted');
                    button.classList.add('bg-green-100', 'text-green-700', 'border-green-300');
                    
                    setTimeout(() => {
                        button.innerHTML = originalText;
                        button.classList.remove('bg-green-100', 'text-green-700', 'border-green-300');
                        button.disabled = false;
                    }, 2000);
                }
            } else {
                alert('Error: ' + data.message);
                button.innerHTML = originalText;
                button.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while processing your submission.');
            button.innerHTML = originalText;
            button.disabled = false;
        });
    }

    // Auto-save functionality (every 30 seconds)
    setInterval(() => {
        const submissionText = document.getElementById('submissionText');
        const liveUrl = document.getElementById('liveUrl');
        const githubUrl = document.getElementById('githubUrl');
        const comments = document.getElementById('comments');
        
        if ((submissionText && submissionText.value) || 
            (liveUrl && liveUrl.value) || 
            (githubUrl && githubUrl.value) || 
            (comments && comments.value) || 
            selectedFiles.length > 0) {
            console.log('Auto-saving draft...');
            // submitForm(true); // Uncomment to enable auto-save
        }
    }, 30000);

    // Warn before leaving page with unsaved changes
    window.addEventListener('beforeunload', function(e) {
        const submissionText = document.getElementById('submissionText');
        const liveUrl = document.getElementById('liveUrl');
        const githubUrl = document.getElementById('githubUrl');
        const comments = document.getElementById('comments');
        
        if ((submissionText && submissionText.value) || 
            (liveUrl && liveUrl.value) || 
            (githubUrl && githubUrl.value) || 
            (comments && comments.value) || 
            selectedFiles.length > 0) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
});
</script>
@endsection
                <div class="flex items-center space-x-3">
                    <button id="saveDraftBtn" class="px-4 py-2 text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium">
                        <i class="fas fa-save mr-2"></i>Save Draft
                    </button>
                    <button id="submitBtn" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium">
                        <i class="fas fa-paper-plane mr-2"></i>Submit Assignment
                    </button>
                </div>
            </div>
        </div>
    </nav>
                <div class="flex items-center space-x-3">
                    <button id="saveDraftBtn" class="px-4 py-2 text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg hover:bg-gray-50 text-sm font-medium">
                        <i class="fas fa-save mr-2"></i>Save Draft
                    </button>
                    <button id="submitBtn" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 text-sm font-medium">
                        <i class="fas fa-paper-plane mr-2"></i>Submit Assignment
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Assignment Header -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
                <!-- Assignment Info -->
                <div class="lg:col-span-3">
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $assignment->title }}</h1>
                    <p class="text-gray-600 mb-4">{{ $assignment->instructions }}</p>
                    
                    <!-- Assignment Meta -->
                    <div class="flex flex-wrap items-center gap-4 text-sm text-gray-600">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-alt mr-2 text-indigo-600"></i>
                            <span>Assigned: {{ $assignment->assign_date->format('M j, Y') }}</span>
                        </div>
                        @if($assignment->due_date)
                        <div class="flex items-center">
                            <i class="fas fa-clock mr-2 {{ $assignment->due_date->isPast() ? 'text-red-600' : 'text-yellow-600' }}"></i>
                            <span>Due: {{ $assignment->due_date->format('M j, Y g:i A') }}</span>
                        </div>
                        @endif
                        @if($assignment->total_points)
                        <div class="flex items-center">
                            <i class="fas fa-star mr-2 text-yellow-600"></i>
                            <span>Max Points: {{ $assignment->total_points }}</span>
                        </div>
                        @endif
                        <div class="flex items-center">
                            <i class="fas fa-users mr-2 text-green-600"></i>
                            <span>{{ ucfirst(str_replace('_', ' ', $assignment->assign_to)) }} Assignment</span>
                        </div>
                    </div>
                </div>

                <!-- Due Date Countdown -->
                @if($assignment->due_date && !$assignment->due_date->isPast())
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                    <div class="text-center">
                        <i class="fas fa-clock text-yellow-500 text-2xl mb-2"></i>
                        <p class="text-sm text-yellow-700 font-medium mb-2">Time Remaining</p>
                        <div id="countdown" class="countdown-timer">
                            <div class="text-2xl font-bold text-yellow-600" data-due="{{ $assignment->due_date->toISOString() }}">
                                <!-- Countdown will be updated by JavaScript -->
                            </div>
                        </div>
                        <p class="text-xs text-yellow-600 mt-2">Due: {{ $assignment->due_date->format('M j, g:i A') }}</p>
                    </div>
                </div>
                @elseif($assignment->due_date && $assignment->due_date->isPast())
                <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                    <div class="text-center">
                        <i class="fas fa-exclamation-triangle text-red-500 text-2xl mb-2"></i>
                        <p class="text-sm text-red-700 font-medium mb-2">Assignment Overdue</p>
                        <div class="text-2xl font-bold text-red-600">OVERDUE</div>
                        <p class="text-xs text-red-600 mt-2">Due: {{ $assignment->due_date->format('M j, g:i A') }}</p>
                        @if($assignment->allow_late_submission)
                        <p class="text-xs text-red-600 mt-1">Late submissions accepted with penalty</p>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form id="submissionForm" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="assignment_id" value="{{ $assignment->id }}">
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column - Submission Form -->
                <div class="lg:col-span-2 space-y-8">
                    @if(in_array($assignment->submission_type, ['file', 'both']))
                    <!-- File Upload Section -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Upload Your Files</h3>
                            <p class="text-sm text-gray-600 mt-1">
                                Upload your assignment files
                                @if($assignment->max_file_size_mb)
                                    (Max size: {{ $assignment->max_file_size_mb }}MB per file)
                                @endif
                            </p>
                        </div>
                        <div class="p-6">
                            <!-- Upload Area -->
                            <div id="uploadArea" class="upload-area border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-indigo-400 hover:bg-indigo-50 cursor-pointer transition-all">
                                <div class="space-y-4">
                                    <div class="mx-auto w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center">
                                        <i class="fas fa-cloud-upload-alt text-indigo-600 text-2xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-lg font-medium text-gray-800">Drag and drop your files here</p>
                                        <p class="text-sm text-gray-600">or <span class="text-indigo-600 font-medium">browse to choose files</span></p>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        @if($assignment->allowed_file_types && is_array(json_decode($assignment->allowed_file_types, true)))
                                            <p>Allowed formats: {{ strtoupper(implode(', ', json_decode($assignment->allowed_file_types, true))) }}</p>
                                        @endif
                                        @if($assignment->max_file_size_mb)
                                            <p>Maximum file size: {{ $assignment->max_file_size_mb }}MB per file</p>
                                        @endif
                                    </div>
                                </div>
                                <input type="file" id="fileInput" name="files[]" class="hidden" multiple 
                                    @if($assignment->allowed_file_types)
                                        accept="{{ implode(',', array_map(function($type) { return '.' . $type; }, json_decode($assignment->allowed_file_types, true) ?: [])) }}"
                                    @endif>
                            </div>

                            <!-- Uploaded Files List -->
                            <div id="filesList" class="mt-6 space-y-3 hidden">
                                <h4 class="font-medium text-gray-800">Uploaded Files</h4>
                                <div id="filesContainer" class="space-y-2">
                                    <!-- Files will be dynamically added here -->
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(in_array($assignment->submission_type, ['text', 'both']))
                    <!-- Text Submission -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Text Submission</h3>
                            <p class="text-sm text-gray-600 mt-1">Enter your submission text below</p>
                        </div>
                        <div class="p-6">
                            <textarea name="submission_text" id="submissionText" rows="12" 
                                class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" 
                                placeholder="Enter your assignment submission here..."></textarea>
                            <div class="mt-2 flex justify-between items-center text-sm text-gray-500">
                                <span>Provide your detailed response</span>
                                <span id="textCharCount">0 characters</span>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($assignment->submission_type === 'url')
                    <!-- URL Submission -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Website URL Submission</h3>
                            <p class="text-sm text-gray-600 mt-1">Provide the URL to your project or submission</p>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Project URL *</label>
                                    <input type="url" name="submission_url" id="submissionUrl" required
                                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" 
                                        placeholder="https://your-project.com">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Additional Notes</label>
                                    <textarea name="url_notes" id="urlNotes" rows="4"
                                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" 
                                        placeholder="Any additional information about your submission..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Comments/Notes -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Comments for Instructor</h3>
                            <p class="text-sm text-gray-600 mt-1">Optional notes or comments about your submission</p>
                        </div>
                        <div class="p-6">
                            <textarea name="comments" id="comments" rows="4" 
                                class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" 
                                placeholder="Any additional comments, questions, or notes for your instructor..."></textarea>
                            <div class="mt-2 flex justify-between items-center text-sm text-gray-500">
                                <span>Optional</span>
                                <span id="commentsCharCount">0/500 characters</span>
                            </div>
                        </div>
                    </div>

                    <!-- Submission History -->
                    @if($previousSubmissions && $previousSubmissions->count() > 0)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Submission History</h3>
                            <p class="text-sm text-gray-600 mt-1">Your previous submission attempts</p>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                @foreach($previousSubmissions as $submission)
                                <div class="flex items-center justify-between p-4 bg-gray-50 border border-gray-200 rounded-lg">
                                    <div class="flex items-center">
                                        <i class="fas fa-file-alt text-gray-600 mr-3"></i>
                                        <div>
                                            <p class="font-medium text-gray-800">
                                                Submission #{{ $loop->iteration }}
                                                @if($submission->status === 'draft')
                                                    (Draft)
                                                @endif
                                            </p>
                                            <p class="text-sm text-gray-600">{{ $submission->submitted_at->format('M j, Y g:i A') }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm bg-{{ $submission->status === 'submitted' ? 'green' : 'yellow' }}-100 text-{{ $submission->status === 'submitted' ? 'green' : 'yellow' }}-700 px-3 py-1 rounded-full">
                                            {{ ucfirst($submission->status) }}
                                        </span>
                                        @if($submission->grade)
                                        <span class="text-sm text-gray-600">Grade: {{ $submission->grade }}/{{ $assignment->total_points }}</span>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Submission History</h3>
                            <p class="text-sm text-gray-600 mt-1">Your previous submission attempts</p>
                        </div>
                        <div class="p-6">
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-4"></i>
                                <p>No previous submissions</p>
                                <p class="text-sm">This will be your first submission</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Right Column - Assignment Details -->
                <div class="space-y-6">
                    <!-- Assignment Requirements -->
                    @if($assignment->rubric_criteria)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Requirements</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                @foreach(json_decode($assignment->rubric_criteria, true) as $criterion)
                                <div class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $criterion['name'] ?? 'Requirement' }}</p>
                                        <p class="text-sm text-gray-600">{{ $criterion['description'] ?? $criterion }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Grading Information -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800">Grading Information</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-700">Total Points</span>
                                    <span class="font-medium text-gray-800">{{ $assignment->total_points ?? 100 }} points</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-700">Grading Method</span>
                                    <span class="font-medium text-gray-800">{{ ucfirst($assignment->grading_type) }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-700">Grade Display</span>
                                    <span class="font-medium text-gray-800">{{ ucfirst(str_replace('_', ' ', $assignment->grade_display)) }}</span>
                                </div>
                                @if($assignment->allow_late_submission && $assignment->late_penalty_per_day)
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-700">Late Penalty</span>
                                    <span class="font-medium text-red-600">{{ $assignment->late_penalty_per_day }}% per day</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Submission Guidelines -->
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-blue-800 mb-4">
                            <i class="fas fa-info-circle mr-2"></i>Submission Guidelines
                        </h3>
                        <div class="space-y-3 text-sm text-blue-700">
                            @if(in_array($assignment->submission_type, ['file', 'both']))
                            <div class="flex items-start">
                                <i class="fas fa-dot-circle mr-2 mt-1 text-xs"></i>
                                <p>Make sure all required files are uploaded</p>
                            </div>
                            @endif
                            @if($assignment->max_attempts)
                            <div class="flex items-start">
                                <i class="fas fa-dot-circle mr-2 mt-1 text-xs"></i>
                                <p>You have {{ $assignment->max_attempts }} submission attempts</p>
                            </div>
                            @endif
                            <div class="flex items-start">
                                <i class="fas fa-dot-circle mr-2 mt-1 text-xs"></i>
                                <p>Review your submission before clicking submit</p>
                            </div>
                            @if($assignment->allow_late_submission)
                            <div class="flex items-start">
                                <i class="fas fa-dot-circle mr-2 mt-1 text-xs"></i>
                                <p>Late submissions are accepted with penalty</p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Contact Instructor -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                        <div class="p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Need Help?</h3>
                            <div class="space-y-3">
                                <a href="mailto:{{ $assignment->instructor->email }}" class="w-full p-3 text-left bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors block">
                                    <i class="fas fa-envelope text-indigo-600 mr-3"></i>
                                    <span class="text-sm font-medium text-gray-800">Email Instructor</span>
                                </a>
                                <button class="w-full p-3 text-left bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors">
                                    <i class="fas fa-comments text-green-600 mr-3"></i>
                                    <span class="text-sm font-medium text-gray-800">Ask in Discussion</span>
                                </button>
                                <button class="w-full p-3 text-left bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors">
                                    <i class="fas fa-clock text-purple-600 mr-3"></i>
                                    <span class="text-sm font-medium text-gray-800">Office Hours</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Submission Confirmation Modal -->
<div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6">
        <div class="text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-green-600 text-2xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">Confirm Submission</h3>
            <p class="text-gray-600 mb-6">Are you sure you want to submit this assignment? 
                @if(!$assignment->max_attempts || $assignment->max_attempts > 1)
                    You may be able to resubmit if allowed by the instructor.
                @else
                    You won't be able to make changes after submission.
                @endif
            </p>
            <div class="flex space-x-3">
                <button id="cancelSubmit" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Cancel
                </button>
                <button id="confirmSubmit" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                    Submit Assignment
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Assignment data for JavaScript
    const assignmentData = {
        id: {{ $assignment->id }},
        maxFileSize: {{ $assignment->max_file_size_mb ?? 50 }},
        allowedTypes: {!! json_encode(json_decode($assignment->allowed_file_types, true) ?? []) !!},
        dueDate: '{{ $assignment->due_date ? $assignment->due_date->toISOString() : '' }}',
        submissionType: '{{ $assignment->submission_type }}'
    };

    // File upload functionality
    let uploadedFiles = [];
    
    // Initialize upload area if file upload is allowed
    @if(in_array($assignment->submission_type, ['file', 'both']))
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');
    const filesList = document.getElementById('filesList');
    const filesContainer = document.getElementById('filesContainer');

    // Click to upload
    uploadArea.addEventListener('click', () => {
        fileInput.click();
    });

    // Drag and drop functionality
    uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', () => {
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        const files = Array.from(e.dataTransfer.files);
        handleFiles(files);
    });

    // File input change
    fileInput.addEventListener('change', (e) => {
        const files = Array.from(e.target.files);
        handleFiles(files);
    });

    // Handle uploaded files
    function handleFiles(files) {
        files.forEach(file => {
            if (file.size > assignmentData.maxFileSize * 1024 * 1024) {
                alert(`File ${file.name} is too large. Maximum size is ${assignmentData.maxFileSize}MB.`);
                return;
            }
            
            const fileExt = file.name.split('.').pop().toLowerCase();
            if (assignmentData.allowedTypes.length > 0 && !assignmentData.allowedTypes.includes(fileExt)) {
                alert(`File type .${fileExt} is not allowed. Allowed types: ${assignmentData.allowedTypes.join(', ')}`);
                return;
            }
            
            uploadedFiles.push({
                file: file,
                id: Date.now() + Math.random(),
                uploaded: true
            });
        });
        
        displayFiles();
    }

    // Display uploaded files
    function displayFiles() {
        if (uploadedFiles.length > 0) {
            filesList.classList.remove('hidden');
            filesContainer.innerHTML = '';
            
            uploadedFiles.forEach(fileObj => {
                const fileItem = document.createElement('div');
                fileItem.className = 'file-item flex items-center justify-between p-3 bg-gray-50 rounded-lg';
                
                const fileIcon = getFileIcon(fileObj.file.name);
                const fileSize = formatFileSize(fileObj.file.size);
                
                fileItem.innerHTML = `
                    <div class="flex items-center">
                        <i class="${fileIcon} mr-3"></i>
                        <div>
                            <p class="text-sm font-medium text-gray-800">${fileObj.file.name}</p>
                            <p class="text-xs text-gray-500">${fileSize}</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <button onclick="removeFile('${fileObj.id}')" class="text-red-500 hover:text-red-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `;
                
                filesContainer.appendChild(fileItem);
            });
        }
    }

    // Remove file
    function removeFile(fileId) {
        uploadedFiles = uploadedFiles.filter(f => f.id !== fileId);
        displayFiles();
        if (uploadedFiles.length === 0) {
            filesList.classList.add('hidden');
        }
    }

    // Get file icon based on extension
    function getFileIcon(filename) {
        const ext = filename.split('.').pop().toLowerCase();
        const icons = {
            'pdf': 'fas fa-file-pdf text-red-600',
            'doc': 'fas fa-file-word text-blue-600',
            'docx': 'fas fa-file-word text-blue-600',
            'zip': 'fas fa-file-archive text-yellow-600',
            'rar': 'fas fa-file-archive text-yellow-600',
            'js': 'fab fa-js-square text-yellow-500',
            'html': 'fab fa-html5 text-orange-500',
            'css': 'fab fa-css3-alt text-blue-500',
            'txt': 'fas fa-file-alt text-gray-600',
            'jpg': 'fas fa-file-image text-purple-600',
            'jpeg': 'fas fa-file-image text-purple-600',
            'png': 'fas fa-file-image text-purple-600'
        };
        return icons[ext] || 'fas fa-file text-gray-500';
    }

    // Format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    @endif

    // Character count for text areas
    @if(in_array($assignment->submission_type, ['text', 'both']))
    const submissionText = document.getElementById('submissionText');
    const textCharCount = document.getElementById('textCharCount');

    submissionText.addEventListener('input', function() {
        const count = this.value.length;
        textCharCount.textContent = `${count} characters`;
    });
    @endif

    // Comments character count
    const comments = document.getElementById('comments');
    const commentsCharCount = document.getElementById('commentsCharCount');

    comments.addEventListener('input', function() {
        const count = this.value.length;
        commentsCharCount.textContent = `${count}/500 characters`;
        
        if (count > 500) {
            commentsCharCount.classList.add('text-red-500');
            this.value = this.value.substring(0, 500);
        } else {
            commentsCharCount.classList.remove('text-red-500');
        }
    });

    // Countdown timer
    @if($assignment->due_date && !$assignment->due_date->isPast())
    function updateCountdown() {
        const dueDate = new Date(assignmentData.dueDate);
        const now = new Date();
        const diff = dueDate - now;
        
        if (diff > 0) {
            const days = Math.floor(diff / (1000 * 60 * 60 * 24));
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            
            const countdownEl = document.querySelector('#countdown > div');
            if (countdownEl) {
                countdownEl.textContent = `${days}d ${hours}h ${minutes}m`;
            }
        }
    }

    // Update countdown every minute
    updateCountdown();
    setInterval(updateCountdown, 60000);
    @endif

    // Save draft functionality
    document.getElementById('saveDraftBtn').addEventListener('click', function() {
        saveDraft();
    });

    // Submit assignment functionality
    const submitBtn = document.getElementById('submitBtn');
    const confirmModal = document.getElementById('confirmModal');
    const cancelSubmit = document.getElementById('cancelSubmit');
    const confirmSubmit = document.getElementById('confirmSubmit');

    submitBtn.addEventListener('click', function() {
        @if(in_array($assignment->submission_type, ['file', 'both']))
        if (uploadedFiles.length === 0 && '{{ $assignment->submission_type }}' === 'file') {
            alert('Please upload at least one file before submitting.');
            return;
        }
        @endif
        
        @if(in_array($assignment->submission_type, ['text', 'both']))
        const textContent = document.getElementById('submissionText').value.trim();
        if (!textContent && '{{ $assignment->submission_type }}' === 'text') {
            alert('Please enter your submission text before submitting.');
            return;
        }
        @endif

        @if($assignment->submission_type === 'url')
        const urlContent = document.getElementById('submissionUrl').value.trim();
        if (!urlContent) {
            alert('Please enter a URL before submitting.');
            return;
        }
        @endif
        
        confirmModal.classList.remove('hidden');
    });

    cancelSubmit.addEventListener('click', function() {
        confirmModal.classList.add('hidden');
    });

    confirmSubmit.addEventListener('click', function() {
        submitAssignment();
    });

    // Submit assignment function
    function submitAssignment() {
        confirmModal.classList.add('hidden');
        
        const formData = new FormData(document.getElementById('submissionForm'));
        formData.append('status', 'submitted');
        
        @if(in_array($assignment->submission_type, ['file', 'both']))
        // Add uploaded files to form data
        uploadedFiles.forEach(fileObj => {
            formData.append('files[]', fileObj.file);
        });
        @endif
        
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
        submitBtn.disabled = true;
        
        fetch('{{ route("assignments.submissions.store", $assignment) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Assignment submitted successfully! You will receive a confirmation email shortly.');
                window.location.href = '{{ route("assignments.show", $assignment) }}';
            } else {
                alert('Error submitting assignment: ' + data.message);
                submitBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Submit Assignment';
                submitBtn.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error submitting assignment. Please try again.');
            submitBtn.innerHTML = '<i class="fas fa-paper-plane mr-2"></i>Submit Assignment';
            submitBtn.disabled = false;
        });
    }

    // Save draft function
    function saveDraft() {
        const button = document.getElementById('saveDraftBtn');
        const originalText = button.innerHTML;
        
        const formData = new FormData(document.getElementById('submissionForm'));
        formData.append('status', 'draft');
        
        @if(in_array($assignment->submission_type, ['file', 'both']))
        // Add uploaded files to form data
        uploadedFiles.forEach(fileObj => {
            formData.append('files[]', fileObj.file);
        });
        @endif
        
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
        button.disabled = true;
        
        fetch('{{ route("assignments.submissions.store", $assignment) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                button.innerHTML = '<i class="fas fa-check mr-2"></i>Draft Saved';
                button.classList.add('bg-green-100', 'text-green-700', 'border-green-300');
                
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.classList.remove('bg-green-100', 'text-green-700', 'border-green-300');
                    button.disabled = false;
                }, 2000);
            } else {
                alert('Error saving draft: ' + data.message);
                button.innerHTML = originalText;
                button.disabled = false;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error saving draft. Please try again.');
            button.innerHTML = originalText;
            button.disabled = false;
        });
    }

    // Auto-save functionality (every 2 minutes)
    setInterval(() => {
        @if(in_array($assignment->submission_type, ['text', 'both']))
        const textContent = document.getElementById('submissionText')?.value.trim();
        @endif
        @if($assignment->submission_type === 'url')
        const urlContent = document.getElementById('submissionUrl')?.value.trim();
        @endif
        const commentsContent = document.getElementById('comments').value.trim();
        
        if (
            @if(in_array($assignment->submission_type, ['text', 'both']))
            textContent || 
            @endif
            @if($assignment->submission_type === 'url')
            urlContent || 
            @endif
            commentsContent || 
            uploadedFiles.length > 0
        ) {
            console.log('Auto-saving draft...');
            saveDraft();
        }
    }, 120000);

    // Warn before leaving page with unsaved changes
    window.addEventListener('beforeunload', function(e) {
        @if(in_array($assignment->submission_type, ['text', 'both']))
        const textContent = document.getElementById('submissionText')?.value.trim();
        @endif
        @if($assignment->submission_type === 'url')
        const urlContent = document.getElementById('submissionUrl')?.value.trim();
        @endif
        const commentsContent = document.getElementById('comments').value.trim();
        
        if (
            @if(in_array($assignment->submission_type, ['text', 'both']))
            textContent || 
            @endif
            @if($assignment->submission_type === 'url')
            urlContent || 
            @endif
            commentsContent || 
            uploadedFiles.length > 0
        ) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
</script>
@endsection
