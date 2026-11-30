// Skolotāja profils: cilnes, rezervācija, atsauksmes, video, dalīšanās
import { $, $$, api, toast, escapeHtml } from './lib.js';

// ---- Cilnes ar scrollspy ----
const tabs = $$('[data-tab]');
if (tabs.length && 'IntersectionObserver' in window) {
  const setActive = (id) => tabs.forEach((t) => {
    const on = t.dataset.tab === id;
    t.classList.toggle('bg-ink', on);
    t.classList.toggle('text-white', on);
    t.classList.toggle('text-body', !on);
  });
  const io = new IntersectionObserver((entries) => {
    entries.forEach((e) => e.isIntersecting && setActive(e.target.id));
  }, { rootMargin: '-40% 0px -55% 0px' });
  tabs.forEach((t) => { const s = document.getElementById(t.dataset.tab); if (s) io.observe(s); });
  setActive(tabs[0].dataset.tab);
}

// ---- Rezervācija ----
const form = $('[data-booking]');
if (form) {
  const days = $('[data-slot-days]', form);
  const times = $('[data-slot-times]', form);
  const total = $('[data-total]', form);
  const fmt = (n) => (Number.isInteger(+n) ? +n : (+n).toFixed(2).replace('.', ',')) + ' €';

  const selectDay = (date) => {
    $$('[data-day]', days).forEach((b) => {
      const on = b.dataset.day === date;
      b.classList.toggle('bg-ink', on); b.classList.toggle('text-white', on); b.classList.toggle('border-ink', on);
      b.classList.toggle('border-sand', !on);
    });
    $$('[data-for-day]', times).forEach((l) => l.classList.toggle('hidden', l.dataset.forDay !== date));
  };
  days?.addEventListener('click', (e) => {
    const b = e.target.closest('[data-day]');
    if (b) selectDay(b.dataset.day);
  });

  const updateTotal = () => {
    const dur = +($('input[name="duration"]:checked', form)?.value ?? 60);
    const src = $('select[name="listing_id"]', form)?.selectedOptions[0] ?? $('input[name="listing_id"]', form);
    const prices = JSON.parse(src?.dataset.prices ?? '{}');
    if (dur === 30) { total.textContent = 'Bez maksas'; return; }
    total.textContent = prices[dur] ? fmt(prices[dur]) : '—';
  };

  const loadSlots = async () => {
    const dur = $('input[name="duration"]:checked', form)?.value ?? 60;
    times.style.opacity = '.4';
    const { ok, data } = await api(`${form.dataset.slotsUrl}?ilgums=${dur}`);
    times.style.opacity = '';
    if (!ok) return;
    days.innerHTML = data.days.map((d, i) => `<button type="button" class="shrink-0 w-[62px] rounded-xl border py-2 text-center transition border-sand hover:border-ink/40" data-day="${d.date}">
      <span class="block text-[11px] opacity-75">${escapeHtml(d.weekday)}</span><span class="block text-sm font-semibold">${escapeHtml(d.day.split('.')[0])}.</span></button>`).join('');
    times.innerHTML = data.days.map((d) => d.times.map((t) => `<label class="cursor-pointer hidden" data-for-day="${d.date}">
      <input type="radio" name="slot" value="${d.date} ${t}" class="peer sr-only" required>
      <span class="block text-center h-9 leading-9 rounded-lg border border-sand text-[13px] font-medium peer-checked:bg-sage peer-checked:text-white peer-checked:border-sage hover:border-sage">${t}</span></label>`).join('')).join('');
    if (data.days[0]) selectDay(data.days[0].date);
  };

  form.addEventListener('change', (e) => {
    if (e.target.name === 'duration') loadSlots();
    if (e.target.name === 'duration' || e.target.name === 'listing_id') updateTotal();
  });
  updateTotal();

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!$('input[name="slot"]:checked', form)) { toast('Lūdzu, izvēlies laiku.', 'error'); return; }
    const btn = $('button[type="submit"]', form);
    btn.disabled = true;
    const { ok, data } = await api(form.action, { method: 'POST', body: new FormData(form) });
    btn.disabled = false;
    if (ok && data.redirect) { window.location.href = data.redirect; return; }
    toast(data.error || data.message || 'Neizdevās rezervēt.', 'error');
    if (data.reload) loadSlots();
  });
}

// ---- Vairāk atsauksmju ----
const more = $('[data-more-reviews]');
more?.addEventListener('click', async () => {
  more.disabled = true;
  const { ok, data } = await api(more.dataset.moreReviews);
  more.disabled = false;
  if (!ok) return;
  $('[data-reviews]').insertAdjacentHTML('beforeend', data.html);
  if (data.next) more.dataset.moreReviews = more.dataset.moreReviews.replace(/no=\d+/, `no=${data.next}`);
  else more.remove();
});

// ---- Video ----
const dialog = $('[data-video-dialog]');
$('[data-video-open]')?.addEventListener('click', (e) => {
  $('iframe', dialog).src = e.currentTarget.dataset.videoOpen;
  dialog.showModal();
});
dialog?.addEventListener('close', () => { $('iframe', dialog).src = ''; });

// ---- Dalīties ----
$('[data-share]')?.addEventListener('click', async () => {
  const data = { title: document.title, url: location.href };
  if (navigator.share) { try { await navigator.share(data); } catch {} return; }
  await navigator.clipboard?.writeText(location.href);
  toast('Saite nokopēta', 'success');
});
