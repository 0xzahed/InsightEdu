<!-- Enhanced Responsive Notification Popup Component -->
<div id="notification-popup" class="notification-popup hidden fixed top-4 right-4 md:top-6 md:right-6 z-50 max-w-sm w-full mx-4 md:mx-0">
    <div class="notification-content bg-white rounded-xl shadow-2xl border border-gray-100 p-4 transform transition-all duration-300 ease-out">
        <div class="flex items-start">
            <div class="notification-icon flex-shrink-0">
                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                    <i class="fas fa-info-circle text-blue-600 text-sm"></i>
                </div>
            </div>
            <div class="notification-body ml-3 flex-1 min-w-0">
                <p class="notification-message text-sm font-semibold text-gray-900 truncate">
                    Notification message will appear here
                </p>
                <p class="notification-time text-xs text-gray-500 mt-1">
                    Just now
                </p>
            </div>
            <button class="notification-close flex-shrink-0 ml-3 p-1 rounded-full hover:bg-gray-100 transition-colors duration-200">
                <i class="fas fa-times text-gray-400 hover:text-gray-600 text-xs"></i>
            </button>
        </div>
    </div>
</div>

<!-- Enhanced Toast Notification Container -->
<div id="toast-container" class="fixed top-4 right-4 md:top-6 md:right-6 z-50 space-y-3 max-w-sm w-full mx-4 md:mx-0">
    <!-- Toast notifications will be dynamically inserted here -->
</div>

