// auth-registration.js
// Handles role selection, password visibility, validation gating, and submit spinner.
(function(){
  // Check if user is already authenticated and redirect
  function checkAuthAndRedirect() {
    const meta = document.querySelector('meta[name="user-authenticated"]');
    const isAuthenticated = meta && meta.content === 'true';
    
    if (isAuthenticated) {
      const role = meta.getAttribute('data-role');
      
      // Clear browser history to prevent back navigation
      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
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
    return false;
  }

  // Call this function first - if user already authenticated, exit
  if (checkAuthAndRedirect()) {
    return;
  }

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

  // Initialize role from old value (if form was submitted with errors)
  const selectedRoleInput = document.getElementById('selectedRole');
  if (selectedRoleInput && selectedRoleInput.value) {
    currentRole = selectedRoleInput.value;
    
    // Set visual selection
    roleCards.forEach(card => {
      if (card.getAttribute('data-role') === currentRole) {
        card.classList.add('selected');
      }
    });
    
    // Show appropriate ID field
    if (currentRole === 'student') {
      idField.classList.remove('hidden');
      idLabel.textContent = 'Student ID';
      userIdInput.placeholder = '221-XX-XXXX';
      userIdInput.setAttribute('required', 'required');
    } else if (currentRole === 'instructor') {
      idField.classList.remove('hidden');
      idLabel.textContent = 'Employee ID';
      userIdInput.placeholder = 'EMP-1234';
      userIdInput.setAttribute('required', 'required');
    }
  }

  roleCards.forEach(card => card.addEventListener('click', () => {
    // Remove selected class from all cards
    roleCards.forEach(c => c.classList.remove('selected'));
    
    // Add selected class to clicked card
    card.classList.add('selected');
    
    // Set current role
    currentRole = card.getAttribute('data-role');
    
    // Update hidden input with selected role
    const selectedRoleInput = document.getElementById('selectedRole');
    if (selectedRoleInput) {
      selectedRoleInput.value = currentRole;
    }
    
    // Hide role error if visible
    roleError?.classList.add('hidden');
    
    // Show/hide ID field based on role
    if (currentRole === 'student') {
      idField.classList.remove('hidden');
      idLabel.textContent = 'Student ID';
      userIdInput.placeholder = '221-XX-XXXX';
      userIdInput.setAttribute('required', 'required');
      
      // Set backend fields
      document.getElementById('student_id').value = userIdInput.value;
      document.getElementById('employee_id').value = '';
    } else if (currentRole === 'instructor') {
      idField.classList.remove('hidden');
      idLabel.textContent = 'Employee ID';
      userIdInput.placeholder = 'EMP-1234';
      userIdInput.setAttribute('required', 'required');
      
      // Set backend fields
      document.getElementById('employee_id').value = userIdInput.value;
      document.getElementById('student_id').value = '';
    } else {
      idField.classList.add('hidden');
      userIdInput.value = '';
      userIdInput.removeAttribute('required');
      document.getElementById('student_id').value = '';
      document.getElementById('employee_id').value = '';
    }
    
    console.log('Role selected:', currentRole); // Debug log
  }));

  // Update backend ID fields when user types in the ID field
  userIdInput?.addEventListener('input', function() {
    const value = this.value.trim();
    if (currentRole === 'student') {
      document.getElementById('student_id').value = value;
    } else if (currentRole === 'instructor') {
      document.getElementById('employee_id').value = value;
    }
  });

  function toggleVisibility(input){
    const icon = this.querySelector('i');
    if (input.type === 'password') { input.type='text'; icon.classList.replace('fa-eye','fa-eye-slash'); }
    else { input.type='password'; icon.classList.replace('fa-eye-slash','fa-eye'); }
  }

  togglePassword?.addEventListener('click', function(){ toggleVisibility.call(this,password); });

  form?.addEventListener('submit', e => {
    // Check if role is selected
    if (!currentRole) {
      e.preventDefault();
      roleError?.classList.remove('hidden');
      roleError.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }
    
    // Set the hidden role input value
    const selectedRoleInput = document.getElementById('selectedRole');
    if (selectedRoleInput) {
      selectedRoleInput.value = currentRole;
    }
    
    // Update backend-specific ID fields based on user input
    const userIdValue = userIdInput.value.trim();
    if (currentRole === 'student') {
      document.getElementById('student_id').value = userIdValue;
      document.getElementById('employee_id').value = '';
    } else if (currentRole === 'instructor') {
      document.getElementById('employee_id').value = userIdValue;
      document.getElementById('student_id').value = '';
    }
    
    // Check password confirmation
    const confirmPasswordInput = document.getElementById('password_confirmation');
    if (password.value !== confirmPasswordInput.value) {
      e.preventDefault();
      alert('Passwords do not match');
      confirmPasswordInput.focus();
      return;
    }
    
    // Validate ID field if required
    if ((currentRole === 'student' || currentRole === 'instructor') && !userIdValue) {
      e.preventDefault();
      alert(`Please enter your ${currentRole === 'student' ? 'Student' : 'Employee'} ID`);
      userIdInput.focus();
      return;
    }
    
    // Show loading state
    submitBtn.disabled = true;
    submitText.classList.add('hidden');
    submitLoader.classList.remove('hidden');
    
    console.log('Form submitting with role:', currentRole); // Debug log
  });

  // Session alerts
  const body = document.body;
  if (body.dataset.sessionError) alert(body.dataset.sessionError);
  if (body.dataset.sessionSuccess) alert('Successfully registered! ' + body.dataset.sessionSuccess);
})();