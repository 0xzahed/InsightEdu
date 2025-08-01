@extends('layouts.dashboard')

@section('title', $assignment->title)

@section('content')
<div class="container mx-auto px-4 py-6 max-w-7xl">
    <!-- Page Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex flex-col lg:flex-row justify-between items-start gap-4">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3 mb-4">
                    <a href="{{ route('assignments.index') }}"
                        class="text-gray-600 hover:text-gray-900 transition-colors">
                        <i class="fas fa-arrow-left text-lg"></i>
                    </a>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 truncate">{{ $assignment->title }}</h1>
                </div>

                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                        {{ $assignment->course->title ?? 'General' }}
                    </span>
                    <span class="px-3 py-1 text-sm font-medium rounded-full 
                        {{ ($assignment->status ?? 'published') === 'published' ? 'bg-green-100 text-green-800' : 
                           (($assignment->status ?? 'published') === 'draft' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ ucfirst($assignment->status ?? 'Published') }}
                    </span>
                    @php
                    $dueDate = \Carbon\Carbon::parse($assignment->due_date);
                    $now = \Carbon\Carbon::now();
                    $isOverdue = $now->gt($dueDate);
                    $daysLeft = $now->diffInDays($dueDate, false);
                    @endphp

                    @if($isOverdue)
                    <span class="bg-red-100 text-red-800 text-sm font-medium px-3 py-1 rounded-full">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Overdue
                    </span>
                    @elseif($daysLeft <= 1)
                        <span class="bg-orange-100 text-orange-800 text-sm font-medium px-3 py-1 rounded-full">
                        <i class="fas fa-clock mr-1"></i>
                        Due {{ $daysLeft === 0 ? 'Today' : 'Tomorrow' }}
                        </span>
                        @else
                        <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                            <i class="fas fa-calendar mr-1"></i>
                            {{ $daysLeft }} days left
                        </span>
                        @endif
                </div>

                <p class="text-gray-600 text-lg">{{ $assignment->short_description ?? $assignment->description }}</p>
            </div>

            <!-- Assignment Actions -->
            <div class="w-full lg:w-auto flex flex-col gap-2">
                @if(auth()->user()->role === 'instructor')
                <div class="flex flex-col sm:flex-row gap-2">
                    <a href="{{ route('assignments.edit', $assignment) }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-edit"></i>
                        Edit Assignment
                    </a>
                    <a href="{{ route('assignments.submissions', $assignment) }}"
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center justify-center gap-2">
                        <i class="fas fa-list"></i>
                        View Submissions ({{ $assignment->submissions->count() }})
                    </a>
                    <form action="{{ route('assignments.destroy', $assignment) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this assignment? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-trash"></i>
                            Delete Assignment
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Assignment Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Assignment Info -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Assignment Details</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-calendar-alt text-blue-500"></i>
                            <span class="font-medium text-gray-700">Due Date</span>
                        </div>
                        <p class="text-gray-900 font-semibold">{{ \Carbon\Carbon::parse($assignment->due_date)->format('M j, Y \a\t g:i A') }}</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-star text-yellow-500"></i>
                            <span class="font-medium text-gray-700">Points</span>
                        </div>
                        <p class="text-gray-900 font-semibold">{{ $assignment->points ?? 100 }} points</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-file-alt text-green-500"></i>
                            <span class="font-medium text-gray-700">Submission Type</span>
                        </div>
                        <p class="text-gray-900 font-semibold">{{ ucfirst($assignment->submission_type ?? 'file') }}</p>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-clock text-purple-500"></i>
                            <span class="font-medium text-gray-700">Late Submission</span>
                        </div>
                        <p class="text-gray-900 font-semibold">
                            {{ $assignment->allow_late_submission ? 'Allowed' : 'Not Allowed' }}
                        </p>
                    </div>
                </div>

                @if($assignment->description)
                <div class="prose max-w-none">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Description</h3>
                    <div class="text-gray-700 whitespace-pre-wrap">{{ $assignment->description }}</div>
                </div>
                @endif

                @if($assignment->instructions)
                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Instructions</h3>
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r-lg">
                        <div class="text-gray-700 whitespace-pre-wrap">{{ $assignment->instructions }}</div>
                    </div>
                </div>
                @endif

                <!-- Instructor Files -->
                @if($assignment->instructor_files)
                @php
                $instructorFiles = is_string($assignment->instructor_files) ? json_decode($assignment->instructor_files, true) : $assignment->instructor_files;
                @endphp
                @if($instructorFiles && count($instructorFiles) > 0)
                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">
                        <i class="fas fa-paperclip text-gray-600 mr-2"></i>
                        Assignment Files
                    </h3>
                    <div class="space-y-2">
                        @foreach($instructorFiles as $file)
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-file text-blue-500"></i>
                                <div>
                                    <span class="font-medium text-gray-900">{{ $file['name'] ?? 'File' }}</span>
                                    @if(isset($file['size']))
                                    <span class="text-xs text-gray-500 ml-2">({{ number_format($file['size'] / 1024, 1) }} KB)</span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex gap-2">
                                @if(isset($file['drive_link']))
                                <a href="{{ $file['drive_link'] }}" target="_blank"
                                    class="text-green-600 hover:text-green-800 font-medium transition-colors px-3 py-1 bg-green-50 rounded-md">
                                    <i class="fab fa-google-drive mr-1"></i>
                                    Drive
                                </a>
                                @endif
                                @if(isset($file['local_url']))
                                <a href="{{ $file['local_url'] }}" target="_blank"
                                    class="text-blue-600 hover:text-blue-800 font-medium transition-colors px-3 py-1 bg-blue-50 rounded-md">
                                    <i class="fas fa-download mr-1"></i>
                                    Download
                                </a>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                @endif
            </div>

            <!-- Submission Guidelines -->
            @if($assignment->submission_type === 'file' && auth()->user()->role === 'student')
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Submission Guidelines</h3>

                <div class="space-y-3 text-sm text-gray-600">
                    @if($assignment->max_file_size_mb)
                    <div class="flex items-center gap-2">
                        <i class="fas fa-info-circle text-blue-500"></i>
                        <span>Maximum file size: {{ $assignment->max_file_size_mb }}MB</span>
                    </div>
                    @endif

                    @if($assignment->allowed_file_types)
                    <div class="flex items-center gap-2">
                        <i class="fas fa-file-alt text-green-500"></i>
                        <span>Allowed file types: {{ implode(', ', $assignment->allowed_file_types) }}</span>
                    </div>
                    @endif

                    @if($assignment->max_attempts)
                    <div class="flex items-center gap-2">
                        <i class="fas fa-redo text-orange-500"></i>
                        <span>Maximum attempts: {{ $assignment->max_attempts }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Submission Section -->
        <div class="space-y-6">
            @if(auth()->user()->role === 'student')
            <!-- Student Submission Form -->
            @php
            $userSubmission = $assignment->getSubmissionForStudent(auth()->user()->id);
            $canSubmit = !$userSubmission || ($assignment->max_attempts && $userSubmission->attempt_number < $assignment->max_attempts);
                $isOverdue = \Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($assignment->due_date));
                @endphp

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Your Submission</h3>

                    @if($userSubmission)
                    <!-- Existing Submission -->
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-check-circle text-green-500"></i>
                            <span class="font-medium text-green-800">Submitted Successfully</span>
                        </div>
                        <p class="text-green-700 text-sm">
                            Submitted on {{ $userSubmission->created_at->format('M j, Y \a\t g:i A') }}
                        </p>
                        @if($userSubmission->grade)
                        <p class="text-green-700 text-sm mt-1">
                            Grade: {{ $userSubmission->grade }}/{{ $assignment->points }}
                        </p>
                        @endif
                    </div>

                    @if($userSubmission->file_path)
                    <div class="mb-4">
                        <a href="{{ route('assignments.download', $userSubmission) }}"
                            class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium">
                            <i class="fas fa-download"></i>
                            Download Your Submission
                        </a>
                    </div>
                    @endif

                    @if($userSubmission->feedback)
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                        <h4 class="font-medium text-blue-800 mb-2">Instructor Feedback</h4>
                        <p class="text-blue-700 text-sm">{{ $userSubmission->feedback }}</p>
                    </div>
                    @endif
                    @endif

                    @if($canSubmit && (!$isOverdue || $assignment->allow_late_submission))
                    <!-- Submission Form -->
                    <form action="{{ route('assignments.process-submission', $assignment) }}" method="POST" enctype="multipart/form-data" id="submissionForm">
                        @csrf

                        @if($assignment->submission_type === 'file')
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Upload File {{ $userSubmission ? '(Resubmit)' : '' }}
                            </label>
                            <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-400 transition-colors" id="dropZone">
                                <input type="file" name="submission_files[]" id="fileInput" class="hidden" required>
                                <div id="dropZoneContent">
                                    <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-600 mb-2">Drag and drop your file here, or click to browse</p>
                                    <button type="button" onclick="document.getElementById('fileInput').click()"
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                                        Choose File
                                    </button>
                                </div>
                            </div>
                            <div id="fileInfo" class="mt-2 hidden">
                                <div class="flex items-center gap-2 text-sm text-gray-600">
                                    <i class="fas fa-file"></i>
                                    <span id="fileName"></span>
                                    <button type="button" onclick="clearFile()" class="text-red-600 hover:text-red-800 ml-2">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($assignment->submission_type === 'text' || $assignment->submission_type === 'both')
                        <div class="mb-4">
                            <label for="submission_text" class="block text-sm font-medium text-gray-700 mb-2">
                                Text Submission
                            </label>
                            <textarea name="submission_text" id="submission_text" rows="6"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                                placeholder="Enter your submission text here...">{{ $userSubmission->content ?? '' }}</textarea>
                        </div>
                        @endif

                        <div class="mb-4">
                            <label for="comments" class="block text-sm font-medium text-gray-700 mb-2">
                                Comments (Optional)
                            </label>
                            <textarea name="comments" id="comments" rows="3"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                                placeholder="Add any comments for your instructor..."></textarea>
                        </div>

                        @if($isOverdue && $assignment->allow_late_submission)
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                                <span class="font-medium text-yellow-800">Late Submission Warning</span>
                            </div>
                            <p class="text-yellow-700 text-sm mt-1">
                                This assignment is overdue. Late submission penalties may apply.
                            </p>
                        </div>
                        @endif

                        <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-medium py-3 px-4 rounded-lg transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-lg">
                            <i class="fas fa-paper-plane mr-2"></i>
                            {{ $userSubmission ? 'Resubmit Assignment' : 'Submit Assignment' }}
                        </button>
                    </form>
                    @elseif($isOverdue && !$assignment->allow_late_submission)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-center">
                        <i class="fas fa-exclamation-circle text-red-500 text-2xl mb-2"></i>
                        <p class="text-red-700 font-medium">Submission Closed</p>
                        <p class="text-red-600 text-sm">This assignment is overdue and late submissions are not allowed.</p>
                    </div>
                    @elseif(!$canSubmit)
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-center">
                        <i class="fas fa-info-circle text-gray-500 text-2xl mb-2"></i>
                        <p class="text-gray-700 font-medium">Maximum Attempts Reached</p>
                        <p class="text-gray-600 text-sm">You have reached the maximum number of submission attempts.</p>
                    </div>
                    @endif
                </div>
                @else
                <!-- Instructor View -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Submission Statistics</h3>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                            <span class="text-blue-700 font-medium">Total Submissions</span>
                            <span class="text-blue-900 font-bold">{{ $assignment->submissions->count() }}</span>
                        </div>

                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <span class="text-green-700 font-medium">Graded</span>
                            <span class="text-green-900 font-bold">{{ $assignment->submissions->whereNotNull('grade')->count() }}</span>
                        </div>

                        <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg">
                            <span class="text-yellow-700 font-medium">Pending</span>
                            <span class="text-yellow-900 font-bold">{{ $assignment->submissions->whereNull('grade')->count() }}</span>
                        </div>
                    </div>

                    <a href="{{ route('assignments.submissions', $assignment) }}"
                        class="block w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-4 rounded-lg font-medium transition-colors">
                        Grade Submissions
                    </a>
                </div>
                @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // File upload handling
    document.addEventListener('DOMContentLoaded', function() {
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fileInput');
        const fileInfo = document.getElementById('fileInfo');
        const fileName = document.getElementById('fileName');

        if (dropZone && fileInput) {
            // Click to upload
            dropZone.addEventListener('click', () => fileInput.click());

            // Drag and drop
            dropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropZone.classList.add('border-blue-400', 'bg-blue-50');
            });

            dropZone.addEventListener('dragleave', (e) => {
                e.preventDefault();
                dropZone.classList.remove('border-blue-400', 'bg-blue-50');
            });

            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZone.classList.remove('border-blue-400', 'bg-blue-50');

                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    showFileInfo(files[0]);
                }
            });

            // File input change
            fileInput.addEventListener('change', (e) => {
                if (e.target.files.length > 0) {
                    showFileInfo(e.target.files[0]);
                }
            });
        }

        function showFileInfo(file) {
            fileName.textContent = file.name;
            fileInfo.classList.remove('hidden');
            dropZone.classList.add('border-green-400', 'bg-green-50');
        }
    });

    function clearFile() {
        const fileInput = document.getElementById('fileInput');
        const fileInfo = document.getElementById('fileInfo');
        const dropZone = document.getElementById('dropZone');

        fileInput.value = '';
        fileInfo.classList.add('hidden');
        dropZone.classList.remove('border-green-400', 'bg-green-50');
    }

    // Form submission
    document.getElementById('submissionForm')?.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;

        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
        submitBtn.disabled = true;

        // Re-enable if submission fails
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 10000);
    });
</script>
@endsection