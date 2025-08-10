// Assignment Show Page Script
// Handles drag/drop upload UI and basic submit button state.

(() => {
  document.addEventListener('DOMContentLoaded', () => {
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const fileInfo = document.getElementById('fileInfo');
    const fileName = document.getElementById('fileName');

    // Build allowed extensions list for validation from form data attribute
    const submissionForm = document.getElementById('submissionForm');
    let allowed = [];
    try {
      allowed = JSON.parse(submissionForm?.dataset.allowed || '[]');
    } catch (e) {
      allowed = [];
    }

    if (dropZone && fileInput) {
      // Click to upload
      dropZone.addEventListener('click', () => fileInput.click());

      // Drag and drop
      dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-blue-400', 'bg-blue-50');
      });

      dropZone.addEventListener('dragleave', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-blue-400', 'bg-blue-50');
      });

      dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-blue-400', 'bg-blue-50');

        const files = e.dataTransfer.files;
        if (files.length > 0) {
          fileInput.files = files;
          showFileInfo(files);
        }
      });

      // File input change
      fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
          showFileInfo(e.target.files);
        }
      });
    }

    function isAllowed(name) {
      if (!allowed || allowed.length === 0) return true; // default allow
      const ext = (name.split('.').pop() || '').toLowerCase();
      return allowed.includes(ext);
    }

    function showFileInfo(list) {
      const names = [];
      const invalid = [];
      Array.from(list).forEach((f) => {
        if (isAllowed(f.name)) names.push(f.name);
        else invalid.push(f.name);
      });
      if (fileName) fileName.textContent = names.length ? names.join(', ') : 'No valid files selected';
      if (fileInfo) fileInfo.classList.remove('hidden');
      dropZone?.classList.add('border-green-400', 'bg-green-50');
      if (invalid.length) alert('Some files are not allowed: ' + invalid.join(', '));
    }

    // Form submission button state
    const form = document.getElementById('submissionForm');
    form?.addEventListener('submit', function () {
      const submitBtn = this.querySelector('button[type="submit"]');
      if (!submitBtn) return;
      const originalText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Submitting...';
      submitBtn.disabled = true;
      setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
      }, 10000);
    });

    // Expose clearFile for template onClick
    window.clearFile = function clearFile() {
      const fileInput = document.getElementById('fileInput');
      const fileInfo = document.getElementById('fileInfo');
      const dropZone = document.getElementById('dropZone');
      if (fileInput) fileInput.value = '';
      fileInfo?.classList.add('hidden');
      dropZone?.classList.remove('border-green-400', 'bg-green-50');
    };
  });
})();
