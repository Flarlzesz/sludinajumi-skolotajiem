// Vispārīgā UI loģika, kas darbojas visās lapās
import { $, $$, api, toast, autoDismiss, reducedMotion } from './lib.js';

// ---- Toasti no servera (flash) ----
$$('[data-toast]').forEach((el) => autoDismiss(el));

// ---- Nolaižamās izvēlnes ----
$$('[data-dropdown]').forEach((dd) => {
  const btn = $('[data-dropdown-toggle]', dd);
  const menu = $('[data-dropdown-menu]', dd);
  const set = (open) => {
    menu.classList.toggle('hidden', !open);
    btn.setAttribute('aria-expanded', String(open));
  };
  btn.addEventListener('click', (e) => {
    e.stopPropagation();
    set(menu.classList.contains('hidden'));
  });
  document.addEventListener('click', (e) => !dd.contains(e.target) && set(false));
  document.addEventListener('keydown', (e) => e.key === 'Escape' && set(false));
});

// ---- Mobilā izvēlne ----
const menu = $('[data-menu]');
if (menu) {
  const openBtn = $('[data-menu-open]');
  const set = (open) => {
    menu.classList.toggle('hidden', !open);
    document.body.style.overflow = open ? 'hidden' : '';
    openBtn?.setAttribute('aria-expanded', String(open));
    if (open) $('[data-menu-close]', $('[data-menu-panel]', menu))?.focus();
  };
  openBtn?.addEventListener('click', () => set(true));
  $$('[data-menu-close]', menu).forEach((b) => b.addEventListener('click', () => set(false)));
  document.addEventListener('keydown', (e) => e.key === 'Escape' && set(false));
}

// ---- Parādīšanās ritinot ----
const reveals = $$('.reveal');
if (reducedMotion() || !('IntersectionObserver' in window)) {
  reveals.forEach((el) => el.classList.add('is-visible'));
} else {
  const io = new IntersectionObserver(
    (entries) => entries.forEach((e) => {
      if (e.isIntersecting) {
        e.target.classList.add('is-visible');
        io.unobserve(e.target);
      }
    }),
    { rootMargin: '0px 0px -8% 0px', threshold: 0.08 }
  );
  reveals.forEach((el) => io.observe(el));
}

// ---- Izlase (♥) bez lapas pārlādes ----
document.addEventListener('submit', async (e) => {
  const form = e.target.closest('[data-fav-form]');
  if (!form) return;
  e.preventDefault();
  const btn = $('[data-fav-button]', form);
  const icon = $('.icon', btn);
  const wasActive = btn.getAttribute('aria-pressed') === 'true';
  const apply = (active) => {
    btn.setAttribute('aria-pressed', String(active));
    btn.setAttribute('aria-label', active ? 'Izņemt no izlases' : 'Saglabāt izlasē');
    icon.classList.toggle('icon-fill', active);
    btn.classList.toggle('text-coral', active);
    btn.classList.toggle('text-body', !active);
  };
  apply(!wasActive); // optimistiski
  btn.animate?.([{ transform: 'scale(1)' }, { transform: 'scale(1.25)' }, { transform: 'scale(1)' }], { duration: 280 });
  const { ok, data } = await api(form.action, { method: 'POST', body: new FormData(form) });
  if (!ok) {
    apply(wasActive);
    if (data.error) toast(data.error, 'error');
    return;
  }
  apply(data.active);
  toast(data.active ? 'Saglabāts izlasē' : 'Izņemts no izlases', 'success');
});

// ---- Karuseļi ----
$$('[data-carousel]').forEach((track) => {
  const name = track.dataset.carousel;
  const step = () => (track.firstElementChild?.getBoundingClientRect().width ?? 300) + 20;
  $(`[data-carousel-prev="${name}"]`)?.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
  $(`[data-carousel-next="${name}"]`)?.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
});

// ---- Formas, kas iesniedzas pēc izmaiņām ----
$$('[data-autosubmit]').forEach((f) => f.addEventListener('change', () => f.submit()));
$$('input[type=file][data-autoname]').forEach((i) => i.addEventListener('change', () => i.files.length && i.form.submit()));

// ---- Apstiprinājuma dialogs formām ----
document.addEventListener('submit', (e) => {
  const msg = e.target.dataset?.confirm;
  if (msg && !window.confirm(msg)) e.preventDefault();
});

// ---- Nelasīto ziņu skaitītājs (ik 30 s) ----
const badge = $('[data-unread-badge]');
if (badge && !location.pathname.startsWith('/panelis/zinas/')) {
  setInterval(async () => {
    if (document.hidden) return;
    const { ok, data } = await api('/api/neizlasitas');
    if (ok) {
      badge.textContent = data.count;
      badge.classList.toggle('hidden', !data.count);
    }
  }, 30000);
}
