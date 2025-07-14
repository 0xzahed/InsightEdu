<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Exam - InsightEdu</title>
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
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .question-type-btn {
            transition: all 0.3s ease;
        }
        
        .question-type-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: scale(1.05);
        }
        
        .form-section {
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <a href="{{ Auth::user()->role === 'instructor' ? route('instructor.dashboard') : route('student.dashboard') }}" 
                       class="text-gray-600 hover:text-indigo-600 mr-4 transition-colors">
                        <i class="fas fa-arrow-left text-lg"></i>
                    </a>
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 via-purple-600 to-pink-500 rounded-xl flex items-center justify-center">
                        <i class="fas fa-university text-white text-lg"></i>
                    </div>
                    <div class="ml-3">
                        <span class="text-xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">InsightEdu</span>
                        <p class="text-xs text-gray-500 -mt-1">Exam Creator</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <button onclick="saveAsDraft()" class="text-gray-600 hover:text-indigo-600 px-3 py-2 text-sm font-medium transition-colors">
                        <i class="fas fa-save mr-2"></i>Save as Draft
                    </button>
                    <button onclick="previewExam()" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                        <i class="fas fa-eye mr-2"></i>Preview
                    </button>
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-indigo-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <span class="ml-2 text-gray-700 font-medium">{{ auth()->user()->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 fade-in">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">Create New Exam</h1>
            <p class="text-gray-600">Design a comprehensive exam with multiple question types and advanced settings</p>
        </div>

        <!-- Progress Steps -->
        <div class="mb-8 fade-in">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="step-indicator active w-10 h-10 rounded-full flex items-center justify-center font-semibold text-sm">1</div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-900">Basic Info</p>
                        <p class="text-xs text-gray-500">Exam details</p>
                    </div>
                </div>
                <div class="flex-1 h-px bg-gray-300 mx-4"></div>
                <div class="flex items-center">
                    <div class="step-indicator w-10 h-10 rounded-full flex items-center justify-center font-semibold text-sm bg-gray-200 text-gray-600">2</div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Questions</p>
                        <p class="text-xs text-gray-500">Add content</p>
                    </div>
                </div>
                <div class="flex-1 h-px bg-gray-300 mx-4"></div>
                <div class="flex items-center">
                    <div class="step-indicator w-10 h-10 rounded-full flex items-center justify-center font-semibold text-sm bg-gray-200 text-gray-600">3</div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Settings</p>
                        <p class="text-xs text-gray-500">Configure exam</p>
                    </div>
                </div>
                <div class="flex-1 h-px bg-gray-300 mx-4"></div>
                <div class="flex items-center">
                    <div class="step-indicator w-10 h-10 rounded-full flex items-center justify-center font-semibold text-sm bg-gray-200 text-gray-600">4</div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-600">Review</p>
                        <p class="text-xs text-gray-500">Final check</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 1: Basic Information -->
        <div id="step1" class="step-content">        <form id="examForm" method="POST" action="{{ route('exams.store') }}">
            @csrf
            
            <!-- Hidden inputs for boolean fields -->
            <input type="hidden" name="allow_late_submission" value="0">
            <input type="hidden" name="require_webcam" value="0">
            <input type="hidden" name="screen_recording" value="0">
            <input type="hidden" name="browser_lockdown" value="0">
            <input type="hidden" name="disable_copy_paste" value="0">
            <input type="hidden" name="shuffle_questions" value="0">
            <input type="hidden" name="shuffle_answers" value="0">
            <input type="hidden" name="auto_submit" value="0">
            
            <!-- Default values for required select fields -->
            <input type="hidden" name="access_control" value="all_students">
            <input type="hidden" name="max_attempts" value="1">
            <input type="hidden" name="grade_calculation" value="highest">
            <input type="hidden" name="question_display" value="all">
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Basic Details -->
                    <div class="step-card form-section rounded-xl p-6 shadow-lg border border-gray-100">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">
                            <i class="fas fa-info-circle text-indigo-600 mr-2"></i>
                            Exam Information
                        </h3>
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Exam Title *</label>
                                <input type="text" name="title" placeholder="e.g., Midterm Exam - Data Structures" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors" required>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Course *</label>
                                <select name="course_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors" required>
                                    <option value="">Select a course</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->title }} ({{ $course->course_code }})</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                <textarea name="description" rows="4" placeholder="Provide exam instructions and overview..." 
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors resize-none"></textarea>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Points</label>
                                    <input type="number" name="total_points" value="100" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Passing Score (%)</label>
                                    <input type="number" name="passing_score" value="60" min="0" max="100"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Schedule & Timing -->
                    <div class="step-card form-section rounded-xl p-6 shadow-lg border border-gray-100">
                        <h3 class="text-xl font-bold text-gray-800 mb-6">
                            <i class="fas fa-clock text-indigo-600 mr-2"></i>
                            Schedule & Timing
                        </h3>
                        
                        <div class="space-y-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Start Date</label>
                                    <input type="date" name="start_date"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Start Time</label>
                                    <input type="time" name="start_time"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">End Date</label>
                                    <input type="date" name="end_date"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">End Time</label>
                                    <input type="time" name="end_time"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Duration (minutes)</label>
                                <input type="number" name="duration" value="120" min="1"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                                <p class="text-xs text-gray-500 mt-1">Maximum time students have to complete the exam</p>
                            </div>
                            
                            <div class="flex items-center">
                                <input type="checkbox" name="allow_late_submission" id="allowLateSubmission" value="1" class="mr-3">
                                <label for="allowLateSubmission" class="text-sm text-gray-700">Allow late submissions with penalty</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <div class="flex justify-end mt-8">
                    <button type="button" onclick="nextStep(2)" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-indigo-700 transition-colors">
                        Next: Add Questions <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Step 2: Questions (Hidden by default) -->
        <div id="step2" class="step-content hidden">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Question Types -->
                <div class="step-card form-section rounded-xl p-6 shadow-lg border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-plus-circle text-indigo-600 mr-2"></i>
                        Add Questions
                    </h3>
                    
                    <div class="space-y-3">
                        <button type="button" onclick="addQuestion('mcq')" class="question-type-btn w-full p-4 border border-gray-300 rounded-lg text-left hover:border-indigo-500 transition-all">
                            <div class="flex items-center">
                                <i class="fas fa-list-ul text-blue-600 mr-3"></i>
                                <div>
                                    <p class="font-medium text-gray-800">Multiple Choice</p>
                                    <p class="text-xs text-gray-500">Single or multiple correct answers</p>
                                </div>
                            </div>
                        </button>
                        
                        <button type="button" onclick="addQuestion('truefalse')" class="question-type-btn w-full p-4 border border-gray-300 rounded-lg text-left hover:border-indigo-500 transition-all">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-600 mr-3"></i>
                                <div>
                                    <p class="font-medium text-gray-800">True/False</p>
                                    <p class="text-xs text-gray-500">Binary choice questions</p>
                                </div>
                            </div>
                        </button>
                        
                        <button type="button" onclick="addQuestion('shortanswer')" class="question-type-btn w-full p-4 border border-gray-300 rounded-lg text-left hover:border-indigo-500 transition-all">
                            <div class="flex items-center">
                                <i class="fas fa-edit text-yellow-600 mr-3"></i>
                                <div>
                                    <p class="font-medium text-gray-800">Short Answer</p>
                                    <p class="text-xs text-gray-500">Brief text responses</p>
                                </div>
                            </div>
                        </button>
                        
                        <button type="button" onclick="addQuestion('essay')" class="question-type-btn w-full p-4 border border-gray-300 rounded-lg text-left hover:border-indigo-500 transition-all">
                            <div class="flex items-center">
                                <i class="fas fa-file-alt text-purple-600 mr-3"></i>
                                <div>
                                    <p class="font-medium text-gray-800">Essay</p>
                                    <p class="text-xs text-gray-500">Long-form written responses</p>
                                </div>
                            </div>
                        </button>
                        
                        <button type="button" onclick="addQuestion('code')" class="question-type-btn w-full p-4 border border-gray-300 rounded-lg text-left hover:border-indigo-500 transition-all">
                            <div class="flex items-center">
                                <i class="fas fa-code text-red-600 mr-3"></i>
                                <div>
                                    <p class="font-medium text-gray-800">Code</p>
                                    <p class="text-xs text-gray-500">Programming questions</p>
                                </div>
                            </div>
                        </button>
                    </div>
                    
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <button type="button" onclick="importFromBank()" class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                            <i class="fas fa-database mr-2"></i>Import from Question Bank
                        </button>
                    </div>
                </div>

                <!-- Questions List -->
                <div class="lg:col-span-2">
                    <div class="step-card form-section rounded-xl p-6 shadow-lg border border-gray-100">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-800">
                                <i class="fas fa-list text-indigo-600 mr-2"></i>
                                Exam Questions
                            </h3>
                            <div class="text-sm text-gray-600">
                                <span class="font-medium" id="questionCount">0</span> questions • <span class="font-medium" id="totalPoints">0</span> points
                            </div>
                        </div>
                        
                        <div id="questionsList" class="space-y-4">
                            <!-- Questions will be added here dynamically -->
                            <div class="text-center py-12 text-gray-500">
                                <i class="fas fa-question-circle text-4xl mb-4"></i>
                                <p class="text-lg font-medium mb-2">No questions added yet</p>
                                <p class="text-sm">Click on a question type to get started</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="flex justify-between mt-8">
                <button type="button" onclick="previousStep(1)" class="bg-gray-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Previous
                </button>
                <button type="button" onclick="nextStep(3)" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-indigo-700 transition-colors">
                    Next: Configure Settings <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
        </div>

        <!-- Step 3: Settings (Hidden by default) -->
        <div id="step3" class="step-content hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Access & Security -->
                <div class="step-card form-section rounded-xl p-6 shadow-lg border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-shield-alt text-indigo-600 mr-2"></i>
                        Access & Security
                    </h3>
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Access Control</label>
                            <select name="access_control" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                                <option value="all_students">All enrolled students</option>
                                <option value="selected_students">Selected students only</option>
                                <option value="password_required">Password required</option>
                                <option value="ip_restriction">IP address restriction</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Exam Password</label>
                            <input type="text" name="exam_password" placeholder="Optional password for exam access" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Proctoring Options</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="require_webcam" value="1" class="mr-3">
                                    <span class="text-sm text-gray-700">Require webcam monitoring</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="screen_recording" value="1" class="mr-3">
                                    <span class="text-sm text-gray-700">Screen recording</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="browser_lockdown" value="1" class="mr-3">
                                    <span class="text-sm text-gray-700">Browser lockdown</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="disable_copy_paste" value="1" class="mr-3">
                                    <span class="text-sm text-gray-700">Disable copy/paste</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attempts & Grading -->
                <div class="step-card form-section rounded-xl p-6 shadow-lg border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">
                        <i class="fas fa-cog text-indigo-600 mr-2"></i>
                        Attempts & Grading
                    </h3>
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Number of Attempts</label>
                            <select name="max_attempts" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                                <option value="1">1 attempt</option>
                                <option value="2">2 attempts</option>
                                <option value="3">3 attempts</option>
                                <option value="-1">Unlimited attempts</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Grade Calculation</label>
                            <select name="grade_calculation" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 transition-colors">
                                <option value="highest">Highest score</option>
                                <option value="latest">Latest score</option>
                                <option value="average">Average score</option>
                                <option value="first">First attempt only</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Question Display</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="radio" name="question_display" value="all" class="mr-3" checked>
                                    <span class="text-sm text-gray-700">Show all questions at once</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="question_display" value="one" class="mr-3">
                                    <span class="text-sm text-gray-700">Show one question at a time</span>
                                </label>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Randomization</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="shuffle_questions" value="1" class="mr-3">
                                    <span class="text-sm text-gray-700">Shuffle question order</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="shuffle_answers" value="1" class="mr-3">
                                    <span class="text-sm text-gray-700">Shuffle answer choices</span>
                                </label>
                            </div>
                        </div>                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="auto_submit" value="1" class="mr-3" checked>
                                    <span class="text-sm text-gray-700">Automatically submit when time expires</span>
                                </label>
                            </div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="flex justify-between mt-8">
                <button type="button" onclick="previousStep(2)" class="bg-gray-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Previous
                </button>
                <button type="button" onclick="nextStep(4)" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-indigo-700 transition-colors">
                    Next: Review & Publish <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
        </div>

        <!-- Step 4: Review (Hidden by default) -->
        <div id="step4" class="step-content hidden">
            <div class="step-card form-section rounded-xl p-6 shadow-lg border border-gray-100">
                <h3 class="text-xl font-bold text-gray-800 mb-6">
                    <i class="fas fa-check-circle text-indigo-600 mr-2"></i>
                    Review & Publish Exam
                </h3>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-4">Exam Summary</h4>
                        <div class="space-y-3 text-sm" id="examSummary">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Title:</span>
                                <span class="font-medium" id="summaryTitle">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Course:</span>
                                <span class="font-medium" id="summaryCourse">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Duration:</span>
                                <span class="font-medium" id="summaryDuration">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Points:</span>
                                <span class="font-medium" id="summaryPoints">-</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Questions:</span>
                                <span class="font-medium" id="summaryQuestions">0</span>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-4">Publish Options</h4>
                        <div class="space-y-4">
                            <button type="button" onclick="publishExam()" class="w-full bg-green-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-green-700 transition-colors">
                                <i class="fas fa-paper-plane mr-2"></i>Publish Exam Now
                            </button>
                            <button type="button" onclick="scheduleExam()" class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-blue-700 transition-colors">
                                <i class="fas fa-calendar mr-2"></i>Schedule for Later
                            </button>
                            <button type="button" onclick="saveAsDraft()" class="w-full bg-gray-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-gray-700 transition-colors">
                                <i class="fas fa-save mr-2"></i>Save as Draft
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="flex justify-between mt-8">
                <button type="button" onclick="previousStep(3)" class="bg-gray-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Previous
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;
        let questionCount = 0;
        let totalPoints = 0;

        // Step navigation
        function nextStep(step) {
            if (step === 4) {
                updateExamSummary();
            }
            
            document.getElementById(`step${currentStep}`).classList.add('hidden');
            document.getElementById(`step${step}`).classList.remove('hidden');
            
            // Update step indicators
            document.querySelectorAll('.step-indicator').forEach((indicator, index) => {
                indicator.classList.remove('active', 'completed', 'bg-gray-200', 'text-gray-600');
                if (index + 1 < step) {
                    indicator.classList.add('completed');
                } else if (index + 1 === step) {
                    indicator.classList.add('active');
                } else {
                    indicator.classList.add('bg-gray-200', 'text-gray-600');
                }
            });
            
            currentStep = step;
        }

        function previousStep(step) {
            nextStep(step);
        }

        // Question management
        function addQuestion(type) {
            questionCount++;
            const questionsList = document.getElementById('questionsList');
            
            // Remove empty state if it's the first question
            if (questionCount === 1) {
                questionsList.innerHTML = '';
            }
            
            const questionCard = document.createElement('div');
            questionCard.className = 'question-card bg-white border border-gray-200 rounded-lg p-6';
            questionCard.setAttribute('data-question-id', questionCount);
            questionCard.innerHTML = `
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center">
                        <span class="bg-indigo-100 text-indigo-600 px-3 py-1 rounded-full text-sm font-medium mr-3">Q${questionCount}</span>
                        <span class="text-sm text-gray-600 capitalize">${type.replace(/([A-Z])/g, ' $1').trim()}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="editQuestion(${questionCount})" class="text-blue-600 hover:text-blue-800">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" onclick="deleteQuestion(${questionCount})" class="text-red-600 hover:text-red-800">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Question Text</label>
                        <textarea rows="3" placeholder="Enter your question here..." 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 resize-none"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Points</label>
                            <input type="number" value="10" onchange="updateTotalPoints()" 
                                   class="question-points w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Difficulty</label>
                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                                <option>Easy</option>
                                <option>Medium</option>
                                <option>Hard</option>
                            </select>
                        </div>
                    </div>
                    ${getQuestionTypeFields(type)}
                </div>
            `;
            
            questionsList.appendChild(questionCard);
            updateTotalPoints();
            updateQuestionCount();
        }

        function getQuestionTypeFields(type) {
            switch(type) {
                case 'mcq':
                    return `
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Answer Options</label>
                            <div class="space-y-2">
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" class="mr-2">
                                    <input type="text" placeholder="Option A" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
                                </div>
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" class="mr-2">
                                    <input type="text" placeholder="Option B" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg">
                                </div>
                                <button type="button" class="text-indigo-600 text-sm hover:text-indigo-800">+ Add Option</button>
                            </div>
                        </div>
                    `;
                case 'truefalse':
                    return `
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Correct Answer</label>
                            <div class="flex gap-4">
                                <label class="flex items-center">
                                    <input type="radio" name="tf_${questionCount}" value="true" class="mr-2">
                                    <span>True</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="tf_${questionCount}" value="false" class="mr-2">
                                    <span>False</span>
                                </label>
                            </div>
                        </div>
                    `;
                case 'shortanswer':
                    return `
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Sample Answer (for grading reference)</label>
                            <textarea rows="2" placeholder="Expected answer or keywords..." 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg resize-none"></textarea>
                        </div>
                    `;
                case 'essay':
                    return `
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Grading Rubric</label>
                            <textarea rows="3" placeholder="Describe grading criteria and expectations..." 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg resize-none"></textarea>
                        </div>
                    `;
                case 'code':
                    return `
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Programming Language</label>
                                <select class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                    <option>Python</option>
                                    <option>Java</option>
                                    <option>C++</option>
                                    <option>JavaScript</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Sample Solution</label>
                                <textarea rows="4" placeholder="Provide sample code solution..." 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg font-mono text-sm resize-none"></textarea>
                            </div>
                        </div>
                    `;
                default:
                    return '';
            }
        }

        function updateQuestionCount() {
            document.getElementById('questionCount').textContent = questionCount;
        }

        function updateTotalPoints() {
            const pointInputs = document.querySelectorAll('.question-points');
            totalPoints = Array.from(pointInputs).reduce((sum, input) => sum + parseInt(input.value || 0), 0);
            document.getElementById('totalPoints').textContent = totalPoints;
        }

        function updateExamSummary() {
            const formData = new FormData(document.getElementById('examForm'));
            
            document.getElementById('summaryTitle').textContent = formData.get('title') || '-';
            
            const courseSelect = document.querySelector('select[name="course_id"]');
            const selectedCourse = courseSelect.options[courseSelect.selectedIndex];
            document.getElementById('summaryCourse').textContent = selectedCourse ? selectedCourse.textContent : '-';
            
            document.getElementById('summaryDuration').textContent = formData.get('duration') ? formData.get('duration') + ' minutes' : '-';
            document.getElementById('summaryPoints').textContent = formData.get('total_points') || '-';
            document.getElementById('summaryQuestions').textContent = questionCount;
        }

        function editQuestion(questionId) {
            alert(`Opening question editor for Question ${questionId}. You can modify all question details, options, and settings.`);
        }

        function deleteQuestion(questionId) {
            if (confirm(`Are you sure you want to delete Question ${questionId}?`)) {
                const questionCard = document.querySelector(`[data-question-id="${questionId}"]`);
                if (questionCard) {
                    questionCard.remove();
                    questionCount--;
                    updateQuestionCount();
                    updateTotalPoints();
                    
                    // Show empty state if no questions left
                    if (questionCount === 0) {
                        document.getElementById('questionsList').innerHTML = `
                            <div class="text-center py-12 text-gray-500">
                                <i class="fas fa-question-circle text-4xl mb-4"></i>
                                <p class="text-lg font-medium mb-2">No questions added yet</p>
                                <p class="text-sm">Click on a question type to get started</p>
                            </div>
                        `;
                    }
                }
            }
        }

        function importFromBank() {
            alert(`Opening question bank:
            
📚 Browse existing questions
🔍 Search by topic or difficulty
✅ Select multiple questions
📊 Preview before adding
🎯 Filter by question type
📋 Import with one click`);
        }

        // Exam actions
        function saveAsDraft() {
            if (!validateForm()) {
                return;
            }
            
            submitExamForm('draft');
        }

        function previewExam() {
            alert(`Opening exam preview:
            
👁️ Student view simulation
📝 Test all question types
⏱️ Timer functionality
🔒 Security features preview
📱 Mobile responsiveness
✅ Final review before publishing`);
        }

        function publishExam() {
            if (!validateForm()) {
                return;
            }
            
            if (confirm('Are you sure you want to publish this exam? Students will be able to access it immediately.')) {
                submitExamForm('publish');
            }
        }

        function scheduleExam() {
            if (questionCount === 0) {
                alert('Please add at least one question before scheduling the exam.');
                return;
            }
            
            alert(`Exam scheduled successfully!
            
📅 Will be published at scheduled time
📧 Students will be notified automatically
⏰ Reminder notifications set
📋 Visible in course calendar
✅ All settings preserved`);
        }

        // Form validation function
        function validateForm() {
            const form = document.getElementById('examForm');
            const formData = new FormData(form);
            
            // Check required fields
            const title = formData.get('title');
            const courseId = formData.get('course_id');
            const totalPoints = formData.get('total_points');
            const passingScore = formData.get('passing_score');
            const duration = formData.get('duration');
            
            if (!title || title.trim() === '') {
                alert('Please enter an exam title.');
                nextStep(1); // Go back to step 1
                return false;
            }
            
            if (!courseId) {
                alert('Please select a course.');
                nextStep(1); // Go back to step 1
                return false;
            }
            
            if (!totalPoints || totalPoints <= 0) {
                alert('Please enter a valid total points value.');
                nextStep(1); // Go back to step 1
                return false;
            }
            
            if (!passingScore || passingScore < 0 || passingScore > 100) {
                alert('Please enter a valid passing score (0-100).');
                nextStep(1); // Go back to step 1
                return false;
            }
            
            if (!duration || duration <= 0) {
                alert('Please enter a valid exam duration.');
                nextStep(1); // Go back to step 1
                return false;
            }
            
            return true;
        }

        // Enhanced form submission with loading states
        function submitExamForm(action) {
            const form = document.getElementById('examForm');
            
            // Show loading state
            const submitButtons = document.querySelectorAll('button[onclick*="publish"], button[onclick*="saveAsDraft"]');
            submitButtons.forEach(button => {
                button.disabled = true;
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
                button.setAttribute('data-original', originalText);
            });
            
            // Set the form action
            if (action === 'publish') {
                let publishInput = form.querySelector('input[name="publish"]');
                if (!publishInput) {
                    publishInput = document.createElement('input');
                    publishInput.type = 'hidden';
                    publishInput.name = 'publish';
                    publishInput.value = '1';
                    form.appendChild(publishInput);
                }
                
                // Remove draft input if exists
                const draftInput = form.querySelector('input[name="save_draft"]');
                if (draftInput) {
                    draftInput.remove();
                }
            } else if (action === 'draft') {
                let draftInput = form.querySelector('input[name="save_draft"]');
                if (!draftInput) {
                    draftInput = document.createElement('input');
                    draftInput.type = 'hidden';
                    draftInput.name = 'save_draft';
                    draftInput.value = '1';
                    form.appendChild(draftInput);
                }
                
                // Remove publish input if exists
                const publishInput = form.querySelector('input[name="publish"]');
                if (publishInput) {
                    publishInput.remove();
                }
            }
            
            // Submit the form
            form.submit();
        }
    </script>
</body>
</html>
