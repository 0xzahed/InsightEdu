// auth-forgot-password.js
// Handles submit spinner for forgot password form.
(function(){
  const form = document.getElementById('forgotPasswordForm');
  const submitBtn = document.getElementById('submitBtn');
  const submitText = document.getElementById('submitText');
  const submitLoader = document.getElementById('submitLoader');
  form?.addEventListener('submit', () => {
    submitText?.classList.add('hidden');
    submitLoader?.classList.remove('hidden');
    submitBtn.disabled = true;
  });
})();
