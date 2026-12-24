<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Monitoring TMA KP2C</title>
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=2">
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700&family=Barlow:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar">
  <a class="back" href="{{ url('/') }}" aria-label="Kembali ke beranda">
    <span aria-hidden="true">←</span>
    <span class="back-label">Kembali</span>
  </a>
  <img src="{{ asset('images/logo-kp2c.jpg') }}?v=2" alt="Logo KP2C">
  <div>
    <h1>Monitoring TMA KP2C</h1>
    <p id="tanggal">Memuat tanggal…</p>
  </div>
  <p id="koneksi" class="live" role="status">Live Update</p>
</header>

@if ($simulasi)
<p class="simulasi">Data simulasi, bukan kondisi sungai sebenarnya. Jangan dipakai untuk keputusan evakuasi.</p>
@endif

<main>
  <section class="status-grid" aria-label="Status lokasi pemantauan">
    @foreach ($posts as $p)
    <article class="status-card" id="status-{{ $p['id'] }}" data-status="{{ $p['status'] }}">
      <div class="cctv-view">
        @if ($p['stream'])
          <video data-src="{{ $p['stream'] }}" muted autoplay playsinline></video>
        @else
          <span>Kamera belum terhubung</span>
        @endif
        <button type="button" class="perbesar" aria-label="Perbesar CCTV {{ $p['nama'] }}">Perbesar</button>
      </div>
      <div class="status-detail">
        <p>{{ $p['nama'] }}</p>
        <strong class="status">{{ $p['status'] }}</strong>
        <span class="status-value">{{ $p['tinggi'] === null ? '–' : $p['tinggi'].' cm' }}</span>
      </div>
    </article>
    @endforeach
  </section>

  <section class="panel grafik-panel">
    <div class="section-heading">
      <h2>Grafik Tinggi Muka Air</h2>
      <p>Perbandingan TMA saat ini dengan batas maksimum pos.</p>
    </div>
    <div class="grafik" aria-label="Grafik tinggi muka air">
      @foreach ($posts as $p)
      <div class="grafik-item" id="grafik-{{ $p['id'] }}">
        <span class="grafik-nilai">{{ $p['tinggi'] === null ? '–' : $p['tinggi'].' cm' }}</span>
        <div class="grafik-track">
          <span class="grafik-bar" style="height: {{ $p['tinggi'] === null ? 0 : min($p['tinggi'] / $p['max'] * 100, 100) }}%"></span>
        </div>
        <span class="grafik-label">{{ $p['nama'] }}</span>
      </div>
      @endforeach
    </div>
  </section>

  <section class="panel tabel-panel">
    <div class="section-heading">
      <h2>Data Lokasi Pemantauan</h2>
      <p>Nilai TMA dan batas normal pada masing-masing lokasi.</p>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr><th>Lokasi</th><th>TMA</th><th>Batas normal</th></tr>
        </thead>
        <tbody>
          @foreach ($posts as $p)
          <tr id="row-{{ $p['id'] }}">
            <td>{{ $p['nama'] }}</td>
            <td class="tma">{{ $p['tinggi'] === null ? '–' : $p['tinggi'].' cm' }}</td>
            <td class="batas">{{ $p['siaga3'] }} cm</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>
</main>

<script>window.AWAL = @json($posts);</script>
<script src="https://cdn.jsdelivr.net/npm/hls.js@1.5.17/dist/hls.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
