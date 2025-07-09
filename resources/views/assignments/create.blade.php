@extends('layouts.app')

@section('title', 'Create Assignment - InsightEdu')

@section('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Inter', sans-serif;
    }

    .form-section {
        transition: all 0.3s ease;
    }

    .form-section:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .step-indicator {
        transition: all 0.3s ease;
    }

    .step-indicator.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .step-indicator.completed {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .file-drop-zone {
        border: 2px dashed #d1d5db;
        transition: all 0.3s ease;
    }

    .file-drop-zone:hover {
        border-color: #6366f1;
        background-color: #f8fafc;
    }

    .file-drop-zone.dragover {
        border-color: #4f46e5;
        background-color: #eef2ff;
    }

    .rubric-row:hover {
        background-color: #f8fafc;
    }

    .preview-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .notification {
        animation: slideIn 0.5s ease-out;
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
</style>
@endsection

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ route('instructor.dashboard') }}" 
                        class="mr-4 p-2 text-gray-600 hover:text-gray-800 rounded-lg hover:bg-gray-100"
                        title="Back to Dashboard">
                        <i class="fas fa-arrow-left text-xl"></i>
                    </a>
                    <i class="fas fa-tasks text-2xl text-indigo-600 mr-3"></i>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Create Assignment</h1>
                        <p class="text-xs text-gray-500">Design and publish new assignment</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button onclick="saveDraft()"
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                        <i class="fas fa-save mr-2"></i>Save Draft
                    </button>
                    <button onclick="previewAssignment()"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                        <i class="fas fa-eye mr-2"></i>Preview
                    </button>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-800">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                        <p class="text-xs text-gray-500">Instructor</p>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Progress Steps -->
        <div class="mb-8">
            <div class="flex items-center justify-center space-x-4">
                <div class="step-indicator active flex items-center justify-center w-10 h-10 rounded-full font-semibold">1</div>
                <div class="w-16 h-1 bg-gray-200 rounded"></div>
                <div class="step-indicator flex items-center justify-center w-10 h-10 rounded-full bg-gray-200 text-gray-600 font-semibold">2</div>
                <div class="w-16 h-1 bg-gray-200 rounded"></div>
                <div class="step-indicator flex items-center justify-center w-10 h-10 rounded-full bg-gray-200 text-gray-600 font-semibold">3</div>
            </div>
            <div class="flex justify-center mt-2 space-x-20">
                <span class="text-sm font-medium text-indigo-600">Basic Info</span>
                <span class="text-sm text-gray-500">Content & Files</span>
                <span class="text-sm text-gray-500">Settings & Publish</span>
            </div>
        </div>

        <form id="assignmentForm" class="space-y-8">
            @csrf
            <!-- Step 1: Basic Information -->
            <div id="step1" class="step-content">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Main Form -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Assignment Title -->
                        <div class="form-section bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-heading text-indigo-600 mr-2"></i>
                                Assignment Title & Description
                            </h3>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Assignment Title *</label>
                                    <input type="text" name="title" id="assignmentTitle" required
                                        placeholder="e.g., Data Structures Final Project"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Short Description</label>
                                    <textarea name="short_description" id="shortDescription" rows="3"
                                        placeholder="Brief overview of the assignment..."
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Course & Category -->
                        <div class="form-section bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-book text-indigo-600 mr-2"></i>
                                Course & Category
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Course *</label>
                                    <select name="course_id" id="courseSelect" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                        <option value="">Choose a course...</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->title }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Assignment Type</label>
                                    <select name="assignment_type" id="assignmentType"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                        <option value="homework">Homework</option>
                                        <option value="project">Project</option>
                                        <option value="quiz">Quiz</option>
                                        <option value="exam">Exam</option>
                                        <option value="lab">Lab Work</option>
                                        <option value="presentation">Presentation</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Dates & Points -->
                        <div class="form-section bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-calendar-alt text-indigo-600 mr-2"></i>
                                Dates & Grading
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Assign Date *</label>
                                    <input type="datetime-local" name="assign_date" id="assignDate" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Due Date *</label>
                                    <input type="datetime-local" name="due_date" id="dueDate" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Points *</label>
                                    <input type="number" name="points" id="totalPoints" required min="1" max="1000" value="100"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                </div>
                            </div>

                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="allow_late_submission" id="allowLateSubmission" class="rounded mr-2">
                                        <span class="text-sm text-gray-700">Allow late submissions</span>
                                    </label>
                                </div>
                                <div id="latePenaltySection" class="hidden">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Late Penalty (%/day)</label>
                                    <input type="number" name="late_penalty_per_day" id="latePenalty" min="0" max="100" value="10"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Assignment Stats -->
                        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 text-white rounded-xl p-6">
                            <h4 class="font-semibold mb-4">Assignment Overview</h4>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-indigo-100">Course:</span>
                                    <span id="selectedCourse">Not selected</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-indigo-100">Type:</span>
                                    <span id="selectedType">Homework</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-indigo-100">Points:</span>
                                    <span id="selectedPoints">100</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-indigo-100">Status:</span>
                                    <span class="px-2 py-1 bg-yellow-500 text-yellow-900 rounded-full text-xs">Draft</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 2: Content & Files -->
            <div id="step2" class="step-content hidden">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Assignment Instructions -->
                        <div class="form-section bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-file-alt text-indigo-600 mr-2"></i>
                                Assignment Instructions
                            </h3>

                            <div class="space-y-4">
                                <div class="border border-gray-200 rounded-lg">
                                    <textarea name="instructions" id="assignmentInstructions" rows="12" 
                                        placeholder="Write detailed instructions for your assignment here..."
                                        class="w-full p-4 border-0 focus:ring-0 resize-none rounded-lg"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Submission Requirements -->
                        <div class="form-section bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-clipboard-check text-indigo-600 mr-2"></i>
                                Submission Requirements
                            </h3>

                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Submission Type</label>
                                        <select name="submission_type" id="submissionType"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                            <option value="file">File Upload</option>
                                            <option value="text">Text Entry</option>
                                            <option value="both">File Upload + Text</option>
                                            <option value="url">Website URL</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Max File Size (MB)</label>
                                        <input type="number" name="max_file_size_mb" id="maxFileSize" min="1" max="100" value="10"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Allowed File Types</label>
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
                                        <label class="flex items-center">
                                            <input type="checkbox" name="allowed_file_types[]" class="rounded mr-2" value="pdf" checked>
                                            <span class="text-sm">PDF</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="allowed_file_types[]" class="rounded mr-2" value="doc">
                                            <span class="text-sm">DOC/DOCX</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="allowed_file_types[]" class="rounded mr-2" value="ppt">
                                            <span class="text-sm">PPT/PPTX</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="allowed_file_types[]" class="rounded mr-2" value="zip">
                                            <span class="text-sm">ZIP</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="allowed_file_types[]" class="rounded mr-2" value="img">
                                            <span class="text-sm">Images</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="allowed_file_types[]" class="rounded mr-2" value="code">
                                            <span class="text-sm">Code Files</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Content Preview -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h4 class="font-semibold text-gray-800 mb-4">Content Preview</h4>
                            <div class="text-sm text-gray-600 space-y-2">
                                <div class="flex justify-between">
                                    <span>Instructions:</span>
                                    <span id="instructionLength">0 words</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3: Settings & Publish -->
            <div id="step3" class="step-content hidden">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Grading Settings -->
                        <div class="form-section bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-star text-indigo-600 mr-2"></i>
                                Grading & Display
                            </h3>

                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Grading Type</label>
                                        <select name="grading_type" id="gradingType"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                            <option value="points">Points</option>
                                            <option value="percentage">Percentage</option>
                                            <option value="letter">Letter Grade</option>
                                            <option value="rubric">Rubric</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Grade Display</label>
                                        <select name="grade_display" id="gradeDisplay"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                                            <option value="immediately">Show Immediately</option>
                                            <option value="after_due">After Due Date</option>
                                            <option value="manual">Manual Release</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Availability Settings -->
                        <div class="form-section bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-users text-indigo-600 mr-2"></i>
                                Availability & Access
                            </h3>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Assign To</label>
                                    <div class="space-y-2">
                                        <label class="flex items-center">
                                            <input type="radio" name="assign_to" value="all" checked class="mr-2">
                                            <span class="text-sm">All Students in Course</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" name="assign_to" value="groups" class="mr-2">
                                            <span class="text-sm">Specific Groups</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="radio" name="assign_to" value="individuals" class="mr-2">
                                            <span class="text-sm">Individual Students</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="require_password" id="requirePassword" class="rounded mr-2">
                                            <span class="text-sm text-gray-700">Require Access Password</span>
                                        </label>
                                        <input type="password" name="access_password" id="accessPassword" placeholder="Enter password"
                                            class="mt-2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 hidden">
                                    </div>
                                    <div>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="limit_attempts" id="limitAttempts" class="rounded mr-2">
                                            <span class="text-sm text-gray-700">Limit Submission Attempts</span>
                                        </label>
                                        <input type="number" name="max_attempts" id="maxAttempts" min="1" max="10" value="3"
                                            class="mt-2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 hidden">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notification Settings -->
                        <div class="form-section bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                                <i class="fas fa-bell text-indigo-600 mr-2"></i>
                                Notifications & Reminders
                            </h3>

                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="notify_on_assign" id="notifyOnAssign" checked class="rounded mr-2">
                                        <span class="text-sm text-gray-700">Notify students when assigned</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="notify_on_submission" id="notifyOnSubmission" class="rounded mr-2">
                                        <span class="text-sm text-gray-700">Notify me on submissions</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="send_reminders" id="sendReminders" checked class="rounded mr-2">
                                        <span class="text-sm text-gray-700">Send due date reminders</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="notify_late_submission" id="notifyLateSubmission" class="rounded mr-2">
                                        <span class="text-sm text-gray-700">Notify on late submissions</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="space-y-6">
                        <!-- Assignment Summary -->
                        <div class="preview-card text-white rounded-xl p-6">
                            <h4 class="font-semibold mb-4">Assignment Summary</h4>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-indigo-100">Title:</span>
                                    <span id="summaryTitle">Not set</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-indigo-100">Course:</span>
                                    <span id="summaryCourse">Not selected</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-indigo-100">Due Date:</span>
                                    <span id="summaryDueDate">Not set</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-indigo-100">Points:</span>
                                    <span id="summaryPoints">100</span>
                                </div>
                            </div>
                        </div>

                        <!-- Publish Options -->
                        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                            <h4 class="font-semibold text-gray-800 mb-4">Publish Options</h4>
                            <div class="space-y-3">
                                <button type="button" onclick="publishNow()"
                                    class="w-full px-4 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">
                                    <i class="fas fa-rocket mr-2"></i>Publish Now
                                </button>
                                <button type="button" onclick="saveDraft()"
                                    class="w-full px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                                    <i class="fas fa-save mr-2"></i>Save as Draft
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="flex justify-between items-center pt-8 border-t border-gray-200">
                <button type="button" id="prevBtn" onclick="previousStep()"
                    class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium hidden">
                    <i class="fas fa-arrow-left mr-2"></i>Previous
                </button>
                <div class="flex space-x-4">
                    <button type="button" onclick="saveDraft()"
                        class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                        <i class="fas fa-save mr-2"></i>Save Draft
                    </button>
                    <button type="button" id="nextBtn" onclick="nextStep()"
                        class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium">
                        Next Step<i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Success Notification -->
    <div id="successNotification"
        class="fixed top-4 right-4 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg hidden notification">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <span id="notificationMessage">Assignment saved successfully!</span>
        </div>
    </div>
