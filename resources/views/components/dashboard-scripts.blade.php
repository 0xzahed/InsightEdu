<!-- Minimal JavaScript for UI Interactions Only -->
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Enhanced Mobile Sidebar Toggle
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const closeSidebar = document.getElementById('closeSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            if (sidebar) {
                sidebar.classList.remove('-translate-x-full');
                if (sidebarOverlay) sidebarOverlay.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; // Prevent background scroll
            }
        }

        function closeSidebarFunc() {
            if (sidebar) {
                sidebar.classList.add('-translate-x-full');
                if (sidebarOverlay) sidebarOverlay.classList.add('hidden');
                document.body.style.overflow = ''; // Restore background scroll
            }
        }

        // Toggle sidebar
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                if (sidebar.classList.contains('-translate-x-full')) {
                    openSidebar();
                } else {
                    closeSidebarFunc();
                }
            });
        }

        // Close sidebar with close button
        if (closeSidebar) {
            closeSidebar.addEventListener('click', closeSidebarFunc);
        }

        // Close sidebar with overlay click
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', closeSidebarFunc);
        }

        // Close sidebar on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && window.innerWidth < 1024) {
                closeSidebarFunc();
            }
        });

        // Handle window resize
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                sidebar.classList.remove('-translate-x-full');
                if (sidebarOverlay) sidebarOverlay.classList.add('hidden');
                document.body.style.overflow = '';
            } else {
                closeSidebarFunc();
            }
        });

        // Prevent scrolling issues on mobile
        if (sidebar) {
            sidebar.addEventListener('touchstart', function(e) {
                if (e.touches.length === 1) {
                    const touch = e.touches[0];
                    sidebar.dataset.startY = touch.clientY;
                }
            });

            sidebar.addEventListener('touchmove', function(e) {
                if (e.touches.length === 1) {
                    const touch = e.touches[0];
                    const startY = parseFloat(sidebar.dataset.startY || 0);
                    const deltaY = touch.clientY - startY;

                    // Allow scrolling within sidebar content
                    const scrollTop = sidebar.scrollTop;
                    const scrollHeight = sidebar.scrollHeight;
                    const clientHeight = sidebar.clientHeight;

                    if ((deltaY > 0 && scrollTop === 0) ||
                        (deltaY < 0 && scrollTop + clientHeight >= scrollHeight)) {
                        e.preventDefault(); // Prevent overscroll
                    }
                }
            });
        }

        // Generic Dropdown Handler (Notifications, Profile, etc.)
        const dropdownTriggers = document.querySelectorAll('[data-dropdown-toggle]');

        dropdownTriggers.forEach(trigger => {
            const targetId = trigger.getAttribute('data-dropdown-toggle');
            const dropdown = document.getElementById(targetId);

            if (dropdown) {
                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();

                    // Close other dropdowns
                    dropdownTriggers.forEach(otherTrigger => {
                        const otherId = otherTrigger.getAttribute('data-dropdown-toggle');
                        const otherDropdown = document.getElementById(otherId);
                        if (otherDropdown && otherId !== targetId) {
                            otherDropdown.classList.add('hidden');
                        }
                    });

                    // Toggle current dropdown
                    dropdown.classList.toggle('hidden');
                });
            }
        });

        // Close all dropdowns when clicking outside
        document.addEventListener('click', () => {
            dropdownTriggers.forEach(trigger => {
                const targetId = trigger.getAttribute('data-dropdown-toggle');
                const dropdown = document.getElementById(targetId);
                if (dropdown) {
                    dropdown.classList.add('hidden');
                }
            });
        });

        // Prevent dropdown close when clicking inside dropdown
        document.querySelectorAll('[id$="-dropdown"]').forEach(dropdown => {
            dropdown.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        });

        // Form Loading States (Optional - for better UX)
        const formsWithLoading = document.querySelectorAll('form[data-loading]');
        formsWithLoading.forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    const originalText = submitBtn.innerHTML;
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
                }
            });
        });

        // Auto-hide Alert Messages (Flash Messages)
        const dismissibleAlerts = document.querySelectorAll('.alert-dismissible, .flash-message');
        dismissibleAlerts.forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.parentNode.removeChild(alert);
                    }
                }, 500);
            }, 5000); // 5 seconds
        });

        // ESC key functionality
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                // Close all dropdowns
                dropdownTriggers.forEach(trigger => {
                    const targetId = trigger.getAttribute('data-dropdown-toggle');
                    const dropdown = document.getElementById(targetId);
                    if (dropdown) {
                        dropdown.classList.add('hidden');
                    }
                });
            }
        });

        // Basic confirmation for delete actions
        const deleteButtons = document.querySelectorAll('[data-confirm-delete]');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                const message = this.getAttribute('data-confirm-delete') || 'Are you sure you want to delete this item?';
                if (!confirm(message)) {
                    e.preventDefault();
                    return false;
                }
            });
        });

        // Simple console log for debugging
        console.log('🎓 InsightEdu Dashboard Loaded');
    });
</script>