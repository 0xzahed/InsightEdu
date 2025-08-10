// Extracted from layouts/app.blade.php
(function(){
  // Mobile menu toggle
  function initMobileMenu(){
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    if(!btn || !menu) return;
    btn.addEventListener('click', ()=> menu.classList.toggle('hidden'));
  }

  // Auth back-button protection logic
  function initBackButtonProtection(){
    const root = document.body;
    if(!root || !root.dataset.authRole) return; // only run when role present
    const role = root.dataset.authRole;
    const studentDashboardUrl = root.dataset.studentDashboard;
    const instructorDashboardUrl = root.dataset.instructorDashboard;

    function redirectToDashboard(){
      if(role==='student' && studentDashboardUrl) window.location.href = studentDashboardUrl;
      else if(role==='instructor' && instructorDashboardUrl) window.location.href = instructorDashboardUrl;
    }
    function forceRedirect(){
      if(role==='student' && studentDashboardUrl) window.location.replace(studentDashboardUrl);
      else if(role==='instructor' && instructorDashboardUrl) window.location.replace(instructorDashboardUrl);
    }

    if(window.history && window.history.pushState){
      window.history.pushState('backButtonBlocked', null, '');
      window.addEventListener('popstate', (e)=>{
        if(e.state === 'backButtonBlocked'){
          window.history.pushState('backButtonBlocked', null, '');
          redirectToDashboard();
        }
      });
    }

    window.addEventListener('beforeunload', function() { return; });

    window.addEventListener('load', function(){
      if(typeof history.pushState === 'function'){
        history.pushState('sessionProtected', null, null);
        window.onpopstate = function(){
          history.pushState('sessionSecured', null, null);
            forceRedirect();
        };
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function(){
    initMobileMenu();
    initBackButtonProtection();
    // Modal functionality disabled - using normal page navigation for Create Course
  });
})();