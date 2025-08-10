// Course Details page interactions
(function(){
  const container = document.querySelector('[data-course-details-root]') || document.body;
  window.scrollToSection = function(elementId){
    const el = document.getElementById(elementId);
    if(!el) return;
    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    el.classList.add('ring-2','ring-indigo-500','ring-opacity-50');
    setTimeout(()=>el.classList.remove('ring-2','ring-indigo-500','ring-opacity-50'),2000);
  };
})();
