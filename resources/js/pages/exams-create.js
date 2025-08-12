// Exam Create UI Script
// Handles UI interactions only - backend logic handled by PHP controllers
console.info('[ExamCreate] UI script loaded');

let questionCounter = 0;

function toggleExamType() {
    console.debug('[ExamCreate] toggleExamType');
    const examType = document.getElementById('examType')?.value;
    const mcqSection = document.getElementById('mcqSection');
    const fileSection = document.getElementById('fileSection');
    const textSection = document.getElementById('textSection');
    
    if (!mcqSection || !fileSection || !textSection) {
        console.warn('[ExamCreate] Missing section elements');
        return;
    }
    
    // Hide all sections first
    mcqSection.classList.add('hidden');
    fileSection.classList.add('hidden');
    textSection.classList.add('hidden');
    
    // Show relevant section
    switch(examType) {
        case 'mcq':
            mcqSection.classList.remove('hidden');
            // Add a default MCQ question if none exist
            if (document.querySelectorAll('.question-item').length === 0) {
                addQuestion('multiple_choice');
            }
            break;
        case 'file':
            fileSection.classList.remove('hidden');
            break;
        case 'text':
            textSection.classList.remove('hidden');
            break;
    }
}

function addQuestion(type) {
    console.debug('[ExamCreate] addQuestion', type);
    questionCounter++;
    const container = document.getElementById('questionsContainer');
    
    if (!container) {
        console.error('[ExamCreate] questionsContainer not found!');
        return;
    }
    
    const questionDiv = document.createElement('div');
    questionDiv.className = 'question-item bg-gray-50 border border-gray-200 rounded-lg p-4';
    questionDiv.dataset.questionId = questionCounter;
    questionDiv.dataset.questionType = type;

    if (type === 'multiple_choice') {
        questionDiv.innerHTML = `
            <div class="flex justify-between items-start mb-4">
                <h4 class="font-semibold text-gray-800">Question ${questionCounter} (Multiple Choice)</h4>
                <button type="button" onclick="removeQuestion(${questionCounter})" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Question Text *</label>
                    <textarea name="questions[${questionCounter}][question]" rows="2" placeholder="Enter your question..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required></textarea>
                    <input type="hidden" name="questions[${questionCounter}][type]" value="multiple_choice">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Marks *</label>
                        <input type="number" name="questions[${questionCounter}][points]" value="5" min="1" 
                               class="question-points w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" 
                               onchange="updateTotalPoints()" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Correct Answer</label>
                        <select name="questions[${questionCounter}][correct]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                            <option value="0">Option A</option>
                            <option value="1">Option B</option>
                            <option value="2">Option C</option>
                            <option value="3">Option D</option>
                        </select>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Answer Options *</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <input type="text" name="questions[${questionCounter}][options][]" placeholder="Option A" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        <input type="text" name="questions[${questionCounter}][options][]" placeholder="Option B" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        <input type="text" name="questions[${questionCounter}][options][]" placeholder="Option C" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        <input type="text" name="questions[${questionCounter}][options][]" placeholder="Option D" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Explanation (Optional)</label>
                    <textarea name="questions[${questionCounter}][explanation]" rows="2" placeholder="Explain why this is the correct answer..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></textarea>
                </div>
            </div>
        `;
    } else if (type === 'short_answer') {
        questionDiv.innerHTML = `
            <div class="flex justify-between items-start mb-4">
                <h4 class="font-semibold text-gray-800">Question ${questionCounter} (Short Answer)</h4>
                <button type="button" onclick="removeQuestion(${questionCounter})" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Question Text *</label>
                    <textarea name="questions[${questionCounter}][question]" rows="3" placeholder="Enter your question..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required></textarea>
                    <input type="hidden" name="questions[${questionCounter}][type]" value="short_answer">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Marks *</label>
                        <input type="number" name="questions[${questionCounter}][points]" value="10" min="1" 
                               class="question-points w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" 
                               onchange="updateTotalPoints()" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Expected Length</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
                            <option>Short (1-2 sentences)</option>
                            <option>Medium (1 paragraph)</option>
                            <option>Long (Multiple paragraphs)</option>
                        </select>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Grading Notes (For instructor)</label>
                    <textarea name="questions[${questionCounter}][explanation]" rows="2" placeholder="Key points to look for when grading..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></textarea>
                </div>
            </div>
        `;
    }
    
    container.appendChild(questionDiv);
    updateTotalPoints();
}

function removeQuestion(questionId) {
    console.debug('[ExamCreate] removeQuestion', questionId);
    const questionDiv = document.querySelector(`[data-question-id="${questionId}"]`);
    if (questionDiv) {
        questionDiv.remove();
        updateTotalPoints();
    }
}

function updateTotalPoints() {
    const pointInputs = document.querySelectorAll('.question-points');
    let total = 0;
    
    pointInputs.forEach(input => {
        const value = parseInt(input.value) || 0;
        total += value;
    });
    
    const totalElement = document.getElementById('calculatedTotal');
    if (totalElement) {
        totalElement.textContent = total;
    }
    
    // Update the total points input if it's empty
    const totalPointsInput = document.getElementById('totalPoints');
    if (totalPointsInput && !totalPointsInput.value) {
        totalPointsInput.placeholder = `Auto-calculated: ${total}`;
    }
}

