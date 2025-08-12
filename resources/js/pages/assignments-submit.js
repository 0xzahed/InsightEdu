// assignments-submit.js
// Handles student assignment submission (draft + final), drag/drop files, confirmation modal, and toast notifications.

(function() {
  const form = document.getElementById('submissionForm');
  if (!form) return;

  const submitBtn = document.getElementById('submitBtn');
  const saveDraftBtn = document.getElementById('saveDraftBtn');
  const submissionText = document.getElementById('submissionText');
  const fileInput = document.getElementById('fileInput');
  const uploadArea = document.getElementById('uploadArea');
  const filesList = document.getElementById('filesList');
  const filesContainer = document.getElementById('filesContainer');
  const charCount = document.getElementById('charCount');
  const confirmModal = document.getElementById('confirmModal');
  const cancelSubmit = document.getElementById('cancelSubmit');
  const confirmSubmit = document.getElementById('confirmSubmit');

  const processUrl = form.getAttribute('data-submit-url') || form.action;
  const indexUrl = form.getAttribute('data-index-url');
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

  let selectedFiles = [];

  // Character counter
  if (submissionText && charCount) {
    const update = () => {
      const count = submissionText.value.length;
      charCount.textContent = count;
      charCount.parentElement.classList.toggle('text-red-500', count > 10000);
    };
    submissionText.addEventListener('input', update);
    update();
  }

  // File handling
  if (uploadArea && fileInput) {
    uploadArea.addEventListener('click', () => fileInput.click());
    uploadArea.addEventListener('dragover', e => { e.preventDefault(); uploadArea.classList.add('border-blue-400','bg-blue-50'); });
    uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('border-blue-400','bg-blue-50'));
    uploadArea.addEventListener('drop', e => { e.preventDefault(); uploadArea.classList.remove('border-blue-400','bg-blue-50'); handleFiles(e.dataTransfer.files); });
    fileInput.addEventListener('change', e => handleFiles(e.target.files));
  }

  function handleFiles(files) {
    // Attempt to read max size & allowed types from data attributes in future if needed
    const maxSizeMB =  (window.ASSIGNMENT_MAX_FILE_MB || 10);
    const maxSizeBytes = maxSizeMB * 1024 * 1024;
    Array.from(files).forEach(file => {
      if (file.size > maxSizeBytes) {
        showToast(`File "${file.name}" is too large. Maximum size is ${maxSizeMB}MB.`, 'error');
        return;
      }
      const fileObj = { file, id: `${Date.now()}-${Math.random()}` };
      selectedFiles.push(fileObj);
      addFileToList(fileObj);
    });
    updateSubmitButton();
  }

  function addFileToList(fileObj) {
    if (!filesContainer || !filesList) return;
    const div = document.createElement('div');
    div.className = 'flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg';
    div.innerHTML = `
      <div class="flex items-center">
        <i class="fas fa-file text-gray-500 mr-2"></i>
        <span class="text-sm text-gray-700">${fileObj.file.name}</span>
        <span class="text-xs text-gray-500 ml-2">${(fileObj.file.size/1024/1024).toFixed(2)} MB</span>
      </div>
      <button type="button" class="text-red-600 hover:text-red-800" data-remove="${fileObj.id}">
        <i class="fas fa-trash text-sm"></i>
      </button>`;
    filesContainer.appendChild(div);
    filesList.classList.remove('hidden');
  }

  if (filesContainer) {
    filesContainer.addEventListener('click', e => {
      const btn = e.target.closest('button[data-remove]');
      if (!btn) return;
      const id = btn.getAttribute('data-remove');
      selectedFiles = selectedFiles.filter(f => f.id !== id);
      renderFiles();
      updateSubmitButton();
    });
  }

  function renderFiles() {
    if (!filesContainer) return;
    filesContainer.innerHTML = '';
    selectedFiles.forEach(addFileToList);
    if (selectedFiles.length === 0 && filesList) filesList.classList.add('hidden');
  }

  function updateSubmitButton() {
    if (!submitBtn) return;
    const hasText = submissionText && submissionText.value.trim().length > 0;
    const hasFiles = selectedFiles.length > 0;
    const liveUrl = document.querySelector('input[name="live_url"]');
    const githubUrl = document.querySelector('input[name="github_url"]');
    const hasUrls = (liveUrl?.value.trim() || githubUrl?.value.trim());
    
    // Check if assignment requires files based on submission type
    const submissionType = window.ASSIGNMENT_SUBMISSION_TYPE || 'both';
    let hasRequiredContent = false;
    
    if (submissionType === 'file') {
      // Only file upload required
      hasRequiredContent = hasFiles;
    } else if (submissionType === 'text') {
      // Only text required  
      hasRequiredContent = hasText;
    } else if (submissionType === 'both') {
      // Either text or file required (at least one)
      hasRequiredContent = hasText || hasFiles || hasUrls;
    }
    
    if (hasRequiredContent) submitBtn.classList.remove('hidden'); else submitBtn.classList.add('hidden');
  }

  document.querySelectorAll('input[type="url"], textarea').forEach(el => el.addEventListener('input', updateSubmitButton));
  updateSubmitButton();

  if (submitBtn) submitBtn.addEventListener('click', () => confirmModal?.classList.remove('hidden'));
  cancelSubmit?.addEventListener('click', () => confirmModal?.classList.add('hidden'));
  confirmSubmit?.addEventListener('click', () => { confirmModal?.classList.add('hidden'); submitForm(false); });
  saveDraftBtn?.addEventListener('click', () => submitForm(true));

  function submitForm(isDraft) {
    // Skip validation for drafts
    if (!isDraft) {
      const hasText = submissionText && submissionText.value.trim().length > 0;
      const hasFiles = selectedFiles.length > 0;
      const liveUrl = document.querySelector('input[name="live_url"]');
      const githubUrl = document.querySelector('input[name="github_url"]');
      const hasUrls = (liveUrl?.value.trim() || githubUrl?.value.trim());
      
      const submissionType = window.ASSIGNMENT_SUBMISSION_TYPE || 'both';
      
      // Validate required content
      if (submissionType === 'file' && !hasFiles) {
        showToast('Please upload at least one file to submit this assignment.', 'error');
        return;
      } else if (submissionType === 'text' && !hasText) {
        showToast('Please enter submission text to submit this assignment.', 'error');
        return;
      } else if (submissionType === 'both' && !hasText && !hasFiles && !hasUrls) {
        showToast('Please provide submission content (text, file, or URLs) to submit this assignment.', 'error');
        return;
      }
    }

    const formData = new FormData(form);
    selectedFiles.forEach((fo, i) => formData.append(`submission_files[${i}]`, fo.file));
    if (isDraft) formData.append('save_as_draft', '1');

    const button = isDraft ? saveDraftBtn : submitBtn;
    if (!button) return;
    const originalHTML = button.innerHTML;
    button.innerHTML = `<i class="fas fa-spinner fa-spin mr-2"></i>${isDraft ? 'Saving...' : 'Submitting...'}`;
    button.disabled = true;

    fetch(processUrl, {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
      body: formData
    })
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          showToast(data.message || (isDraft ? 'Draft saved' : 'Submitted successfully'), 'success');
          if (!isDraft && indexUrl) setTimeout(() => window.location.href = indexUrl, 1500);
          else setTimeout(() => { button.innerHTML = originalHTML; button.disabled = false; }, 1500);
        } else {
          showToast('Error: ' + (data.message || 'Unknown error'), 'error');
          button.innerHTML = originalHTML; button.disabled = false;
        }
      })
      .catch(err => {
        console.error(err);
        showToast('An error occurred while processing your submission.', 'error');
        button.innerHTML = originalHTML; button.disabled = false;
      });
  }

  function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`;
    toast.innerHTML = `<div class="flex items-center"><i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>${message}</div>`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 5000);
  }

})();