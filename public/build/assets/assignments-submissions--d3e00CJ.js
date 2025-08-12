(function(){function a(e,t=document){return t.querySelector(e)}function c(e,t=document){return Array.from(t.querySelectorAll(e))}const x=a("#searchSubmissions");x&&x.addEventListener("input",function(e){const t=e.target.value.toLowerCase();c(".submission-row").forEach(s=>{s.dataset.studentName.toLowerCase().includes(t)?s.style.display="":s.style.display="none"})});const v=a("#filterSubmissions");v&&v.addEventListener("change",function(e){const t=e.target.value;c(".submission-row").forEach(s=>{const o=s.querySelector("td:nth-child(4)"),i=s.querySelector("td:nth-child(3)");let n=!0;t==="graded"?n=!o.textContent.includes("Pending"):t==="pending"?n=o.textContent.includes("Pending"):t==="late"&&(n=i.textContent.includes("Late")),s.style.display=n?"":"none"})});let u=null;window.gradeSubmission=function(e){if(!e){console.error("No submission ID provided");return}u=e;const t=c(".submission-row");let r="",s="";t.forEach(l=>{if(l.querySelector(`[onclick="gradeSubmission(${e})"]`)||l.querySelector(`[onclick*="gradeSubmission(${e})"]`)){const m=l.children[3];if(m){const g=m.textContent.trim();if(!g.includes("Pending")){const p=g.match(/(\d+(?:\.\d+)?)\//);p&&(r=p[1])}}}});const o=a("#gradeInput"),i=a("#feedbackInput");o&&(o.value=r),i&&(i.value=s);const n=a("#gradeModal");n?(n.classList.remove("hidden"),n.classList.add("flex"),o&&setTimeout(()=>{o.focus()},100)):console.error("Error: Grade modal not found. Please refresh the page and try again.")},window.closeGradeModal=function(){const e=a("#gradeModal");e&&(e.classList.add("hidden"),e.classList.remove("flex"));const t=a("#gradeForm");t&&t.reset(),u=null},window.updateAssignmentMarks=function(){const e=a("#updateMarksModal");e&&(e.classList.remove("hidden"),e.classList.add("flex"))},window.closeUpdateMarksModal=function(){const e=a("#updateMarksModal");e&&(e.classList.add("hidden"),e.classList.remove("flex"));const t=a("#updateMarksForm");t&&t.reset()},window.exportSubmissions=function(){console.log("Export functionality will be implemented")},window.bulkGrade=function(){console.log("Bulk grade functionality will be implemented")},window.viewSubmission=function(e){fetch(`/assignments/submissions/${e}/view`,{method:"GET",headers:{Accept:"application/json","X-CSRF-TOKEN":document.querySelector('meta[name="csrf-token"]').getAttribute("content")}}).then(t=>t.json()).then(t=>{t.success?h(t.submission):alert("Failed to load submission details")}).catch(t=>{console.error("Error:",t),alert("Error loading submission details")})};function h(e){const t=a("#submissionViewModal");t&&t.remove();const r=`
      <div id="submissionViewModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
          <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-semibold text-gray-800">
                Submission by ${e.student_name}
              </h3>
              <button onclick="closeSubmissionModal()" class="text-gray-400 hover:text-gray-600">
                <i class="text-xl fas fa-times"></i>
              </button>
            </div>
          </div>
          <div class="p-6 space-y-6">
            <!-- Submission Info -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <div class="grid grid-cols-2 gap-4 text-sm">
                <div><strong>Submitted:</strong> ${new Date(e.submitted_at).toLocaleString()}</div>
                <div><strong>Status:</strong> <span class="${e.is_late?"text-red-600":"text-green-600"}">${e.is_late?"Late":"On Time"}</span></div>
              </div>
            </div>

            ${e.submission_text?`
            <!-- Text Submission -->
            <div>
              <h4 class="font-medium text-gray-800 mb-2">Text Submission:</h4>
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="whitespace-pre-wrap text-gray-700">${e.submission_text}</div>
              </div>
            </div>
            `:""}

            ${e.submission_files&&e.submission_files.length>0?`
            <!-- Files -->
            <div>
              <h4 class="font-medium text-gray-800 mb-2">Submitted Files:</h4>
              <div class="space-y-2">
                ${e.submission_files.map((s,o)=>`
                  <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                    <div class="flex items-center">
                      <i class="fas fa-file text-gray-500 mr-2"></i>
                      <span class="text-sm text-gray-700">${s.original_name||s.name}</span>
                      ${s.size?`<span class="text-xs text-gray-500 ml-2">(${(s.size/1024/1024).toFixed(2)} MB)</span>`:""}
                    </div>
                    ${s.drive_link?`<a href="${s.drive_link}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm"><i class="fas fa-external-link-alt mr-1"></i>View</a>`:`<a href="/assignments/submissions/${e.id}/download/${o}" class="text-blue-600 hover:text-blue-800 text-sm"><i class="fas fa-download mr-1"></i>Download</a>`}
                  </div>
                `).join("")}
              </div>
            </div>
            `:""}

            ${e.submission_urls&&(e.submission_urls.live_url||e.submission_urls.github_url)?`
            <!-- URLs -->
            <div>
              <h4 class="font-medium text-gray-800 mb-2">Project URLs:</h4>
              <div class="space-y-2">
                ${e.submission_urls.live_url?`
                  <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                    <span class="text-sm text-gray-700">Live Demo:</span>
                    <a href="${e.submission_urls.live_url}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                      <i class="fas fa-external-link-alt mr-1"></i>Visit
                    </a>
                  </div>
                `:""}
                ${e.submission_urls.github_url?`
                  <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                    <span class="text-sm text-gray-700">GitHub Repository:</span>
                    <a href="${e.submission_urls.github_url}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                      <i class="fas fa-external-link-alt mr-1"></i>View Code
                    </a>
                  </div>
                `:""}
              </div>
            </div>
            `:""}

            ${e.comments?`
            <!-- Comments -->
            <div>
              <h4 class="font-medium text-gray-800 mb-2">Student Comments:</h4>
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="whitespace-pre-wrap text-gray-700">${e.comments}</div>
              </div>
            </div>
            `:""}

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
              <button onclick="closeSubmissionModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">
                Close
              </button>
              <button onclick="gradeSubmission(${e.id}); closeSubmissionModal();" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                <i class="fas fa-edit mr-2"></i>Grade Submission
              </button>
            </div>
          </div>
        </div>
      </div>
    `;document.body.insertAdjacentHTML("beforeend",r)}window.closeSubmissionModal=function(){const e=a("#submissionViewModal");e&&e.remove()},window.downloadSubmission=function(e){console.log("Download submission functionality will be implemented")};const f=a("#gradeForm");f&&f.addEventListener("submit",function(e){if(e.preventDefault(),u){const t=a("#gradeInput").value,r=a("#feedbackInput").value,s=f.querySelector('button[type="submit"]'),o=s.textContent;s.textContent="Saving...",s.disabled=!0;const i=document.querySelector('meta[name="csrf-token"]').getAttribute("content");fetch(`/assignments/submissions/${u}/grade`,{method:"POST",headers:{"Content-Type":"application/json","X-CSRF-TOKEN":i,Accept:"application/json"},body:JSON.stringify({grade:parseFloat(t),feedback:r})}).then(n=>{if(!n.ok)throw new Error(`HTTP error! status: ${n.status}`);return n.json()}).then(n=>{n.success?(closeGradeModal(),console.log("Grade saved successfully!"),n.data&&n.data.grade!==void 0&&n.data.max_marks!==void 0?w(u,n.data):(console.log("Grade saved! Refreshing page..."),setTimeout(()=>{window.location.reload()},1500))):console.log(n.message||"Failed to save grade")}).catch(n=>{console.error("Error saving grade:",n),console.log("Error saving grade. Please try again.")}).finally(()=>{s.textContent=o,s.disabled=!1})}});const b=a("#updateMarksForm");b&&b.addEventListener("submit",function(e){e.preventDefault();const t=a("#newMarksInput").value,r=a("#updateOption").value;if(!t||parseFloat(t)<=0){console.log("Please enter a valid marks value");return}const s=b.querySelector('button[type="submit"]'),o=s.textContent;s.textContent="Updating...",s.disabled=!0;const i=document.querySelector('meta[name="csrf-token"]').getAttribute("content"),n=window.location.pathname.split("/"),l=n[n.indexOf("assignments")+1];fetch(`/assignments/${l}/update-marks`,{method:"POST",headers:{"Content-Type":"application/json","X-CSRF-TOKEN":i,Accept:"application/json"},body:JSON.stringify({new_marks:parseFloat(t),update_option:r})}).then(d=>d.json()).then(d=>{d.success?(closeUpdateMarksModal(),console.log("Assignment marks updated successfully!"),setTimeout(()=>{window.location.reload()},1500)):console.log(d.message||"Failed to update assignment marks")}).catch(d=>{console.error("Error:",d),console.log("Error updating assignment marks. Please try again.")}).finally(()=>{s.textContent=o,s.disabled=!1})});function w(e,t){const r=c(".submission-row");let s=!1;r.forEach(o=>{const i=o.querySelector(`[onclick="gradeSubmission(${e})"]`)||o.querySelector(`[onclick*="gradeSubmission(${e})"]`);if(i){s=!0;const n=o.children[3];if(n){const l=`
            <div class="text-sm font-medium text-gray-900">
              ${t.grade}/${t.max_marks}
            </div>
            <div class="text-sm text-gray-500">
              ${t.percentage}%
            </div>
          `;n.style.opacity="0.5",setTimeout(()=>{n.innerHTML=l,n.style.opacity="1",n.style.transition="opacity 0.3s ease"},100),i.className="inline-flex items-center px-3 py-1 rounded-md text-sm font-medium transition-colors bg-green-100 text-green-800 hover:bg-green-200",i.title="Edit Grade",i.innerHTML='<i class="fas fa-edit mr-1"></i>Edit Grade',k()}}}),s||(console.log("Grade saved successfully! Refreshing page..."),setTimeout(()=>{window.location.reload()},1500))}function k(){try{const e=c(".submission-row").filter(i=>{const n=i.children[3];return n&&!n.textContent.includes("Pending")}),t=e.length,s=c(".submission-row").length-t,o=c(".bg-white.p-6.rounded-xl.shadow-sm");if(o.length>=4){const i=o[1].querySelector(".text-2xl.font-bold");i&&(i.textContent=t);const n=o[2].querySelector(".text-2xl.font-bold");n&&(n.textContent=s);let l=0;e.forEach(g=>{const y=g.children[3].textContent.match(/(\d+(?:\.\d+)?)\//);y&&(l+=parseFloat(y[1]))});const d=t>0?l/t:0,m=o[3].querySelector(".text-2xl.font-bold");m&&(m.textContent=d.toFixed(1)+"%")}}catch(e){console.error("Error updating statistics:",e)}}document.addEventListener("DOMContentLoaded",function(){const e=a("#gradeModal");e&&e.addEventListener("click",function(s){s.target===e&&closeGradeModal()});const t=a("#updateMarksModal");t&&t.addEventListener("click",function(s){s.target===t&&closeUpdateMarksModal()}),document.addEventListener("keydown",function(s){s.key==="Escape"&&(closeGradeModal(),closeUpdateMarksModal())}),console.log("🌐 Testing if submissions exist for AJAX calls...");const r=gradeButtons[0];if(r){const o=r.getAttribute("onclick").match(/gradeSubmission\((\d+)\)/);if(o){const i=o[1];console.log("� First submission ID found:",i),console.log("🌐 AJAX endpoint would be:",`/assignments/submissions/${i}/grade`)}}console.log("✅ Page initialization complete")})})();
