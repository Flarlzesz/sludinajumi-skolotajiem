// Vienkāršs SVG līniju grafiks (bez bibliotēkām)
import { $$ } from './lib.js';

const months = ['janv.', 'febr.', 'marts', 'apr.', 'maijs', 'jūn.', 'jūl.', 'aug.', 'sept.', 'okt.', 'nov.', 'dec.'];
const fmtDate = (iso) => { const d = new Date(iso); return `${d.getDate()}. ${months[d.getMonth()]}`; };

$$('[data-chart]').forEach((el) => {
  const data = JSON.parse(el.dataset.chart);
  if (!data.length) return;
  const W = el.clientWidth || 800;
  const H = el.clientHeight || 220;
  const pad = { t: 16, r: 12, b: 28, l: 12 };
  const max = Math.max(...data.map((d) => d.v), 1) * 1.15;
  const x = (i) => pad.l + (i / (data.length - 1)) * (W - pad.l - pad.r);
  const y = (v) => pad.t + (1 - v / max) * (H - pad.t - pad.b);

  // Gluda līkne (Catmull-Rom → Bézier)
  const pts = data.map((d, i) => [x(i), y(d.v)]);
  let path = `M${pts[0][0]},${pts[0][1]}`;
  for (let i = 0; i < pts.length - 1; i++) {
    const p0 = pts[i - 1] || pts[i], p1 = pts[i], p2 = pts[i + 1], p3 = pts[i + 2] || p2;
    path += ` C${p1[0] + (p2[0] - p0[0]) / 6},${p1[1] + (p2[1] - p0[1]) / 6} ${p2[0] - (p3[0] - p1[0]) / 6},${p2[1] - (p3[1] - p1[1]) / 6} ${p2[0]},${p2[1]}`;
  }
  const area = `${path} L${pts.at(-1)[0]},${H - pad.b} L${pts[0][0]},${H - pad.b} Z`;
  const grid = [0.25, 0.5, 0.75].map((f) => `<line x1="${pad.l}" x2="${W - pad.r}" y1="${pad.t + f * (H - pad.t - pad.b)}" y2="${pad.t + f * (H - pad.t - pad.b)}" stroke="#ECE6DC" stroke-dasharray="4 4"/>`).join('');
  const labels = [0, Math.floor(data.length / 3), Math.floor((2 * data.length) / 3), data.length - 1]
    .map((i) => `<text x="${x(i)}" y="${H - 6}" font-size="11" fill="#6B7280" text-anchor="${i === 0 ? 'start' : i === data.length - 1 ? 'end' : 'middle'}">${i === data.length - 1 ? 'Šodien' : fmtDate(data[i].d)}</text>`).join('');

  el.innerHTML = `<svg viewBox="0 0 ${W} ${H}" class="w-full h-full overflow-visible" role="img" aria-label="Skatījumu grafiks">
    <defs><linearGradient id="g" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#E8674A" stop-opacity=".22"/><stop offset="1" stop-color="#E8674A" stop-opacity="0"/></linearGradient></defs>
    ${grid}<path d="${area}" fill="url(#g)"/>
    <path d="${path}" fill="none" stroke="#E8674A" stroke-width="2.5" stroke-linecap="round" class="chart-line"/>
    ${labels}
    <line class="cursor-line" y1="${pad.t}" y2="${H - pad.b}" stroke="#1E2A4A" stroke-opacity=".15" visibility="hidden"/>
    <circle class="cursor-dot" r="5" fill="#fff" stroke="#E8674A" stroke-width="2.5" visibility="hidden"/>
  </svg>
  <div class="tip absolute pointer-events-none -translate-x-1/2 -translate-y-full bg-ink text-white text-xs font-semibold rounded-lg px-2.5 py-1.5 whitespace-nowrap opacity-0 transition-opacity"></div>`;

  const line = el.querySelector('.chart-line');
  const len = line.getTotalLength();
  line.style.strokeDasharray = len;
  line.style.strokeDashoffset = len;
  line.getBoundingClientRect();
  line.style.transition = 'stroke-dashoffset 1.4s cubic-bezier(.6,0,.2,1)';
  line.style.strokeDashoffset = 0;

  const svg = el.querySelector('svg');
  const tip = el.querySelector('.tip');
  const cl = el.querySelector('.cursor-line');
  const cd = el.querySelector('.cursor-dot');
  svg.addEventListener('pointermove', (e) => {
    const r = svg.getBoundingClientRect();
    const px = ((e.clientX - r.left) / r.width) * W;
    const i = Math.max(0, Math.min(data.length - 1, Math.round(((px - pad.l) / (W - pad.l - pad.r)) * (data.length - 1))));
    const [cx, cy] = pts[i];
    cl.setAttribute('x1', cx); cl.setAttribute('x2', cx); cl.setAttribute('visibility', 'visible');
    cd.setAttribute('cx', cx); cd.setAttribute('cy', cy); cd.setAttribute('visibility', 'visible');
    tip.style.left = (cx / W) * 100 + '%';
    tip.style.top = (cy / H) * 100 - 4 + '%';
    tip.textContent = `${fmtDate(data[i].d)}: ${data[i].v} skatījumi`;
    tip.style.opacity = 1;
  });
  svg.addEventListener('pointerleave', () => { tip.style.opacity = 0; cl.setAttribute('visibility', 'hidden'); cd.setAttribute('visibility', 'hidden'); });
});
