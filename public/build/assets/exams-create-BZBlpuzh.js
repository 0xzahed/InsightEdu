console.info("[ExamCreate] UI script loaded");let n=0;function f(){var i;console.debug("[ExamCreate] toggleExamType");const o=(i=document.getElementById("examType"))==null?void 0:i.value,e=document.getElementById("mcqSection"),t=document.getElementById("fileSection"),s=document.getElementById("textSection");if(!e||!t||!s){console.warn("[ExamCreate] Missing section elements");return}switch(e.classList.add("hidden"),t.classList.add("hidden"),s.classList.add("hidden"),o){case"mcq":e.classList.remove("hidden"),document.querySelectorAll(".question-item").length===0&&d("multiple_choice");break;case"file":t.classList.remove("hidden");break;case"text":s.classList.remove("hidden");break}}function d(o){console.debug("[ExamCreate] addQuestion",o),n++;const e=document.getElementById("questionsContainer");if(!e){console.error("[ExamCreate] questionsContainer not found!");return}const t=document.createElement("div");t.className="question-item bg-gray-50 border border-gray-200 rounded-lg p-4",t.dataset.questionId=n,t.dataset.questionType=o,o==="multiple_choice"?t.innerHTML=`
            <div class="flex justify-between items-start mb-4">
                <h4 class="font-semibold text-gray-800">Question ${n} (Multiple Choice)</h4>
                <button type="button" onclick="removeQuestion(${n})" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Question Text *</label>
                    <textarea name="questions[${n}][question]" rows="2" placeholder="Enter your question..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required></textarea>
                    <input type="hidden" name="questions[${n}][type]" value="multiple_choice">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Marks *</label>
                        <input type="number" name="questions[${n}][points]" value="5" min="1" 
                               class="question-points w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" 
                               onchange="updateTotalPoints()" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Correct Answer</label>
                        <select name="questions[${n}][correct]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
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
                        <input type="text" name="questions[${n}][options][]" placeholder="Option A" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        <input type="text" name="questions[${n}][options][]" placeholder="Option B" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        <input type="text" name="questions[${n}][options][]" placeholder="Option C" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                        <input type="text" name="questions[${n}][options][]" placeholder="Option D" 
                               class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Explanation (Optional)</label>
                    <textarea name="questions[${n}][explanation]" rows="2" placeholder="Explain why this is the correct answer..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></textarea>
                </div>
            </div>
        `:o==="short_answer"&&(t.innerHTML=`
            <div class="flex justify-between items-start mb-4">
                <h4 class="font-semibold text-gray-800">Question ${n} (Short Answer)</h4>
                <button type="button" onclick="removeQuestion(${n})" class="text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Question Text *</label>
                    <textarea name="questions[${n}][question]" rows="3" placeholder="Enter your question..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required></textarea>
                    <input type="hidden" name="questions[${n}][type]" value="short_answer">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Marks *</label>
                        <input type="number" name="questions[${n}][points]" value="10" min="1" 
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
                    <textarea name="questions[${n}][explanation]" rows="2" placeholder="Key points to look for when grading..." 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500"></textarea>
                </div>
            </div>
        `),e.appendChild(t),m()}function g(o){console.debug("[ExamCreate] removeQuestion",o);const e=document.querySelector(`[data-question-id="${o}"]`);e&&(e.remove(),m())}function m(){const o=document.querySelectorAll(".question-points");let e=0;o.forEach(i=>{const r=parseInt(i.value)||0;e+=r});const t=document.getElementById("calculatedTotal");t&&(t.textContent=e);const s=document.getElementById("totalPoints");s&&!s.value&&(s.placeholder=`Auto-calculated: ${e}`)}function b(){const o=document.getElementById("examForm");o&&o.addEventListener("submit",function(e){var s;const t=(s=document.getElementById("examType"))==null?void 0:s.value;if(t==="mcq"){const i=document.querySelectorAll(".question-item");if(i.length===0){e.preventDefault(),console.error("Please add at least one question for MCQ/Mixed exam type.");return}let r=!1;if(i.forEach(l=>{l.dataset.questionType==="multiple_choice"&&l.querySelectorAll('input[name*="[options]"]').forEach(a=>{a.value.trim()||(r=!0)})}),r){e.preventDefault(),console.error("Please fill in all answer options for multiple choice questions.");return}}else if(t==="file"){const i=document.querySelector('input[name="exam_file"]'),r=document.querySelector('textarea[name="exam_content"]');if(!(i!=null&&i.files.length)&&!(r!=null&&r.value.trim())){e.preventDefault(),console.error("Please either upload an instruction file or provide written instructions for file-based exam.");return}}else if(t==="text"){const i=document.querySelector('textarea[name="exam_content"]');if(!(i!=null&&i.value.trim())){e.preventDefault(),console.error("Please provide exam content for text-based exam.");return}}})}function x(){const o=document.querySelector('select[name="course_id"]'),e=document.getElementById("accessControl"),t=document.getElementById("cohortSelection"),s=document.getElementById("cohortList"),i=t==null?void 0:t.dataset.endpoint;function r(l){if(!i||!l||!s)return;s.innerHTML='<p class="text-gray-500 italic">Loading cohorts...</p>';const p=i.replace("__COURSE__",l);fetch(p,{headers:{Accept:"application/json"}}).then(a=>a.ok?a.json():Promise.reject(a)).then(a=>{if(!Array.isArray(a)||a.length===0){s.innerHTML='<p class="text-gray-500 italic">No cohorts created for this course yet.</p>';return}s.innerHTML="",a.forEach(c=>{const u=document.createElement("label");u.className="flex items-center mb-2 last:mb-0",u.innerHTML=`
                        <input type="checkbox" name="cohort_ids[]" value="${c.id}" class="mr-3 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm text-gray-700">${c.name}</span>
                        <span class="ml-2 text-xs text-gray-500">(${c.students_count??0} students)</span>
                    `,s.appendChild(u)})}).catch(()=>{s.innerHTML='<p class="text-red-500 italic">Failed to load cohorts.</p>'})}e&&t&&e.addEventListener("change",()=>{e.value==="cohort_only"?(t.classList.remove("hidden"),r(o==null?void 0:o.value)):t.classList.add("hidden")}),o&&o.addEventListener("change",()=>{!(t!=null&&t.classList.contains("hidden"))&&(e==null?void 0:e.value)==="cohort_only"&&r(o.value)})}function y(){document.addEventListener("click",function(o){const e=o.target.closest("button");if(e){if(e.textContent.includes("Add MCQ")){console.debug("[ExamCreate] Add MCQ clicked via delegation"),o.preventDefault(),d("multiple_choice");return}if(e.textContent.includes("Add Short Answer")){console.debug("[ExamCreate] Add Short Answer clicked via delegation"),o.preventDefault(),d("short_answer");return}if(e.onclick&&e.onclick.toString().includes("removeQuestion")){console.debug("[ExamCreate] Remove question via delegation");const t=e.onclick.toString().match(/removeQuestion\((\d+)\)/);t&&(o.preventDefault(),g(parseInt(t[1])));return}}})}document.addEventListener("DOMContentLoaded",function(){console.info("[ExamCreate] DOMContentLoaded"),b(),x(),y(),f()});typeof window<"u"&&(Object.assign(window,{toggleExamType:f,addQuestion:d,removeQuestion:g,updateTotalPoints:m}),console.info("[ExamCreate] Functions exposed globally"));
