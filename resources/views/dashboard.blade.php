<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pantau Banjir KP2C</title>
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=Barlow:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header>
  <a class="back" href="{{ url('/') }}" aria-label="Kembali ke beranda">
    <span aria-hidden="true">←</span>
    <span class="back-label">Kembali</span>
  </a>
  <img src="{{ asset('images/logo-kp2c.jpg') }}?v=2" alt="Logo KP2C">
  <div>
    <h1>Pantau Sungai Cileungsi – Cikeas</h1>
    <p id="koneksi" role="status">Memuat data…</p>
  </div>
</header>

@if ($simulasi)
<p class="simulasi">Data simulasi, bukan kondisi sungai sebenarnya. Jangan dipakai untuk keputusan evakuasi.</p>
@endif

<main>
@foreach ($posts as $p)
  <article class="pos" id="{{ $p['id'] }}" data-max="{{ $p['max'] }}">
    <div class="layar">
      @if ($p['stream'])
        <video data-src="{{ $p['stream'] }}" muted autoplay playsinline></video>
      @else
        <span>Kamera belum terhubung</span>
      @endif
      <button type="button" class="perbesar">Perbesar</button>
    </div>
    <div class="info">
      <div class="peil" aria-hidden="true"><div class="air"></div></div>
      <div>
        <h2>{{ $p['nama'] }}</h2>
        <p class="tinggi"><b>0</b> cm</p>
        <p class="status">–</p>
      </div>
    </div>
  </article>
@endforeach
</main>

<script>window.AWAL = @json($posts);</script>
<script src="https://cdn.jsdelivr.net/npm/hls.js@1.5.17/dist/hls.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