</div>

<script>
let currentStep = 1;
const totalSteps = 3;

// Initialize form
document.addEventListener('DOMContentLoaded', function () {
    // Set default dates
    const now = new Date();
    const assignDate = new Date(now.getTime() + 24 * 60 * 60 * 1000); 
    const dueDate = new Date(now.getTime() + 7 * 24 * 60 * 60 * 1000); 

    document.getElementById('assignDate').value = assignDate.toISOString().slice(0, 16);
    document.getElementById('dueDate').value = dueDate.toISOString().slice(0, 16);

    // Add event listeners
    setupEventListeners();
    updateSummary();
});

function setupEventListeners() {
    // Form field listeners
    document.getElementById('assignmentTitle').addEventListener('input', updateSummary);
    document.getElementById('courseSelect').addEventListener('change', updateSummary);
    document.getElementById('dueDate').addEventListener('change', updateSummary);
    document.getElementById('totalPoints').addEventListener('input', updateSummary);
    document.getElementById('assignmentType').addEventListener('change', updateSummary);

    // Late submission toggle
    document.getElementById('allowLateSubmission').addEventListener('change', function () {
        const latePenaltySection = document.getElementById('latePenaltySection');
        if (this.checked) {
            latePenaltySection.classList.remove('hidden');
        } else {
            latePenaltySection.classList.add('hidden');
        }
    });

    // Password requirement toggle
    document.getElementById('requirePassword').addEventListener('change', function () {
        const passwordField = document.getElementById('accessPassword');
        if (this.checked) {
            passwordField.classList.remove('hidden');
        } else {
            passwordField.classList.add('hidden');
        }
    });

    // Attempt limit toggle
    document.getElementById('limitAttempts').addEventListener('change', function () {
        const attemptsField = document.getElementById('maxAttempts');
        if (this.checked) {
            attemptsField.classList.remove('hidden');
        } else {
            attemptsField.classList.add('hidden');
        }
    });

    // Instructions word count
    document.getElementById('assignmentInstructions').addEventListener('input', function () {
        const wordCount = this.value.trim().split(/\s+/).length;
        document.getElementById('instructionLength').textContent = wordCount + ' words';
    });
}

