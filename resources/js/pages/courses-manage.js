// Courses Manage page interactions extracted from Blade

(function(){
  const coursesData = Array.isArray(window.__COURSES__)? window.__COURSES__ : [];
  // Normalize students pivot date field
  coursesData.forEach(c=>{
    if(Array.isArray(c.students)){
      c.students = c.students.map(s=>({
        ...s,
        pivot: { created_at: s.pivot_created_at || s.pivot?.created_at || null }
      }));
    } else { c.students = []; }
  });

  // Utilities
  function qs(sel,ctx=document){return ctx.querySelector(sel);}  
  function qsa(sel,ctx=document){return Array.from(ctx.querySelectorAll(sel));}

  // Tabs
  window.showTab = function(tabId){
    qsa('.tab-content').forEach(t=>t.classList.add('hidden'));
    qsa('.tab-button').forEach(btn=>{btn.classList.remove('active','border-indigo-500');btn.classList.add('border-transparent','text-gray-500','hover:text-gray-700');});
    const target = qs(`#${tabId}`); if(target) target.classList.remove('hidden');
    const btn = qs(`button[onclick="showTab('${tabId}')"]`); if(btn){btn.classList.add('active','border-indigo-500');btn.classList.remove('border-transparent','text-gray-500');}
  };

  // Manage modal
  window.manageCourse = function(courseId){
    const c = coursesData.find(c=>c.id==courseId); if(!c) return;
    qs('#manageCourseTitle').textContent = c.title || '—';
    qs('#courseCode').textContent = c.code || '—';
    qs('#courseCredits').textContent = c.credits || '—';
    qs('#courseSchedule').textContent = c.schedule || '—';
    qs('#courseRoom').textContent = c.room || '—';
    qs('#coursePrerequisites').textContent = c.prerequisites || '—';
    qs('#ov_capacity').textContent = c.capacity || 0;
    qs('#ov_enrolled').textContent = (c.students||[]).length;
    qs('#ov_avg_grade').textContent = (c.avg_grade ? c.avg_grade+'%' : '0%');
    qs('#ov_attendance').textContent = (c.attendance ? c.attendance+'%' : '0%');
    const modal = qs('#manageCourseModal'); modal.classList.remove('hidden'); modal.classList.add('flex');
    showTab('overview');
    loadStudents(courseId);
  };
  window.closeManageModal = function(){ const m = qs('#manageCourseModal'); m.classList.add('hidden'); m.classList.remove('flex'); };

  // Create / Edit modals
  window.openCreateModal = function(){ const m=qs('#createCourseModal'); m.classList.remove('hidden'); m.classList.add('flex'); };
  window.closeCreateModal = function(){ const m=qs('#createCourseModal'); m.classList.add('hidden'); m.classList.remove('flex'); };

  window.openEditModal = function(button){
    const id = button.getAttribute('data-course-id');
    qs('#edit_course_id').value = id;
    qs('#edit_title').value = button.getAttribute('data-course-title') || '';
    qs('#edit_code').value = button.getAttribute('data-course-code') || '';
    qs('#edit_prerequisites').value = button.getAttribute('data-course-prerequisites') || '';
    qs('#edit_capacity').value = button.getAttribute('data-course-capacity') || '';
    qs('#edit_password').value = button.getAttribute('data-course-password') || '';
    const m = qs('#editCourseModal'); m.classList.remove('hidden'); m.classList.add('flex');
  };
  window.closeEditModal = function(){ const m=qs('#editCourseModal'); m.classList.add('hidden'); m.classList.remove('flex'); qs('#editCourseForm').reset(); };

  // Handle edit form submission
  window.handleEditSubmit = async function(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    const courseId = formData.get('course_id');
    
    try {
      const response = await fetch(`/courses/${courseId}`, {
        method: 'PUT',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          title: formData.get('title'),
          code: formData.get('code'),
          prerequisites: formData.get('prerequisites'),
          capacity: formData.get('capacity'),
          password: formData.get('password')
        })
      });

      if (response.ok) {
        const result = await response.json();
        alert('Course updated successfully!');
        closeEditModal();
        // Reload page to show updated data
        window.location.reload();
      } else {
        const error = await response.json();
        alert('Failed to update course: ' + (error.message || 'Unknown error'));
      }
    } catch (error) {
      console.error('Error updating course:', error);
      alert('Failed to update course. Please try again.');
    }
  };

  // Delete modal
  window.deleteCourse = function(courseId,title){ qs('#deleteCourseTitle').textContent = title; const m=qs('#deleteCourseModal'); m.classList.remove('hidden'); m.classList.add('flex'); };
  window.closeDeleteModal = function(){ const m=qs('#deleteCourseModal'); m.classList.add('hidden'); m.classList.remove('flex'); };

  // Students tab
  async function loadStudents(courseId){
    const list = qs('#studentsList'); const countEl = qs('#studentCount');
    list.innerHTML = '<div class="py-8 text-center text-gray-500">Loading students...</div>';
    try {
      const res = await fetch(`/courses/${courseId}/students`, {headers:{'Accept':'application/json'}});
      if(!res.ok) throw new Error('Failed');
      const data = await res.json();
      const course = coursesData.find(c=>c.id==courseId);
      if(course){ course.students = data.students || []; }
      const students = data.students || [];
      if(!students.length){
        countEl.textContent='0';
        list.innerHTML = `<div class="py-12 text-center"><i class="mb-4 text-6xl text-gray-300 fas fa-users"></i><h3 class="mb-2 text-lg font-medium text-gray-800">No Students Enrolled</h3><p class="text-gray-600">Students will appear here once they enroll in this course.</p></div>`;
        return;
      }
      countEl.textContent = students.length;
      let html = `\n<div class="overflow-hidden bg-white border border-gray-200 rounded-lg">\n <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">\n  <div class="grid grid-cols-12 gap-4 text-sm font-medium text-gray-700">\n   <div class="col-span-1">#</div><div class="col-span-3">Student Name</div><div class="col-span-2">Student ID</div><div class="col-span-3">Email</div><div class="col-span-2">Enrolled Date</div><div class="col-span-1">Actions</div>\n  </div>\n </div><div class="divide-y divide-gray-200">`;
      students.forEach((s,i)=>{ const date = s.pivot_created_at? new Date(s.pivot_created_at).toLocaleDateString(): 'N/A'; html += `\n<div class=\"px-6 py-4 student-row hover:bg-gray-50\"><div class=\"grid items-center grid-cols-12 gap-4\"><div class=\"col-span-1 text-sm text-gray-500\">${i+1}</div><div class=\"col-span-3\"><div class=\"flex items-center\"><div class=\"flex items-center justify-center w-8 h-8 mr-3 bg-indigo-600 rounded-full\"><span class=\"text-xs font-medium text-white\">${(s.first_name?.[0]||'')+(s.last_name?.[0]||'')}</span></div><div><p class=\"text-sm font-medium text-gray-900\">${s.first_name||''} ${s.last_name||''}</p></div></div></div><div class=\"col-span-2\"><span class=\"text-sm text-gray-600\">${s.user_id||'N/A'}</span></div><div class=\"col-span-3\"><span class=\"text-sm text-gray-600\">${s.email||'N/A'}</span></div><div class=\"col-span-2\"><span class=\"text-sm text-gray-500\">${date}</span></div><div class=\"col-span-1\"><div class=\"flex space-x-2\"><button onclick=\"viewStudentProfile('${s.id}')\" class=\"text-blue-600 hover:text-blue-700\" title=\"View Profile\"><i class=\"fas fa-eye\"></i></button><button onclick=\"sendEmailToStudent('${s.id}','${s.email}')\" class=\"text-green-600 hover:text-green-700\" title=\"Send Email\"><i class=\"fas fa-envelope\"></i></button><button onclick=\"removeStudent('${s.id}','${s.first_name} ${s.last_name}','${courseId}')\" class=\"text-red-600 hover:text-red-700\" title=\"Remove Student\"><i class=\"fas fa-user-minus\"></i></button></div></div></div></div>`; });
      html += '</div></div>'; list.innerHTML = html;
    } catch(e){
      list.innerHTML = '<div class="py-8 text-center text-red-500">Failed to load students</div>';
    }
  }
  window.viewStudents = function(id){ manageCourse(id); showTab('students'); };
  window.exportStudentList = function(){ alert('Exporting student list to CSV/Excel...'); };
  window.sendEmailToStudents = function(){ alert('Opening email composer...'); };
  window.viewStudentProfile = function(id){ alert(`Opening student profile for ID: ${id}`); };
  window.sendEmailToStudent = function(id,email){ alert(`Opening email composer for ${email}`); };
  window.removeStudent = async function(studentId,name,courseId){
    if(!confirm(`Remove ${name}?`)) return;
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    try {
      const res = await fetch(`/courses/${courseId}/students/${studentId}`, {method:'DELETE', headers:{'X-CSRF-TOKEN':token,'Accept':'application/json'}});
      if(!res.ok){ throw new Error('Failed'); }
      const course = coursesData.find(c=>c.id==courseId);
      if(course){ course.students = course.students.filter(s=> s.id != studentId); }
      loadStudents(courseId);
    } catch(e){ alert('Failed to remove student'); }
  };

  // Filter courses
  window.filterCourses = function(status){
    const cards = qsa('.course-card');
    const btns = qsa('.filter-btn');
    btns.forEach(b=>{b.classList.remove('bg-indigo-600','text-white'); b.classList.add('bg-gray-100','text-gray-700','hover:bg-gray-200');});
    const activeBtn = qs(`button[onclick="filterCourses('${status}')"]`); if(activeBtn){activeBtn.classList.add('bg-indigo-600','text-white'); activeBtn.classList.remove('bg-gray-100','text-gray-700');}
    cards.forEach(c=>{ c.style.display = (status==='all'|| c.classList.contains(`status-${status}`))? '' : 'none'; });
  };

  // Sidebar/profile
  function initLayout(){
    const sidebarToggle = qs('#sidebarToggle');
    const sidebar = qs('#sidebar');
    const overlay = qs('#sidebarOverlay');
    const profileBtn = qs('#profileBtn');
    const profileMenu = qs('#profileMenu');
    if(sidebarToggle && sidebar && overlay){
      sidebarToggle.addEventListener('click', ()=>{ sidebar.classList.toggle('-translate-x-full'); overlay.classList.toggle('hidden'); });
      overlay.addEventListener('click', ()=>{ sidebar.classList.add('-translate-x-full'); overlay.classList.add('hidden'); });
    }
    if(profileBtn && profileMenu){
      profileBtn.addEventListener('click', e=>{ e.stopPropagation(); profileMenu.classList.toggle('hidden'); });
      document.addEventListener('click', ()=> profileMenu.classList.add('hidden'));
      profileMenu.addEventListener('click', e=> e.stopPropagation());
    }
    qsa('.nav-item').forEach(item=>{
      item.addEventListener('click', function(e){
        if(this.getAttribute('href')==='#'){ e.preventDefault(); qsa('.nav-item').forEach(n=>{n.classList.remove('active','bg-purple-100','text-purple-700'); n.classList.add('text-gray-600');}); this.classList.add('active','bg-purple-100','text-purple-700'); this.classList.remove('text-gray-600'); }
        if(window.innerWidth < 1024){ sidebar?.classList.add('-translate-x-full'); overlay?.classList.add('hidden'); }
      });
    });
  }

  function initSearches(){
    const studentSearch = qs('#studentSearch');
    if(studentSearch){ studentSearch.addEventListener('input', e=>{ const term = e.target.value.toLowerCase(); qsa('.student-row').forEach(r=>{ r.style.display = r.textContent.toLowerCase().includes(term)? '' : 'none'; }); }); }
    const courseSearch = qs('#courseSearch');
    if(courseSearch){ courseSearch.addEventListener('input', e=>{ const term = e.target.value.toLowerCase(); qsa('.course-card').forEach(card=>{ card.style.display = card.textContent.toLowerCase().includes(term)? '' : 'none'; }); }); }
  }

  function initCardsAnimation(){ qsa('.course-card').forEach((card,i)=> setTimeout(()=> card.classList.add('fade-in'), i*100)); }

  document.addEventListener('DOMContentLoaded', ()=>{
  initLayout();
    initSearches();
    initCardsAnimation();
    // Root dataset (placed on #coursesManageRoot)
    const root = qs('#coursesManageRoot');
    if(root){
      const openId = root.dataset.openEditModal;
      if(openId){ const btn = qs(`button[data-course-id="${openId}"]`); if(btn) openEditModal(btn); }
      // Auto open create modal if data-open-create flag present
      if(root.dataset.openCreate === '1'){ openCreateModal(); }
    }
    // Fallback: check URL param (?create=1)
    const params = new URLSearchParams(window.location.search);
    if(params.get('create') === '1'){ openCreateModal(); }
    // If already on manage page, intercept sidebar Create Course link to open modal instantly
    const createSidebarLink = qs('#createCourseSidebarLink');
    if(createSidebarLink){
      createSidebarLink.addEventListener('click', e=>{
        const onManagePage = window.location.pathname.match(/courses\/manage/);
        const wantsModal = createSidebarLink.hasAttribute('data-open-create');
        if(onManagePage && wantsModal){
          e.preventDefault();
          openCreateModal();
          return;
        }
        if(!onManagePage){
          // Ensure ?create=1 so auto opens after navigation
            try {
              const url = new URL(createSidebarLink.href, window.location.origin);
              if(!url.searchParams.get('create')){ url.searchParams.set('create','1'); createSidebarLink.href = url.toString(); }
            } catch(_) {}
        }
      });
    }
  });
})();