// Student dashboard specific enhancements (progress bars, periodic refresh)
document.addEventListener('DOMContentLoaded', () => {
  // Animate any progress bars that specify data-progress or inline width
  document.querySelectorAll('.progress-bar').forEach(bar => {
    const target = bar.dataset.progress || bar.style.width || '0%';
    bar.style.width = '0%';
    setTimeout(() => bar.style.width = target, 80);
  });

  // Lightweight periodic log (placeholder for future fetch refresh)
  setInterval(() => {
    // console.debug('Student dashboard heartbeat');
  }, 30000);
});