function updateSummary() {
    const title = document.getElementById('assignmentTitle').value || 'Not set';
    const course = document.getElementById('courseSelect').selectedOptions[0]?.text || 'Not selected';
    const dueDate = document.getElementById('dueDate').value;
    const points = document.getElementById('totalPoints').value || '100';
    const type = document.getElementById('assignmentType').value || 'homework';

    document.getElementById('summaryTitle').textContent = title;
    document.getElementById('summaryCourse').textContent = course;
    document.getElementById('summaryPoints').textContent = points;

    if (dueDate) {
        const date = new Date(dueDate);
        document.getElementById('summaryDueDate').textContent = date.toLocaleDateString();
    }

    // Update sidebar stats
    document.getElementById('selectedCourse').textContent = course;
    document.getElementById('selectedType').textContent = type.charAt(0).toUpperCase() + type.slice(1);
    document.getElementById('selectedPoints').textContent = points;
}

function nextStep() {
    if (currentStep < totalSteps) {
        if (validateCurrentStep()) {
            hideCurrentStep();
            currentStep++;
            showCurrentStep();
            updateStepIndicators();
            updateNavigationButtons();
        }
    }
}

function previousStep() {
    if (currentStep > 1) {
        hideCurrentStep();
        currentStep--;
        showCurrentStep();
        updateStepIndicators();
        updateNavigationButtons();
    }
}

