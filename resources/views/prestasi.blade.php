<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $prestasi->nama }} - Prestasi Siswa</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    :root {
      --primary-color: #00bfff;
    }

    body {
      font-family: 'Inter', sans-serif;
      background-color: #f8fafc;
      color: #333;
    }

    .prestasi-card {
      border-radius: 1rem;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      background-color: #fff;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .prestasi-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    }

    .cover-image {
      width: 100%;
      height: 400px;
      object-fit: cover;
    }

    .prestasi-content {
      padding: 1.5rem;
    }

    .prestasi-content h2 {
      font-weight: 700;
      color: var(--primary-color);
    }

    .prestasi-content p {
      color: #555;
    }

    .btn-primary {
      background-color: var(--primary-color);
      border: none;
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #009ecc;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .badge-primary {
      background-color: var(--primary-color);
      color: #fff;
      padding: 0.4em 0.7em;
      border-radius: 0.5rem;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .gallery {
      margin-top: 2rem;
    }

    .gallery img {
      border-radius: 0.75rem;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .gallery img:hover {
      transform: scale(1.05);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .section-card {
      background: #fff;
      border-radius: 0.75rem;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
      padding: 1.5rem;
      text-align: center;
      margin-bottom: 2rem;
    }

    .section-card h3 {
      font-weight: 700;
      color: var(--primary-color);
    }

    .card-clickable {
      position: relative;
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card-clickable:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .card-clickable a.stretched-link {
      position: absolute;
      inset: 0;
      z-index: 10;
    }
  </style>
</head>
<body>

<div class="container my-5">
  <div class="prestasi-card">
    <img src="{{ asset('storage/' . ($prestasi->fotos->firstWhere('cover', 1)?->file_foto ?? 'images/default.jpg')) }}" alt="{{ $prestasi->nama }}" class="cover-image">

    <div class="prestasi-content">
      <span class="badge badge-primary mb-2">Prestasi</span>
      <h2>{{ $prestasi->nama }}</h2>
      <blockquote class="fs-5 fst-italic text-muted border-start ps-3 mb-4">
        “{{ $prestasi->deskripsi ?? 'Prestasi ini merupakan pencapaian luar biasa.' }}”
      </blockquote>
      <p class="mb-1 fw-semibold">Oleh: <span class="text-dark">{{ $prestasi->user->name }}</span></p>
      <p class="mb-1 fw-semibold">Tingkat: <span class="text-dark">{{ $prestasi->tingkat }}</span></p>
      <p class="mb-1 fw-semibold">Penyelenggara: <span class="text-dark">{{ $prestasi->penyelenggara }}</span></p>
      <p class="text-muted small">Tanggal: {{ \Carbon\Carbon::parse($prestasi->tanggal)->translatedFormat('d F Y') }}</p>
      <a href="/" class="btn btn-primary rounded-pill px-4 mt-3">← Kembali</a>
      @if($prestasi->fotos->where('cover', 0)->count())
      <h4 class="mt-5 mb-3 fw-bold" style="color: var(--primary-color)">Galeri Foto</h4>
      <div class="row g-3 gallery">
        @foreach ($prestasi->fotos->where('cover', 0) as $foto)
          <div class="col-6 col-md-4 col-lg-3">
            <a data-fancybox="gallery" href="{{ asset('storage/' . $foto->file_foto) }}">
              <img src="{{ asset('storage/' . $foto->file_foto) }}" alt="Foto Karya" class="img-fluid shadow-sm">
            </a>
          </div>
        @endforeach
      </div>
      @endif
    </div>
  </div>
</div>

<div class="container my-5">
  <div class="text-center mb-5">
    <div class="section-card">
      <h3 class="fw-bold" style="color: var(--primary-color)">Prestasi Terbaru</h3>
    </div>
  </div>
  <div class="row g-4">
    @foreach($latestPrestasis as $item)
    <div class="col-md-4">
      <div class="card border-0 shadow-sm h-100 rounded-4">
        <img src="{{ asset('storage/' . ($item->fotos->first()?->file_foto ?? 'images/default.jpg')) }}" 
             class="card-img-top rounded-top" alt="{{ $item->nama }}">
        <div class="card-body">
          <span class="badge badge-primary mb-2">Prestasi</span>
          <h5 class="fw-bold">{{ $item->nama }}</h5>
          <a href="{{ route('prestasi.detail', $item->slug) }}" class="stretched-link"></a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox.umd.js"></script>

</body>
</html>
