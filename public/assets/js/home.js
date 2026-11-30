// Sākumlapa: hero video un skaitītāju animācija
import { $, $$, reducedMotion } from './lib.js';

const video = $('[data-hero-video]');
if (video) {
  if (reducedMotion()) {
    video.removeAttribute('autoplay');
    video.pause();
  } else if ('IntersectionObserver' in window) {
    // Atskaņo tikai tad, kad video ir redzams (taupa bateriju un CPU)
    new IntersectionObserver(([entry]) => {
      if (entry.isIntersecting) video.play().catch(() => {});
      else video.pause();
    }, { threshold: 0.2 }).observe(video);
  }
}

// Skaitļi "uzskaitās" līdz vērtībai
if (!reducedMotion()) {
  const fmt = new Intl.NumberFormat('lv-LV');
  $$('[data-count]').forEach((el) => {
    const target = Number(el.dataset.count);
    if (!target) return;
    const start = performance.now();
    const dur = 1400;
    const tick = (now) => {
      const p = Math.min(1, (now - start) / dur);
      const eased = 1 - Math.pow(1 - p, 3);
      el.textContent = fmt.format(Math.round(target * eased));
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  });
}
