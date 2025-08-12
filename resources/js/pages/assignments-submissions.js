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
    if (!submissionId) {
      console.error('No submission ID provided');
      return;
    }
    
    currentSubmissionId = submissionId;
    
    // Find the row with this submission to get current grade
    const rows = qsa('.submission-row');
    let currentGrade = '';
    let currentFeedback = '';
    
    rows.forEach((row) => {
      const gradeButton = row.querySelector(`[onclick="gradeSubmission(${submissionId})"]`) || 
                         row.querySelector(`[onclick*="gradeSubmission(${submissionId})"]`);
      if (gradeButton) {
        // Try to get current grade from the grade cell (4th column)
        const gradeCell = row.children[3];
        if (gradeCell) {
          const gradeText = gradeCell.textContent.trim();
          
          if (!gradeText.includes('Pending')) {
            // Extract the number before the slash
            const gradeMatch = gradeText.match(/(\d+(?:\.\d+)?)\//);
            if (gradeMatch) {
              currentGrade = gradeMatch[1];
            }
          }
        }
      }
    });
    
    // Fill the form with current values
    const gradeInput = qs('#gradeInput');
    const feedbackInput = qs('#feedbackInput');
    
    if (gradeInput) {
      gradeInput.value = currentGrade;
    }
    if (feedbackInput) {
      feedbackInput.value = currentFeedback;
    }
    
    // Show modal
    const modal = qs('#gradeModal');
    if (modal) {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      
      // Focus on grade input
      if (gradeInput) {
        setTimeout(() => {
          gradeInput.focus();
        }, 100);
      }
    } else {
      console.error('Error: Grade modal not found. Please refresh the page and try again.');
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

  // Update Assignment Marks Modal functions
  window.updateAssignmentMarks = function() {
    const modal = qs('#updateMarksModal');
    if (modal) {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }
  };

  window.closeUpdateMarksModal = function() {
    const modal = qs('#updateMarksModal');
    if (modal) {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
    const form = qs('#updateMarksForm');
    if (form) {
      form.reset();
    }
  };

  // Placeholder functions
  window.exportSubmissions = function() {
    console.log('Export functionality will be implemented');
  };

  window.bulkGrade = function() {
    console.log('Bulk grade functionality will be implemented');
  };

  window.viewSubmission = function(submissionId) {
    // Create and show submission view modal
    fetch(`/assignments/submissions/${submissionId}/view`, {
      method: 'GET',
      headers: {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      }
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        showSubmissionModal(data.submission);
      } else {
        alert('Failed to load submission details');
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Error loading submission details');
    });
  };

  function showSubmissionModal(submission) {
    // Remove existing modal if any
    const existingModal = qs('#submissionViewModal');
    if (existingModal) {
      existingModal.remove();
    }

    // Create modal HTML
    const modalHTML = `
      <div id="submissionViewModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
          <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-semibold text-gray-800">
                Submission by ${submission.student_name}
              </h3>
              <button onclick="closeSubmissionModal()" class="text-gray-400 hover:text-gray-600">
                <i class="text-xl fas fa-times"></i>
              </button>
            </div>
          </div>
          <div class="p-6 space-y-6">
            <!-- Submission Info -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <div class="grid grid-cols-2 gap-4 text-sm">
                <div><strong>Submitted:</strong> ${new Date(submission.submitted_at).toLocaleString()}</div>
                <div><strong>Status:</strong> <span class="${submission.is_late ? 'text-red-600' : 'text-green-600'}">${submission.is_late ? 'Late' : 'On Time'}</span></div>
              </div>
            </div>

            ${submission.submission_text ? `
            <!-- Text Submission -->
            <div>
              <h4 class="font-medium text-gray-800 mb-2">Text Submission:</h4>
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="whitespace-pre-wrap text-gray-700">${submission.submission_text}</div>
              </div>
            </div>
            ` : ''}

            ${submission.submission_files && submission.submission_files.length > 0 ? `
            <!-- Files -->
            <div>
              <h4 class="font-medium text-gray-800 mb-2">Submitted Files:</h4>
              <div class="space-y-2">
                ${submission.submission_files.map((file, index) => `
                  <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                    <div class="flex items-center">
                      <i class="fas fa-file text-gray-500 mr-2"></i>
                      <span class="text-sm text-gray-700">${file.original_name || file.name}</span>
                      ${file.size ? `<span class="text-xs text-gray-500 ml-2">(${(file.size / 1024 / 1024).toFixed(2)} MB)</span>` : ''}
                    </div>
                    ${file.drive_link ? 
                      `<a href="${file.drive_link}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm"><i class="fas fa-external-link-alt mr-1"></i>View</a>` :
                      `<a href="/assignments/submissions/${submission.id}/download/${index}" class="text-blue-600 hover:text-blue-800 text-sm"><i class="fas fa-download mr-1"></i>Download</a>`
                    }
                  </div>
                `).join('')}
              </div>
            </div>
            ` : ''}

            ${submission.submission_urls && (submission.submission_urls.live_url || submission.submission_urls.github_url) ? `
            <!-- URLs -->
            <div>
              <h4 class="font-medium text-gray-800 mb-2">Project URLs:</h4>
              <div class="space-y-2">
                ${submission.submission_urls.live_url ? `
                  <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                    <span class="text-sm text-gray-700">Live Demo:</span>
                    <a href="${submission.submission_urls.live_url}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                      <i class="fas fa-external-link-alt mr-1"></i>Visit
                    </a>
                  </div>
                ` : ''}
                ${submission.submission_urls.github_url ? `
                  <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded-lg">
                    <span class="text-sm text-gray-700">GitHub Repository:</span>
                    <a href="${submission.submission_urls.github_url}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                      <i class="fas fa-external-link-alt mr-1"></i>View Code
                    </a>
                  </div>
                ` : ''}
              </div>
            </div>
            ` : ''}

            ${submission.comments ? `
            <!-- Comments -->
            <div>
              <h4 class="font-medium text-gray-800 mb-2">Student Comments:</h4>
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="whitespace-pre-wrap text-gray-700">${submission.comments}</div>
              </div>
            </div>
            ` : ''}

            <!-- Actions -->
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
              <button onclick="closeSubmissionModal()" class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">
                Close
              </button>
              <button onclick="gradeSubmission(${submission.id}); closeSubmissionModal();" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                <i class="fas fa-edit mr-2"></i>Grade Submission
              </button>
            </div>
          </div>
        </div>
      </div>
    `;

    // Add modal to page
    document.body.insertAdjacentHTML('beforeend', modalHTML);
  }

  window.closeSubmissionModal = function() {
    const modal = qs('#submissionViewModal');
    if (modal) {
      modal.remove();
    }
  };

  window.downloadSubmission = function(submissionId) {
    console.log('Download submission functionality will be implemented');
  };

  // Handle grade form submission
  const gradeForm = qs('#gradeForm');
  if (gradeForm) {
    gradeForm.addEventListener('submit', function(e) {
      e.preventDefault();
      if (currentSubmissionId) {
        const grade = qs('#gradeInput').value;
        const feedback = qs('#feedbackInput').value;
        
        // Show loading state
        const submitBtn = gradeForm.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.textContent = 'Saving...';
        submitBtn.disabled = true;

        // Get CSRF token
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Send AJAX request to save grade
        fetch(`/assignments/submissions/${currentSubmissionId}/grade`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
          },
          body: JSON.stringify({
            grade: parseFloat(grade),
            feedback: feedback
          })
        })
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          if (data.success) {
            closeGradeModal();
            console.log('Grade saved successfully!');
            
            // Update the grade display in the table
            if (data.data && data.data.grade !== undefined && data.data.max_marks !== undefined) {
              updateGradeDisplay(currentSubmissionId, data.data);
            } else {
              // Fallback to page reload
              console.log('Grade saved! Refreshing page...');
              setTimeout(() => {
                window.location.reload();
              }, 1500);
            }
          } else {
            console.log(data.message || 'Failed to save grade');
          }
        })
        .catch(error => {
          console.error('Error saving grade:', error);
          console.log('Error saving grade. Please try again.');
        })
        .finally(() => {
          submitBtn.textContent = originalText;
          submitBtn.disabled = false;
        });
      }
    });
  }

  // Handle update marks form submission
  const updateMarksForm = qs('#updateMarksForm');
  if (updateMarksForm) {
    updateMarksForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      const newMarks = qs('#newMarksInput').value;
      const updateOption = qs('#updateOption').value;
      
      if (!newMarks || parseFloat(newMarks) <= 0) {
        console.log('Please enter a valid marks value');
        return;
      }
      
      // Show loading state
      const submitBtn = updateMarksForm.querySelector('button[type="submit"]');
      const originalText = submitBtn.textContent;
      submitBtn.textContent = 'Updating...';
      submitBtn.disabled = true;

      // Get CSRF token
      const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
      
      // Get assignment ID from URL
      const pathParts = window.location.pathname.split('/');
      const assignmentId = pathParts[pathParts.indexOf('assignments') + 1];

      // Send AJAX request to update assignment marks
      fetch(`/assignments/${assignmentId}/update-marks`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': token,
          'Accept': 'application/json'
        },
        body: JSON.stringify({
          new_marks: parseFloat(newMarks),
          update_option: updateOption
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          closeUpdateMarksModal();
          console.log('Assignment marks updated successfully!');
          
          // Reload the page to reflect changes
          setTimeout(() => {
            window.location.reload();
          }, 1500);
        } else {
          console.log(data.message || 'Failed to update assignment marks');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        console.log('Error updating assignment marks. Please try again.');
      })
      .finally(() => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
      });
    });
  }

  // Function to update grade display in table
  function updateGradeDisplay(submissionId, gradeData) {
    const rows = qsa('.submission-row');
    let found = false;
    
    rows.forEach((row) => {
      // Look for the grade button with the specific submission ID
      const gradeButton = row.querySelector(`[onclick="gradeSubmission(${submissionId})"]`) || 
                         row.querySelector(`[onclick*="gradeSubmission(${submissionId})"]`);
      
      if (gradeButton) {
        found = true;
        
        // Find the grade cell (4th column, index 3)
        const gradeCell = row.children[3];
        if (gradeCell) {
          // Create new grade content
          const newGradeContent = `
            <div class="text-sm font-medium text-gray-900">
              ${gradeData.grade}/${gradeData.max_marks}
            </div>
            <div class="text-sm text-gray-500">
              ${gradeData.percentage}%
            </div>
          `;
          
          // Update the grade cell content with animation
          gradeCell.style.opacity = '0.5';
          setTimeout(() => {
            gradeCell.innerHTML = newGradeContent;
            gradeCell.style.opacity = '1';
            gradeCell.style.transition = 'opacity 0.3s ease';
          }, 100);
          
          // Update button styling and text
          gradeButton.className = 'inline-flex items-center px-3 py-1 rounded-md text-sm font-medium transition-colors bg-green-100 text-green-800 hover:bg-green-200';
          gradeButton.title = 'Edit Grade';
          gradeButton.innerHTML = '<i class="fas fa-edit mr-1"></i>Edit Grade';
          
          // Update statistics on the page
          updateStatistics();
        }
      }
    });
    
    if (!found) {
      // Force page reload as fallback
      console.log('Grade saved successfully! Refreshing page...');
      setTimeout(() => {
        window.location.reload();
      }, 1500);
    }
  }

  // Function to update statistics after grading
  function updateStatistics() {
    try {
      // Update graded count
      const gradedElements = qsa('.submission-row').filter(row => {
        const gradeCell = row.children[3];
        return gradeCell && !gradeCell.textContent.includes('Pending');
      });
      
      const gradedCount = gradedElements.length;
      const totalCount = qsa('.submission-row').length;
      const pendingCount = totalCount - gradedCount;
      
      // Update statistics cards if they exist
      const statsCards = qsa('.bg-white.p-6.rounded-xl.shadow-sm');
      if (statsCards.length >= 4) {
        // Update graded count (second card)
        const gradedCard = statsCards[1].querySelector('.text-2xl.font-bold');
        if (gradedCard) gradedCard.textContent = gradedCount;
        
        // Update pending count (third card)
        const pendingCard = statsCards[2].querySelector('.text-2xl.font-bold');
        if (pendingCard) pendingCard.textContent = pendingCount;
        
        // Calculate and update average grade
        let totalGrade = 0;
        gradedElements.forEach(row => {
          const gradeText = row.children[3].textContent;
          const gradeMatch = gradeText.match(/(\d+(?:\.\d+)?)\//);
          if (gradeMatch) {
            totalGrade += parseFloat(gradeMatch[1]);
          }
        });
        
        const averageGrade = gradedCount > 0 ? (totalGrade / gradedCount) : 0;
        const avgCard = statsCards[3].querySelector('.text-2xl.font-bold');
        if (avgCard) avgCard.textContent = averageGrade.toFixed(1) + '%';
      }
    } catch (error) {
      console.error('Error updating statistics:', error);
    }
  }

  // Initialize on page load
  document.addEventListener('DOMContentLoaded', function() {
    // Add click handlers for modal close when clicking outside
    const modal = qs('#gradeModal');
    if (modal) {
      modal.addEventListener('click', function(e) {
        if (e.target === modal) {
          closeGradeModal();
        }
      });
    }

    const updateMarksModal = qs('#updateMarksModal');
    if (updateMarksModal) {
      updateMarksModal.addEventListener('click', function(e) {
        if (e.target === updateMarksModal) {
          closeUpdateMarksModal();
        }
      });
    }

    // Add keyboard event handlers
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeGradeModal();
        closeUpdateMarksModal();
      }
    });
    
    // Test AJAX endpoint
    console.log('🌐 Testing if submissions exist for AJAX calls...');
    const firstGradeButton = gradeButtons[0];
    if (firstGradeButton) {
      const onclick = firstGradeButton.getAttribute('onclick');
      const submissionIdMatch = onclick.match(/gradeSubmission\((\d+)\)/);
      if (submissionIdMatch) {
        const submissionId = submissionIdMatch[1];
        console.log('� First submission ID found:', submissionId);
        console.log('🌐 AJAX endpoint would be:', `/assignments/submissions/${submissionId}/grade`);
      }
    }
    
    console.log('✅ Page initialization complete');
  });

})();
