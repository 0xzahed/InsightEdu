// assignments-create-simple.js extracted from create_simple.blade.php
(function(){
  function qs(sel){return document.querySelector(sel);}  
  function qn(name){return document.getElementsByName(name)[0];}
  function showToast(message,type){
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${type==='success'?'bg-green-500 text-white':'bg-red-500 text-white'}`;
    toast.innerHTML = `<div class="flex items-center"><i class="fas ${type==='success'?'fa-check-circle':'fa-exclamation-circle'} mr-2"></i>${message}</div>`;
    document.body.appendChild(toast); setTimeout(()=> toast.remove(), 5000);
  }

  function validateForm(){
    const required = ['course_id','title','assign_date','due_date','marks','instructions'];
    for(const f of required){ const el = qn(f); if(!el || !el.value.trim()){ showToast(`Please fill in the ${f.replace('_',' ')} field`,'error'); el?.focus(); return false; } }
    const assignDate = new Date(qn('assign_date').value); const dueDate = new Date(qn('due_date').value);
    if(dueDate <= assignDate){ showToast('Due date must be after assign date','error'); return false; }
    return true;
  }

  function submitForm(action, triggerBtn){
    const form = qs('#assignmentForm'); if(!form) return;
    const statusInput = qs('#assignmentStatus'); if(statusInput) statusInput.value = action==='publish'?'published':'draft';
    const fd = new FormData(form); fd.append('action', action);
    const submitBtn = triggerBtn; if(submitBtn){ var originalHTML = submitBtn.innerHTML; submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...'; submitBtn.disabled=true; }
    fetch(form.action,{method:'POST',body:fd,headers:{'X-Requested-With':'XMLHttpRequest'}})
      .then(r=> r.json())
      .then(data=>{ if(data.success){ showToast(data.message,'success'); if(data.redirect){ setTimeout(()=> window.location.href = data.redirect,1500); } } else { showToast(data.message||'An error occurred','error'); if(submitBtn){ submitBtn.innerHTML = originalHTML; submitBtn.disabled=false; } } })
      .catch(err=>{ console.error(err); showToast('An error occurred while saving','error'); if(submitBtn){ submitBtn.innerHTML = originalHTML; submitBtn.disabled=false; }});
  }

  window.saveDraft = function(){ submitForm('draft', event.target); };
  window.publishAssignment = function(){ if(validateForm()) submitForm('publish', event.target); };
})();
