<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificates Library</title>
    @vite(['resources/css/style.css','resources/js/script.js','resources/js/fixes.js'])
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .cert-toolbar{display:flex;flex-wrap:wrap;gap:12px;margin:16px 0;align-items:center}
        .cert-search{flex:1;min-width:240px}
        .cert-search input{width:100%;padding:12px 14px;border:1px solid var(--glass-border);border-radius:12px;background:var(--glass-bg);color:var(--text-primary)}
        .cert-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px}
        .cert-card{background:var(--skill-bg);padding:18px;border:1px solid var(--glass-border);border-radius:16px;transition:.3s ease}
        .cert-card:hover,.cert-card:focus-within{transform:translateY(-4px);box-shadow:0 12px 30px var(--shadow)}
        .cert-thumb{width:100%;aspect-ratio:4/3;border-radius:12px;object-fit:cover;border:1px solid var(--glass-border);background:var(--glass-bg)}
        .cert-meta{margin-top:10px;color:var(--text-secondary);font-size:.9rem}
        .cert-actions{margin-top:12px;display:flex;gap:8px}
        .badge{display:inline-block;background:var(--glass-bg);border:1px solid var(--glass-border);padding:4px 10px;border-radius:999px;color:var(--text-accent);font-size:.8rem}
        .filetype{position:absolute;top:10px;right:10px;background:#0008;color:#fff;padding:2px 6px;border-radius:8px;font-size:.75rem}
        .card-top{position:relative}
        .container{max-width:1080px;margin:0 auto}
        .page-header{display:flex;justify-content:space-between;align-items:center}
        .page-header a{color:var(--text-accent);text-decoration:none}
        .btn{padding:8px 14px;border-radius:10px;border:1px solid var(--glass-border);background:var(--glass-bg);color:var(--text-primary);cursor:pointer;text-decoration:none}
        .btn:hover{opacity:.7}
    </style>
</head>

<body>
<div class="container" style="padding:20px">
    <div class="page-header">
        <h2 style="color:var(--text-primary)">Certificates Library</h2>
        <a href="{{ url('/') }}#certifications">← Back to Profile</a>
    </div>

    <div class="cert-toolbar">
        <div class="cert-search">
            <input id="q" type="search" placeholder="Search certificates...">
        </div>

        <select id="category" class="btn">
            <option value="">All Categories</option>
            <option value="Cisco">Cisco</option>
            <option value="TESDA">TESDA</option>
            <option value="DICT">DICT</option>
            <option value="Other">Other</option>
        </select>

        <select id="sort" class="btn">
            <option value="new">Newest</option>
            <option value="old">Oldest</option>
            <option value="name">Name A–Z</option>
        </select>
    </div>

<div id="grid" class="cert-grid"></div>
<script id="cert-data" type="application/json">@json($items)</script>
</div>

<script>
    // Load pre-rendered JSON from a non-JS script tag to avoid Blade tokens inside JS
    const DATA_TEXT = document.getElementById('cert-data')?.textContent || '[]';
    const DATA = JSON.parse(DATA_TEXT);

    function humanSize(bytes){
        const u=['B','KB','MB','GB','TB'];
        let i=0;
        while(bytes>=1024 && i<u.length-1){
            bytes/=1024; i++;
        }
        return (Math.round(bytes*10)/10)+' '+u[i];
    }

    function fmtDate(ts){
        return new Date(ts * 1000).toLocaleDateString();
    }

    function card(t){
        const ext = (t.ext || '').toLowerCase();

        const wrap=document.createElement('div');
        wrap.className='cert-card';
        wrap.dataset.name=t.name.toLowerCase();
        wrap.dataset.category=t.category||'';
        wrap.dataset.mtime=t.mtime;

        const top=document.createElement('div');
        top.className='card-top';

        const link=document.createElement('a');
        link.href=t.url;
        link.target='_blank';
        link.setAttribute('aria-label', `Open ${t.name}`);
        link.style.display='block';

        const img=document.createElement('img');
        img.className='cert-thumb';

        if(['png','jpg','jpeg','webp','gif'].includes(ext)){
            img.src=t.thumb || t.url;
            img.alt=t.name;
            img.loading='lazy';
            img.decoding='async';
            img.onerror = () => img.src = "/assets/cert-placeholder.svg";
        } else {
            img.src="data:image/svg+xml;utf8," + encodeURIComponent(`
                <svg xmlns='http://www.w3.org/2000/svg' width='800' height='600'>
                    <rect width='100%' height='100%' fill='#f1f5f9'/>
                    <text x='50%' y='50%' text-anchor='middle' font-size='24'
                    font-family='Segoe UI, Roboto' fill='#64748b'>
                        ${ext.toUpperCase()} FILE
                    </text>
                </svg>
            `);
        }

        link.appendChild(img);
        top.appendChild(link);

        const extBadge=document.createElement('span');
        extBadge.className='filetype';
        extBadge.textContent=ext.toUpperCase();
        top.appendChild(extBadge);

        wrap.appendChild(top);

        const h4=document.createElement('h4');
        h4.textContent=t.name;
        h4.style.color='var(--text-primary)';
        wrap.appendChild(h4);

        const meta=document.createElement('div');
        meta.className='cert-meta';
        meta.textContent=`${t.category} • ${fmtDate(t.mtime)} • ${humanSize(t.size)}`;
        wrap.appendChild(meta);

        const actions=document.createElement('div');
        actions.className='cert-actions';

        const open=document.createElement('a');
        open.className='btn';
        open.href=t.url;
        open.target='_blank';
        open.textContent='Open';
        actions.appendChild(open);

        const dl=document.createElement('a');
        dl.className='btn';
        dl.href=t.url;
        dl.setAttribute('download', `${t.name}.${ext}`);
        dl.textContent='Download';
        actions.appendChild(dl);

        const badge=document.createElement('span');
        badge.className='badge';
        badge.textContent=t.category;
        actions.appendChild(badge);

        wrap.appendChild(actions);
        return wrap;
    }

    const grid=document.getElementById('grid');
    let current=[...DATA];

    function render(){
        grid.innerHTML='';

        if(current.length === 0){
            grid.innerHTML = "<p style='color:var(--text-secondary);text-align:center;'>No certificates found.</p>";
            return;
        }

        current.forEach(i => grid.appendChild(card(i)));
        bindKeyboardNav();
    }

    function bindKeyboardNav(){
        const cards=[...grid.querySelectorAll('.cert-card')];
        if(cards.length === 0) return;

        cards.forEach((c,idx)=>{
            c.tabIndex=0;
            c.addEventListener('keydown',(e)=>{
                if(e.key==='Enter' || e.key===' '){
                    e.preventDefault();
                    c.querySelector('a')?.click();
                }
                if(e.key==='ArrowRight'){
                    e.preventDefault();
                    (cards[idx+1] || cards[0]).focus();
                }
                if(e.key==='ArrowLeft'){
                    e.preventDefault();
                    (cards[idx-1] || cards[cards.length-1]).focus();
                }
            });
        });
    }

    function applyFilters(){
        const q=document.getElementById('q').value.toLowerCase();
        const cat=document.getElementById('category').value;
        const sort=document.getElementById('sort').value;

        current = DATA.filter(i =>
            (!q || i.name.toLowerCase().includes(q)) &&
            (!cat || i.category === cat)
        );

        if(sort === 'name') current.sort((a,b)=> a.name.localeCompare(b.name));
        else if(sort === 'old') current.sort((a,b)=> a.mtime - b.mtime);
        else current.sort((a,b)=> b.mtime - a.mtime);

        render();
    }

    document.getElementById('q').addEventListener('input', applyFilters);
    document.getElementById('category').addEventListener('change', applyFilters);
    document.getElementById('sort').addEventListener('change', applyFilters);

    applyFilters();
</script>

</body>
</html>
