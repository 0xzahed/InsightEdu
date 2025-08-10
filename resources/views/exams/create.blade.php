@extends('layouts.dashboard')

@section('title', 'Create Exam')

@section('header', 'Create New Exam')

@section('content')
<div class="max-w-4xl mx-auto">
    <form id="examForm" method="POST" action="{{ route('exams.store') }}" enctype="multipart/form-data">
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
                        <option value="mcq">Mixed Questions (MCQ + Short Answer)</option>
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
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Marks</label>
                    <input type="number" name="total_points" id="totalPoints" placeholder="Auto-calculated" min="1" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                    <p class="text-sm text-gray-500 mt-1">Leave blank to auto-calculate from questions</p>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description/Instructions</label>
                    <textarea name="description" rows="3" placeholder="Provide exam instructions..." 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500 resize-none"></textarea>
                </div>
            </div>
        </div>

    @php $initialType = old('exam_type'); @endphp
    <!-- Mixed Questions Section -->
    <div id="mcqSection" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6 {{ ($initialType === 'mcq') ? '' : 'hidden' }}">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-semibold text-gray-800">
                    <i class="fas fa-list-ul text-blue-600 mr-2"></i>Exam Questions
                </h2>
                <div class="flex space-x-3">
                    <button type="button" onclick="addQuestion('multiple_choice')" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Add MCQ
                    </button>
                    <button type="button" onclick="addQuestion('short_answer')" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Add Short Answer
                    </button>
                </div>
            </div>
            
            <div id="questionsContainer" class="space-y-6">
                <!-- Questions will be added dynamically -->
            </div>
            
            <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                <div class="flex justify-between items-center">
                    <span class="font-medium text-gray-700">Total Points:</span>
                    <span id="calculatedTotal" class="text-xl font-bold text-indigo-600">0</span>
                </div>
            </div>
        </div>

        <!-- File Upload Section -->
    <div id="fileSection" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6 {{ ($initialType === 'file') ? '' : 'hidden' }}">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                <i class="fas fa-file-upload text-green-600 mr-2"></i>File-based Exam
            </h2>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Exam Instructions File (Optional)</label>
                    <input type="file" name="exam_file" accept=".pdf,.doc,.docx,.txt" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                    <p class="text-sm text-gray-500 mt-1">Upload instructions file that students can download</p>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">OR Written Instructions</label>
                    <textarea name="exam_content" rows="6" placeholder="Type exam instructions here..." 
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></textarea>
                </div>
            </div>
        </div>

        <!-- Text Section -->
    <div id="textSection" class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6 {{ ($initialType === 'text') ? '' : 'hidden' }}">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                <i class="fas fa-align-left text-purple-600 mr-2"></i>Text-based Exam
            </h2>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Exam Content</label>
                <textarea name="exam_content" rows="10" placeholder="Enter your exam questions here..." 
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></textarea>
            </div>
        </div>

        <!-- Access Control & Schedule -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-6">
                <i class="fas fa-cog text-indigo-600 mr-2"></i>Settings
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Access Control</label>
                    <select name="access_control" id="accessControl" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                        <option value="all_students">All Enrolled Students</option>
                        <option value="cohort_only">Selected Cohorts Only</option>
                    </select>
                </div>
                
                <!-- Cohort Selection (Hidden by default) -->
                <div id="cohortSelection" class="hidden col-span-2" data-endpoint="{{ route('courses.groups.index', ['course' => '__COURSE__']) }}">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Cohorts</label>
                    <div id="cohortList" class="border border-gray-300 rounded-lg p-4 max-h-40 overflow-y-auto text-sm text-gray-500 italic">
                        Select a course first to load cohorts.
                    </div>
                    <p class="text-sm text-gray-500 mt-2">Select one or more cohorts that can access this exam.</p>
                </div>
                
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
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Release Results</label>
                    <input type="datetime-local" name="release_results_at" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                    <p class="text-sm text-gray-500 mt-1">Leave blank to release immediately</p>
                </div>
            </div>
            
            <!-- Options -->
            <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
                <label class="flex items-center">
                    <input type="checkbox" name="auto_submit" checked class="mr-2">
                    <span class="text-sm text-gray-700">Auto-submit on timeout</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="shuffle_questions" class="mr-2">
                    <span class="text-sm text-gray-700">Shuffle questions</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="shuffle_answers" class="mr-2">
                    <span class="text-sm text-gray-700">Shuffle MCQ options</span>
                </label>
                <label class="flex items-center">
                    <input type="checkbox" name="allow_late_submission" class="mr-2">
                    <span class="text-sm text-gray-700">Allow late submission</span>
                </label>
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
                Create & Publish
            </button>
        </div>
    </form>
