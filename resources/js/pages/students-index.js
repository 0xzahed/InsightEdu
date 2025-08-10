// Students Index Page Interactions
// Extracted from Blade inline script.

(function () {
  // Utility: toast/notification
  function showToast(message, color = 'blue', timeout = 2000, spinner = false) {
    const el = document.createElement('div');
    el.className = `fixed top-4 right-4 bg-${color}-600 text-white px-4 py-2 rounded-lg shadow-lg z-50 flex items-center`;
    el.innerHTML = `${spinner ? '<i class=\"fas fa-spinner fa-spin mr-2\"></i>' : ''}${message}`;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), timeout);
  }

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

    showToast(`Filtering by: ${filter.replace('-', ' ')}`, 'blue');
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

  // Individual actions (still placeholders)
  function alertBox(title, lines) {
    alert(`${title}:\n\n${lines.join('\n')}`);
  }

  window.viewStudentProfile = (id) =>
    alertBox(`Opening detailed profile for ${id}`, [
      '👤 Complete student information',
      '📊 Academic history and performance',
      '📋 Course enrollment details',
      '📈 Grade trends and analytics',
      '💬 Communication history',
      '📅 Attendance and participation',
      '🎯 Goals and achievements',
      '📄 Academic transcripts',
    ]);

  window.messageStudent = (id) =>
    alertBox(`Opening message composer for ${id}`, [
      '📧 Send direct message',
      '📱 SMS notification option',
      '🔔 Priority level settings',
      '📎 Attach files',
      '📅 Schedule message',
      '📋 Message templates',
      '👥 CC other instructors',
      '📊 Track message status',
    ]);

  window.viewGrades = (id) =>
    alertBox(`Opening grade overview for ${id}`, [
      '📊 All course grades',
      '📈 Performance trends',
      '📋 Assignment breakdown',
      '📅 Grade history timeline',
      '💯 GPA calculation',
      '📝 Instructor feedback',
      '🎯 Academic goals',
      '📄 Progress reports',
    ]);

  window.sendBulkMessage = () =>
    alertBox('Opening bulk message composer', [
      '📧 Send to all students or selected',
      '📱 Multiple delivery options',
      '🔔 Priority and urgency settings',
      '📎 Attach files and resources',
      '📅 Schedule for optimal timing',
      '📋 Use message templates',
      '📊 Track delivery and engagement',
      '👥 Filter by course or status',
    ]);

  window.exportAllStudents = () =>
    alertBox('Exporting all student data', [
      '📊 Complete student roster',
      '📈 Academic performance data',
      '📧 Contact information',
      '📋 Course enrollment history',
      '📄 Formats: CSV, Excel, PDF',
      '🔒 Privacy-compliant export',
      '💾 Download starting...'],
    );

  window.bulkMessage = () => {
    const selected = document.querySelectorAll('.student-checkbox:checked').length;
    alertBox(`Sending message to ${selected} selected students`, [
      '📧 Compose message',
      '📱 Delivery method',
      '🔔 Priority level',
      '📎 Attach files',
      '📅 Schedule delivery',
      '📊 Track responses',
    ]);
  };

  window.bulkExport = () => {
    const selected = document.querySelectorAll('.student-checkbox:checked').length;
    alertBox(`Exporting data for ${selected} selected students`, [
      '📊 Selected student data',
      '📈 Performance metrics',
      '📋 Course information',
      '📄 Multiple formats',
      '💾 Download starting...',
    ]);
  };

  window.bulkEnroll = () => {
    const selected = document.querySelectorAll('.student-checkbox:checked').length;
    alertBox(`Enrolling ${selected} selected students`, [
      '📚 Choose target course',
      '📅 Select semester',
      '✅ Check prerequisites',
      '📧 Send notifications',
      '📋 Update records',
    ]);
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
      showToast('Filtering by course...', 'blue', 1000, true);
      setTimeout(() => {
        showToast(courseId ? 'Filtered by selected course' : 'Showing all courses', 'green');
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
