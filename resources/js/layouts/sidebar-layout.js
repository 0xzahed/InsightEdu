// Extracted from layouts/sidebar.blade.php
(function(){
  function qs(id){return document.getElementById(id);}  
  function initSidebar(){
    const mobileMenuBtn = qs('mobile-menu-btn');
    const sidebar = qs('sidebar');
    const sidebarOverlay = qs('sidebar-overlay');
    if(mobileMenuBtn && sidebar && sidebarOverlay){
      mobileMenuBtn.addEventListener('click', ()=>{ sidebar.classList.toggle('sidebar-hidden'); sidebarOverlay.classList.toggle('hidden'); });
      sidebarOverlay.addEventListener('click', ()=>{ sidebar.classList.add('sidebar-hidden'); sidebarOverlay.classList.add('hidden'); });
    }
    function handleResize(){
      if(!sidebar || !sidebarOverlay) return;
      if(window.innerWidth >= 1024){
        sidebar.classList.remove('sidebar-hidden');
        sidebarOverlay.classList.add('hidden');
      } else {
        sidebar.classList.add('sidebar-hidden');
      }
    }
    window.addEventListener('resize', handleResize);
    handleResize();
  }

  function initUserMenu(){
    const btn = qs('user-menu-btn');
    const menu = qs('user-menu');
    if(!btn || !menu) return;
    btn.addEventListener('click', (e)=>{ e.stopPropagation(); menu.classList.toggle('hidden'); });
    document.addEventListener('click', ()=> menu.classList.add('hidden'));
  }

  document.addEventListener('DOMContentLoaded', ()=>{ initSidebar(); initUserMenu(); });
})();
