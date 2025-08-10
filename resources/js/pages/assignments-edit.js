// assignments-edit.js
// Handles assignment edit form interactions, validation, AJAX submission, and toasts.

(function() {
  const form = document.getElementById('assignmentForm');
  if (!form) return;

  const loadingModal = document.getElementById('loadingModal');
  const successToast = document.getElementById('successToast');
  const errorToast = document.getElementById('errorToast');
  const submissionType = document.getElementById('submissionType');
  const fileSettings = document.getElementById('fileSettings');

  // Toggle file settings
  if (submissionType && fileSettings) {
    submissionType.addEventListener('change', () => {
      fileSettings.style.display = submissionType.value === 'text' ? 'none' : 'block';
    });
  }

  // Expose button handlers (legacy onclick in Blade)
  window.saveDraft = () => submitForm('draft');
  window.updateAssignment = () => { if (validateForm()) submitForm('publish'); };

  function validateForm() {
    const requiredFields = ['course_id', 'title', 'assign_date', 'due_date', 'marks', 'instructions'];
    let isValid = true;

    requiredFields.forEach(name => {
      const field = form.querySelector(`[name="${name}"]`);
      if (!field || !field.value.trim()) {
        field?.classList.add('border-red-500');
        isValid = false;
      } else {
        field.classList.remove('border-red-500');
      }
    });

    if (!isValid) {
      showToast('error', 'Please fill in all required fields.');
      return false;
    }

    const assignDateEl = document.getElementById('assignDate');
    const dueDateEl = document.getElementById('dueDate');
    if (assignDateEl?.value && dueDateEl?.value) {
      const assignDate = new Date(assignDateEl.value);
      const dueDate = new Date(dueDateEl.value);
      if (dueDate <= assignDate) {
        showToast('error', 'Due date must be after assign date.');
        return false;
      }
    }
    return true;
  }

  function submitForm(action) {
    const formData = new FormData(form);
    formData.append('action', action);
    showLoading();

    fetch(form.action, {
      method: 'POST',
      body: formData,
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(r => r.json())
    .then(data => {
      hideLoading();
      if (data.success) {
        showToast('success', data.message || 'Assignment updated');
        const redirect = form.getAttribute('data-redirect-url');
        if (redirect) {
          setTimeout(() => { window.location.href = redirect; }, 1500);
        }
      } else {
        let msg = data.message || 'An error occurred while updating the assignment.';
        if (data.errors) {
          const first = Object.values(data.errors)[0][0];
          if (first) msg = first;
        }
        showToast('error', msg);
      }
    })
    .catch(err => {
      console.error(err);
      hideLoading();
      showToast('error', 'An error occurred while updating the assignment. Please try again.');
    });
  }

  function showToast(type, message) {
    const toast = type === 'success' ? successToast : errorToast;
    if (!toast) return;
    const messageSpan = toast.querySelector(`#${type}Message`);
    if (messageSpan) messageSpan.textContent = message;
    toast.classList.remove('hidden');
    setTimeout(() => toast.classList.add('hidden'), 5000);
  }

  function showLoading() { if (loadingModal) loadingModal.style.display = 'flex'; }
  function hideLoading() { if (loadingModal) loadingModal.style.display = 'none'; }
})();
