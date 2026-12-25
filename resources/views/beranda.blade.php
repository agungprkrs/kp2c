<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>KP2C, tetangga yang menjaga sungai</title>
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
</head><body>
<nav><a href="{{ url('/') }}"><img src="{{ asset('images/logo-kp2c.jpg') }}?v=2" alt="Logo KP2C"></a><a href="#tentang">Tentang</a><a href="#cerita">Cerita</a><a href="#kabar">Alur kabar</a><a class="pil" href="{{ url('/pantau') }}">Pantau sungai</a></nav>

<header>
  <div class="hero-copy">
    <span class="hero-kicker">Sistem peringatan dini warga</span>
    <h1>Pantau sungai,<br><em>lindungi rumah.</em></h1>
    <p>Kabar dari hulu, supaya warga di hilir sempat bersiap.</p>
    <a class="pil besar" href="{{ url('/pantau') }}">Lihat kondisi sungai <span aria-hidden="true">→</span></a>
  </div>
  <div class="hero-visual" aria-hidden="true">
    <svg viewBox="0 0 1200 430" preserveAspectRatio="xMidYMid meet">
      <defs>
        <linearGradient id="sky" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0" stop-color="#dff7ff"/>
          <stop offset=".55" stop-color="#bdeaff"/>
          <stop offset="1" stop-color="#fff2c7"/>
        </linearGradient>
        <linearGradient id="river" x1="0" y1="0" x2="1" y2=".4">
          <stop offset="0" stop-color="#68c7df"/>
          <stop offset="1" stop-color="#2b91bf"/>
        </linearGradient>
      </defs>
      <rect width="1200" height="430" rx="28" fill="url(#sky)"/>
      <circle cx="1030" cy="82" r="42" fill="#fff3a6" opacity=".9"/>
      <path d="M0 244C180 184 310 247 470 207S775 168 920 220s215 6 280-25v235H0Z" fill="#8cc63f" opacity=".72"/>
      <path d="M0 280C220 248 385 290 560 250s315-44 640 40v140H0Z" fill="#5fae4f" opacity=".76"/>
      <path d="M0 314C190 280 330 330 510 305s330-32 690 34v91H0Z" fill="url(#river)"/>
      <g fill="#fff" opacity=".72">
        <path d="M82 82c22-18 47-14 58 3 21-14 51-4 53 23H50c4-23 19-30 32-26Z"/>
        <path d="M850 118c18-15 39-12 48 3 17-12 42-3 44 19H820c3-19 16-25 30-22Z"/>
      </g>
      <g class="scene-houses">
        <g transform="translate(118 195)">
          <rect x="0" y="42" width="132" height="94" rx="5" fill="#f9cf91"/>
          <path d="M-12 49 66 0l78 49Z" fill="#d75f45"/>
          <rect x="24" y="70" width="28" height="34" rx="3" fill="#dff7ff"/>
          <rect x="78" y="70" width="28" height="34" rx="3" fill="#dff7ff"/>
          <rect x="50" y="105" width="34" height="31" fill="#8b4e3d"/>
        </g>
        <g transform="translate(300 225)">
          <rect x="0" y="35" width="108" height="80" rx="5" fill="#ffe0aa"/>
          <path d="M-9 40 54 0l63 40Z" fill="#c94f3e"/>
          <rect x="21" y="59" width="24" height="29" rx="3" fill="#dff7ff"/>
          <rect x="66" y="59" width="24" height="29" rx="3" fill="#dff7ff"/>
        </g>
        <g transform="translate(470 245)">
          <rect x="0" y="30" width="96" height="70" rx="5" fill="#ffd79a"/>
          <path d="M-8 35 48 0l56 35Z" fill="#dc6548"/>
          <rect x="19" y="52" width="22" height="27" rx="3" fill="#dff7ff"/>
          <rect x="57" y="52" width="22" height="27" rx="3" fill="#dff7ff"/>
        </g>
      </g>
      <g class="scene-trees">
        <g transform="translate(42 263)">
          <rect x="31" y="57" width="12" height="62" fill="#8b5a34"/>
          <circle cx="37" cy="45" r="38" fill="#74b94f"/>
          <circle cx="14" cy="58" r="25" fill="#90c95f"/>
        </g>
        <g transform="translate(650 255)">
          <rect x="31" y="57" width="12" height="62" fill="#8b5a34"/>
          <circle cx="37" cy="45" r="38" fill="#74b94f"/>
          <circle cx="62" cy="59" r="25" fill="#90c95f"/>
        </g>
        <g transform="translate(1080 250)">
          <rect x="31" y="57" width="12" height="62" fill="#8b5a34"/>
          <circle cx="37" cy="45" r="38" fill="#74b94f"/>
          <circle cx="14" cy="59" r="25" fill="#90c95f"/>
        </g>
      </g>
      <g class="scene-river-details" fill="none" stroke="#fff" stroke-linecap="round">
        <path d="M84 344c85-18 134 17 218-3" stroke-width="5" opacity=".66"/>
        <path d="M750 352c95-18 168 12 272-7" stroke-width="5" opacity=".66"/>
        <path d="M408 374c72-12 126 8 198-5" stroke-width="3" opacity=".52"/>
      </g>
      <g transform="translate(880 318)">
        <path d="M0 26 102 0l48 28-74 24Z" fill="#d75f45"/>
        <path d="M27 25 92 10l38 18-55 16Z" fill="#f7941e"/>
        <path d="M72 7 92-22" stroke="#7b4a32" stroke-width="5"/>
      </g>
    </svg>
  </div>