function showCurrentStep() {
    document.getElementById(`step${currentStep}`).classList.remove('hidden');
    document.getElementById(`step${currentStep}`).classList.add('fade-in');
}

function hideCurrentStep() {
    const currentStepElement = document.getElementById(`step${currentStep}`);
    currentStepElement.classList.add('hidden');
    currentStepElement.classList.remove('fade-in');
}

function updateStepIndicators() {
    for (let i = 1; i <= totalSteps; i++) {
        const indicator = document.querySelectorAll('.step-indicator')[i - 1];
        indicator.classList.remove('active', 'completed');

        if (i < currentStep) {
            indicator.classList.add('completed');
        } else if (i === currentStep) {
            indicator.classList.add('active');
        }
    }
}

function updateNavigationButtons() {
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    if (currentStep === 1) {
        prevBtn.classList.add('hidden');
    } else {
        prevBtn.classList.remove('hidden');
    }

    if (currentStep === totalSteps) {
        nextBtn.innerHTML = '<i class="fas fa-check mr-2"></i>Review & Publish';
    } else {
        nextBtn.innerHTML = 'Next Step<i class="fas fa-arrow-right ml-2"></i>';
    }
}

function validateCurrentStep() {
    if (currentStep === 1) {
        const title = document.getElementById('assignmentTitle').value;
        const course = document.getElementById('courseSelect').value;
        const assignDate = document.getElementById('assignDate').value;
        const dueDate = document.getElementById('dueDate').value;

        if (!title || !course || !assignDate || !dueDate) {
            alert('Please fill in all required fields in Step 1.');
            return false;
        }

        if (new Date(dueDate) <= new Date(assignDate)) {
            alert('Due date must be after assign date.');
            return false;
        }
    }
    return true;
}

