// Ziņas: sūtīšana bez pārlādes un jauno ziņu pārbaude ik 5 sekundes
import { $, api, toast } from './lib.js';

const thread = $('[data-thread]');
const form = $('[data-chat-form]');

if (thread && form) {
  const input = $('textarea', form);
  const scrollDown = (smooth = false) => thread.scrollTo({ top: thread.scrollHeight, behavior: smooth ? 'smooth' : 'auto' });
  const lastId = () => Math.max(0, ...[...thread.querySelectorAll('[data-msg]')].map((el) => +el.dataset.msg));
  const anchor = $('#beigas', thread);
  scrollDown();

  // Automātiski augošs teksta lauks; Enter sūta, Shift+Enter jauna rinda
  const grow = () => { input.style.height = 'auto'; input.style.height = Math.min(input.scrollHeight, 160) + 'px'; };
  input.addEventListener('input', grow);
  input.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); form.requestSubmit(); }
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const body = input.value.trim();
    if (!body) return;
    const fd = new FormData(form);
    input.value = '';
    grow();
    const { ok, data } = await api(form.action, { method: 'POST', body: fd });
    if (!ok) { input.value = body; toast(data.error || data.message || 'Ziņu neizdevās nosūtīt.', 'error'); return; }
    if (!thread.querySelector(`[data-msg="${data.id}"]`)) anchor.insertAdjacentHTML('beforebegin', data.html);
    scrollDown(true);
  });

  const poll = async () => {
    if (document.hidden) return;
    const { ok, data } = await api(`${thread.dataset.pollUrl}?pec=${lastId()}`);
    if (ok && data.html) {
      const nearBottom = thread.scrollHeight - thread.scrollTop - thread.clientHeight < 120;
      const tmp = document.createElement('div');
      tmp.innerHTML = data.html;
      [...tmp.children].forEach((el) => { if (!thread.querySelector(`[data-msg="${el.dataset.msg}"]`)) anchor.before(el); });
      if (nearBottom) scrollDown(true);
    }
  };
  setInterval(poll, 5000);
}
