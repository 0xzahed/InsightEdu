// Exams Index Page Script
// Provides filtering and entry animations for exam cards.

(() => {
  function filterExams(filter, evt) {
    // Update active button
    const buttons = document.querySelectorAll('.filter-btn');
    buttons.forEach((btn) => {
      btn.classList.remove('active', 'bg-blue-600', 'text-white');
      btn.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
    });

    // Determine the clicked target from inline handler context
  const target = evt ? evt.target : null;
    if (target && target.classList) {
      target.classList.add('active', 'bg-blue-600', 'text-white');
      target.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-gray-200');
    }

    // Filter exams
    const examCards = document.querySelectorAll('.exam-card');
    examCards.forEach((card) => {
      let shouldShow = true;

      if (filter === 'all') {
        shouldShow = true;
      } else if (filter === 'published') {
        shouldShow = card.dataset.status === 'published';
      } else if (filter === 'draft') {
        shouldShow = card.dataset.status === 'draft';
      } else if (filter === 'completed') {
        shouldShow = card.dataset.completion === 'completed';
      } else if (filter === 'pending') {
        shouldShow = card.dataset.completion === 'pending';
      } else if (filter === 'available') {
        shouldShow = card.dataset.availability === 'available';
      }

      if (shouldShow) {
        card.style.display = 'block';
        card.classList.add('fade-in');
      } else {
        card.style.display = 'none';
        card.classList.remove('fade-in');
      }
    });
  }

  // Expose for inline onclick handlers in the Blade template
  window.filterExams = filterExams;

  document.addEventListener('DOMContentLoaded', () => {
    // Add fade-in animation with stagger
    document.querySelectorAll('.exam-card').forEach((card, index) => {
      card.style.animationDelay = `${index * 0.1}s`;
      card.classList.add('fade-in');
    });
  });
})();
