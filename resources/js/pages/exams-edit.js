// Exam Edit page: access control password field toggle

document.addEventListener('DOMContentLoaded', () => {
    const accessSelect = document.querySelector('select[name="access_control"]');
    const passwordField = document.getElementById('passwordField');
    if (!accessSelect || !passwordField) return;

    function updateVisibility() {
        if (accessSelect.value === 'password_required') passwordField.classList.remove('hidden');
        else passwordField.classList.add('hidden');
    }

    accessSelect.addEventListener('change', updateVisibility);
    updateVisibility();
});