<style>
    /* Enhanced Responsive Notification Styles */
    .notification-popup {
        animation: slideInRight 0.3s ease-out;
    }

    .notification-popup.hiding {
        animation: slideOutRight 0.3s ease-in;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }

        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    /* Toast specific animations */
    .toast-slide-in {
        animation: toastSlideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .toast-slide-out {
        animation: toastSlideOut 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes toastSlideIn {
        from {
            transform: translateX(100%) scale(0.9);
            opacity: 0;
        }

        to {
            transform: translateX(0) scale(1);
            opacity: 1;
        }
    }

    @keyframes toastSlideOut {
        from {
            transform: translateX(0) scale(1);
            opacity: 1;
        }

        to {
            transform: translateX(100%) scale(0.9);
            opacity: 0;
        }
    }

    /* Mobile responsive adjustments */
    @media (max-width: 640px) {

        #toast-container,
        #notification-popup {
            left: 1rem;
            right: 1rem;
            max-width: none;
            width: auto;
        }

        .notification-content {
            padding: 1rem;
        }

        .notification-message {
            font-size: 0.875rem;
        }
    }

    /* Toast type specific styles */
    .toast-success {
        border-left: 4px solid #10b981;
    }

    .toast-error {
        border-left: 4px solid #ef4444;
    }

    .toast-warning {
        border-left: 4px solid #f59e0b;
    }

    .toast-info {
        border-left: 4px solid #3b82f6;
    }
</style>

<script>
    // Enhanced Responsive Notification System
    class NotificationManager {
        constructor() {
            this.container = document.getElementById('toast-container');
            this.popup = document.getElementById('notification-popup');
            this.isMobile = window.innerWidth <= 640;

            // Listen for window resize
            window.addEventListener('resize', () => {
                this.isMobile = window.innerWidth <= 640;
            });
        }

        // Show enhanced toast notification
        showToast(message, type = 'info', duration = 5000) {
            const toast = this.createToast(message, type);
            this.container.appendChild(toast);

            // Add slide-in animation
            setTimeout(() => {
                toast.classList.add('toast-slide-in');
            }, 10);

            // Auto remove after duration
            setTimeout(() => {
                this.removeToast(toast);
            }, duration);

            return toast;
        }

        // Create enhanced toast element
        createToast(message, type) {
            const toast = document.createElement('div');
            toast.className = `toast-notification transform transition-all duration-300 ease-in-out translate-x-full opacity-0`;

            const typeClasses = {
                success: 'bg-green-500 border-green-600',
                error: 'bg-red-500 border-red-600',
                warning: 'bg-yellow-500 border-yellow-600',
                info: 'bg-blue-500 border-blue-600'
            };

            const icons = {
                success: 'fa-check-circle',
                error: 'fa-exclamation-circle',
                warning: 'fa-exclamation-triangle',
                info: 'fa-info-circle'
            };

            toast.innerHTML = `
            <div class="flex items-center p-4 text-white rounded-lg shadow-lg border-l-4 ${typeClasses[type] || typeClasses.info} max-w-sm">
                <div class="flex-shrink-0">
                    <i class="fas ${icons[type] || icons.info} text-lg"></i>
                </div>
                <div class="ml-3 flex-1">
                    <p class="text-sm font-medium">${message}</p>
                </div>
                <button class="toast-close flex-shrink-0 ml-3 hover:opacity-75">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;

            // Add close functionality
            const closeBtn = toast.querySelector('.toast-close');
            closeBtn.addEventListener('click', () => {
                this.removeToast(toast);
            });

            // Animate in
            setTimeout(() => {
                toast.classList.remove('translate-x-full', 'opacity-0');
            }, 100);

            return toast;
        }

        // Remove toast with animation
        removeToast(toast) {
            toast.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 300);
        }

        // Show popup notification
        showPopup(message, type = 'info', duration = 5000) {
            if (!this.popup) return;

            const icon = this.popup.querySelector('.notification-icon i');
            const messageEl = this.popup.querySelector('.notification-message');
            const timeEl = this.popup.querySelector('.notification-time');
            const closeBtn = this.popup.querySelector('.notification-close');

            // Set icon based on type
            const iconClasses = {
                success: 'fa-check-circle text-green-500',
                error: 'fa-exclamation-circle text-red-500',
                warning: 'fa-exclamation-triangle text-yellow-500',
                info: 'fa-info-circle text-blue-500'
            };

            icon.className = `fas ${iconClasses[type] || iconClasses.info}`;
            messageEl.textContent = message;
            timeEl.textContent = 'Just now';

            // Show popup
            this.popup.classList.remove('hidden');

            // Close button functionality
            closeBtn.onclick = () => {
                this.popup.classList.add('hidden');
            };

            // Auto hide
            setTimeout(() => {
                this.popup.classList.add('hidden');
            }, duration);
        }

        // Clear all notifications
        clearAll() {
            if (this.container) {
                this.container.innerHTML = '';
            }
            if (this.popup) {
                this.popup.classList.add('hidden');
            }
        }
    }

    // Initialize notification manager
    const notificationManager = new NotificationManager();

    // Global notification functions
    window.showNotification = function(message, type = 'info', duration = 5000) {
        return notificationManager.showToast(message, type, duration);
    };

    window.showSuccessNotification = function(message, duration = 5000) {
        return notificationManager.showToast(message, 'success', duration);
    };

    window.showErrorNotification = function(message, duration = 5000) {
        return notificationManager.showToast(message, 'error', duration);
    };

    window.showWarningNotification = function(message, duration = 5000) {
        return notificationManager.showToast(message, 'warning', duration);
    };

    window.showInfoNotification = function(message, duration = 5000) {
        return notificationManager.showToast(message, 'info', duration);
    };

    // Handle Laravel session flash messages
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
        showSuccessNotification(@json(session('success')));
        @endif

        @if(session('error'))
        showErrorNotification(@json(session('error')));
        @endif

        @if(session('warning'))
        showWarningNotification(@json(session('warning')));
        @endif

        @if(session('info'))
        showInfoNotification(@json(session('info')));
        @endif

        @if($errors - > any())
        @foreach($errors - > all() as $error)
        showErrorNotification(@json($error));
        @endforeach
        @endif
    });

    // Real-time notifications (can be extended with WebSocket/Pusher)
    function pollForNotifications() {
        // This can be implemented to fetch new notifications from server
        // fetch('/api/notifications/unread')
        //     .then(response => response.json())
        //     .then(data => {
        //         data.forEach(notification => {
        //             showNotification(notification.message, notification.type);
        //         });
        //     });
    }

    // Optional: Poll for notifications every 30 seconds
    // setInterval(pollForNotifications, 30000);
</script>

<style>
    /* Notification Popup Styles */
    .notification-popup {
        position: fixed;
        top: 80px;
        right: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
        padding: 16px;
        max-width: 320px;
        z-index: 1000;
        animation: slideInRight 0.3s ease-out;
    }

    .notification-popup.hidden {
        display: none;
    }

    .notification-content {
        width: 100%;
    }

    .notification-close {
        background: none;
        border: none;
        cursor: pointer;
        padding: 4px;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Toast Notification Styles */
    .toast-notification {
        margin-bottom: 8px;
    }

    /* Responsive adjustments */
    @media (max-width: 640px) {
        .notification-popup {
            right: 10px;
            left: 10px;
            max-width: none;
            top: 70px;
        }

        #toast-container {
            right: 10px;
            left: 10px;
        }

        .toast-notification .flex {
            max-width: none;
        }
    }
</style>