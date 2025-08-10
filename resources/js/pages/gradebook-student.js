// Gradebook Student Page Script
// Reads embedded JSON, initializes charts, and provides small UI helpers.

(() => {
  // Apply widths from data attributes
  function applyWidths() {
    document.querySelectorAll('[data-width]').forEach((el) => {
      const w = el.getAttribute('data-width');
      if (w !== null) el.style.width = `${w}%`;
    });
  }

  // Read JSON data from script tags
  function readJson(id) {
    const el = document.getElementById(id);
    try {
      return JSON.parse(el?.textContent || '[]');
    } catch {
      return [];
    }
  }

  function initCharts() {
    // Chart.js is loaded via CDN and exposed as global Chart
    if (typeof Chart === 'undefined') return;

    const gradeDistData = readJson('grade-dist-data');
    const perfLabels = readJson('perf-labels-data');
    const perfValues = readJson('perf-values-data');

    // Grade Distribution Chart
    const gradeDistCanvas = document.getElementById('gradeDistributionChart');
    if (gradeDistCanvas) {
      const gradeDistCtx = gradeDistCanvas.getContext('2d');
      new Chart(gradeDistCtx, {
        type: 'doughnut',
        data: {
          labels: ['A', 'B', 'C', 'D', 'F'],
          datasets: [
            {
              data: gradeDistData,
              backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444', '#6b7280'],
              borderWidth: 2,
              borderColor: '#ffffff',
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { position: 'bottom' },
          },
        },
      });
    }

    // Performance Trend Chart
    const perfTrendCanvas = document.getElementById('performanceTrendChart');
    if (perfTrendCanvas) {
      const perfTrendCtx = perfTrendCanvas.getContext('2d');
      new Chart(perfTrendCtx, {
        type: 'line',
        data: {
          labels: perfLabels,
          datasets: [
            {
              label: 'My Performance',
              data: perfValues,
              borderColor: '#3b82f6',
              backgroundColor: 'rgba(59, 130, 246, 0.1)',
              borderWidth: 3,
              fill: true,
              tension: 0.4,
              pointBackgroundColor: '#3b82f6',
              pointBorderColor: '#ffffff',
              pointBorderWidth: 2,
              pointRadius: 5,
            },
          ],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { display: false } },
          scales: {
            y: {
              beginAtZero: false,
              min: 60,
              max: 100,
              ticks: {
                callback(value) {
                  return `${value}%`;
                },
              },
            },
          },
        },
      });
    }
  }

  // Toast Notification
  function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className =
      'fixed top-4 right-4 z-50 px-6 py-3 rounded-lg text-white font-medium transition-all duration-300 transform translate-x-full';

    if (type === 'success') toast.classList.add('bg-green-600');
    else if (type === 'error') toast.classList.add('bg-red-600');
    else toast.classList.add('bg-blue-600');

    toast.textContent = message;
    document.body.appendChild(toast);

    setTimeout(() => {
      toast.classList.remove('translate-x-full');
    }, 100);

    setTimeout(() => {
      toast.classList.add('translate-x-full');
      setTimeout(() => document.body.removeChild(toast), 300);
    }, 3000);
  }

  // Expose functions used by buttons
  function downloadTranscript() {
    showToast('Downloading transcript...', 'info');
    // Implement download functionality here if needed
  }

  function printGrades() {
    window.print();
  }

  window.downloadTranscript = downloadTranscript;
  window.printGrades = printGrades;

  document.addEventListener('DOMContentLoaded', () => {
    applyWidths();
    initCharts();
  });
})();
