console.info('[ExamCreate] script loaded');
let questionCounter = 0;
let currentSection = '';

function toggleExamType() {
    console.debug('[ExamCreate] toggleExamType');
    const examType = document.getElementById('examType').value;
    const mcqSection = document.getElementById('mcqSection');
    const fileSection = document.getElementById('fileSection');
    const textSection = document.getElementById('textSection');
    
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
    
    const sectionHidden = currentSection ? `<input type="hidden" name="questions[${questionCounter}][section]" value="${currentSection.replace(/"/g,'&quot;')}">` : '';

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
                    ${sectionHidden}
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
                    ${sectionHidden}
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

// Add a section heading (non-question grouping)
function addSection() {
    console.debug('[ExamCreate] addSection');
    const name = prompt('Section title (e.g., Part A: MCQs)');
    if (!name) return;
    currentSection = name.trim();
    const container = document.getElementById('questionsContainer');
    const sectionDiv = document.createElement('div');
    sectionDiv.className = 'bg-indigo-50 border border-indigo-200 rounded-lg p-4';
    sectionDiv.innerHTML = `
        <div class="flex justify-between items-center">
            <h3 class="text-indigo-800 font-semibold">${currentSection}</h3>
            <button type="button" class="text-xs text-red-600" onclick="removeSection(this,'${currentSection.replace(/"/g,'&quot;')}')">Remove Section</button>
        </div>
        <p class="text-xs text-indigo-600 mt-1">New questions will be tagged with this section until another section is added.</p>
    `;
    container.appendChild(sectionDiv);
}

function removeSection(btn, name) {
    console.debug('[ExamCreate] removeSection', name);
    const block = btn.closest('div.bg-indigo-50');
    if (block) block.remove();
    if (currentSection === name) currentSection = '';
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
const examForm = document.getElementById('examForm');
if (examForm) {
    examForm.addEventListener('submit', function(e) {
        const examType = document.getElementById('examType').value;
    
    if (examType === 'mcq') {
        const questions = document.querySelectorAll('.question-item');
        if (questions.length === 0) {
            e.preventDefault();
            alert('Please add at least one question for MCQ/Mixed exam type.');
            return;
        }
        
        // Validate each MCQ question has all options filled
        let hasErrors = false;
        questions.forEach((question, index) => {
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
            alert('Please fill in all answer options for multiple choice questions.');
            return;
        }
    } else if (examType === 'file') {
        const examFile = document.querySelector('input[name="exam_file"]');
        const examContent = document.querySelector('textarea[name="exam_content"]');
        
        if (!examFile.files.length && !examContent.value.trim()) {
            e.preventDefault();
            alert('Please either upload an instruction file or provide written instructions for file-based exam.');
            return;
        }
    } else if (examType === 'text') {
        const examContent = document.querySelector('textarea[name="exam_content"]');
        
        if (!examContent.value.trim()) {
            e.preventDefault();
            alert('Please provide exam content for text-based exam.');
            return;
        }
    }
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.info('[ExamCreate] DOMContentLoaded');
    // Set up access control toggle
    const accessControl = document.getElementById('accessControl');
    const cohortSelection = document.getElementById('cohortSelection');
    
    if (accessControl && cohortSelection) {
        accessControl.addEventListener('change', function() {
            if (this.value === 'cohort_only') {
                cohortSelection.classList.remove('hidden');
            } else {
                cohortSelection.classList.add('hidden');
                // Uncheck all cohorts when hiding
                cohortSelection.querySelectorAll('input[type="checkbox"]').forEach(cb => cb.checked = false);
            }
        });
    }

    // Ensure question builder visible if exam type already selected (e.g., back navigation)
    toggleExamType();
    
    // Event delegation fallback for buttons (in case onclick attributes fail)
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
        
        // Section button
        if (target.textContent.includes('Section') && !target.textContent.includes('Remove')) {
            console.debug('[ExamCreate] Section clicked via delegation');
            e.preventDefault();
            addSection();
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
        
        // Remove section (dynamically generated)
        if (target.onclick && target.onclick.toString().includes('removeSection')) {
            console.debug('[ExamCreate] Remove section via delegation');
            e.preventDefault();
            const sectionName = target.getAttribute('onclick').match(/removeSection\(this,'([^']+)'\)/);
            if (sectionName) {
                removeSection(target, sectionName[1]);
            }
            return;
        }
    });
});

// Expose functions globally for inline HTML handlers (Vite modules scope them otherwise)
if (typeof window !== 'undefined') {
    Object.assign(window, { toggleExamType, addQuestion, removeQuestion, addSection, removeSection, updateTotalPoints });
    console.info('[ExamCreate] functions exposed globally');
}
