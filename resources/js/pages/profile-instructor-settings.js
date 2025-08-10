// Instructor Profile Settings Page Script (extracted from Blade)
// Handles tab switching, bio char counter, and profile photo live preview.

(() => {
  function switchTab(tabName) {
    document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
    document.querySelectorAll('.tab-button').forEach(btn => {
      btn.classList.remove('border-purple-500', 'text-purple-600', 'bg-white');
      btn.classList.add('border-transparent', 'text-gray-500');
    });
    const tab = document.getElementById(`${tabName}-tab`);
    if (tab) tab.classList.remove('hidden');
    const activeBtn = document.querySelector(`[data-tab="${tabName}"]`);
    if (activeBtn) {
      activeBtn.classList.remove('border-transparent', 'text-gray-500');
      activeBtn.classList.add('border-purple-500', 'text-purple-600', 'bg-white');
    }
  }

  function initBioCounter() {
    const bio = document.getElementById('bio');
    const counter = document.getElementById('bio-count');
    if (!bio || !counter) return;
    const max = parseInt(bio.getAttribute('maxlength') || '500', 10);
    function update() {
      const len = bio.value.length;
      counter.textContent = `${len}/${max}`;
      if (len > max * 0.9) {
        counter.classList.add('text-red-500');
        counter.classList.remove('text-gray-400');
      } else {
        counter.classList.remove('text-red-500');
        counter.classList.add('text-gray-400');
      }
    }
    bio.addEventListener('input', update);
    update();
  }

  function initPhotoPreview() {
    const input = document.getElementById('profile-photo-input');
    if (!input) return;
    input.addEventListener('change', e => {
      const file = e.target.files?.[0];
      if (!file || !file.type.startsWith('image/')) return;
      const reader = new FileReader();
      reader.onload = ev => {
        const img = document.querySelector('.profile-photo-preview');
        if (img && ev.target?.result) {
          img.src = ev.target.result;
        }
      };
      reader.readAsDataURL(file);
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initBioCounter();
    initPhotoPreview();
  });

  window.switchTab = switchTab;
})();
