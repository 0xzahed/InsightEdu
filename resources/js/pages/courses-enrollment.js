// Course Enrollment Page UI interactions (extracted)
(function(){
  let currentCourseId = '';
  let enrollmentInProgress = false;
  let courseDetails = window.courseDetailsData || {};
  if(Object.keys(courseDetails).length === 0){
    const jsonEl = document.getElementById('courseDetailsData');
    if(jsonEl){
      try { courseDetails = JSON.parse(jsonEl.textContent || '{}'); }
      catch(e){ console.warn('Failed to parse courseDetailsData JSON', e); }
    }
  }

  function getCsrf(){ const meta=document.querySelector('meta[name="csrf-token"]'); return meta?meta.getAttribute('content'):''; }

  window.filterCourses = function(status){
    const cards = document.querySelectorAll('.course-card');
    const tabs = document.querySelectorAll('.filter-tab');
    tabs.forEach(tab=>{ tab.classList.remove('active'); tab.classList.add('text-gray-600','hover:bg-gray-100'); });
    if(window.event?.target){ const tgt=window.event.target; tgt.classList.add('active'); tgt.classList.remove('text-gray-600','hover:bg-gray-100'); }
    cards.forEach(card=>{
      const seatsText = card.querySelector('.text-2xl')?.textContent || '0';
      const availableSeats = parseInt(seatsText) || 0;
      let show=false;
      if(status==='all') show=true; else if(status==='available') show=availableSeats>10; else if(status==='limited') show=availableSeats>0 && availableSeats<=10; else if(status==='full') show=availableSeats<=0;
      card.style.display = show? 'block':'none';
      if(show) card.classList.add('fade-in');
    });
  };

  document.getElementById('searchInput')?.addEventListener('input', e=>{
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('.course-card').forEach(card=>{
      const title = card.querySelector('h3')?.textContent.toLowerCase() || '';
      const code = card.querySelector('.text-gray-600')?.textContent.toLowerCase() || '';
      card.style.display = (title.includes(term)||code.includes(term))? 'block':'none';
    });
  });

  document.getElementById('departmentFilter')?.addEventListener('change', e=>{
    const dept = e.target.value;
    document.querySelectorAll('.course-card').forEach(card=>{
      card.style.display = (!dept || card.dataset.department===dept)? 'block':'none';
    });
  });

  window.showCourseDetails = function(courseId){
    const course = courseDetails[courseId];
    const modalContent = document.getElementById('modalContent');
    if(!modalContent) return;
    if(!course){ modalContent.innerHTML = '<p class="text-gray-600">Course details not available.</p>'; }
    else {
      modalContent.innerHTML = `
        <div class="space-y-6">
          <div>
            <h4 class="font-semibold text-gray-800 mb-2">${course.title}</h4>
            <p class="text-gray-600">${course.course_code} • ${course.credits} Credits • ${course.instructor_name || 'Instructor TBA'}</p>
          </div>
          <div>
            <h5 class="font-medium text-gray-800 mb-2">Description</h5>
            <p class="text-gray-600">${course.description || 'No description available.'}</p>
          </div>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div><h5 class="font-medium text-gray-800">Schedule</h5><p class="text-gray-600">${course.schedule || 'TBA'}</p></div>
            <div><h5 class="font-medium text-gray-800">Room</h5><p class="text-gray-600">${course.room || 'TBA'}</p></div>
            <div><h5 class="font-medium text-gray-800">Prerequisites</h5><p class="text-gray-600">${course.prerequisites || 'None'}</p></div>
            <div><h5 class="font-medium text-gray-800">Capacity</h5><p class="text-gray-600">${course.max_capacity || 'TBA'} students</p></div>
          </div>
        </div>`;
    }
    document.getElementById('courseModal').style.display='flex';
  };

  window.enrollCourse = function(courseId){
    currentCourseId = courseId;
    let courseTitle='this course';
    let hasPassword=false;
    document.querySelectorAll('.course-card').forEach(card=>{
      const btn = card.querySelector(`button[onclick*="${courseId}"]`);
      if(btn){ courseTitle = card.querySelector('h3')?.textContent || courseTitle; hasPassword = card.dataset.hasPassword==='true'; }
    });
    document.getElementById('enrollMessage').textContent = `Are you sure you want to enroll in ${courseTitle}?`;
    const passwordSection = document.getElementById('passwordSection');
    if(hasPassword){ passwordSection.classList.remove('hidden'); document.getElementById('coursePassword').value=''; document.getElementById('coursePassword').focus(); }
    else passwordSection.classList.add('hidden');
    document.getElementById('enrollModal').style.display='flex';
  };

  window.confirmEnrollment = function(){
    if(enrollmentInProgress) return; enrollmentInProgress = true;
    const button = document.querySelector('#enrollModal button:last-child');
    const original = button.innerHTML; button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Enrolling...'; button.disabled=true;
    const password = document.getElementById('coursePassword').value;
    fetch(`/courses/${currentCourseId}/enroll`, { method:'POST', headers:{ 'Content-Type':'application/json','X-CSRF-TOKEN':getCsrf(),'Accept':'application/json' }, body: JSON.stringify({ password }) })
      .then(r=>r.text().then(t=>{ try{return JSON.parse(t);}catch(e){ throw new Error('Invalid JSON: '+t.substring(0,120)); } }))
      .then(data=>{ if(data.success){ closeEnrollModal(); showSuccessModal(data.message, data.redirect); } else { alert(data.error||data.message||'Enrollment failed'); button.innerHTML=original; button.disabled=false; enrollmentInProgress=false; } })
      .catch(err=>{ alert('Error: '+err.message); button.innerHTML=original; button.disabled=false; enrollmentInProgress=false; });
  };

  window.closeModal = function(){ const m=document.getElementById('courseModal'); if(m) m.style.display='none'; };
  window.closeEnrollModal = function(){ const m=document.getElementById('enrollModal'); if(m){ m.style.display='none'; document.getElementById('passwordSection').classList.add('hidden'); document.getElementById('coursePassword').value=''; currentCourseId=''; } };
  let redirectUrl='';
  window.showSuccessModal = function(message, redirect){ document.getElementById('successMessage').textContent=message; redirectUrl=redirect; document.getElementById('successModal').style.display='flex'; };
  window.redirectToMyCourses = function(){ window.location.href = redirectUrl || '/student/my-courses'; };

  document.addEventListener('DOMContentLoaded', ()=>{
    document.querySelectorAll('.course-card').forEach((card,i)=> setTimeout(()=> card.classList.add('fade-in'), i*100));
  });
})();
