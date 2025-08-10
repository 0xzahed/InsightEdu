// auth-registration.js
// Handles role selection, password visibility, validation gating, and submit spinner.
(function(){
  const roleCards = document.querySelectorAll('.role-card');
  const form = document.getElementById('registrationForm');
  const togglePassword = document.getElementById('togglePassword');
  const password = document.getElementById('password');
  const confirmPassword = document.getElementById('confirmPassword');
  const submitBtn = document.getElementById('submitBtn');
  const submitText = document.getElementById('submitText');
  const submitLoader = document.getElementById('submitLoader');
  const idField = document.getElementById('idField');
  const idLabel = document.getElementById('idLabel');
  const userIdInput = document.getElementById('userId');
  const roleError = document.getElementById('roleError');
  let currentRole = null;

  roleCards.forEach(card => card.addEventListener('click', () => {
    roleCards.forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');
    currentRole = card.getAttribute('data-role');
    roleError?.classList.add('hidden');
    if (currentRole === 'student') {
      idField.classList.remove('hidden');
      idLabel.textContent = 'Student ID';
      userIdInput.placeholder = '221-XX-XXXX';
    } else if (currentRole === 'instructor') {
      idField.classList.remove('hidden');
      idLabel.textContent = 'Employee ID';
      userIdInput.placeholder = 'EMP-1234';
    } else {
      idField.classList.add('hidden');
      userIdInput.value = '';
    }
  }));

  function toggleVisibility(input){
    const icon = this.querySelector('i');
    if (input.type === 'password') { input.type='text'; icon.classList.replace('fa-eye','fa-eye-slash'); }
    else { input.type='password'; icon.classList.replace('fa-eye-slash','fa-eye'); }
  }

  togglePassword?.addEventListener('click', function(){ toggleVisibility.call(this,password); });

  form?.addEventListener('submit', e => {
    if (!currentRole) {
      e.preventDefault();
      roleError?.classList.remove('hidden');
      return;
    }
    if (password.value !== confirmPassword.value) {
      e.preventDefault();
      alert('Passwords do not match');
      return;
    }
    submitBtn.disabled = true;
    submitText.classList.add('hidden');
    submitLoader.classList.remove('hidden');
  });

  // Session alerts
  const body = document.body;
  if (body.dataset.sessionError) alert(body.dataset.sessionError);
  if (body.dataset.sessionSuccess) alert('Successfully registered! ' + body.dataset.sessionSuccess);
})();
