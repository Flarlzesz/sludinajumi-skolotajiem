// Sludinājuma vednis: automātiska saglabāšana, priekšskatījums, pieejamības ātrā aizpilde
import { $, $$, api, debounce } from './lib.js';

const form = $('[data-wizard]');
const status = $('[data-save-status]');

if (form) {
  // ---- Automātiska melnraksta saglabāšana ----
  const save = debounce(async () => {
    const fd = new FormData(form);
    fd.set('action', 'draft');
    fd.delete('avatar');
    if (status) status.textContent = 'Saglabā…';
    const { ok, data } = await api(form.action, { method: 'POST', body: fd });
    if (status) status.textContent = ok ? `✓ Saglabāts ${data.saved_at}` : 'Neizdevās saglabāt';
  }, 1200);
  form.addEventListener('input', (e) => { if (e.target.type !== 'file') save(); });
  form.addEventListener('change', (e) => { if (e.target.type !== 'file') save(); });

  // ---- Dzīvais priekšskatījums ----
  $$('[data-bind]', form).forEach((input) => {
    const target = $(`[data-preview-${input.dataset.bind}]`);
    if (!target) return;
    input.addEventListener('input', () => {
      const v = input.value.trim();
      target.textContent = input.dataset.bind === 'headline' ? (v ? `„${v}”` : '„Tavs virsraksts parādīsies šeit”') : v;
    });
  });

  // ---- Foto priekšskatījums (augšupielāde notiek, spiežot "Turpināt") ----
  $('[data-avatar-input]', form)?.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (!file) return;
    const url = URL.createObjectURL(file);
    $('[data-avatar-preview]').innerHTML = `<img src="${url}" alt="" class="w-full h-full object-cover">`;
    if (status) status.textContent = 'Foto tiks saglabāts, spiežot „Turpināt”';
  });

  // ---- Apraksta skaitītājs ----
  $$('[data-count]', form).forEach((ta) => {
    const out = $(`[data-counter="${ta.dataset.count}"]`);
    const upd = () => { out.textContent = `${ta.value.length} / min. 100`; out.classList.toggle('text-sage-dark', ta.value.length >= 100); };
    ta.addEventListener('input', upd);
    upd();
  });

  // ---- Pieejamības ātrā aizpilde ----
  $$('[data-fill]', form).forEach((btn) => btn.addEventListener('click', () => {
    const mode = btn.dataset.fill;
    $$('input[name^="slots"]', form).forEach((cb) => {
      const day = +cb.name.match(/slots\[(\d)\]/)[1];
      const hour = +cb.value;
      if (mode === 'clear') cb.checked = false;
      if (mode === 'weekday-evenings' && day <= 5 && hour >= 16 && hour <= 18) cb.checked = true;
      if (mode === 'weekends' && day >= 6 && hour >= 10 && hour <= 14) cb.checked = true;
    });
    save();
  }));

  // ---- Apstiprinājums dzēšanas pogām ----
  $$('[data-confirm-click]', form).forEach((b) => b.addEventListener('click', (e) => {
    if (!confirm(b.dataset.confirmClick)) e.preventDefault();
  }));
}