</header>

<section id="tentang" class="profil">
  <div class="profil-heading">
    <span>Profil &amp; Sejarah KP2C</span>
    <h2>Komunitas Peduli Sungai Cileungsi – Cikeas</h2>
  </div>
  <div class="profil-grid">
    <article>
      <span class="profil-icon" aria-hidden="true">2006</span>
      <h3>Berawal dari Kepedulian</h3>
      <p>Banjir besar 2006 mendorong warga untuk menjaga sungai dan saling mengingatkan ketika air mulai naik.</p>
    </article>
    <article>
      <span class="profil-icon" aria-hidden="true">2016</span>
      <h3>Berdirinya KP2C</h3>
      <p>Puarman membentuk Komunitas Peduli Sungai Cileungsi Cikeas untuk memperkuat aksi warga dan koordinasi.</p>
    </article>
    <article>
      <span class="profil-icon" aria-hidden="true">EWS</span>
      <h3>Sistem Peringatan Dini</h3>
      <p>Kamera dan sensor digunakan untuk memantau tinggi muka air di hulu dan menyebarkan kabar lebih cepat.</p>
    </article>
    <article>
      <span class="profil-icon" aria-hidden="true">🌱</span>
      <h3>Mitigasi &amp; Edukasi Sungai</h3>
      <p>KP2C mengajak warga menjaga kebersihan sungai, memahami risiko banjir, dan bersiap mengikuti arahan BPBD.</p>
    </article>
  </div>
  <div class="tentang-cta">
    <span>Info Lengkap</span>
    <h2>Kenali Gerakan Kami Lebih Dekat</h2>
    <p>Temui perjalanan, kegiatan, dan peran warga dalam menjaga Sungai Cileungsi dan Cikeas.</p>
    <a class="pil besar" href="#cerita">Tentang Kami</a>
  </div>
</section>

<section id="cerita" class="dua">
  <h2>Berawal dari warga yang kebanjiran</h2>
  <div>
    <p>Pengalaman banjir besar 2006 mendorong Puarman membentuk Komunitas Peduli Sungai Cileungsi Cikeas.</p>
    <p>Sejak 2016 KP2C mengembangkan peringatan dini tinggi muka air di hulu Sungai Cileungsi, Cikeas, dan Kali Bekasi.</p>
  </div>
</section>

<section id="kabar" class="biru">
  <h2>Bagaimana kabar sampai ke rumah Anda</h2>
  <ol>
    <li><h3>Sungai dipantau</h3><p>Kamera dan sensor mengamati tinggi muka air di hulu.</p></li>
    <li><h3>Kabar disebarkan</h3><p>Informasi diteruskan ke grup pesan dan media sosial warga.</p></li>
    <li><h3>Warga bersiap</h3><p>Amankan dokumen, listrik, dan anggota keluarga. Ikuti arahan BPBD.</p></li>
  </ol>
</section>

<section class="ajakan">
  <h2>Sungai ini milik bersama</h2>
  <p>Jangan buang sampah ke sungai. Kalau melihat pencemaran, kabari pengurus lingkungan atau dinas setempat.</p>
</section>

<footer>
  <div>
    <img src="{{ asset('images/logo-kp2c.jpg') }}?v=2" alt="Logo KP2C">
    <p><strong>Komunitas Peduli Sungai Cileungsi Cikeas</strong><br>Warga menjaga sungai, sungai menjaga warga.</p>
  </div>
  <p>Dalam keadaan darurat, hubungi <a href="tel:112">112</a>.</p>
</footer>
</body></html>
