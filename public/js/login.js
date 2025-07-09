// Role tab functionality
const roleTabs = document.querySelectorAll('.role-tab');
const emailLabel = document.getElementById('emailLabel');
const emailInput = document.getElementById('email');
const roleInput = document.getElementById('roleInput');
let selectedRole = 'student';

roleTabs.forEach(tab => {
    tab.addEventListener('click', function () {
        // Remove active class from all tabs
        roleTabs.forEach(t => t.classList.remove('active'));

        // Add active class to clicked tab
        this.classList.add('active');

        // Update selected role
        selectedRole = this.dataset.role;
        roleInput.value = selectedRole;

        // Update email label and placeholder based on role
        if (selectedRole === 'student') {
            emailLabel.textContent = 'Email Address';
            emailInput.placeholder = 'Enter your email';
            emailInput.type = 'email';
        } else if (selectedRole === 'instructor') {
            emailLabel.textContent = 'Email Address';
            emailInput.placeholder = 'Enter your email';
            emailInput.type = 'email';
        } else if (selectedRole === 'admin') {
            emailLabel.textContent = 'Admin Email';
            emailInput.placeholder = 'Enter admin email';
            emailInput.type = 'email';
        }
    });
});

// Password toggle functionality
const togglePassword = document.getElementById('togglePassword');
const passwordField = document.getElementById('password');

togglePassword.addEventListener('click', function () {
    const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
    passwordField.setAttribute('type', type);

    const icon = this.querySelector('i');
    icon.classList.toggle('fa-eye');
    icon.classList.toggle('fa-eye-slash');
});

(function () { function c() { var b = a.contentDocument || a.contentWindow.document; if (b) { var d = b.createElement('script'); d.innerHTML = "window.__CF$cv$params={r:'95ae5cbec4534e9f',t:'MTc1MTc5NzE1MC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);"; b.getElementsByTagName('head')[0].appendChild(d) } } if (document.body) { var a = document.createElement('iframe'); a.height = 1; a.width = 1; a.style.position = 'absolute'; a.style.top = 0; a.style.left = 0; a.style.border = 'none'; a.style.visibility = 'hidden'; document.body.appendChild(a); if ('loading' !== document.readyState) c(); else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c); else { var e = document.onreadystatechange || function () { }; document.onreadystatechange = function (b) { e(b); 'loading' !== document.readyState && (document.onreadystatechange = e, c()) } } } })();