async function submitAssignment(action) {
    console.log('Submitting assignment with action:', action);
    const form = document.getElementById('assignmentForm');
    const formData = new FormData(form);
    formData.append('action', action);

    // Get allowed file types
    const fileTypes = [];
    document.querySelectorAll('input[name="allowed_file_types[]"]:checked').forEach(cb => {
        fileTypes.push(cb.value);
    });
    
    // Remove existing allowed_file_types entries and add JSON
    formData.delete('allowed_file_types[]');
    formData.append('allowed_file_types', JSON.stringify(fileTypes));

    // Debug: Log all form data
    console.log('Form data being sent:');
    for (let pair of formData.entries()) {
        console.log(pair[0] + ': ' + pair[1]);
    }

    console.log('Form data prepared, making request to:', '{{ route("assignments.store") }}');

    try {
        const response = await fetch('{{ route("assignments.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            body: formData
        });

        console.log('Response received:', response.status);
        const result = await response.json();
        console.log('Response data:', result);

        if (result.success) {
            showNotification(result.message);
            if (result.redirect) {
                setTimeout(() => {
                    window.location.href = result.redirect;
                }, 2000);
            }
        } else {
            alert('Error: ' + result.message);
            if (result.errors) {
                console.log('Validation errors:', result.errors);
                // Show detailed validation errors
                let errorMessage = 'Validation errors:\n';
                Object.keys(result.errors).forEach(field => {
                    errorMessage += field + ': ' + result.errors[field].join(', ') + '\n';
                });
                alert(errorMessage);
            }
        }
    } catch (error) {
        console.error('Submit error:', error);
        alert('Failed to submit assignment. Please try again.');
    }
}

function saveDraft() {
    const button = event.target;
    const originalText = button.innerHTML;
    
    button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
    button.disabled = true;
    
    submitAssignment('draft').finally(() => {
        button.innerHTML = originalText;
        button.disabled = false;
    });
}

function publishNow() {
    console.log('Publish Now button clicked');
    if (validateForm()) {
        console.log('Form validation passed');
        const button = event.target;
        const originalText = button.innerHTML;
        
        button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Publishing...';
        button.disabled = true;
        
        submitAssignment('publish').finally(() => {
            button.innerHTML = originalText;
            button.disabled = false;
        });
    } else {
        console.log('Form validation failed');
    }
}

function validateForm() {
    const title = document.getElementById('assignmentTitle').value;
    const course = document.getElementById('courseSelect').value;
    const instructions = document.getElementById('assignmentInstructions').value;

    if (!title || !course) {
        alert('Please fill in all required fields.');
        return false;
    }

    if (!instructions.trim()) {
        alert('Please add assignment instructions.');
        return false;
    }

    return true;
}

function previewAssignment() {
    alert('Assignment preview would open in a new window');
}

function showNotification(message) {
    const notification = document.getElementById('successNotification');
    document.getElementById('notificationMessage').textContent = message;
    notification.classList.remove('hidden');

    setTimeout(() => {
        notification.classList.add('hidden');
    }, 3000);
}
</script>
@endsection
