// announcements-create.js extracted from create.blade.php
(function(){
  function qs(id){ return document.getElementById(id); }
  function init(){
    const sidebarToggle = qs('sidebarToggle');
    const sidebar = qs('sidebar');
    const sidebarOverlay = qs('sidebarOverlay');
    const profileBtn = qs('profileBtn');
    const profileMenu = qs('profileMenu');

    function toggleSidebar(){
      if(!sidebar || !sidebarOverlay) return;
      sidebar.classList.toggle('open');
      sidebarOverlay.classList.toggle('hidden');
    }

    sidebarToggle && sidebarToggle.addEventListener('click', toggleSidebar);
    sidebarOverlay && sidebarOverlay.addEventListener('click', toggleSidebar);

    if(profileBtn && profileMenu){
      profileBtn.addEventListener('click', e=>{ e.stopPropagation(); profileMenu.classList.toggle('hidden'); });
      document.addEventListener('click', ()=> profileMenu.classList.add('hidden'));
    }
  }
  document.addEventListener('DOMContentLoaded', init);
})();
