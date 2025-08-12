// auth-login.js
// Handles role tabs, password toggle, form submit spinner, basic email validation feedback, and session alert migration.
(function(){
  // Check if user is already authenticated and redirect
  function checkAuthAndRedirect() {
    const meta = document.querySelector('meta[name="user-authenticated"]');
    const isAuthenticated = meta && meta.content === 'true';
    
    // Also check session storage for auth state
    let authFromSession = false;
    if (typeof(Storage) !== "undefined") {
      authFromSession = sessionStorage.getItem('auth_active') === 'true';
    }
    
    if (isAuthenticated || authFromSession) {
      const role = meta ? meta.getAttribute('data-role') : sessionStorage.getItem('user_role');
      
      // Clear login page from browser history
      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
      }
      
      // Add history entry to prevent back navigation
      window.history.pushState('preventBack', null, '');
      
      // Set session storage
      if (typeof(Storage) !== "undefined") {
        sessionStorage.setItem('auth_active', 'true');
        if (role) sessionStorage.setItem('user_role', role);
      }
      
      // Redirect based on role
      if (role === 'student') {
        window.location.replace('/dashboard');
      } else if (role === 'instructor') {
        window.location.replace('/instructor/dashboard');
      } else {
        window.location.replace('/dashboard');
      }
      return true;
    }
    
    // Clear session if not authenticated
    if (typeof(Storage) !== "undefined") {
      sessionStorage.removeItem('auth_active');
      sessionStorage.removeItem('user_role');
    }
    
    return false;
  }

  // Call this function first - if user already authenticated, exit
  if (checkAuthAndRedirect()) {
    return;
  }

  const roleTabs = document.querySelectorAll('.role-tab');
  const roleInput = document.getElementById('roleInput');
  const emailInput = document.getElementById('email');
  const emailError = document.getElementById('emailError');
  const passwordInput = document.getElementById('password');
  const passwordError = document.getElementById('passwordError');
  const togglePasswordBtn = document.getElementById('togglePassword');
  const loginForm = document.getElementById('loginForm');
  const loginBtn = document.getElementById('loginBtn');
  const loginLoader = document.getElementById('loginLoader');
  const loginText = document.getElementById('loginText');
  const successMessage = document.getElementById('successMessage');
  const errorMessage = document.getElementById('errorMessage');
  const errorText = document.getElementById('errorText');

  roleTabs.forEach(tab => tab.addEventListener('click', () => {
    roleTabs.forEach(t => t.classList.remove('active'));
    tab.classList.add('active');
    if (roleInput) roleInput.value = tab.getAttribute('data-role');
  }));

  if (togglePasswordBtn) togglePasswordBtn.addEventListener('click', () => {
    const icon = togglePasswordBtn.querySelector('i');
    if (passwordInput.type === 'password') { passwordInput.type = 'text'; icon.classList.replace('fa-eye','fa-eye-slash'); }
    else { passwordInput.type = 'password'; icon.classList.replace('fa-eye-slash','fa-eye'); }
  });

  function validate() {
    let ok = true;
    if (emailInput) {
      const valid = /@diu\.edu\.bd$/i.test(emailInput.value.trim());
      emailError?.classList.toggle('hidden', valid);
      if(!valid) ok = false;
    }
    if (passwordInput && !passwordInput.value.trim()) {
      passwordError?.classList.remove('hidden');
      ok = false;
    } else passwordError?.classList.add('hidden');
    return ok;
  }

  if (loginForm) loginForm.addEventListener('submit', e => {
    if (!validate()) { e.preventDefault(); return; }
    loginBtn.disabled = true;
    loginLoader.classList.remove('hidden');
    loginText.classList.add('hidden');
  });

  // Show session based alert via dataset (optional server injection could set a data attribute) - kept minimal.
  // Session alerts
  const body = document.body;
  if (body.dataset.sessionError) alert(body.dataset.sessionError);
  if (body.dataset.sessionSuccess) alert(body.dataset.sessionSuccess);
  window.AuthLogin = { validate };
})();