</div>

@section('scripts')
    @vite('resources/js/pages/exams-create.js')
    <script>
        // Fallback init (runs after Vite modules). Ensures correct section shows even if early DOMContentLoaded missed.
        (function ensureExamTypeInit(){
            const select = document.getElementById('examType');
            if(!select) return;
            function apply(){
                if (typeof toggleExamType === 'function') {
                    toggleExamType();
                } else {
                    // Manual fallback if JS bundle failed to define function
                    const val = select.value;
                    const map = { mcq: 'mcqSection', file: 'fileSection', text: 'textSection'};
                    ['mcqSection','fileSection','textSection'].forEach(id=>{
                        const el=document.getElementById(id); if(el) el.classList.add('hidden');
                    });
                    if(map[val]){ const el=document.getElementById(map[val]); if(el) el.classList.remove('hidden'); }
                }
            }
            // Run on ready & on change
            window.addEventListener('load', apply);
            setTimeout(apply, 150); // safety delay
            select.addEventListener('change', apply);
        })();
        // Diagnostic message if builder section never appears
        window.addEventListener('load', ()=>{
            const sel = document.getElementById('examType');
            if(!sel) return;
            if(sel.value==='mcq' && document.getElementById('mcqSection').classList.contains('hidden')){
                console.warn('Exam question builder failed to show. Check Vite build or JS console errors.');
            }
        });
        // Dynamic cohort loader (progressive enhancement)
        document.addEventListener('DOMContentLoaded', () => {
            const courseSelect = document.querySelector('select[name="course_id"]');
            const accessControl = document.getElementById('accessControl');
            const cohortSelection = document.getElementById('cohortSelection');
            const cohortList = document.getElementById('cohortList');
            const endpointTemplate = cohortSelection?.dataset.endpoint;

            function loadCohorts(courseId) {
                if (!endpointTemplate || !courseId) { return; }
                cohortList.innerHTML = '<p class="text-gray-500 italic">Loading cohorts...</p>';
                const url = endpointTemplate.replace('__COURSE__', courseId);
                fetch(url, { headers: { 'Accept': 'application/json' } })
                    .then(r => r.ok ? r.json() : Promise.reject(r))
                    .then(data => {
                        if (!Array.isArray(data) || data.length === 0) {
                            cohortList.innerHTML = '<p class="text-gray-500 italic">No cohorts created for this course yet.</p>';
                            return;
                        }
                        cohortList.innerHTML = '';
                        data.forEach(group => {
                            const id = 'cohort_' + group.id;
                            const wrapper = document.createElement('label');
                            wrapper.className = 'flex items-center mb-2 last:mb-0';
                            wrapper.innerHTML = `
                                <input type="checkbox" name="cohort_ids[]" value="${group.id}" class="mr-3 text-blue-600 focus:ring-blue-500">
                                <span class="text-sm text-gray-700">${group.name}</span>
                                <span class="ml-2 text-xs text-gray-500">(${group.students_count ?? group.students?.length ?? 0} students)</span>
                            `;
                            cohortList.appendChild(wrapper);
                        });
                    })
                    .catch(() => {
                        cohortList.innerHTML = '<p class="text-red-500 italic">Failed to load cohorts.</p>';
                    });
            }

            // Toggle cohort selection visibility
            accessControl?.addEventListener('change', () => {
                if (accessControl.value === 'cohort_only') {
                    cohortSelection.classList.remove('hidden');
                    loadCohorts(courseSelect.value);
                } else {
                    cohortSelection.classList.add('hidden');
                }
            });

            // Reload cohorts when course changes (if selection visible)
            courseSelect?.addEventListener('change', () => {
                if (!cohortSelection.classList.contains('hidden') && accessControl.value === 'cohort_only') {
                    loadCohorts(courseSelect.value);
                }
            });
        });
    </script>
@endsection
@endsection
