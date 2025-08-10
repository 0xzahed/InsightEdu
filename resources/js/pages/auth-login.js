// auth-login.js
// Handles role tabs, password toggle, form submit spinner, basic email validation feedback, and session alert migration.
(function(){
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
