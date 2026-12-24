const koneksi = document.getElementById('koneksi');

function angka(el, target) {
  const dari = Number(el.textContent) || 0, mulai = performance.now();
  requestAnimationFrame(function langkah(t) {
    const k = Math.min(Math.max((t - mulai) / 900, 0), 1);
    el.textContent = Math.round(dari + (target - dari) * (1 - (1 - k) ** 3));
    if (k < 1) requestAnimationFrame(langkah);
  });
}

function tampilkan(posts) {
  posts.forEach(p => {
    const el = document.getElementById(p.id);
    if (!el) return;
    el.dataset.status = p.status;
    el.querySelector('.status').textContent = p.status;
    const teks = el.querySelector('.tinggi b');
    if (p.tinggi === null) { teks.textContent = '–'; return; }
    angka(teks, p.tinggi);
    el.querySelector('.air').style.transform = `translateY(${100 - Math.min(p.tinggi / p.max * 100, 100)}%)`;
  });
}

async function perbarui() {
  try {
    const r = await fetch('status', { cache: 'no-store', signal: AbortSignal.timeout(8000) });
    if (!r.ok) throw new Error(r.status);
    const data = await r.json();
    tampilkan(data.posts);
    koneksi.textContent = 'Diperbarui ' + new Date(data.waktu).toLocaleTimeString('id-ID');
  } catch {
    koneksi.textContent = 'Koneksi terputus. Angka di layar mungkin sudah usang.';
  }
  setTimeout(perbarui, 5000);
}

document.querySelectorAll('video[data-src]').forEach(v => {
  if (window.Hls?.isSupported()) {
    const h = new Hls();
    h.loadSource(v.dataset.src);
    h.attachMedia(v);
  } else v.src = v.dataset.src;
});

document.querySelectorAll('.perbesar').forEach(b => b.addEventListener('click', () => {
  const layar = b.parentElement, v = layar.querySelector('video');
  if (document.fullscreenElement) document.exitFullscreen();
  else if (layar.requestFullscreen) layar.requestFullscreen();
  else v?.webkitEnterFullscreen?.();
}));

requestAnimationFrame(() => tampilkan(window.AWAL));
perbarui();
