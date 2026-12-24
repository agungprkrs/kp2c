const koneksi = document.getElementById('koneksi');
const tanggal = document.getElementById('tanggal');

function formatTanggal(value) {
  return new Intl.DateTimeFormat('id-ID', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  }).format(new Date(value));
}

function statusKelas(status) {
  return status.replace(/\s+/g, '-').toLowerCase();
}

function tampilkan(posts) {
  posts.forEach(p => {
    const card = document.getElementById(`status-${p.id}`);
    const row = document.getElementById(`row-${p.id}`);
    const grafik = document.getElementById(`grafik-${p.id}`);
    const tinggi = p.tinggi === null ? '–' : `${p.tinggi} cm`;

    if (card) {
      card.dataset.status = p.status;
      card.querySelector('.status').textContent = p.status;
      card.querySelector('.status-value').textContent = tinggi;
      card.className = `status-card status-${statusKelas(p.status)}`;
    }

    function siapkanCctv() {
      document.querySelectorAll('video[data-src]').forEach(video => {
        if (window.Hls?.isSupported()) {
          const hls = new Hls();
          hls.loadSource(video.dataset.src);
          hls.attachMedia(video);
        } else {
          video.src = video.dataset.src;
        }
      });

      document.querySelectorAll('.perbesar').forEach(button => {
        button.addEventListener('click', () => {
          const layar = button.parentElement;
          if (document.fullscreenElement) {
            document.exitFullscreen();
          } else if (layar.requestFullscreen) {
            layar.requestFullscreen();
          } else {
            layar.querySelector('video')?.webkitEnterFullscreen?.();
          }
        });
      });
    }

    if (row) row.querySelector('.tma').textContent = tinggi;

    if (grafik) {
      const persen = p.tinggi === null ? 0 : Math.min(p.tinggi / p.max * 100, 100);
      grafik.querySelector('.grafik-nilai').textContent = tinggi;
      grafik.querySelector('.grafik-bar').style.height = `${persen}%`;
    }
  });
}

async function perbarui() {
  try {
    const response = await fetch('status', {
      cache: 'no-store',
      signal: AbortSignal.timeout(8000),
    });
    if (!response.ok) throw new Error(response.status);

    const data = await response.json();
    tampilkan(data.posts);
    tanggal.textContent = formatTanggal(data.waktu);
    koneksi.textContent = 'Live Update';
    koneksi.classList.remove('error');
  } catch {
    koneksi.textContent = 'Koneksi terputus';
    koneksi.classList.add('error');
  }

  setTimeout(perbarui, 5000);
}

requestAnimationFrame(() => tampilkan(window.AWAL));
siapkanCctv();
perbarui();
