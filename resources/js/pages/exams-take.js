// Enhanced Exams Take Page Script
// Handles timer, auto-save, heartbeat, and comprehensive exam session management.

let examTimer;
let saveTimer;
let heartbeatTimer;
let timeLeft;
let attemptId;
let examId;
let saveUrl;
let heartbeatUrl;
let autoSubmitEnabled;
let isSubmitting = false;

document.addEventListener('DOMContentLoaded', function() {
    const examMeta = document.getElementById('examMeta');
    if (!examMeta) return;
    
    // Get data from PHP via data attributes
    timeLeft = parseInt(examMeta.dataset.timeLeft) || 0;
    examId = examMeta.dataset.examId;
    attemptId = examMeta.dataset.attemptId;
    saveUrl = examMeta.dataset.saveUrl;
    autoSubmitEnabled = examMeta.dataset.autoSubmit === 'true';
    heartbeatUrl = `/exams/${examId}/heartbeat`;
    
    if (timeLeft > 0) {
        startTimer();
        startAutoSave();
        startHeartbeat();
    }
    
    // Form submit confirmation
    const examForm = document.getElementById('examForm');
    if (examForm) {
        examForm.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return;
            }
            
            const confirmSubmit = confirm('Are you sure you want to submit your exam? This action cannot be undone.');
            if (confirmSubmit) {
                isSubmitting = true;
                stopAllTimers();
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.textContent = 'Submitting...';
                    submitButton.disabled = true;
                }
            } else {
                e.preventDefault();
            }
        });
    }
    
    // Save progress button
    const saveButton = document.getElementById('saveProgress');
    if (saveButton) {
        saveButton.addEventListener('click', function() {
            saveProgress(true); // Manual save with user feedback
        });
    }
});

function startTimer() {
    const timerElement = document.getElementById('timer');
    if (!timerElement) return;
    
    examTimer = setInterval(function() {
        if (timeLeft <= 0) {
            timerElement.textContent = '0:00';
            if (autoSubmitEnabled) {
                autoSubmit();
            }
            return;
        }
        
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
        
        // Update warning colors and container
        const container = timerElement.closest('.rounded-lg');
        if (timeLeft <= 300) { // 5 minutes
            timerElement.className = 'text-2xl font-bold text-red-600 timer-warning';
            if (container) {
                container.className = 'bg-red-50 border border-red-200 rounded-lg p-4';
            }
        } else if (timeLeft <= 600) { // 10 minutes
            timerElement.className = 'text-2xl font-bold text-orange-600';
            if (container) {
                container.className = 'bg-orange-50 border border-orange-200 rounded-lg p-4';
            }
        } else {
            timerElement.className = 'text-2xl font-bold text-green-600';
            if (container) {
                container.className = 'bg-green-50 border border-green-200 rounded-lg p-4';
            }
        }
        
        timeLeft--;
    }, 1000);
}

function startAutoSave() {
    // Auto-save every 30 seconds
    saveTimer = setInterval(function() {
        if (!isSubmitting) {
            saveProgress(false); // Silent auto-save
        }
    }, 30000);
}

function startHeartbeat() {
    // Heartbeat every 60 seconds to sync with server
    heartbeatTimer = setInterval(function() {
        if (!isSubmitting) {
            sendHeartbeat();
        }
    }, 60000);
}

function stopAllTimers() {
    if (examTimer) clearInterval(examTimer);
    if (saveTimer) clearInterval(saveTimer);
    if (heartbeatTimer) clearInterval(heartbeatTimer);
}

function saveProgress(showFeedback = false) {
    if (!saveUrl || !attemptId) return;
    
    const formData = new FormData();
    formData.append('attempt_id', attemptId);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    
    // Collect all form inputs
    const form = document.getElementById('examForm');
    const inputs = form.querySelectorAll('input[type="radio"]:checked, textarea, input[type="text"]');
    
    inputs.forEach(input => {
        if (input.name && input.value) {
            formData.append(input.name, input.value);
        }
    });
    
    fetch(saveUrl, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (showFeedback) {
                showNotification('Progress saved successfully!', 'success');
            }
            
            // Update time if server provides it
            if (data.remaining_seconds !== undefined) {
                timeLeft = data.remaining_seconds;
            }
            
            // Handle expired exam
            if (data.expired) {
                autoSubmit();
            }
        } else {
            if (showFeedback) {
                showNotification(data.message || 'Failed to save progress', 'error');
            }
        }
    })
    .catch(error => {
        console.error('Save error:', error);
        if (showFeedback) {
            showNotification('Failed to save progress', 'error');
        }
    });
}

function sendHeartbeat() {
    if (!heartbeatUrl || !attemptId) return;
    
    const formData = new FormData();
    formData.append('attempt_id', attemptId);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    
    fetch(heartbeatUrl, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update remaining time from server
            if (data.remaining_seconds !== undefined) {
                timeLeft = Math.max(0, data.remaining_seconds);
            }
            
            // Auto-submit if server says so
            if (data.auto_submit_trigger) {
                autoSubmit();
            }
        }
    })
    .catch(error => {
        console.error('Heartbeat error:', error);
    });
}

function autoSubmit() {
    if (isSubmitting) return;
    
    isSubmitting = true;
    stopAllTimers();
    
    showNotification('Time is up! Submitting exam automatically...', 'warning');
    
    // Wait a moment then submit
    setTimeout(() => {
        const form = document.getElementById('examForm');
        if (form) {
            form.submit();
        }
    }, 2000);
}

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg transition-all duration-300 ${
        type === 'success' ? 'bg-green-500 text-white' :
        type === 'error' ? 'bg-red-500 text-white' :
        type === 'warning' ? 'bg-yellow-500 text-black' :
        'bg-blue-500 text-white'
    }`;
    
    notification.textContent = message;
    document.body.appendChild(notification);
    
    // Auto-remove after 3 seconds
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Warn user when leaving page during exam
window.addEventListener('beforeunload', function(e) {
    if (!isSubmitting && timeLeft > 0) {
        e.preventDefault();
        e.returnValue = 'Are you sure you want to leave? Your progress may be lost.';
        return e.returnValue;
    }
});

// Detect tab/window visibility changes and warn
document.addEventListener('visibilitychange', function() {
    if (document.hidden && !isSubmitting && timeLeft > 0) {
        console.warn('Student switched tabs during exam');
        // Could implement additional security measures here
    }
});