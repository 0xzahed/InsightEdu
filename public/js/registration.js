// Registration page JS logic
console.log('Registration page loaded');

document.addEventListener('DOMContentLoaded', function () {
    const roleCards = document.querySelectorAll('.role-card');
    const idField = document.getElementById('idField');
    const idLabel = document.getElementById('idLabel');
    const userIdInput = document.getElementById('userId');
    const form = document.getElementById('registrationForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const submitLoader = document.getElementById('submitLoader');
    const togglePassword = document.getElementById('togglePassword');
    const passwordField = document.getElementById('password');

    let selectedRole = null;

    // Role selection functionality
    roleCards.forEach(card => {
        card.addEventListener('click', function () {
            // Remove selection from all cards
            roleCards.forEach(c => c.classList.remove('selected'));

            // Add selection to clicked card
            this.classList.add('selected');

            // Get selected role
            selectedRole = this.dataset.role;

            // Show ID field and update labels
            idField.classList.remove('hidden');

            if (selectedRole === 'student') {
                idLabel.textContent = 'Student ID';
                userIdInput.placeholder = 'Enter your Student ID';
                userIdInput.name = 'student_id';
            } else if (selectedRole === 'instructor') {
                idLabel.textContent = 'Employee ID';
                userIdInput.placeholder = 'Enter your Employee ID';
                userIdInput.name = 'employee_id';
            }

            // Add hidden input for role
            let roleInput = document.querySelector('input[name="role"]');
            if (!roleInput) {
                roleInput = document.createElement('input');
                roleInput.type = 'hidden';
                roleInput.name = 'role';
                form.appendChild(roleInput);
            }
            roleInput.value = selectedRole;

            // Hide role error if visible
            document.getElementById('roleError').classList.add('hidden');
        });
    });

    // Password visibility toggle
    togglePassword.addEventListener('click', function () {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);

        const icon = this.querySelector('i');
        icon.classList.toggle('fa-eye');
        icon.classList.toggle('fa-eye-slash');
    });

    // Form validation and submission
    form.addEventListener('submit', function (e) {
        let isValid = true;

        // Role validation
        if (!selectedRole) {
            document.getElementById('roleError').classList.remove('hidden');
            isValid = false;
        }

        // Email validation for DIU domain
        const email = document.getElementById('email').value;
        if (email && !email.endsWith('@diu.edu.bd')) {
            isValid = false;
        }

        // Password confirmation validation
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirmPassword').value;

        if (password !== confirmPassword) {
            // Add error styling
            document.getElementById('confirmPassword').classList.add('border-red-400');
            isValid = false;
        } else {
            document.getElementById('confirmPassword').classList.remove('border-red-400');
        }

        if (!isValid) {
            e.preventDefault();
            return;
        }

        // Show loading state
        submitBtn.disabled = true;
        submitText.textContent = 'Creating Account...';
        submitLoader.classList.remove('hidden');
    });

    // Real-time email validation
    document.getElementById('email').addEventListener('blur', function () {
        const email = this.value;
        const emailError = this.parentNode.querySelector('.text-red-300');

        if (email && !email.endsWith('@diu.edu.bd')) {
            this.classList.add('border-red-400');
            if (!emailError) {
                const errorDiv = document.createElement('div');
                errorDiv.className = 'text-red-300 text-sm mt-1';
                errorDiv.textContent = 'Email must be a valid @diu.edu.bd address.';
                this.parentNode.appendChild(errorDiv);
            }
        } else {
            this.classList.remove('border-red-400');
            if (emailError) {
                emailError.remove();
            }
        }
    });

    // Real-time password confirmation validation
    document.getElementById('confirmPassword').addEventListener('input', function () {
        const password = document.getElementById('password').value;
        const confirmPassword = this.value;

        if (confirmPassword && password !== confirmPassword) {
            this.classList.add('border-red-400');
        } else {
            this.classList.remove('border-red-400');
        }
    });

    // Input animations and focus effects
    const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="password"]');
    inputs.forEach(input => {
        input.addEventListener('focus', function () {
            this.parentNode.classList.add('transform', 'scale-105');
        });

        input.addEventListener('blur', function () {
            this.parentNode.classList.remove('transform', 'scale-105');
        });
    });
});
