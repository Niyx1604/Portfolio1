(() => {
  const origError = console.error.bind(console);
  console.error = function(...args){
    const msg = String(args[0] || '');
    if (msg.includes('Image load error') || msg.includes('Image failed to load')) return;
    return origError(...args);
  };

  function animateSkillBarsSafe(){
    const el = document.getElementById('skills');
    if (!el) return;
    if (!('IntersectionObserver' in window)) return;
    const io = new IntersectionObserver((entries)=>{
      entries.forEach((entry)=>{
        if (entry.isIntersecting) {
          el.querySelectorAll('.skill-progress').forEach((bar, i)=>{
            const w = bar.style.width;
            bar.style.width = '0%';
            setTimeout(()=>{ bar.style.width = w; }, 200*i);
          });
          io.unobserve(el);
        }
      });
    }, { threshold: 0.3 });
    io.observe(el);
  }

  window.animateSkillBars = animateSkillBarsSafe;
  function applyImageFallback(){
    const imgs = document.querySelectorAll('img.cert-image');
    imgs.forEach(img => {
      if (img.dataset.fallbackBound) return;
      img.dataset.fallbackBound = '1';
      img.onerror = function(){ if (img.dataset.fallbackApplied) return; img.dataset.fallbackApplied='1'; img.src = '/assets/cert-placeholder.svg'; };
    });
  }
  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', applyImageFallback); } else { applyImageFallback(); }
})();
