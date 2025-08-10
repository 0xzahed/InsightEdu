// Student Profile Settings Page Script (simplified layout)
// Handles profile photo live preview, bio character counter.

(() => {
  function initPhotoPreview() {
    let input = document.getElementById('profile-photo-input');
    if (!input) {
      input = document.querySelector('input[name="profile_photo"]');
    }
    if (!input) return;
    input.addEventListener('change', e => {
      const file = e.target.files?.[0];
      if (!file) return;
      if (!file.type.startsWith('image/')) return;
      if (file.size > 5 * 1024 * 1024) { // 5MB
        alert('File size must be less than 5MB');
        input.value = '';
        return;
      }
      const reader = new FileReader();
      reader.onload = ev => {
        const previews = document.querySelectorAll('.profile-photo-preview');
        previews.forEach(preview => {
          if (preview.tagName === 'IMG') {
            preview.src = ev.target?.result;
          } else {
            // Replace placeholder div with img
            const img = document.createElement('img');
            img.className = preview.className + ' object-cover';
            img.src = ev.target?.result;
            img.alt = 'Profile Photo';
            preview.parentNode.replaceChild(img, preview);
          }
        });
      };
      reader.readAsDataURL(file);
    });
  }

  function initBioCounter() {
    const bio = document.getElementById('bio');
    const counter = document.getElementById('bio-count');
    if (!bio || !counter) return;
    const max = bio.getAttribute('maxlength') ? parseInt(bio.getAttribute('maxlength'), 10) : 500;
    function update() {
      const len = bio.value.length;
      counter.textContent = `${len}/${max}`;
      if (len > max) {
        counter.classList.add('text-red-600');
        counter.classList.remove('text-gray-400');
      } else if (len > max * 0.9) { // warn when >90%
        counter.classList.add('text-amber-500');
        counter.classList.remove('text-red-600');
      } else {
        counter.classList.remove('text-red-600', 'text-amber-500');
        counter.classList.add('text-gray-400');
      }
    }
    bio.addEventListener('input', update);
    update();
  }

  document.addEventListener('DOMContentLoaded', () => {
    initPhotoPreview();
    initBioCounter();
  });
})();
