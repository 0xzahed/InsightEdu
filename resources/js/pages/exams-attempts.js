// Exams Attempts page: AJAX grading autosave for each attempt form

document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('.js-grade-form');

    const debounce = (fn, delay) => {
        let t; return (...args) => { clearTimeout(t); t = setTimeout(() => fn.apply(null, args), delay); };
    };

    async function submitForm(form, showIndicator = true) {
        const saved = form.querySelector('.js-saved-indicator');
        if (saved && showIndicator) saved.classList.add('hidden');
        const url = form.getAttribute('action');
        const fd = new FormData(form);
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                body: fd
            });
            const data = await res.json().catch(() => ({}));
            if (data?.success && saved && showIndicator) {
                saved.textContent = 'Saved';
                saved.classList.remove('hidden');
                setTimeout(() => saved.classList.add('hidden'), 1200);
            }
        } catch (e) {
            console.error('Grade save failed', e);
        }
    }

    forms.forEach(form => {
        form.addEventListener('submit', e => { e.preventDefault(); submitForm(form, true); });
        const debounced = debounce(() => submitForm(form, false), 500);
        form.querySelectorAll('input[name="score"], input[name="feedback"]').forEach(inp => {
            inp.addEventListener('input', debounced);
            inp.addEventListener('change', debounced);
        });
    });
});
