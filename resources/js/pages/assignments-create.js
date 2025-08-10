// assignments-create.js extracted from assignments/create.blade.php
(function(){
  function qs(sel){return document.querySelector(sel);}  
  function qn(name){return document.getElementsByName(name)[0];}
  function toast(message,type){
    const el=document.createElement('div');
    el.className=`fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${type==='success'?'bg-green-500 text-white':'bg-red-500 text-white'}`;
    el.innerHTML=`<div class="flex items-center"><i class='fas ${type==='success'?'fa-check-circle':'fa-exclamation-circle'} mr-2'></i>${message}</div>`;
    document.body.appendChild(el); setTimeout(()=>el.remove(),5000);
  }
  function validate(){
    const required=['course_id','title','assign_date','due_date','instructions'];
    for(const f of required){ const el=qn(f); if(!el||!el.value.trim()){ toast(`Please fill in the ${f.replace('_',' ')} field`,'error'); el?.focus(); return false; } }
    const assignDate=new Date(qn('assign_date').value); const dueDate=new Date(qn('due_date').value); if(dueDate<=assignDate){ toast('Due date must be after assign date','error'); return false; }
    return true;
  }
  function submit(action, trigger){
    const form=qs('#assignmentForm'); if(!form) return; const statusInput=qs('#assignmentStatus'); if(statusInput) statusInput.value = action==='publish'?'published':'draft';
    const fd=new FormData(form); fd.append('action',action);
    let btn=trigger; if(btn){ var orig=btn.innerHTML; btn.innerHTML='<i class="fas fa-spinner fa-spin mr-2"></i>Saving...'; btn.disabled=true; }
    fetch(form.action,{method:'POST',body:fd,headers:{'X-Requested-With':'XMLHttpRequest'}})
      .then(r=> r.json())
      .then(data=>{ if(data.success){ toast(data.message,'success'); if(data.redirect){ setTimeout(()=> window.location.href=data.redirect,1500); } } else { if(data.errors){ const msgs=[]; for(const k in data.errors){ msgs.push(...data.errors[k]); } toast(msgs.join(', '),'error'); } else { toast(data.message||'An error occurred','error'); } if(btn){ btn.innerHTML=orig; btn.disabled=false; } } })
      .catch(err=>{ console.error(err); toast('An error occurred while saving','error'); if(btn){ btn.innerHTML=orig; btn.disabled=false; } });
  }
  window.saveDraft = function(){ submit('draft', event.target); };
  window.publishAssignment = function(){ if(validate()) submit('publish', event.target); };
})();
