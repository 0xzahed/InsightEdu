console.info("[ExamCreate] script loaded");let i=0,r="";function u(){console.debug("[ExamCreate] toggleExamType");const n=document.getElementById("examType").value,o=document.getElementById("mcqSection"),e=document.getElementById("fileSection"),t=document.getElementById("textSection");switch(o.classList.add("hidden"),e.classList.add("hidden"),t.classList.add("hidden"),n){case"mcq":o.classList.remove("hidden"),document.querySelectorAll(".question-item").length===0&&l("multiple_choice");break;case"file":e.classList.remove("hidden");break;case"text":t.classList.remove("hidden");break}}function l(n){console.debug("[ExamCreate] addQuestion",n),i++;const o=document.getElementById("questionsContainer");if(!o){console.error("[ExamCreate] questionsContainer not found!");return}const e=document.createElement("div");e.className="question-item bg-gray-50 border border-gray-200 rounded-lg p-4",e.dataset.questionId=i,e.dataset.questionType=n;const t=r?`<input type="hidden" name="questions[${i}][section]" value="${r.replace(/"/g,"&quot;")}">`:"";n==="multiple_choice"?e.innerHTML=`
            <div class="flex justify-between items-start mb-4">
                <h4 class="font-semibold text-gray-800">Question ${i} (Multiple Choice)</h4>
                <button type="button" onclick="removeQuestion(${i})" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Question Text *</label>
                    <textarea name="questions[${i}][question]" rows="2" placeholder="Enter your question..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required></textarea>
                    <input type="hidden" name="questions[${i}][type]" value="multiple_choice">
                    ${t}
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Marks *</label>
                        <input type="number" name="questions[${i}][points]" value="5" min="1" 
                               class="question-points w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" 
                               onchange="updateTotalPoints()" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Correct Answer</label>
                        <select name="questions[${i}][correct]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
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
                        <input type="text" name="questions[${i}][options][]" placeholder="Option A" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        <input type="text" name="questions[${i}][options][]" placeholder="Option B" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        <input type="text" name="questions[${i}][options][]" placeholder="Option C" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        <input type="text" name="questions[${i}][options][]" placeholder="Option D" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Explanation (Optional)</label>
                    <textarea name="questions[${i}][explanation]" rows="2" placeholder="Explain why this is the correct answer..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></textarea>
                </div>
            </div>
        `:n==="short_answer"&&(e.innerHTML=`
            <div class="flex justify-between items-start mb-4">
                <h4 class="font-semibold text-gray-800">Question ${i} (Short Answer)</h4>
                <button type="button" onclick="removeQuestion(${i})" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Question Text *</label>
                    <textarea name="questions[${i}][question]" rows="3" placeholder="Enter your question..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required></textarea>
                    <input type="hidden" name="questions[${i}][type]" value="short_answer">
                    ${t}
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Marks *</label>
                        <input type="number" name="questions[${i}][points]" value="10" min="1" 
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
                    <textarea name="questions[${i}][explanation]" rows="2" placeholder="Key points to look for when grading..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></textarea>
                </div>
            </div>
        `),o.appendChild(e),a()}function m(){console.debug("[ExamCreate] addSection");const n=prompt("Section title (e.g., Part A: MCQs)");if(!n)return;r=n.trim();const o=document.getElementById("questionsContainer"),e=document.createElement("div");e.className="bg-indigo-50 border border-indigo-200 rounded-lg p-4",e.innerHTML=`
        <div class="flex justify-between items-center">
            <h3 class="text-indigo-800 font-semibold">${r}</h3>
            <button type="button" class="text-xs text-red-600" onclick="removeSection(this,'${r.replace(/"/g,"&quot;")}')">Remove Section</button>
        </div>
        <p class="text-xs text-indigo-600 mt-1">New questions will be tagged with this section until another section is added.</p>
    `,o.appendChild(e)}function p(n,o){console.debug("[ExamCreate] removeSection",o);const e=n.closest("div.bg-indigo-50");e&&e.remove(),r===o&&(r="")}function f(n){console.debug("[ExamCreate] removeQuestion",n);const o=document.querySelector(`[data-question-id="${n}"]`);o&&(o.remove(),a())}function a(){const n=document.querySelectorAll(".question-points");let o=0;n.forEach(s=>{const d=parseInt(s.value)||0;o+=d});const e=document.getElementById("calculatedTotal");e&&(e.textContent=o);const t=document.getElementById("totalPoints");t&&!t.value&&(t.placeholder=`Auto-calculated: ${o}`)}const c=document.getElementById("examForm");c&&c.addEventListener("submit",function(n){const o=document.getElementById("examType").value;if(o==="mcq"){const e=document.querySelectorAll(".question-item");if(e.length===0){n.preventDefault(),alert("Please add at least one question for MCQ/Mixed exam type.");return}let t=!1;if(e.forEach((s,d)=>{s.dataset.questionType==="multiple_choice"&&s.querySelectorAll('input[name*="[options]"]').forEach(g=>{g.value.trim()||(t=!0)})}),t){n.preventDefault(),alert("Please fill in all answer options for multiple choice questions.");return}}else if(o==="file"){const e=document.querySelector('input[name="exam_file"]'),t=document.querySelector('textarea[name="exam_content"]');if(!e.files.length&&!t.value.trim()){n.preventDefault(),alert("Please either upload an instruction file or provide written instructions for file-based exam.");return}}else if(o==="text"&&!document.querySelector('textarea[name="exam_content"]').value.trim()){n.preventDefault(),alert("Please provide exam content for text-based exam.");return}});document.addEventListener("DOMContentLoaded",function(){console.info("[ExamCreate] DOMContentLoaded");const n=document.getElementById("accessControl"),o=document.getElementById("cohortSelection");n&&o&&n.addEventListener("change",function(){this.value==="cohort_only"?o.classList.remove("hidden"):(o.classList.add("hidden"),o.querySelectorAll('input[type="checkbox"]').forEach(e=>e.checked=!1))}),u(),document.addEventListener("click",function(e){const t=e.target.closest("button");if(t){if(t.textContent.includes("Add MCQ")){console.debug("[ExamCreate] Add MCQ clicked via delegation"),e.preventDefault(),l("multiple_choice");return}if(t.textContent.includes("Add Short Answer")){console.debug("[ExamCreate] Add Short Answer clicked via delegation"),e.preventDefault(),l("short_answer");return}if(t.textContent.includes("Section")&&!t.textContent.includes("Remove")){console.debug("[ExamCreate] Section clicked via delegation"),e.preventDefault(),m();return}if(t.onclick&&t.onclick.toString().includes("removeQuestion")){console.debug("[ExamCreate] Remove question via delegation");const s=t.onclick.toString().match(/removeQuestion\((\d+)\)/);s&&(e.preventDefault(),f(parseInt(s[1])));return}if(t.onclick&&t.onclick.toString().includes("removeSection")){console.debug("[ExamCreate] Remove section via delegation"),e.preventDefault();const s=t.getAttribute("onclick").match(/removeSection\(this,'([^']+)'\)/);s&&p(t,s[1]);return}}})});typeof window<"u"&&(Object.assign(window,{toggleExamType:u,addQuestion:l,removeQuestion:f,addSection:m,removeSection:p,updateTotalPoints:a}),console.info("[ExamCreate] functions exposed globally"));
