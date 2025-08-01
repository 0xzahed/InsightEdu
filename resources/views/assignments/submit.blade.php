@extends('layouts.dashboard')

@section('title', 'Submit Assignment - InsightEdu')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ $assignment->title }}</h1>
                    <p class="text-gray-600 mt-1">{{ $assignment->course->title }} ({{ $assignment->course->code }})</p>
                </div>
                <a href="{{ route('assignments.show', $assignment) }}" class="px-4 py-2 text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg hover:bg-gray-50">
                    <i class="fas fa-arrow-left mr-2"></i>Back
                </a>
            </div>

            <!-- Assignment Details -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-calendar mr-2 text-blue-500"></i>
                    <span>Due: {{ $assignment->due_date ? $assignment->due_date->format('M j, Y g:i A') : 'No due date' }}</span>
                </div>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-star mr-2 text-yellow-500"></i>
                    <span>Marks: {{ $assignment->marks ?? 100 }}</span>
                </div>
                <div class="flex items-center text-gray-600">
                    <i class="fas fa-redo mr-2 text-green-500"></i>
                    <span>Attempts: {{ $assignment->max_attempts ?? 1 }}</span>
                </div>
            </div>

            @if($assignment->instructions)
            <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <h3 class="font-medium text-blue-800 mb-2">Instructions:</h3>
                <div class="text-blue-700 text-sm">{!! nl2br(e($assignment->instructions)) !!}</div>
            </div>
            @endif
        </div>
    </div>

    <!-- Submission Status -->
    @if($submission)
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-6">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Current Submission Status</h3>
            <div class="flex items-center justify-between p-4 {{ $submission->status === 'submitted' ? 'bg-green-50 border-green-200' : 'bg-yellow-50 border-yellow-200' }} border rounded-lg">
                <div class="flex items-center">
                    <i class="fas {{ $submission->status === 'submitted' ? 'fa-check-circle text-green-600' : 'fa-edit text-yellow-600' }} mr-3 text-xl"></i>
                    <div>
                        <p class="font-medium text-gray-800">
                            {{ $submission->status === 'submitted' ? 'Assignment Submitted' : 'Draft Saved' }}
                        </p>
                        <p class="text-sm text-gray-600">
                            {{ $submission->status === 'submitted' ? 'Submitted' : 'Last saved' }}: {{ $submission->updated_at->format('M j, Y g:i A') }}
                        </p>
                        @if($submission->attempt_number > 1)
                        <p class="text-sm text-blue-600">Attempt #{{ $submission->attempt_number }}</p>
                        @endif
                    </div>
                </div>
                @if($assignment->max_attempts > 1 && $submission->status === 'submitted')
                <span class="text-sm bg-blue-100 text-blue-700 px-3 py-1 rounded-full">
                    Can Edit ({{ $assignment->max_attempts - $submission->attempt_number }} attempts left)
                </span>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Submission Form -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">
                @if($submission && $submission->status === 'submitted' && $assignment->max_attempts > 1)
                Update Your Submission
                @else
                Submit Your Assignment
                @endif
            </h3>

            <form id="submissionForm" enctype="multipart/form-data">
                @csrf

                <!-- Text Submission -->
                @if(in_array($assignment->submission_type, ['text', 'both']))
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Text Submission
                        @if($assignment->submission_type === 'both')
                        <span class="text-gray-500">(Optional if uploading files)</span>
                        @endif
                    </label>
                    <textarea
                        id="submissionText"
                        name="submission_text"
                        rows="8"
                        class="w-full p-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter your assignment text, description, or notes here...">{{ $submission->submission_text ?? '' }}</textarea>
                    <div class="mt-2 text-sm text-gray-500">
                        <span id="charCount">0</span>/10000 characters
                    </div>
                </div>
                @endif

                <!-- File Upload -->
                @if(in_array($assignment->submission_type, ['file', 'both']))
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        File Upload
                        @if($assignment->submission_type === 'both')
                        <span class="text-gray-500">(Optional if entering text)</span>
                        @endif
                    </label>

                    <!-- Upload Area -->
                    <div id="uploadArea" class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-400 hover:bg-blue-50 cursor-pointer transition-all">
                        <div class="space-y-4">
                            <div class="mx-auto w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-cloud-upload-alt text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-700 font-medium">Drop files here or click to browse</p>
                                <p class="text-sm text-gray-500">
                                    Max size: {{ $assignment->max_file_size_mb ?? 10 }}MB per file
                                    @if($assignment->allowed_file_types)
                                    | Allowed: {{ implode(', ', json_decode($assignment->allowed_file_types, true) ?? ['All types']) }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <input
                            type="file"
                            id="fileInput"
                            name="submission_files[]"
                            class="hidden"
                            multiple
                            @if($assignment->allowed_file_types)
                        accept="{{ implode(',', array_map(fn($type) => '.' . $type, json_decode($assignment->allowed_file_types, true) ?? [])) }}"
                        @endif
                        >
                    </div>

                    <!-- File List -->
                    <div id="filesList" class="mt-4 space-y-2 hidden">
                        <h4 class="font-medium text-gray-800">Selected Files:</h4>
                        <div id="filesContainer"></div>
                    </div>

                    <!-- Previously Uploaded Files -->
                    @if($submission && $submission->submission_files)
                    <div class="mt-4">
                        <h4 class="font-medium text-gray-800 mb-2">Previously Uploaded Files:</h4>
                        @foreach($submission->submission_files as $index => $file)
                        <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg mb-2">
                            <div class="flex items-center">
                                <i class="fas fa-file text-gray-500 mr-2"></i>
                                <span class="text-sm text-gray-700">{{ $file['original_name'] ?? $file['stored_name'] }}</span>
                                @if(isset($file['size']))
                                <span class="text-xs text-gray-500 ml-2">({{ number_format($file['size'] / 1024 / 1024, 2) }} MB)</span>
                                @endif
                                @if($file['storage_type'] === 'google_drive')
                                <span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded-full ml-2">Google Drive</span>
                                @endif
                            </div>
                            @if($file['storage_type'] === 'google_drive' && isset($file['google_drive_link']))
                            <a href="{{ $file['google_drive_link'] }}" target="_blank"
                                class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-external-link-alt mr-1"></i>View
                            </a>
                            @elseif($file['storage_type'] === 'local')
                            <a href="{{ route('assignments.download', ['submission' => $submission->id, 'file' => $index]) }}"
                                class="text-blue-600 hover:text-blue-800 text-sm">
                                <i class="fas fa-download mr-1"></i>Download
                            </a>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
                @endif

                <!-- Project URLs -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Project URLs (Optional)</label>
                    <div class="space-y-3">
                        <div>
                            <input
                                type="url"
                                name="live_url"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="Live demo URL (e.g., https://your-project.netlify.app)"
                                value="{{ $submission && $submission->submission_urls ? ($submission->submission_urls['live_url'] ?? '') : '' }}">
                        </div>
                        <div>
                            <input
                                type="url"
                                name="github_url"
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                placeholder="GitHub repository URL (e.g., https://github.com/username/project)"
                                value="{{ $submission && $submission->submission_urls ? ($submission->submission_urls['github_url'] ?? '') : '' }}">
                        </div>
                    </div>
                </div>

                <!-- Comments -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Additional Comments (Optional)</label>
                    <textarea
                        name="comments"
                        rows="3"
                        class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Any additional notes for your instructor...">{{ $submission->comments ?? '' }}</textarea>
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                    <button
                        type="button"
                        id="saveDraftBtn"
                        class="px-4 py-2 text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-save mr-2"></i>Save Draft
                    </button>

                    <button
                        type="button"
                        id="submitBtn"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed hidden">
                        <i class="fas fa-paper-plane mr-2"></i>
                        @if($submission && $submission->status === 'submitted' && $assignment->max_attempts > 1)
                        Update Submission
                        @else
                        Submit Assignment
                        @endif
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-lg shadow-xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <i class="fas fa-exclamation-triangle text-yellow-500 text-2xl mr-3"></i>
                    <h3 class="text-lg font-semibold text-gray-800">Confirm Submission</h3>
                </div>
                <p class="text-gray-600 mb-6">
                    Are you sure you want to submit this assignment?
                    @if($assignment->max_attempts <= 1)
                        This action cannot be undone.
                        @else
                        You can edit it later if needed.
                        @endif
                        </p>
                        <div class="flex space-x-3">
                            <button id="cancelSubmit" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                                Cancel
                            </button>
                            <button id="confirmSubmit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                Submit
                            </button>
                        </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        const submitBtn = document.getElementById('submitBtn');
        const saveDraftBtn = document.getElementById('saveDraftBtn');
        const submissionText = document.getElementById('submissionText');
        const fileInput = document.getElementById('fileInput');
        const uploadArea = document.getElementById('uploadArea');
        const filesList = document.getElementById('filesList');
        const filesContainer = document.getElementById('filesContainer');
        const charCount = document.getElementById('charCount');
        const confirmModal = document.getElementById('confirmModal');
        const cancelSubmit = document.getElementById('cancelSubmit');
        const confirmSubmit = document.getElementById('confirmSubmit');

        let selectedFiles = [];

        // Character count for text area
        if (submissionText && charCount) {
            function updateCharCount() {
                const count = submissionText.value.length;
                charCount.textContent = count;
                if (count > 10000) {
                    charCount.parentElement.classList.add('text-red-500');
                } else {
                    charCount.parentElement.classList.remove('text-red-500');
                }
            }

            submissionText.addEventListener('input', updateCharCount);
            updateCharCount(); // Initial count
        }

        // File upload functionality
        if (uploadArea && fileInput) {
            uploadArea.addEventListener('click', () => fileInput.click());

            uploadArea.addEventListener('dragover', (e) => {
                e.preventDefault();
                uploadArea.classList.add('border-blue-400', 'bg-blue-50');
            });

            uploadArea.addEventListener('dragleave', () => {
                uploadArea.classList.remove('border-blue-400', 'bg-blue-50');
            });

            uploadArea.addEventListener('drop', (e) => {
                e.preventDefault();
                uploadArea.classList.remove('border-blue-400', 'bg-blue-50');
                handleFiles(e.dataTransfer.files);
            });

            fileInput.addEventListener('change', (e) => {
                handleFiles(e.target.files);
            });
        }

        function handleFiles(files) {
            const maxSizeMB = {
                {
                    $assignment - > max_file_size_mb ?? 10
                }
            };
            const maxSizeBytes = maxSizeMB * 1024 * 1024;

            for (let file of files) {
                // Check file size
                if (file.size > maxSizeBytes) {
                    showToast(`File "${file.name}" is too large. Maximum size is ${maxSizeMB}MB.`, 'error');
                    continue;
                }

                const fileObj = {
                    file: file,
                    id: Date.now() + Math.random()
                };
                selectedFiles.push(fileObj);
                addFileToList(fileObj);
            }
            updateSubmitButton();
        }

        function addFileToList(fileObj) {
            const fileItem = document.createElement('div');
            fileItem.className = 'flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg';
            fileItem.innerHTML = `
            <div class="flex items-center">
                <i class="fas fa-file text-gray-500 mr-2"></i>
                <span class="text-sm text-gray-700">${fileObj.file.name}</span>
                <span class="text-xs text-gray-500 ml-2">(${(fileObj.file.size / 1024 / 1024).toFixed(2)} MB)</span>
            </div>
            <button type="button" class="text-red-600 hover:text-red-800" onclick="removeFile('${fileObj.id}')">
                <i class="fas fa-trash text-sm"></i>
            </button>
        `;
            filesContainer.appendChild(fileItem);
            filesList.classList.remove('hidden');
        }

        window.removeFile = function(fileId) {
            selectedFiles = selectedFiles.filter(f => f.id != fileId);
            updateFilesList();
            updateSubmitButton();
        };

        function updateFilesList() {
            filesContainer.innerHTML = '';
            if (selectedFiles.length === 0) {
                filesList.classList.add('hidden');
            } else {
                selectedFiles.forEach(addFileToList);
            }
        }

        // Check if form has content and show submit button
        function updateSubmitButton() {
            const hasText = submissionText && submissionText.value.trim().length > 0;
            const hasFiles = selectedFiles.length > 0;
            const hasUrls = document.querySelector('input[name="live_url"]').value.trim() ||
                document.querySelector('input[name="github_url"]').value.trim();

            if (hasText || hasFiles || hasUrls) {
                submitBtn.classList.remove('hidden');
            } else {
                submitBtn.classList.add('hidden');
            }
        }

        // Add event listeners for URL inputs and text area
        document.querySelectorAll('input[type="url"], textarea').forEach(input => {
            input.addEventListener('input', updateSubmitButton);
        });

        // Initial check
        updateSubmitButton();

        // Submit button click
        if (submitBtn) {
            submitBtn.addEventListener('click', function() {
                confirmModal.classList.remove('hidden');
            });
        }

        // Cancel submit
        if (cancelSubmit) {
            cancelSubmit.addEventListener('click', function() {
                confirmModal.classList.add('hidden');
            });
        }

        // Confirm submit
        if (confirmSubmit) {
            confirmSubmit.addEventListener('click', function() {
                confirmModal.classList.add('hidden');
                submitForm(false);
            });
        }

        // Save draft
        if (saveDraftBtn) {
            saveDraftBtn.addEventListener('click', function() {
                submitForm(true);
            });
        }

        function submitForm(isDraft) {
            const form = document.getElementById('submissionForm');
            const formData = new FormData(form);

            // Add files
            selectedFiles.forEach((fileObj, index) => {
                formData.append(`submission_files[${index}]`, fileObj.file);
            });

            if (isDraft) {
                formData.append('save_as_draft', '1');
            }

            const button = isDraft ? saveDraftBtn : submitBtn;
            const originalText = button.innerHTML;
            button.innerHTML = `<i class="fas fa-spinner fa-spin mr-2"></i>${isDraft ? 'Saving...' : 'Submitting...'}`;
            button.disabled = true;

            fetch('{{ route("assignments.processSubmission", $assignment) }}', {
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
                        // Show success toast
                        showToast(data.message, 'success');

                        if (!isDraft) {
                            // Redirect after successful submission
                            setTimeout(() => {
                                window.location.href = '{{ route("assignments.index") }}';
                            }, 1500);
                        } else {
                            // Reset button after draft save
                            setTimeout(() => {
                                button.innerHTML = originalText;
                                button.disabled = false;
                            }, 1500);
                        }
                    } else {
                        showToast('Error: ' + data.message, 'error');
                        button.innerHTML = originalText;
                        button.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred while processing your submission.', 'error');
                    button.innerHTML = originalText;
                    button.disabled = false;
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