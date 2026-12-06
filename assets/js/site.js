/* Madyantara Ring Majapahit — interaksi situs publik */
(() => {
    'use strict';
    document.documentElement.classList.add('js');

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Loader beranda: hilang setelah halaman siap (minimal 1,2 detik agar logo sempat berputar).
    const loader = document.getElementById('loader');
    if (loader) {
        const start = performance.now();
        const hide = () => {
            const wait = Math.max(0, 1200 - (performance.now() - start));
            setTimeout(() => loader.classList.add('done'), wait);
        };
        if (document.readyState === 'complete') hide(); else window.addEventListener('load', hide);
        // Pengaman: jangan pernah menahan pengunjung lebih dari 4 detik.
        setTimeout(() => loader.classList.add('done'), 4000);
    }

    // Header berubah solid saat digulir.
    const header = document.getElementById('siteHeader');
    const onScroll = () => header && header.classList.toggle('scrolled', window.scrollY > 40);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    // Menu ponsel.
    const toggle = document.getElementById('navToggle');
    const nav = document.getElementById('siteNav');
    if (toggle && nav) {
        const setOpen = (open) => {
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
            nav.classList.toggle('open', open);
        };
        toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
        nav.addEventListener('click', (e) => { if (e.target.closest('a')) setOpen(false); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setOpen(false); });
    }

    // Animasi muncul saat digulir.
    const items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && !reduceMotion) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('in');
                    io.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
        items.forEach((el) => io.observe(el));
    } else {
        items.forEach((el) => el.classList.add('in'));
    }

    // Kunang-kunang di hero.
    const ff = document.getElementById('fireflies');
    if (ff && !reduceMotion) {
        const count = window.innerWidth < 600 ? 18 : 36;
        const frag = document.createDocumentFragment();
        for (let i = 0; i < count; i++) {
            const s = document.createElement('span');
            s.className = 'firefly';
            s.style.left = Math.random() * 100 + '%';
            s.style.top = 20 + Math.random() * 75 + '%';
            s.style.setProperty('--t', 7 + Math.random() * 8 + 's');
            s.style.setProperty('--delay', Math.random() * 8 + 's');
            s.style.setProperty('--x', (Math.random() * 120 - 60).toFixed(0) + 'px');
            s.style.setProperty('--y', (Math.random() * -120).toFixed(0) + 'px');
            frag.appendChild(s);
        }
        ff.appendChild(frag);
    }

    // Galeri foto kegiatan (lightbox).
    const gallery = document.getElementById('gallery');
    const lb = document.getElementById('lightbox');
    if (gallery && lb) {
        const links = [...gallery.querySelectorAll('.gallery-item')];
        const img = lb.querySelector('img');
        const cap = lb.querySelector('figcaption');
        let idx = 0;
        let lastFocus = null;
        const show = (i) => {
            idx = (i + links.length) % links.length;
            img.src = links[idx].href;
            img.alt = links[idx].querySelector('img').alt;
            cap.textContent = links[idx].dataset.caption || '';
        };
        const open = (i) => { lastFocus = document.activeElement; show(i); lb.hidden = false; document.body.style.overflow = 'hidden'; lb.querySelector('.lb-close').focus(); };
        const close = () => { lb.hidden = true; document.body.style.overflow = ''; if (lastFocus) lastFocus.focus(); };
        links.forEach((a, i) => a.addEventListener('click', (e) => { e.preventDefault(); open(i); }));
        lb.querySelector('.lb-close').addEventListener('click', close);
        lb.querySelector('.lb-prev').addEventListener('click', () => show(idx - 1));
        lb.querySelector('.lb-next').addEventListener('click', () => show(idx + 1));
        lb.addEventListener('click', (e) => { if (e.target === lb) close(); });
        document.addEventListener('keydown', (e) => {
            if (lb.hidden) return;
            if (e.key === 'Escape') close();
            if (e.key === 'ArrowLeft') show(idx - 1);
            if (e.key === 'ArrowRight') show(idx + 1);
        });
        if (links.length < 2) lb.querySelectorAll('.lb-prev, .lb-next').forEach((b) => (b.hidden = true));
    }

    // Musik gamelan (hanya diputar setelah diklik).
    const btn = document.getElementById('soundToggle');
    const audio = document.getElementById('bgm');
    if (btn && audio) {
        audio.volume = 0.4;
        const label = btn.querySelector('.sound-label');
        const sync = () => {
            const on = !audio.paused;
            btn.setAttribute('aria-pressed', String(on));
            if (label) label.textContent = on ? 'Jeda Gamelan' : 'Putar Gamelan';
        };
        btn.addEventListener('click', () => {
            if (audio.paused) audio.play().catch(() => {}); else audio.pause();
        });
        audio.addEventListener('play', sync);
        audio.addEventListener('pause', sync);
        document.addEventListener('visibilitychange', () => { if (document.hidden && !audio.paused) audio.pause(); });
    }
})();
