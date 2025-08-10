// auth-reset-password.js
// Handles password visibility toggle & submit spinner for reset password.
(function(){
  const togglePassword = document.getElementById('togglePassword');
  const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
  const password = document.getElementById('password');
  const confirmPassword = document.getElementById('password_confirmation');
  const form = document.getElementById('resetPasswordForm');
  const submitText = document.getElementById('submitText');
  const submitLoader = document.getElementById('submitLoader');
  const submitBtn = document.getElementById('submitBtn');

  function toggleVisibility(btn, input){
    const icon = btn.querySelector('i');
    if (input.type === 'password') { input.type='text'; icon.classList.replace('fa-eye','fa-eye-slash'); }
    else { input.type='password'; icon.classList.replace('fa-eye-slash','fa-eye'); }
  }

  togglePassword?.addEventListener('click', () => toggleVisibility(togglePassword,password));
  toggleConfirmPassword?.addEventListener('click', () => toggleVisibility(toggleConfirmPassword,confirmPassword));

  form?.addEventListener('submit', () => {
    submitText?.classList.add('hidden');
    submitLoader?.classList.remove('hidden');
    submitBtn.disabled = true;
  });
})();
