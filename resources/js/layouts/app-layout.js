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
    const meta = document.querySelector('meta[name="user-authenticated"]');
    const isAuthenticated = meta && meta.content === 'true';
    const authRole = root.dataset.authRole || (meta && meta.getAttribute('data-role'));
    
    // Only run if user is authenticated
    if (!authRole && !isAuthenticated) return;
    
    const role = authRole || meta.getAttribute('data-role');
    const studentDashboardUrl = root.dataset.studentDashboard || '/dashboard';
    const instructorDashboardUrl = root.dataset.instructorDashboard || '/instructor/dashboard';

    function redirectToDashboard(){
      if(role==='student') window.location.href = studentDashboardUrl;
      else if(role==='instructor') window.location.href = instructorDashboardUrl;
    }
    
    function forceRedirect(){
      if(role==='student') window.location.replace(studentDashboardUrl);
      else if(role==='instructor') window.location.replace(instructorDashboardUrl);
    }

    // Advanced back button protection
    if(window.history && window.history.pushState){
      // Clear browser cache for authenticated pages
      if ('caches' in window) {
        caches.keys().then(function(names) {
          for (let name of names) caches.delete(name);
        });
      }
      
      // Prevent browser back navigation
      window.history.pushState('preventBack', null, '');
      
      // Remove existing popstate listeners to prevent duplicates
      window.removeEventListener('popstate', window.backButtonHandler);
      
      window.backButtonHandler = function(e) {
        window.history.pushState('preventBack', null, '');
        forceRedirect();
      };
      
      window.addEventListener('popstate', window.backButtonHandler);
      
      // Additional protection for page reload/refresh
      window.addEventListener('beforeunload', function(e) {
        // Clear any cached auth state
        if (typeof(Storage) !== "undefined") {
          sessionStorage.setItem('auth_active', 'true');
          sessionStorage.setItem('user_role', role);
        }
      });
      
      // Check auth state on page load
      window.addEventListener('load', function() {
        if (typeof(Storage) !== "undefined") {
          const authActive = sessionStorage.getItem('auth_active');
          const userRole = sessionStorage.getItem('user_role');
          
          if (authActive === 'true' && userRole && window.location.pathname.includes('/login')) {
            forceRedirect();
          }
        }
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function(){
    initMobileMenu();
    initBackButtonProtection();
    // Modal functionality disabled - using normal page navigation for Create Course
  });
})();