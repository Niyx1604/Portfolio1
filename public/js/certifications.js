// Minimal script to render data-driven certifications on the home page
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

  const data = [
    { title: 'Introduction to Cybersecurity', organization: 'Cisco Networking Academy', date: 'June 29, 2025', image: '/images/certificates/Introduction%20to%20Cybersecurity.png' },
    { title: 'Cyber Threat Management', organization: 'Cisco Networking Academy', date: 'June 29, 2025', image: '/images/certificates/Cyber%20Threat%20Management.png' },
    { title: 'Designing Presentation Slides', organization: 'DICT', date: 'October 5, 2022', image: '/images/certificates/Designing%20Presentation%20Slides.jpg' },
    { title: 'Installing and Configuring Computer Systems', organization: 'TESDA Online Program', date: 'October 1, 2025', image: '/images/certificates/Installing%20and%20Configuring%20Computer%20Systems.png' },
    { title: 'Introduction to CSS', organization: 'TESDA Online Program', date: 'October 1, 2025', image: '/images/certificates/Introduction%20to%20CSS.png' }
  ];

  function createCard(cert) {
    const item = document.createElement('div'); item.className = 'certification-item';
    const content = document.createElement('div'); content.className = 'cert-content';
    const img = document.createElement('img'); img.className = 'cert-image'; img.alt = `${cert.title} certificate`; img.src = cert.image; img.loading='lazy'; img.decoding='async';
    img.srcset = `${cert.image} 1x, ${cert.image} 2x`;
    img.sizes = '(max-width: 480px) 100vw, (max-width: 1080px) 50vw, 33vw';
    img.onerror = () => { if (img.dataset.fallbackApplied) return; img.dataset.fallbackApplied = '1'; img.src = svgPlaceholder(cert.title, cert.organization); };
    content.appendChild(img);
    const h4 = document.createElement('h4'); h4.textContent = cert.title; content.appendChild(h4);
    const issuer = document.createElement('p'); issuer.className = 'cert-issuer'; issuer.textContent = `Issued by: ${cert.organization}`; content.appendChild(issuer);
    const date = document.createElement('p'); date.className = 'cert-date'; date.textContent = cert.date; content.appendChild(date);
    item.appendChild(content); return item;
  }

  function setupLoadMore(container, items, pageSize = 6) {
    let index = 0; const controls = document.createElement('div'); controls.className = 'cert-controls';
    const btn = document.createElement('button'); btn.type = 'button'; btn.className = 'btn load-more-btn'; btn.textContent = 'Load More';
    function appendNext(){ const slice = items.slice(index, index+pageSize); slice.forEach(el => container.appendChild(el)); index += slice.length; if (typeof window.lazyLoadImages === 'function') window.lazyLoadImages(); if (index >= items.length) controls.style.display = 'none'; }
    btn.addEventListener('click', appendNext); controls.appendChild(btn); appendNext(); return controls;
  }

  function render(){ const container = document.querySelector('#certifications .certifications'); if(!container) return; const cards = data.map(createCard); const controls = setupLoadMore(container, cards, 6); const section = document.getElementById('certifications'); if (section && controls) section.appendChild(controls); }
  document.addEventListener('DOMContentLoaded', render);
})();
