// Meklēšanas filtri bez lapas pārlādes (fetch + history.pushState)
import { $, $$, debounce } from './lib.js';

const form = $('[data-filters-form]');
const results = $('[data-results]');
const wrap = $('[data-results-wrap]');
const panel = $('[data-filters-panel]');
const isMap = !!$('#map');

if (form && results) {
  let controller = null;

  const buildUrl = () => {
    const params = new URLSearchParams();
    for (const [k, v] of new FormData(form)) {
      if (v === '') continue;
      if (k === 'cena_no' && v === '5') continue;
      if (k === 'cena_lidz' && v === '60') continue;
      if (k === 'kartot' && v === 'atbilstosakie') continue;
      params.append(k, v);
    }
    const qs = params.toString();
    return form.action + (qs ? '?' + qs : '');
  };

  const load = async (url, push = true) => {
    controller?.abort();
    controller = new AbortController();
    wrap.setAttribute('aria-busy', 'true');
    results.style.transition = 'opacity .2s';
    results.style.opacity = '.45';
    try {
      const res = await fetch(url, { headers: { 'X-Requested-With': 'fetch', Accept: 'application/json' }, signal: controller.signal });
      const data = await res.json();
      results.innerHTML = data.html;
      $('[data-active-chips]').innerHTML = data.chips;
      $('[data-results-title]').textContent = data.title;
      const word = (n, a, b, c) => (n % 10 === 0 || (n % 100 >= 11 && n % 100 <= 19) ? a : n % 10 === 1 ? b : c);
      $('[data-results-count]').textContent = `${data.total} ${word(data.total, 'skolotāju', 'skolotājs', 'skolotāji')}`;
      const btn = $('[data-results-count-btn]');
      if (btn) btn.textContent = `${data.total} ${word(data.total, 'rezultātu', 'rezultātu', 'rezultātus')}`;
      document.title = `${data.title} — Mācītava`;
      if (push) history.pushState({ url: data.url }, '', data.url);
      if (isMap && data.markers) window.dispatchEvent(new CustomEvent('markers:update', { detail: data.markers }));
    } catch (e) {
      if (e.name !== 'AbortError') window.location.href = url; // rezerves variants
    } finally {
      results.style.opacity = '';
      wrap.setAttribute('aria-busy', 'false');
    }
  };

  const desktop = () => window.matchMedia('(min-width: 1024px)').matches;
  const refresh = debounce(() => load(buildUrl()), 250);

  // Datorā filtri darbojas uzreiz; mobilajā — pēc pogas "Rādīt"
  form.addEventListener('change', (e) => {
    if (e.target.matches('[data-price-min],[data-price-max]')) return; // slīdnis — atsevišķi
    if (desktop()) refresh();
    else load(buildUrl(), false);
  });
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    load(buildUrl());
    closePanel();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // Kārtošana
  $('[data-sort]')?.addEventListener('change', (e) => {
    $('[data-sort-input]').value = e.target.value;
    load(buildUrl());
  });

  // Aktīvo filtru čipi un lapošana — arī bez pārlādes
  document.addEventListener('click', (e) => {
    const a = e.target.closest('[data-filter-link],[data-page-link]');
    if (!a || e.metaKey || e.ctrlKey) return;
    e.preventDefault();
    const isPage = a.hasAttribute('data-page-link');
    load(a.href).then(() => {
      if (!isPage) syncFormFromUrl(a.href);
      if (isPage) wrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  window.addEventListener('popstate', () => {
    syncFormFromUrl(location.href);
    load(location.href, false);
  });

  function syncFormFromUrl(href) {
    const p = new URL(href, location.origin).searchParams;
    $$('input', form).forEach((input) => {
      const name = input.name;
      if (!name || input.type === 'hidden') return;
      const values = p.getAll(name);
      if (input.type === 'checkbox' || input.type === 'radio') {
        input.checked = values.length ? values.includes(input.value) : input.value === '' && input.type === 'radio';
      } else if (input.type === 'range') {
        input.value = values[0] ?? (name === 'cena_no' ? 5 : 60);
      }
    });
    updatePrice();
  }

  // ---- Divu rokturu cenu slīdnis ----
  const min = $('[data-price-min]');
  const max = $('[data-price-max]');
  const track = $('[data-price-track]');
  const label = $('[data-price-label]');
  function updatePrice(e) {
    if (!min) return;
    let a = +min.value;
    let b = +max.value;
    if (a > b - 2) {
      if (e?.target === min) min.value = a = b - 2;
      else max.value = b = a + 2;
    }
    const pct = (v) => ((v - 5) / 55) * 100;
    track.style.left = pct(a) + '%';
    track.style.right = 100 - pct(b) + '%';
    label.textContent = `${a} € – ${b >= 60 ? '60+ €' : b + ' €'}`;
  }
  if (min) {
    [min, max].forEach((el) => {
      el.addEventListener('input', updatePrice);
      el.addEventListener('change', () => (desktop() ? refresh() : load(buildUrl(), false)));
    });
    updatePrice();
  }

  // ---- Mobilais filtru panelis (bottom sheet) ----
  function openPanel() {
    panel.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
  }
  function closePanel() {
    if (desktop()) return;
    panel.classList.add('hidden');
    document.body.style.overflow = '';
  }
  $('[data-filters-open]')?.addEventListener('click', openPanel);
  $$('[data-filters-close]').forEach((b) => b.addEventListener('click', closePanel));
}
