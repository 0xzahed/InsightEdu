@extends('layouts.dashboard')

@section('title', 'Create Exam')

@section('header', 'Create New Exam')

@section('content')
<div class="max-w-4xl mx-auto">
    <form id="examForm" method="POST" action="{{ route('exams.store-simple') }}" enctype="multipart/form-data">
        @csrf
        
        <!-- Basic Information -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                <i class="fas fa-info-circle text-indigo-600 mr-2"></i>Basic Information
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Exam Title *</label>
                    <input type="text" name="title" placeholder="e.g., Midterm Exam" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Course *</label>
                    <select name="course_id" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        <option value="">Select a course</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Exam Type *</label>
                    <select name="exam_type" id="examType" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required onchange="toggleExamType()">
                        <option value="">Select exam type</option>
                        <option value="mcq">Multiple Choice Questions (MCQ)</option>
                        <option value="file">File-based Exam</option>
                        <option value="text">Text-based Exam</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Duration (minutes)</label>
                    <input type="number" name="duration" value="60" min="1" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Points</label>
                    <input type="number" name="total_points" value="100" min="1" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description/Instructions</label>
                    <textarea name="description" rows="3" placeholder="Provide exam instructions..." 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 resize-none"></textarea>
                </div>
            </div>
        </div>

        <!-- MCQ Section (Hidden by default) -->
        <div id="mcqSection" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6 hidden">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-gray-800">
                    <i class="fas fa-list-ul text-blue-600 mr-2"></i>Multiple Choice Questions
                </h2>
                <button type="button" onclick="addMCQQuestion()" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>Add Question
                </button>
            </div>
            
            <div id="mcqQuestions" class="space-y-6">
                <!-- MCQ questions will be added dynamically -->
            </div>
        </div>

        <!-- File Upload Section (Hidden by default) -->
        <div id="fileSection" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6 hidden">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                <i class="fas fa-file-upload text-green-600 mr-2"></i>File-based Exam
            </h2>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Exam File</label>
                    <input type="file" name="exam_file" id="examFile" accept=".pdf,.doc,.docx,.txt" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                    <p class="text-sm text-gray-500 mt-1">Upload PDF, Word document, or text file</p>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" id="useGoogleDrive" name="use_google_drive" value="1" class="mr-3">
                    <label for="useGoogleDrive" class="text-sm text-gray-700">Upload to Google Drive</label>
                </div>
                
                <div id="googleDriveSection" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Google Drive URL</label>
                    <input type="url" name="google_drive_url" placeholder="https://drive.google.com/file/d/..." 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                    <p class="text-sm text-gray-500 mt-1">Or paste the Google Drive link directly</p>
                </div>
            </div>
        </div>

        <!-- Text Section (Hidden by default) -->
        <div id="textSection" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6 hidden">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                <i class="fas fa-align-left text-purple-600 mr-2"></i>Text-based Exam
            </h2>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Exam Content</label>
                <textarea name="exam_content" rows="10" placeholder="Enter your exam questions here..." 
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></textarea>
            </div>
        </div>

        <!-- Schedule (Optional) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                <i class="fas fa-calendar text-indigo-600 mr-2"></i>Schedule (Optional)
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Start Date & Time</label>
                    <input type="datetime-local" name="start_datetime" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">End Date & Time</label>
                    <input type="datetime-local" name="end_datetime" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                </div>
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="flex justify-end space-x-4">
            <button type="button" onclick="window.history.back()" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                Cancel
            </button>
            <button type="submit" name="action" value="draft" class="px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                Save as Draft
            </button>
            <button type="submit" name="action" value="publish" class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors">
                Create Exam
            </button>
        </div>
    </form>
</div>

<script>
let questionCount = 0;

function toggleExamType() {
    const examType = document.getElementById('examType').value;
    const mcqSection = document.getElementById('mcqSection');
    const fileSection = document.getElementById('fileSection');
    const textSection = document.getElementById('textSection');
    
    // Hide all sections
    mcqSection.classList.add('hidden');
    fileSection.classList.add('hidden');
    textSection.classList.add('hidden');
    
    // Show relevant section
    if (examType === 'mcq') {
        mcqSection.classList.remove('hidden');
    } else if (examType === 'file') {
        fileSection.classList.remove('hidden');
    } else if (examType === 'text') {
        textSection.classList.remove('hidden');
    }
}

function addMCQQuestion() {
    questionCount++;
    const questionsContainer = document.getElementById('mcqQuestions');
    
    const questionHTML = `
        <div class="border border-gray-200 rounded-lg p-4" id="question-${questionCount}">
            <div class="flex justify-between items-center mb-4">
                <h4 class="font-medium text-gray-800">Question ${questionCount}</h4>
                <button type="button" onclick="removeQuestion(${questionCount})" class="text-red-500 hover:text-red-700">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Question Text</label>
                    <textarea name="questions[${questionCount}][question]" rows="2" placeholder="Enter your question..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Points</label>
                    <input type="number" name="questions[${questionCount}][points]" value="5" min="1" 
                           class="w-20 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Answer Options</label>
                    <div class="space-y-2" id="options-${questionCount}">
                        <div class="flex items-center space-x-2">
                            <input type="radio" name="questions[${questionCount}][correct]" value="0" required>
                            <input type="text" name="questions[${questionCount}][options][0]" placeholder="Option A" 
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        </div>
                        <div class="flex items-center space-x-2">
                            <input type="radio" name="questions[${questionCount}][correct]" value="1" required>
                            <input type="text" name="questions[${questionCount}][options][1]" placeholder="Option B" 
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        </div>
                        <div class="flex items-center space-x-2">
                            <input type="radio" name="questions[${questionCount}][correct]" value="2">
                            <input type="text" name="questions[${questionCount}][options][2]" placeholder="Option C" 
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                        </div>
                        <div class="flex items-center space-x-2">
                            <input type="radio" name="questions[${questionCount}][correct]" value="3">
                            <input type="text" name="questions[${questionCount}][options][3]" placeholder="Option D" 
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">Select the radio button next to the correct answer</p>
                </div>
            </div>
        </div>
    `;
    
    questionsContainer.insertAdjacentHTML('beforeend', questionHTML);
}

function removeQuestion(questionId) {
    const questionElement = document.getElementById(`question-${questionId}`);
    if (questionElement) {
        questionElement.remove();
    }
}

// Google Drive toggle
document.getElementById('useGoogleDrive').addEventListener('change', function() {
    const googleDriveSection = document.getElementById('googleDriveSection');
    if (this.checked) {
        googleDriveSection.classList.remove('hidden');
    } else {
        googleDriveSection.classList.add('hidden');
    }
});

// Add first MCQ question when MCQ type is selected
document.getElementById('examType').addEventListener('change', function() {
    if (this.value === 'mcq' && document.getElementById('mcqQuestions').children.length === 0) {
        addMCQQuestion();
    }
});
</script>
@endsection
