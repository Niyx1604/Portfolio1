// Theme toggle functionality
function toggleTheme() {
    const html = document.documentElement;
    const currentTheme = html.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    html.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    updateThemeIcon(newTheme);
}

function updateThemeIcon(theme) {
    const icon = document.getElementById('theme-icon');
    if (!icon) return;
    if (theme === 'dark') {
        icon.innerHTML = `
            <path d="M21.5 12c0 .55-.45 1-1 1s-1-.45-1-1c0-5.24-4.26-9.5-9.5-9.5S.5 6.76.5 12s4.26 9.5 9.5 9.5c.55 0 1 .45 1 1s-.45 1-1 1C4.5 23.5 0 19 0 12S4.5.5 10 .5s10 4.5 10 10z"/>
            <path d="M10 6.5c0-.83-.67-1.5-1.5-1.5S7 5.67 7 6.5 7.67 8 8.5 8 10 7.33 10 6.5zm5 0c0-.83-.67-1.5-1.5-1.5S12 5.67 12 6.5 12.67 8 13.5 8 15 7.33 15 6.5z"/>
        `;
    } else {
        icon.innerHTML = `
            <path d="M12 18c-3.3 0-6-2.7-6-6s2.7-6 6-6 6 2.7 6 6-2.7 6-6 6zm0-10c-2.2 0-4 1.8-4 4s1.8 4 4 4 4-1.8 4-4-1.8-4-4-4z"/>
            <path d="M12 2v2m0 16v2m10-10h-2M4 12H2m15.5-6.5l-1.4 1.4M7.9 16.1l-1.4 1.4m11-2.8l-1.4-1.4M7.9 7.9L6.5 6.5"/>
        `;
    }
}

function initTheme() {
    const savedTheme = localStorage.getItem('theme');
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const theme = savedTheme || (prefersDark ? 'dark' : 'light');
    document.documentElement.setAttribute('data-theme', theme);
    updateThemeIcon(theme);
}

function initTabs() {
    const navLinks = document.querySelectorAll('.nav-link');
    const tabContents = document.querySelectorAll('.tab-content');
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const tabId = link.getAttribute('data-tab');
            navLinks.forEach(nl => nl.classList.remove('active'));
            tabContents.forEach(tc => tc.classList.remove('active'));
            link.classList.add('active');
            document.getElementById(tabId).classList.add('active');
            history.replaceState(null, null, `#${tabId}`);
        });
    });
}

function animateSkillBars() {
    const skillsSection = document.getElementById('skills');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const skillBars = entry.target.querySelectorAll('.skill-progress');
                skillBars.forEach((bar, index) => {
                    const targetWidth = bar.style.width;
                    bar.style.width = '0%';
                    setTimeout(() => { bar.style.width = targetWidth; }, index * 200);
                });
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });
    if (skillsSection) observer.observe(skillsSection);
}

function handleHashChange() {
    const hash = window.location.hash.slice(1);
    if (hash) {
        const targetTab = document.querySelector(`[data-tab="${hash}"]`);
        if (targetTab) targetTab.click();
    }
}

function showLoadingAnimation() {
    const profile = document.querySelector('.profile');
    if (profile) {
        profile.style.opacity = '0';
        profile.style.transform = 'translateY(30px)';
        setTimeout(() => {
            profile.style.transition = 'all 0.8s ease';
            profile.style.opacity = '1';
            profile.style.transform = 'translateY(0)';
        }, 100);
    }
}

function validateForm(form) {
    const name = form.querySelector('#name');
    const email = form.querySelector('#email');
    const message = form.querySelector('#message');
    let isValid = true;
    [name, email, message].forEach(field => { field.style.borderColor = ''; });
    if (name.value.trim().length < 2) { name.style.borderColor = '#e53e3e'; isValid = false; }
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email.value)) { email.style.borderColor = '#e53e3e'; isValid = false; }
    if (message.value.trim().length < 10) { message.style.borderColor = '#e53e3e'; isValid = false; }
    return isValid;
}

