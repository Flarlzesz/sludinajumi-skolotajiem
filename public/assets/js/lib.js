// Kopīgas palīgfunkcijas visiem moduļiem
export const $ = (sel, root = document) => root.querySelector(sel);
export const $$ = (sel, root = document) => [...root.querySelectorAll(sel)];
export const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';
export const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/** fetch ar CSRF un JSON. Atgriež { ok, status, data }. */
export async function api(url, { method = 'GET', body = null, headers = {} } = {}) {
  const opts = {
    method,
    headers: { 'X-Requested-With': 'fetch', Accept: 'application/json', 'X-CSRF-Token': csrf(), ...headers },
    credentials: 'same-origin',
  };
  if (body instanceof FormData) {
    opts.body = body;
  } else if (body) {
    opts.body = JSON.stringify(body);
    opts.headers['Content-Type'] = 'application/json';
  }
  try {
    const res = await fetch(url, opts);
    const data = await res.json().catch(() => ({}));
    if (res.status === 401 && data.login) {
      window.location.href = data.login;
    }
    return { ok: res.ok, status: res.status, data };
  } catch (e) {
    return { ok: false, status: 0, data: { error: 'Nav savienojuma. Pārbaudi internetu un mēģini vēlreiz.' } };
  }
}

/** Īslaicīgs paziņojums (toast) */
export function toast(message, type = 'info') {
  const wrap = $('[data-toasts]');
  if (!wrap) return;
  const icons = { success: ['check_circle', 'text-sage-dark'], error: ['error', 'text-coral-dark'], info: ['info', 'text-ink'] };
  const [ic, color] = icons[type] ?? icons.info;
  const el = document.createElement('div');
  el.className = 'pointer-events-auto card shadow-pop px-4 py-3 flex items-start gap-3 animate-fade-up';
  el.setAttribute('data-toast', '');
  el.innerHTML = `<span class="icon icon-fill ${color} mt-0.5" aria-hidden="true">${ic}</span><p class="text-sm flex-1"></p>
    <button type="button" class="text-muted hover:text-ink" data-toast-close aria-label="Aizvērt"><span class="icon text-[18px]">close</span></button>`;
  el.querySelector('p').textContent = message;
  wrap.appendChild(el);
  autoDismiss(el);
}

export function autoDismiss(el, ms = 4500) {
  const close = () => {
    el.style.transition = 'opacity .25s, transform .25s';
    el.style.opacity = '0';
    el.style.transform = 'translateY(-6px)';
    setTimeout(() => el.remove(), 260);
  };
  el.querySelector('[data-toast-close]')?.addEventListener('click', close);
  setTimeout(close, ms);
}

export const debounce = (fn, ms = 300) => {
  let t;
  return (...args) => {
    clearTimeout(t);
    t = setTimeout(() => fn(...args), ms);
  };
};

export const escapeHtml = (s) =>
  String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
