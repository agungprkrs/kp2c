<!doctype html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>KP2C, tetangga yang menjaga sungai</title>
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/beranda.css') }}">
</head><body>
<nav><a href="{{ url('/') }}"><img src="{{ asset('images/logo-kp2c.jpg') }}?v=2" alt="Logo KP2C"></a><a href="#cerita">Cerita</a><a href="#kabar">Alur kabar</a><a class="pil" href="{{ url('/pantau') }}">Pantau sungai</a></nav>

<header>
  <h1>Halo, tetangga sungai.</h1>
  <p>Kabar dari hulu, supaya warga di hilir sempat bersiap.</p>
  <a class="pil besar" href="{{ url('/pantau') }}">Lihat kondisi sungai</a>
  <svg viewBox="0 0 1000 200" preserveAspectRatio="none" aria-hidden="true">
    <path class="bukit" d="M0 120Q180 20 380 100T760 70T1000 90V200H0Z"/>
    <path class="kali" d="M0 160Q125 120 250 160T500 160T750 160T1000 160"/>
  </svg>
</header>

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

<footer>Komunitas Peduli Sungai Cileungsi Cikeas. Dalam keadaan darurat, hubungi 112.</footer>
</body></html>
