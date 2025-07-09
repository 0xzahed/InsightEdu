<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Exam - InsightEdu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        
        .step-card {
            transition: all 0.3s ease;
        }
        
        .step-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        
        .step-indicator {
            transition: all 0.3s ease;
        }
        
        .step-indicator.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .step-indicator.completed {
            background: #10b981;
            color: white;
        }
        
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .question-card {
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }
        
        .question-card:hover {
            border-left-color: #667eea;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('exams.index') }}" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <i class="fas fa-arrow-left text-xl"></i>
                </a>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Edit Exam</h1>
                    <p class="text-gray-600">Update exam details and questions</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">InsightEdu</p>
                <p class="font-semibold text-gray-900">{{ Auth::user()->name }}</p>
            </div>
        </div>
    </header>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Progress Indicator -->
        <div class="mb-8">
            <div class="flex items-center justify-between max-w-3xl mx-auto">
                <div class="flex items-center">
                    <div class="step-indicator completed rounded-full w-10 h-10 flex items-center justify-center text-white font-semibold">
                        1
                    </div>
                    <div class="w-24 h-1 bg-green-500 mx-2"></div>
                </div>
                <div class="flex items-center">
                    <div class="step-indicator active rounded-full w-10 h-10 flex items-center justify-center font-semibold">
                        2
                    </div>
                    <div class="w-24 h-1 bg-gray-300 mx-2"></div>
                </div>
                <div class="flex items-center">
                    <div class="step-indicator rounded-full w-10 h-10 flex items-center justify-center bg-gray-300 text-gray-600 font-semibold">
                        3
                    </div>
                </div>
            </div>
            <div class="flex justify-between max-w-3xl mx-auto mt-2">
                <span class="text-sm text-green-600 font-medium">Basic Info</span>
                <span class="text-sm text-blue-600 font-medium">Settings & Schedule</span>
                <span class="text-sm text-gray-500">Review & Save</span>
            </div>
        </div>

        <form action="{{ route('exams.update', $exam) }}" method="POST" id="examForm">
            @csrf
            @method('PUT')
            
            <!-- Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Form Section -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Basic Information -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 fade-in">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-info-circle text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Basic Information</h3>
                                <p class="text-gray-600">Update exam title, course, and description</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Exam Title *</label>
                                <input type="text" name="title" value="{{ old('title', $exam->title) }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="Enter exam title" required>
                                @error('title')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course *</label>
                                <select name="course_id" 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="">Select a course</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" {{ old('course_id', $exam->course_id) == $course->id ? 'selected' : '' }}>
                                            {{ $course->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('course_id')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                <textarea name="description" rows="4" 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                          placeholder="Enter exam description">{{ old('description', $exam->description) }}</textarea>
                                @error('description')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Grading & Scoring -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 fade-in">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-chart-bar text-green-600"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Grading & Scoring</h3>
                                <p class="text-gray-600">Configure points and passing criteria</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Total Points *</label>
                                <input type="number" name="total_points" value="{{ old('total_points', $exam->total_points) }}" min="1"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                @error('total_points')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Passing Score (%) *</label>
                                <input type="number" name="passing_score" value="{{ old('passing_score', $exam->passing_score) }}" min="0" max="100"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                @error('passing_score')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Schedule -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 fade-in">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-calendar-alt text-purple-600"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Schedule</h3>
                                <p class="text-gray-600">Set exam availability and duration</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                                <input type="date" name="start_date" 
                                       value="{{ old('start_date', $exam->start_datetime ? $exam->start_datetime->format('Y-m-d') : '') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('start_date')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Start Time</label>
                                <input type="time" name="start_time" 
                                       value="{{ old('start_time', $exam->start_datetime ? $exam->start_datetime->format('H:i') : '') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('start_time')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                                <input type="date" name="end_date" 
                                       value="{{ old('end_date', $exam->end_datetime ? $exam->end_datetime->format('Y-m-d') : '') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('end_date')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">End Time</label>
                                <input type="time" name="end_time" 
                                       value="{{ old('end_time', $exam->end_datetime ? $exam->end_datetime->format('H:i') : '') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('end_time')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Duration (minutes) *</label>
                            <input type="number" name="duration" value="{{ old('duration', $exam->duration) }}" min="1"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            @error('duration')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Access Control -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 fade-in">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-lock text-red-600"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Access Control</h3>
                                <p class="text-gray-600">Control who can take the exam</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Access Control *</label>
                                <select name="access_control" 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                    <option value="all_students" {{ old('access_control', $exam->access_control) == 'all_students' ? 'selected' : '' }}>All Students</option>
                                    <option value="selected_students" {{ old('access_control', $exam->access_control) == 'selected_students' ? 'selected' : '' }}>Selected Students</option>
                                    <option value="password_required" {{ old('access_control', $exam->access_control) == 'password_required' ? 'selected' : '' }}>Password Required</option>
                                    <option value="ip_restriction" {{ old('access_control', $exam->access_control) == 'ip_restriction' ? 'selected' : '' }}>IP Restriction</option>
                                </select>
                                @error('access_control')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div id="password-field" style="display: {{ old('access_control', $exam->access_control) == 'password_required' ? 'block' : 'none' }};">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Exam Password</label>
                                <input type="password" name="exam_password" value="{{ old('exam_password', $exam->exam_password) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="Enter exam password">
                                @error('exam_password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Advanced Settings -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 fade-in">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center mr-4">
                                <i class="fas fa-cogs text-indigo-600"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">Advanced Settings</h3>
                                <p class="text-gray-600">Configure exam behavior and security</p>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <!-- Security Options -->
                            <div>
                                <h4 class="font-medium text-gray-900 mb-3">Security Options</h4>
                                <div class="space-y-3">
                                    <label class="flex items-center">
                                        <input type="hidden" name="require_webcam" value="0">
                                        <input type="checkbox" name="require_webcam" value="1" 
                                               {{ old('require_webcam', $exam->require_webcam) ? 'checked' : '' }}
                                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">Require Webcam</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="hidden" name="screen_recording" value="0">
                                        <input type="checkbox" name="screen_recording" value="1" 
                                               {{ old('screen_recording', $exam->screen_recording) ? 'checked' : '' }}
                                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">Screen Recording</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="hidden" name="browser_lockdown" value="0">
                                        <input type="checkbox" name="browser_lockdown" value="1" 
                                               {{ old('browser_lockdown', $exam->browser_lockdown) ? 'checked' : '' }}
                                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">Browser Lockdown</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="hidden" name="disable_copy_paste" value="0">
                                        <input type="checkbox" name="disable_copy_paste" value="1" 
                                               {{ old('disable_copy_paste', $exam->disable_copy_paste) ? 'checked' : '' }}
                                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">Disable Copy/Paste</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Attempt Settings -->
                            <div>
                                <h4 class="font-medium text-gray-900 mb-3">Attempt Settings</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Max Attempts *</label>
                                        <select name="max_attempts" 
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="1" {{ old('max_attempts', $exam->max_attempts) == 1 ? 'selected' : '' }}>1 Attempt</option>
                                            <option value="2" {{ old('max_attempts', $exam->max_attempts) == 2 ? 'selected' : '' }}>2 Attempts</option>
                                            <option value="3" {{ old('max_attempts', $exam->max_attempts) == 3 ? 'selected' : '' }}>3 Attempts</option>
                                            <option value="5" {{ old('max_attempts', $exam->max_attempts) == 5 ? 'selected' : '' }}>5 Attempts</option>
                                            <option value="-1" {{ old('max_attempts', $exam->max_attempts) == -1 ? 'selected' : '' }}>Unlimited</option>
                                        </select>
                                        @error('max_attempts')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Grade Calculation *</label>
                                        <select name="grade_calculation" 
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="highest" {{ old('grade_calculation', $exam->grade_calculation) == 'highest' ? 'selected' : '' }}>Highest Score</option>
                                            <option value="latest" {{ old('grade_calculation', $exam->grade_calculation) == 'latest' ? 'selected' : '' }}>Latest Attempt</option>
                                            <option value="average" {{ old('grade_calculation', $exam->grade_calculation) == 'average' ? 'selected' : '' }}>Average Score</option>
                                            <option value="first" {{ old('grade_calculation', $exam->grade_calculation) == 'first' ? 'selected' : '' }}>First Attempt</option>
                                        </select>
                                        @error('grade_calculation')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Question Display Settings -->
                            <div>
                                <h4 class="font-medium text-gray-900 mb-3">Question Display</h4>
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Display Mode *</label>
                                        <select name="question_display" 
                                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                            <option value="all" {{ old('question_display', $exam->question_display) == 'all' ? 'selected' : '' }}>All Questions</option>
                                            <option value="one" {{ old('question_display', $exam->question_display) == 'one' ? 'selected' : '' }}>One at a Time</option>
                                        </select>
                                        @error('question_display')
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="space-y-3">
                                        <label class="flex items-center">
                                            <input type="hidden" name="shuffle_questions" value="0">
                                            <input type="checkbox" name="shuffle_questions" value="1" 
                                                   {{ old('shuffle_questions', $exam->shuffle_questions) ? 'checked' : '' }}
                                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                            <span class="ml-3 text-sm text-gray-700">Shuffle Questions</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="hidden" name="shuffle_answers" value="0">
                                            <input type="checkbox" name="shuffle_answers" value="1" 
                                                   {{ old('shuffle_answers', $exam->shuffle_answers) ? 'checked' : '' }}
                                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                            <span class="ml-3 text-sm text-gray-700">Shuffle Answer Options</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="hidden" name="auto_submit" value="0">
                                            <input type="checkbox" name="auto_submit" value="1" 
                                                   {{ old('auto_submit', $exam->auto_submit) ? 'checked' : '' }}
                                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                            <span class="ml-3 text-sm text-gray-700">Auto Submit when Time Expires</span>
                                        </label>
                                        <label class="flex items-center">
                                            <input type="hidden" name="allow_late_submission" value="0">
                                            <input type="checkbox" name="allow_late_submission" value="1" 
                                                   {{ old('allow_late_submission', $exam->allow_late_submission) ? 'checked' : '' }}
                                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                            <span class="ml-3 text-sm text-gray-700">Allow Late Submission</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Quick Actions -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sticky top-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                        <div class="space-y-3">
                            <button type="submit" name="save_draft" 
                                    class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-lg transition-colors">
                                <i class="fas fa-save mr-2"></i>
                                Save as Draft
                            </button>
                            <button type="submit" name="publish" 
                                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-3 px-4 rounded-lg transition-all transform hover:scale-105">
                                <i class="fas fa-rocket mr-2"></i>
                                Update & Publish
                            </button>
                        </div>
                    </div>

                    <!-- Exam Status -->
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Exam Status</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Current Status:</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $exam->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ucfirst($exam->status) }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Created:</span>
                                <span class="text-gray-900">{{ $exam->created_at->format('M j, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Last Updated:</span>
                                <span class="text-gray-900">{{ $exam->updated_at->format('M j, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Toggle password field based on access control selection
        document.querySelector('select[name="access_control"]').addEventListener('change', function() {
            const passwordField = document.getElementById('password-field');
            if (this.value === 'password_required') {
                passwordField.style.display = 'block';
            } else {
                passwordField.style.display = 'none';
            }
        });

        // Form submission with loading state
        document.getElementById('examForm').addEventListener('submit', function(e) {
            const submitButtons = document.querySelectorAll('button[type="submit"]');
            submitButtons.forEach(button => {
                button.disabled = true;
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
                
                setTimeout(() => {
                    button.disabled = false;
                    button.innerHTML = originalText;
                }, 3000);
            });
        });

        // Auto-save functionality
        let autoSaveTimeout;
        const formInputs = document.querySelectorAll('input, select, textarea');
        
        formInputs.forEach(input => {
            input.addEventListener('input', function() {
                clearTimeout(autoSaveTimeout);
                autoSaveTimeout = setTimeout(() => {
                    // Show auto-save indicator
                    const indicator = document.createElement('div');
                    indicator.className = 'fixed top-4 right-4 bg-blue-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
                    indicator.innerHTML = '<i class="fas fa-check mr-2"></i>Changes saved';
                    document.body.appendChild(indicator);
                    
                    setTimeout(() => {
                        indicator.remove();
                    }, 2000);
                }, 2000);
            });
        });
    </script>
</body>
</html>
