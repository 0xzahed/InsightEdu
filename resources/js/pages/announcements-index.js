// announcements-index.js extracted from announcements/index.blade.php
(function(){
  function toggleContent(id){
    const fullContent = document.getElementById(`full-content-${id}`);
    if(!fullContent) return;
    const parent = fullContent.parentElement;
    if(!parent) return;
    const firstP = parent.querySelector('p:first-child');
    // The original 'Read more...' button is the first button before full-content div
    const buttons = parent.querySelectorAll('button');
    let readMoreBtn = null;
    buttons.forEach(btn=>{ if(btn.nextElementSibling === fullContent) readMoreBtn = btn; });

    const hidden = fullContent.classList.contains('hidden');
    if(hidden){
      fullContent.classList.remove('hidden');
      if(firstP) firstP.style.display = 'none';
      if(readMoreBtn) readMoreBtn.style.display = 'none';
    } else {
      fullContent.classList.add('hidden');
      if(firstP) firstP.style.display = 'block';
      if(readMoreBtn) readMoreBtn.style.display = 'inline';
    }
  }
  window.toggleContent = toggleContent; // preserve inline onclick usage
})();
