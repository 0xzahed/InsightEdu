// Registration page JS logic
console.log('Registration page loaded');

document.addEventListener('DOMContentLoaded', function() {
    // Role selection functionality
    const roleButtons = document.querySelectorAll('[data-role]');
    const idField = document.getElementById('idField');
    const idLabel = document.getElementById('idLabel');
    const userId = document.getElementById('userId');
    const roleInput = document.getElementById('role');
    const form = document.getElementById('registrationForm');
    let selectedRole = '';

    console.log('Role buttons found:', roleButtons.length);
    console.log('ID field:', idField);
    console.log('Role input:', roleInput);

    // Handle role button clicks
    roleButtons.forEach(button => {
        button.addEventListener('click', function() {
            console.log('Role button clicked:', this.getAttribute('data-role'));
            
            // Remove active class from all buttons
            roleButtons.forEach(btn => {
                btn.classList.remove('bg-white', 'text-indigo-600', 'ring-2', 'ring-white');
                btn.classList.add('bg-white/10');
                // Reset text color for icons and text
                const icon = btn.querySelector('i');
                const text = btn.querySelector('p');
                if (icon) icon.classList.remove('text-indigo-600');
                if (icon) icon.classList.add('text-white');
                if (text) text.classList.remove('text-indigo-600');
                if (text) text.classList.add('text-white');
            });
            
            // Add active class to clicked button
            this.classList.remove('bg-white/10');
            this.classList.add('bg-white', 'text-indigo-600', 'ring-2', 'ring-white');
            
            // Update icon and text colors for selected button
            const icon = this.querySelector('i');
            const text = this.querySelector('p');
            if (icon) {
                icon.classList.remove('text-white');
                icon.classList.add('text-indigo-600');
            }
            if (text) {
                text.classList.remove('text-white');
                text.classList.add('text-indigo-600');
            }
            
            // Get selected role
            selectedRole = this.getAttribute('data-role');
            console.log('Selected role:', selectedRole);
            
            // Set the role value in hidden input
            if (roleInput) {
                roleInput.value = selectedRole;
            }
            
            // Show/hide ID field and update labels
            if (selectedRole && idField) {
                idField.classList.remove('hidden');
                
                if (selectedRole === 'student') {
                    idLabel.textContent = 'Student ID';
                    userId.placeholder = 'Enter your Student ID (e.g., 123-45-6789)';
                    userId.name = 'student_id';
                } else if (selectedRole === 'instructor') {
                    idLabel.textContent = 'Employee ID';
                    userId.placeholder = 'Enter your Employee ID (e.g., EMP-123)';
                    userId.name = 'employee_id';
                }
            }
        });
    });

    // Password visibility toggle
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    
    if (togglePassword && password) {
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            const icon = this.querySelector('i');
            if (type === 'password') {
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        });
    }

    // Form validation and submission
    if (form) {
        form.addEventListener('submit', function(e) {
            // Check if role is selected
            if (!selectedRole) {
                e.preventDefault();
                alert('Please select a role (Student or Instructor)');
                return false;
            }

            // Add role to form data
            const existingRoleInput = form.querySelector('input[name="role"]');
            if (existingRoleInput) {
                existingRoleInput.value = selectedRole;
            } else {
                const roleInput = document.createElement('input');
                roleInput.type = 'hidden';
                roleInput.name = 'role';
                roleInput.value = selectedRole;
                form.appendChild(roleInput);
            }

            // Show loading state
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            const submitLoader = document.getElementById('submitLoader');
            
            if (submitBtn) {
                submitBtn.disabled = true;
            }
            if (submitText) {
                submitText.textContent = 'Creating Account...';
            }
            if (submitLoader) {
                submitLoader.classList.remove('hidden');
            }
        });
    }

    // Password confirmation validation
    const passwordField = document.getElementById('password');
    const confirmPasswordField = document.getElementById('password_confirmation');
    
    function validatePasswords() {
        if (confirmPasswordField && confirmPasswordField.value && passwordField && passwordField.value !== confirmPasswordField.value) {
            confirmPasswordField.setCustomValidity('Passwords do not match');
        } else if (confirmPasswordField) {
            confirmPasswordField.setCustomValidity('');
        }
    }
    
    if (passwordField && confirmPasswordField) {
        passwordField.addEventListener('input', validatePasswords);
        confirmPasswordField.addEventListener('input', validatePasswords);
    }

    // Handle form persistence after validation errors
    // Check if there are old values and restore the form state
    const oldStudentId = '{{ old("student_id") }}';
    const oldEmployeeId = '{{ old("employee_id") }}';
    
    if (oldStudentId) {
        const studentButton = document.querySelector('[data-role="student"]');
        if (studentButton) {
            studentButton.click();
            userId.value = oldStudentId;
        }
    } else if (oldEmployeeId) {
        const instructorButton = document.querySelector('[data-role="instructor"]');
        if (instructorButton) {
            instructorButton.click();
            userId.value = oldEmployeeId;
        }
    }
});
