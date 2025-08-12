// logout.js
// Clear session storage and cookies on logout
(function() {
    'use strict';
    
    // Function to clear all authentication data
    function clearAuthData() {
        // Clear session storage
        if (typeof(Storage) !== "undefined") {
            sessionStorage.removeItem('auth_active');
            sessionStorage.removeItem('user_role');
            sessionStorage.clear(); // Clear all session storage
        }
        
        // Clear local storage auth data
        if (typeof(Storage) !== "undefined") {
            localStorage.removeItem('user_authenticated');
            localStorage.removeItem('user_role');
        }
        
        // Clear browser cache
        if ('caches' in window) {
            caches.keys().then(function(names) {
                for (let name of names) {
                    caches.delete(name);
                }
            });
        }
    }
    
    // Handle logout links
    function initLogoutHandlers() {
        const logoutLinks = document.querySelectorAll('a[href*="logout"], form[action*="logout"]');
        
        logoutLinks.forEach(element => {
            element.addEventListener('click', function(e) {
                // Clear auth data immediately
                clearAuthData();
                
                // Add small delay to ensure data is cleared
                setTimeout(() => {
                    // Clear browser history
                    if (window.history && window.history.replaceState) {
                        window.history.replaceState(null, null, '/login');
                    }
                }, 100);
            });
        });
    }
    
    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initLogoutHandlers);
    } else {
        initLogoutHandlers();
    }
    
    // Expose for manual calls
    window.LogoutHandler = {
        clearAuthData: clearAuthData,
        initLogoutHandlers: initLogoutHandlers
    };
})();