// Form validation before submit
function initFormValidation() {
    const examForm = document.getElementById('examForm');
    if (!examForm) return;
    
    examForm.addEventListener('submit', function(e) {
        const examType = document.getElementById('examType')?.value;
        
        if (examType === 'mcq') {
            const questions = document.querySelectorAll('.question-item');
            if (questions.length === 0) {
                e.preventDefault();
                // Show validation message instead of alert
                console.error('Please add at least one question for MCQ/Mixed exam type.');
                return;
            }
            
            // Validate each MCQ question has all options filled
            let hasErrors = false;
            questions.forEach((question) => {
                if (question.dataset.questionType === 'multiple_choice') {
                    const options = question.querySelectorAll('input[name*="[options]"]');
                    options.forEach(option => {
                        if (!option.value.trim()) {
                            hasErrors = true;
                        }
                    });
                }
            });
            
            if (hasErrors) {
                e.preventDefault();
                console.error('Please fill in all answer options for multiple choice questions.');
                return;
            }
        } else if (examType === 'file') {
            const examFile = document.querySelector('input[name="exam_file"]');
            const examContent = document.querySelector('textarea[name="exam_content"]');
            
            if (!examFile?.files.length && !examContent?.value.trim()) {
                e.preventDefault();
                console.error('Please either upload an instruction file or provide written instructions for file-based exam.');
                return;
            }
        } else if (examType === 'text') {
            const examContent = document.querySelector('textarea[name="exam_content"]');
            
            if (!examContent?.value.trim()) {
                e.preventDefault();
                console.error('Please provide exam content for text-based exam.');
                return;
            }
        }
    });
}

// Initialize cohort loading functionality
function initCohortLoader() {
    const courseSelect = document.querySelector('select[name="course_id"]');
    const accessControl = document.getElementById('accessControl');
    const cohortSelection = document.getElementById('cohortSelection');
    const cohortList = document.getElementById('cohortList');
    const endpointTemplate = cohortSelection?.dataset.endpoint;

    function loadCohorts(courseId) {
        if (!endpointTemplate || !courseId || !cohortList) return;
        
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
                    const wrapper = document.createElement('label');
                    wrapper.className = 'flex items-center mb-2 last:mb-0';
                    wrapper.innerHTML = `
                        <input type="checkbox" name="cohort_ids[]" value="${group.id}" class="mr-3 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700">${group.name}</span>
                        <span class="ml-2 text-xs text-gray-500">(${group.students_count ?? 0} students)</span>
                    `;
                    cohortList.appendChild(wrapper);
                });
            })
            .catch(() => {
                cohortList.innerHTML = '<p class="text-red-500 italic">Failed to load cohorts.</p>';
            });
    }

    // Access control toggle
    if (accessControl && cohortSelection) {
        accessControl.addEventListener('change', () => {
            if (accessControl.value === 'cohort_only') {
                cohortSelection.classList.remove('hidden');
                loadCohorts(courseSelect?.value);
            } else {
                cohortSelection.classList.add('hidden');
            }
        });
    }

    // Reload cohorts when course changes
    if (courseSelect) {
        courseSelect.addEventListener('change', () => {
            if (!cohortSelection?.classList.contains('hidden') && accessControl?.value === 'cohort_only') {
                loadCohorts(courseSelect.value);
            }
        });
    }
}

// Event delegation for dynamic buttons
function initEventDelegation() {
    document.addEventListener('click', function(e) {
        const target = e.target.closest('button');
        if (!target) return;
        
        // Add MCQ button
        if (target.textContent.includes('Add MCQ')) {
            console.debug('[ExamCreate] Add MCQ clicked via delegation');
            e.preventDefault();
            addQuestion('multiple_choice');
            return;
        }
        
        // Add Short Answer button
        if (target.textContent.includes('Add Short Answer')) {
            console.debug('[ExamCreate] Add Short Answer clicked via delegation');
            e.preventDefault();
            addQuestion('short_answer');
            return;
        }
        
        // Remove question (dynamically generated)
        if (target.onclick && target.onclick.toString().includes('removeQuestion')) {
            console.debug('[ExamCreate] Remove question via delegation');
            const match = target.onclick.toString().match(/removeQuestion\((\d+)\)/);
            if (match) {
                e.preventDefault();
                removeQuestion(parseInt(match[1]));
            }
            return;
        }
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.info('[ExamCreate] DOMContentLoaded');
    
    // Initialize all functionality
    initFormValidation();
    initCohortLoader();
    initEventDelegation();
    
    // Ensure question builder visible if exam type already selected
    toggleExamType();
});

// Expose functions globally for inline HTML handlers
if (typeof window !== 'undefined') {
    Object.assign(window, { 
        toggleExamType, 
        addQuestion, 
        removeQuestion, 
        updateTotalPoints 
    });
    console.info('[ExamCreate] Functions exposed globally');
}