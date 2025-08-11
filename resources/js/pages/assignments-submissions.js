// Assignment Submissions page interactions

(function(){
  // Utilities
  function qs(sel, ctx = document) { return ctx.querySelector(sel); }
  function qsa(sel, ctx = document) { return Array.from(ctx.querySelectorAll(sel)); }

  // Search functionality
  const searchInput = qs('#searchSubmissions');
  if (searchInput) {
    searchInput.addEventListener('input', function(e) {
      const searchTerm = e.target.value.toLowerCase();
      const rows = qsa('.submission-row');
      
      rows.forEach(row => {
        const studentName = row.dataset.studentName.toLowerCase();
        if (studentName.includes(searchTerm)) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    });
  }

  // Filter functionality
  const filterSelect = qs('#filterSubmissions');
  if (filterSelect) {
    filterSelect.addEventListener('change', function(e) {
      const filter = e.target.value;
      const rows = qsa('.submission-row');
      
      rows.forEach(row => {
        const gradeCell = row.querySelector('td:nth-child(4)');
        const statusCell = row.querySelector('td:nth-child(3)');
        let show = true;
        
        if (filter === 'graded') {
          show = !gradeCell.textContent.includes('Pending');
        } else if (filter === 'pending') {
          show = gradeCell.textContent.includes('Pending');
        } else if (filter === 'late') {
          show = statusCell.textContent.includes('Late');
        }
        
        row.style.display = show ? '' : 'none';
      });
    });
  }

  // Modal functionality
  let currentSubmissionId = null;

  window.gradeSubmission = function(submissionId) {
    currentSubmissionId = submissionId;
    const modal = qs('#gradeModal');
    if (modal) {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }
  };

  window.closeGradeModal = function() {
    const modal = qs('#gradeModal');
    if (modal) {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
    const form = qs('#gradeForm');
    if (form) {
      form.reset();
    }
    currentSubmissionId = null;
  };

  // Placeholder functions
  window.exportSubmissions = function() {
    alert('Export functionality will be implemented');
  };

  window.bulkGrade = function() {
    alert('Bulk grade functionality will be implemented');
  };

  window.viewSubmission = function(submissionId) {
    alert('View submission functionality will be implemented');
  };

  window.downloadSubmission = function(submissionId) {
    alert('Download submission functionality will be implemented');
  };

  // Handle grade form submission
  const gradeForm = qs('#gradeForm');
  if (gradeForm) {
    gradeForm.addEventListener('submit', function(e) {
      e.preventDefault();
      if (currentSubmissionId) {
        const grade = qs('#gradeInput').value;
        const feedback = qs('#feedbackInput').value;
        
        // Here you would typically send an AJAX request to save the grade
        console.log('Grading submission:', currentSubmissionId, 'Grade:', grade, 'Feedback:', feedback);
        
        // Show loading state
        const submitBtn = gradeForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Saving...';
        submitBtn.disabled = true;

        // Simulate API call
        setTimeout(() => {
          closeGradeModal();
          
          // Show success message
          showToast('Grade saved successfully!', 'success');
          
          // Reload page to show updated grade
          location.reload();
        }, 1000);
      }
    });
  }

  // Toast notification function
  function showToast(message, type = 'info') {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 z-50 p-4 rounded-lg text-white transform transition-transform duration-300 translate-x-full ${
      type === 'success' ? 'bg-green-600' : 
      type === 'error' ? 'bg-red-600' : 
      'bg-blue-600'
    }`;
    toast.innerHTML = `
      <div class="flex items-center">
        <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} mr-2"></i>
        <span>${message}</span>
      </div>
    `;

    document.body.appendChild(toast);

    // Show toast
    setTimeout(() => {
      toast.classList.remove('translate-x-full');
    }, 100);

    // Hide toast after 3 seconds
    setTimeout(() => {
      toast.classList.add('translate-x-full');
      setTimeout(() => {
        if (document.body.contains(toast)) {
          document.body.removeChild(toast);
        }
      }, 300);
    }, 3000);
  }

  // Initialize on page load
  document.addEventListener('DOMContentLoaded', function() {
    console.log('Assignment submissions page loaded');
    
    // Add click handlers for modal close when clicking outside
    const modal = qs('#gradeModal');
    if (modal) {
      modal.addEventListener('click', function(e) {
        if (e.target === modal) {
          closeGradeModal();
        }
      });
    }

    // Add keyboard event handlers
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeGradeModal();
      }
    });
  });

})();
