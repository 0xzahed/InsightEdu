// assignments-index.js extracted from assignments/index.blade.php
(function(){
  function qsa(sel,ctx=document){ return Array.from(ctx.querySelectorAll(sel)); }
  function qs(sel,ctx=document){ return ctx.querySelector(sel); }

  function setActiveButton(filter){
    const buttons = qsa('.filter-btn');
    buttons.forEach(btn=>{ btn.classList.remove('bg-blue-600','text-white'); btn.classList.add('bg-gray-100','text-gray-700'); });
    const active = document.getElementById(filter + 'Btn');
    if(active){ active.classList.add('bg-blue-600','text-white'); active.classList.remove('bg-gray-100','text-gray-700'); }
  }

  function applyFilter(filter){
    const cards = qsa('.assignment-card');
    cards.forEach(card=>{
      const status = card.dataset.status;
      const submission = card.dataset.submission;
      let show = false;
      switch(filter){
        case 'all': show = true; break;
        case 'active': show = status === 'published' || status === 'active'; break;
        case 'draft': show = status === 'draft'; break;
        case 'closed': show = status === 'closed'; break;
        case 'pending': show = submission === 'pending'; break;
        case 'submitted': show = submission === 'submitted'; break;
        case 'overdue': show = submission === 'overdue'; break;
      }
      if(show){
        card.style.display='block';
        card.style.animation='fadeIn 0.3s ease-in';
      } else {
        card.style.display='none';
      }
    });
  }

  window.filterAssignments = function(filter){
    setActiveButton(filter);
    applyFilter(filter);
  };

  function initHoverEffects(){
    qsa('.assignment-card').forEach(card=>{
      card.addEventListener('mouseenter', function(){ this.style.transform='translateY(-4px) scale(1.02)'; });
      card.addEventListener('mouseleave', function(){ this.style.transform='translateY(0) scale(1)'; });
    });
  }

  document.addEventListener('DOMContentLoaded', ()=>{
    filterAssignments('all');
    initHoverEffects();
  });
})();
