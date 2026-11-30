// Kartes skats ar cenu piespraudēm (Leaflet + OpenStreetMap)
import { $, escapeHtml } from './lib.js';

const el = $('#map');

function loadLeaflet() {
  if (window.L) return Promise.resolve(window.L);
  return new Promise((resolve, reject) => {
    const s = document.createElement('script');
    s.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
    s.integrity = 'sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=';
    s.crossOrigin = '';
    s.onload = () => resolve(window.L);
    s.onerror = reject;
    document.head.appendChild(s);
  });
}

if (el) {
  loadLeaflet().then((L) => {
    const map = L.map(el, { scrollWheelZoom: false, zoomControl: true }).setView([56.95, 24.6], 7);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 17,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
    }).addTo(map);
    const layer = L.layerGroup().addTo(map);

    const render = (markers) => {
      layer.clearLayers();
      const bounds = [];
      markers.forEach((m) => {
        const icon = L.divIcon({
          className: '',
          html: `<span class="inline-flex items-center px-2.5 h-7 rounded-full bg-coral text-white text-xs font-bold shadow-pop border-2 border-white whitespace-nowrap">${escapeHtml(m.price)}</span>`,
          iconSize: [56, 28],
          iconAnchor: [28, 14],
        });
        const avatar = m.avatar ? `<img src="${escapeHtml(m.avatar)}" alt="" class="w-12 h-12 rounded-xl object-cover">` : '';
        L.marker([m.lat, m.lng], { icon, title: m.name })
          .bindPopup(`<a href="${escapeHtml(m.url)}" class="flex gap-3 items-center no-underline text-ink min-w-[200px]">${avatar}
            <span><b class="block font-serif text-base">${escapeHtml(m.name)}</b>
            <span class="block text-xs text-muted">${escapeHtml(m.subjects)}</span>
            <span class="block text-xs mt-0.5">${m.rating ? '★ ' + escapeHtml(m.rating) + ' · ' : ''}no ${escapeHtml(m.price)}</span></span></a>`)
          .addTo(layer);
        bounds.push([m.lat, m.lng]);
      });
      if (bounds.length) map.fitBounds(bounds, { padding: [40, 40], maxZoom: 12 });
    };

    render(JSON.parse(el.dataset.markers || '[]'));
    window.addEventListener('markers:update', (e) => render(e.detail));
  });
}
