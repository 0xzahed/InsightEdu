// Instructor dashboard UI only (no business logic)
// Function names are explicit to make purpose clear.

document.addEventListener('DOMContentLoaded', () => {
  initInstructorQuickActionButtons();
  initInstructorCardHoverEffects();
  exposeInstructorHelpers();
});

function initInstructorQuickActionButtons() {
  document.querySelectorAll('[data-quick-action]').forEach(button => {
    button.addEventListener('click', () => {
      // Feature placeholder - implement actual functionality here
      console.log('Quick action clicked:', button.dataset.quickAction);
    });
  });
}

function initInstructorCardHoverEffects() {
  // Example: add a subtle shadow change on focus (accessibility enhancement)
  document.querySelectorAll('.card-hover').forEach(card => {
    card.addEventListener('focus', () => card.classList.add('ring', 'ring-indigo-200'));
    card.addEventListener('blur', () => card.classList.remove('ring', 'ring-indigo-200'));
  });
}

function exposeInstructorHelpers() {
  window.InstructorDashboardUI = {
    initInstructorQuickActionButtons,
    initInstructorCardHoverEffects
  };
}