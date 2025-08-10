(function(){let s=0;function t(n){return document.getElementById(n)}function r(){var i;const n=(i=t("examType"))==null?void 0:i.value,e={mcq:t("mcqSection"),file:t("fileSection"),text:t("textSection")};Object.values(e).forEach(o=>o&&o.classList.add("hidden")),n&&e[n]&&e[n].classList.remove("hidden")}window.toggleExamType=r;function d(){s++;const n=t("mcqQuestions");if(!n)return;const e=s,i=`
<div class="border border-gray-200 rounded-lg p-4" id="question-${e}">
 <div class="flex justify-between items-center mb-4">
  <h4 class="font-medium text-gray-800">Question ${e}</h4>
  <button type="button" onclick="removeQuestion(${e})" class="text-red-500 hover:text-red-700"><i class="fas fa-trash"></i></button>
 </div>
 <div class="space-y-4">
  <div>
   <label class="block text-sm font-medium text-gray-700 mb-2">Question Text</label>
   <textarea name="questions[${e}][question]" rows="2" placeholder="Enter your question..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required></textarea>
  </div>
  <div>
   <label class="block text-sm font-medium text-gray-700 mb-2">Points</label>
   <input type="number" name="questions[${e}][points]" value="5" min="1" class="w-20 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500">
  </div>
  <div>
   <label class="block text-sm font-medium text-gray-700 mb-2">Answer Options</label>
   <div class="space-y-2" id="options-${e}">
    ${[0,1,2,3].map(o=>`<div class="flex items-center space-x-2">
     <input type="radio" name="questions[${e}][correct]" value="${o}" ${o<2?"required":""}>
     <input type="text" name="questions[${e}][options][${o}]" placeholder="Option ${String.fromCharCode(65+o)}" class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" ${o<2?"required":""}>
    </div>`).join("")}
   </div>
   <p class="text-sm text-gray-500 mt-1">Select the radio button next to the correct answer</p>
  </div>
 </div>
</div>`;n.insertAdjacentHTML("beforeend",i)}window.addMCQQuestion=d;function c(n){const e=t(`question-${n}`);e&&e.remove()}window.removeQuestion=c;function a(){const n=t("useGoogleDrive"),e=t("googleDriveSection");!n||!e||n.addEventListener("change",()=>{e.classList.toggle("hidden",!n.checked)})}function l(){const n=t("examType");n&&n.addEventListener("change",()=>{var e;r(),n.value==="mcq"&&((e=t("mcqQuestions"))==null?void 0:e.children.length)===0&&d()})}document.addEventListener("DOMContentLoaded",()=>{a(),l()})})();
