(() => {
  function svgPlaceholder(title, org) {
    const safeTitle = (title || 'Certificate').slice(0, 42);
    const safeOrg = (org || '').slice(0, 48);
    const svg = `<?xml version='1.0' encoding='UTF-8'?>
<svg xmlns='http://www.w3.org/2000/svg' width='1200' height='800' viewBox='0 0 1200 800'>
  <defs><linearGradient id='g' x1='0' x2='1' y1='0' y2='1'><stop offset='0%' stop-color='#eef2ff'/><stop offset='100%' stop-color='#f8fafc'/></linearGradient></defs>
  <rect x='0' y='0' width='1200' height='800' fill='url(#g)'/>
  <rect x='40' y='40' width='1120' height='720' rx='24' fill='#fff' stroke='#cbd5e1' stroke-width='4'/>
  <text x='600' y='360' text-anchor='middle' font-size='40' font-family='Segoe UI, Roboto' fill='#0f172a'>${safeTitle}</text>
  <text x='600' y='420' text-anchor='middle' font-size='22' font-family='Segoe UI, Roboto' fill='#475569'>${safeOrg}</text>
  <text x='600' y='520' text-anchor='middle' font-size='16' font-family='Segoe UI, Roboto' fill='#64748b'>Preview placeholder • upload real image</text>
 </svg>`;
    return 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(svg);
  }

  function createCardFromItem(item) {
    const el = document.createElement('div'); el.className = 'certification-item';
    const content = document.createElement('div'); content.className = 'cert-content';
    const img = document.createElement('img'); img.className = 'cert-image'; img.alt = `${item.name} certificate`;
    const isImage = ['png','jpg','jpeg','webp','gif'].includes(String(item.ext).toLowerCase());
    const primary = isImage ? (item.thumb || item.url) : svgPlaceholder(item.name, item.category);
    img.src = primary;
    img.loading = 'lazy'; img.decoding = 'async';
    img.srcset = isImage ? `${item.thumb || item.url} 1x, ${item.url} 2x` : '';
    img.sizes = '(max-width: 480px) 100vw, (max-width: 1080px) 50vw, 33vw';
    let triedOriginal = false;
    img.addEventListener('error', () => {
      if (!isImage) {
        if (!img.dataset.fallbackApplied) { img.dataset.fallbackApplied = '1'; img.src = svgPlaceholder(item.name, item.category || ''); }
        return;
      }
      if (!triedOriginal && item.url && img.src !== item.url) {
        triedOriginal = true;
        img.src = item.url;
        return;
      }
      if (!img.dataset.fallbackApplied) { img.dataset.fallbackApplied = '1'; img.src = svgPlaceholder(item.name, item.category || ''); }
    });
    content.appendChild(img);
    const h4 = document.createElement('h4'); h4.textContent = item.name; content.appendChild(h4);
    const issuer = document.createElement('p'); issuer.className = 'cert-issuer'; issuer.textContent = `Category: ${item.category}`; content.appendChild(issuer);
    const date = document.createElement('p'); date.className = 'cert-date'; date.textContent = new Date((item.mtime || 0) * 1000).toLocaleDateString(); content.appendChild(date);
    el.appendChild(content); return el;
  }

  function setupLoadMore(container, items, pageSize) {
    let index = 0; const controls = document.createElement('div'); controls.className = 'cert-controls';
    const btn = document.createElement('button'); btn.type = 'button'; btn.className = 'btn load-more-btn'; btn.textContent = 'Load More';
    function appendNext(){ const slice = items.slice(index, index+pageSize); slice.forEach(el => container.appendChild(el)); index += slice.length; if (typeof window.lazyLoadImages === 'function') window.lazyLoadImages(); if (index >= items.length) controls.style.display = 'none'; }
    btn.addEventListener('click', appendNext); controls.appendChild(btn); appendNext(); return controls;
  }

  function render(items){ const container = document.querySelector('#certifications .certifications'); if(!container) return; const cards = items.map(createCardFromItem); const controls = setupLoadMore(container, cards, 6); const section = document.getElementById('certifications'); if (section && controls) section.appendChild(controls); }

  function load(){ fetch('/api/certificates').then(r => r.json()).then(json => { const items = Array.isArray(json.items) ? json.items : []; render(items); }).catch(() => { const container = document.querySelector('#certifications .certifications'); if (!container) return; const fallback = document.createElement('div'); fallback.className = 'cert-content'; const img = document.createElement('img'); img.className = 'cert-image'; img.alt = 'Certificates unavailable'; img.src = svgPlaceholder('Certificates unavailable', ''); fallback.appendChild(img); container.appendChild(fallback); }); }
  document.addEventListener('DOMContentLoaded', load);
})();
