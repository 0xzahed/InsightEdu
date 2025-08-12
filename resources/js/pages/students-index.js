// Students Index Page Interactions
// Extracted from Blade inline script.

(function () {

  // Filter buttons
  window.filterStudents = function filterStudents(filter, evt) {
    document.querySelectorAll('.filter-btn').forEach((btn) => {
      btn.classList.remove('active');
      btn.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
    });

    const target = evt?.target || window.event?.target;
    if (target) {
      target.classList.add('active');
      target.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
    }

    console.log(`Filtering by: ${filter.replace('-', ' ')}`);
  };

  // Select all toggle
  window.toggleSelectAll = function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const selectAllHeader = document.getElementById('selectAllHeader');
    const checkboxes = document.querySelectorAll('.student-checkbox');
    const bulkActions = document.getElementById('bulkActions');

    const isChecked = (selectAll && selectAll.checked) || (selectAllHeader && selectAllHeader.checked);
    if (selectAll) selectAll.checked = isChecked;
    if (selectAllHeader) selectAllHeader.checked = isChecked;

    checkboxes.forEach((c) => (c.checked = isChecked));

    if (bulkActions) {
      bulkActions.classList.toggle('hidden', !isChecked);
      bulkActions.classList.toggle('flex', isChecked);
    }
  };

  // Individual actions - implement actual functionality
  window.viewStudentProfile = (id) => {
    // TODO: Navigate to student profile page
    console.log('View profile for student:', id);
  };

  window.messageStudent = (id) => {
    // TODO: Open message composer
    console.log('Message student:', id);
  };

  window.viewGrades = (id) => {
    // TODO: Navigate to student grades page
    console.log('View grades for student:', id);
  };

  window.sendBulkMessage = () => {
    // TODO: Open bulk message composer
    console.log('Send bulk message');
  };

  window.exportAllStudents = () => {
    // TODO: Implement export functionality
    console.log('Export all students');
  };

  window.bulkMessage = () => {
    const selected = document.querySelectorAll('.student-checkbox:checked').length;
    // TODO: Implement bulk message functionality
    console.log(`Send message to ${selected} selected students`);
  };

  window.bulkExport = () => {
    const selected = document.querySelectorAll('.student-checkbox:checked').length;
    // TODO: Implement bulk export functionality
    console.log(`Export data for ${selected} selected students`);
  };

  window.bulkEnroll = () => {
    const selected = document.querySelectorAll('.student-checkbox:checked').length;
    // TODO: Implement bulk enrollment functionality
    console.log(`Enroll ${selected} selected students`);
  };

  function updateVisibleCount(searching = false) {
    const container = document.getElementById('studentsPage');
    if (!container) return;
    const total = parseInt(container.dataset.totalStudents || '0', 10);
    const rows = Array.from(document.querySelectorAll('.student-row'));
    const visible = rows.filter((r) => r.style.display === '' || r.style.display === 'table-row' || !r.getAttribute('style')).length;
    const label = document.querySelector('.text-gray-600.text-sm');
    if (label) label.textContent = `Showing ${visible} of ${total} students${searching ? ' (filtered)' : ''}`;
  }

  function initSearch() {
    const input = document.querySelector('input[placeholder="Search students..."]');
    if (!input) return;
    input.addEventListener('input', (e) => {
      const term = e.target.value.toLowerCase();
      document.querySelectorAll('.student-row').forEach((row) => {
        const name = row.querySelector('.text-sm.font-medium')?.textContent.toLowerCase() || '';
        const email = row.querySelector('.text-sm.text-gray-500')?.textContent.toLowerCase() || '';
        const sid = row.querySelector('td:nth-child(3)')?.textContent.toLowerCase() || '';
        row.style.display = name.includes(term) || email.includes(term) || sid.includes(term) ? '' : 'none';
      });
      updateVisibleCount(!!term);
    });
  }

  function initCheckboxes() {
    document.querySelectorAll('.student-checkbox').forEach((checkbox) => {
      checkbox.addEventListener('change', () => {
        const anyChecked = document.querySelectorAll('.student-checkbox:checked').length > 0;
        const bulkActions = document.getElementById('bulkActions');
        if (bulkActions) {
          bulkActions.classList.toggle('hidden', !anyChecked);
          bulkActions.classList.toggle('flex', anyChecked);
        }
        const all = document.querySelectorAll('.student-checkbox');
        const allSelected = all.length === document.querySelectorAll('.student-checkbox:checked').length;
        const selectAll = document.getElementById('selectAll');
        const selectAllHeader = document.getElementById('selectAllHeader');
        if (selectAll) selectAll.checked = allSelected;
        if (selectAllHeader) selectAllHeader.checked = allSelected;
      });
    });
  }

  function initCourseFilter() {
    const courseFilter = document.getElementById('courseFilter');
    if (!courseFilter) return;
    courseFilter.addEventListener('change', (e) => {
      const courseId = e.target.value;
      console.log('Filtering by course...');
      setTimeout(() => {
        console.log(courseId ? 'Filtered by selected course' : 'Showing all courses');
      }, 1000);
    });
  }

  function initStatsPulse() {
    function pulse() {
      document.querySelectorAll('.stats-card, .bg-green-500, .bg-yellow-500, .bg-red-500').forEach((card) => {
        card.style.transform = 'scale(1.02)';
        setTimeout(() => {
          card.style.transform = 'scale(1)';
        }, 200);
      });
    }
    setInterval(pulse, 30000);
  }

  document.addEventListener('DOMContentLoaded', () => {
    initSearch();
    initCheckboxes();
    initCourseFilter();
    initStatsPulse();
  });
})();