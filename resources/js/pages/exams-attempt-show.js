// Minimal interaction only: confirm before submit (all grading logic handled in PHP)
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('form[action*="grade-attempt"]');
    if (!form) return;
    form.addEventListener('submit', (e) => {
        if (!confirm('Submit grade now?')) {
            e.preventDefault();
        }
    });
});
