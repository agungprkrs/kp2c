<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>KP2C, tetangga yang menjaga sungai</title>
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
</head><body>
<nav><a href="{{ url('/') }}"><img src="{{ asset('images/logo-kp2c.jpg') }}?v=2" alt="Logo KP2C"></a><a href="#tentang">Tentang</a><a href="#cerita">Cerita</a><a href="#alur-sungai">Alur Sungai</a><a class="pil" href="{{ url('/pantau') }}">Pantau sungai</a></nav>

<header>
  <div class="hero-background" aria-hidden="true">
    <video autoplay muted loop playsinline preload="metadata">
      <source src="{{ asset('videos/home-background.mp4') }}" type="video/mp4">
    </video>
  </div>
  <div class="hero-copy">
    <span class="hero-kicker">Sistem peringatan dini warga</span>
    <h1><span>Pantau sungai,</span><em>Lindungi rumah.</em></h1>
    <p>Kabar dari hulu, supaya warga di hilir sempat bersiap.</p>
    <a class="pil besar" href="{{ url('/pantau') }}">Lihat kondisi sungai <span aria-hidden="true">→</span></a>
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
      <p>Banjir besar 2006 melanda wilayah Sungai Cileungsi–Cikeas, menjadi titik awal warga membangun sistem peringatan Tinggi Muka Air (TMA) di hulu dan menyebarkan kabar ke warga via SMS.</p>
    </article>
    <article>
      <span class="profil-icon" aria-hidden="true">2016</span>
      <h3>Berdirinya KP2C</h3>
      <p>Pada 5 Maret 2016, Puarman bersama relawan resmi mendirikan Komunitas Peduli Sungai Cileungsi–Cikeas (KP2C) di Bogor Kulon. Berdiri sebagai wadah warga untuk aksi bersih sungai, mitigasi, dan edukasi.</p>
    </article>
    <article>
      <span class="profil-icon" aria-hidden="true">EWS</span>
      <h3>Sistem Peringatan Dini</h3>
      <p>Memasang 12 titik CCTV dan sensor otomatis di hulu Cileungsi–Cikeas. Cek dan peringatan 24 jam, dengan data masuk ke kanal WhatsApp.</p>
    </article>
    <article>
      <span class="profil-icon" aria-hidden="true">🌱</span>
      <h3>Mitigasi &amp; Edukasi Sungai</h3>
      <p>KP2C mengajak warga untuk mendukung kampung tanggap bencana, rutin melakukan pembersihan sungai, serta memperluas komunikasi warga bersama pemerintah daerah, BPBD, dan dinas setempat.</p>
    </article>
  </div>
  <div class="tentang-cta">
    <span>Info Lengkap</span>
    <h2>Kenali Gerakan Kami Lebih Dekat</h2>
    <p>Temui perjalanan, kegiatan, dan peran warga dalam menjaga Sungai Cileungsi dan Cikeas.</p>
    <a class="pil besar" href="#cerita">Tentang Kami</a>
  </div>
</section>

<section id="alur-sungai" class="alur-sungai">
  <div class="alur-heading">
    <span>Jalur Sungai</span>
    <h2>Alur Sungai Cileungsi, Cikeas &amp; Kali Bekasi</h2>
    <p>Kenali perjalanan air dari hulu hingga hilir dan titik-titik pemantauan warga KP2C.</p>
  </div>
  <figure>
    <img src="{{ asset('images/alur-sungai.jpeg') }}" alt="Peta alur Sungai Cileungsi, Cikeas, dan Kali Bekasi">
    <figcaption>Ilustrasi alur sungai dan titik pemantauan KP2C.</figcaption>
  </figure>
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
