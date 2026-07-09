import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

/* ─────────────────────────────────────────────
   SCROLL-REVEAL
───────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add('revealed');
          io.unobserve(e.target);
        }
      });
    },
    { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
  );

  document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach((el) => {
    io.observe(el);
  });

  /* ─── NAVBAR scroll state ─── */
  const nav = document.getElementById('main-nav');
  if (nav) {
    const onScroll = () => {
      if (window.scrollY > 40) nav.classList.add('nav-scrolled');
      else nav.classList.remove('nav-scrolled');
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
  }

  /* ─── CURSOR GLOW ─── */
  const glow = document.querySelector('.cursor-glow');
  if (glow) {
    document.addEventListener('mousemove', (e) => {
      glow.style.left = e.clientX + 'px';
      glow.style.top  = e.clientY + 'px';
    });
  }

  /* ─── HERO WORD STAGGER ─── */
  document.querySelectorAll('.hero-word').forEach((word, i) => {
    word.style.animationDelay = (0.4 + i * 0.1) + 's';
  });

  /* ─── COUNTER ANIMATION ─── */
  const counters = document.querySelectorAll('[data-count]');
  if (counters.length) {
    const cio = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        const el    = e.target;
        const end   = parseInt(el.dataset.count, 10);
        const dur   = 1800;
        const step  = dur / 60;
        let current = 0;
        const timer = setInterval(() => {
          current += end / (dur / step);
          if (current >= end) { current = end; clearInterval(timer); }
          el.textContent = Math.floor(current).toLocaleString() + (el.dataset.suffix || '');
        }, step);
        cio.unobserve(el);
      });
    }, { threshold: 0.5 });
    counters.forEach((c) => cio.observe(c));
  }
});