function handleSubmit(event) {
    event.preventDefault();
    const form = event.target;
    if (!validateForm(form)) { alert('Please fill in all fields correctly.'); return; }
    const formData = new FormData(form);
    const name = formData.get('name');
    const email = formData.get('email');
    const message = formData.get('message');
    const submitBtn = form.querySelector('.submit-btn');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Sending...';
    submitBtn.disabled = true;
    submitBtn.style.background = 'var(--text-secondary)';
    setTimeout(() => {
        submitBtn.textContent = 'Message Sent! ✓';
        submitBtn.style.background = '#48bb78';
        alert(`Thank you ${name}! Your message has been sent successfully. I will get back to you at ${email} soon.`);
        setTimeout(() => { form.reset(); submitBtn.textContent = originalText; submitBtn.disabled = false; submitBtn.style.background = ''; }, 2000);
    }, 2000);
}

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initTabs();
    animateSkillBars();
    showLoadingAnimation();
    handleHashChange();
    window.addEventListener('hashchange', handleHashChange);
});

window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
    if (!localStorage.getItem('theme')) {
        const newTheme = e.matches ? 'dark' : 'light';
        document.documentElement.setAttribute('data-theme', newTheme);
        updateThemeIcon(newTheme);
    }
});

document.addEventListener('keydown', (e) => {
    if (e.altKey && e.key >= '1' && e.key <= '6') {
        const tabs = ['about', 'skills', 'education', 'personal', 'contact', 'certifications'];
        const tabIndex = parseInt(e.key) - 1;
        if (tabs[tabIndex]) {
            const targetTab = document.querySelector(`[data-tab="${tabs[tabIndex]}"]`);
            if (targetTab) targetTab.click();
        }
    }
    if (e.ctrlKey && e.shiftKey && e.key === 'T') toggleTheme();
});

document.documentElement.style.scrollBehavior = 'smooth';

function lazyLoadImages() {
    const images = document.querySelectorAll('img');
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.style.opacity = '0';
                img.style.transition = 'opacity 0.3s ease';
                img.onload = () => { img.style.opacity = '1'; };
                img.onerror = () => { console.error('Image failed to load:', img.currentSrc || img.src); img.src = 'assets/cert-placeholder.svg'; };
                imageObserver.unobserve(img);
            }
        });
    });
    images.forEach(img => imageObserver.observe(img));
}

document.addEventListener('DOMContentLoaded', lazyLoadImages);

window.addEventListener('error', (e) => {
    const target = e.target;
    if (target && target.tagName === 'IMG') {
        if (target.closest('#certifications')) return;
        if (target.dataset.globalFallback) return;
        console.error('Image load error:', target.src);
        target.dataset.globalFallback = '1';
        const name = (target.alt || 'Image').slice(0, 42);
        const svg = `<?xml version='1.0' encoding='UTF-8'?>\n<svg xmlns='http://www.w3.org/2000/svg' width='1200' height='800' viewBox='0 0 1200 800'>\n  <rect x='0' y='0' width='1200' height='800' fill='#f8fafc'/>\n  <rect x='40' y='40' width='1120' height='720' rx='24' fill='#fff' stroke='#cbd5e1' stroke-width='4'/>\n  <text x='600' y='400' text-anchor='middle' font-size='36' font-family='Segoe UI, Roboto' fill='#0f172a'>${name}</text>\n  <text x='600' y='460' text-anchor='middle' font-size='18' font-family='Segoe UI, Roboto' fill='#64748b'>Image unavailable • preview placeholder</text>\n</svg>`;
        target.src = 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(svg);
    }
}, true);

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('img').forEach(img => {
        if (!img.hasAttribute('loading')) img.setAttribute('loading', 'lazy');
        if (!img.hasAttribute('decoding')) img.setAttribute('decoding', 'async');
    });
});

function verifyImages() {
    if (!['localhost', '127.0.0.1'].includes(location.hostname)) return;
    if (!document.querySelector('.profile')) return;
    const imgs = Array.from(document.images);
    imgs.forEach(img => {
        const url = img.currentSrc || img.src;
        fetch(url, { method: 'HEAD' }).then(res => {
            if (!res.ok) { console.warn('Missing image (HTTP ' + res.status + '):', url); }
        }).catch(() => { console.warn('Failed to request image (HEAD):', url); });
    });
}

document.addEventListener('DOMContentLoaded', verifyImages);
