// Shared dashboard UI (only presentation & interaction)
// All business/data logic should remain in PHP backend.

(function initDashboardUI() {
  document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const closeSidebarButton = document.getElementById('closeSidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function showSidebar() {
      if (!sidebar) return;
      sidebar.classList.remove('-translate-x-full');
      sidebarOverlay?.classList.remove('hidden');
      document.body.style.overflow = 'hidden';
    }

    function hideSidebar() {
      if (!sidebar) return;
      sidebar.classList.add('-translate-x-full');
      sidebarOverlay?.classList.add('hidden');
      document.body.style.overflow = '';
    }

    function handleSidebarToggleClick(e) {
      e.stopPropagation();
      if (sidebar?.classList.contains('-translate-x-full')) {
        showSidebar();
      } else {
        hideSidebar();
      }
    }

    function handleEscapeKey(e) {
      if (e.key === 'Escape' && window.innerWidth < 1024) hideSidebar();
    }

    function handleWindowResize() {
      if (window.innerWidth >= 1024) {
        sidebar?.classList.remove('-translate-x-full');
        sidebarOverlay?.classList.add('hidden');
        document.body.style.overflow = '';
      } else {
        hideSidebar();
      }
    }

    function enableSidebarTouchScrollLock() {
      if (!sidebar) return;
      sidebar.addEventListener('touchstart', e => {
        if (e.touches.length === 1) sidebar.dataset.startY = String(e.touches[0].clientY);
      });
      sidebar.addEventListener('touchmove', e => {
        if (e.touches.length !== 1) return;
        const touch = e.touches[0];
        const startY = parseFloat(sidebar.dataset.startY || '0');
        const deltaY = touch.clientY - startY;
        const { scrollTop, scrollHeight, clientHeight } = sidebar;
        const atTop = deltaY > 0 && scrollTop === 0;
        const atBottom = deltaY < 0 && scrollTop + clientHeight >= scrollHeight;
        if (atTop || atBottom) e.preventDefault();
      });
    }

    function initSidebarInteractions() {
      sidebarToggle?.addEventListener('click', handleSidebarToggleClick);
      closeSidebarButton?.addEventListener('click', hideSidebar);
      sidebarOverlay?.addEventListener('click', hideSidebar);
      document.addEventListener('keydown', handleEscapeKey);
      window.addEventListener('resize', handleWindowResize);
      enableSidebarTouchScrollLock();
    }

    function initDropdownMenus() {
      const triggers = document.querySelectorAll('[data-dropdown-toggle]');
      triggers.forEach(trigger => {
        const targetId = trigger.getAttribute('data-dropdown-toggle');
        const dropdown = targetId ? document.getElementById(targetId) : null;
        if (!dropdown) return;
        trigger.addEventListener('click', e => {
          e.stopPropagation();
          // Close others
          triggers.forEach(other => {
            const otherId = other.getAttribute('data-dropdown-toggle');
            if (otherId && otherId !== targetId) {
              document.getElementById(otherId)?.classList.add('hidden');
            }
          });
          dropdown.classList.toggle('hidden');
        });
      });
      // Outside click closes all
      document.addEventListener('click', () => {
        triggers.forEach(t => {
          const id = t.getAttribute('data-dropdown-toggle');
          id && document.getElementById(id)?.classList.add('hidden');
        });
      });
      // Stop propagation inside dropdowns
      document.querySelectorAll('[id$="-dropdown"]').forEach(d => {
        d.addEventListener('click', e => e.stopPropagation());
      });
      // ESC key close
      document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
          triggers.forEach(t => {
            const id = t.getAttribute('data-dropdown-toggle');
            id && document.getElementById(id)?.classList.add('hidden');
          });
        }
      });
    }

    function initSubmittingStateOnForms() {
      document.querySelectorAll('form[data-loading]').forEach(form => {
        form.addEventListener('submit', () => {
          const btn = form.querySelector('button[type="submit"]');
          if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
          }
        });
      });
    }

    function initAutoHideFlashMessages() {
      document.querySelectorAll('.alert-dismissible, .flash-message').forEach(msg => {
        setTimeout(() => {
          msg.style.transition = 'opacity .5s ease-out';
          msg.style.opacity = '0';
          setTimeout(() => msg.parentNode && msg.parentNode.removeChild(msg), 500);
        }, 5000);
      });
    }

    // Initialize all UI modules
    initSidebarInteractions();
    initDropdownMenus();
    initSubmittingStateOnForms();
    initAutoHideFlashMessages();


    // Expose for debugging / future extension
    window.DashboardUI = {
      showSidebar,
      hideSidebar,
      initSidebarInteractions,
      initDropdownMenus,
      initSubmittingStateOnForms,
      initAutoHideFlashMessages
    };
  });
})();
