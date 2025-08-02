<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $karya->judul }} - Karya Siswa</title>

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

    .portfolio-card {
      border-radius: 1rem;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      background-color: #fff;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .portfolio-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
    }

    .cover-image {
      width: 100%;
      height: 400px;
      object-fit: cover;
    }

    .portfolio-content {
      padding: 1.5rem;
    }

    .portfolio-content h2 {
      font-weight: 700;
      color: var(--primary-color);
    }

    .portfolio-content p {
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
  <div class="portfolio-card">
    <img src="{{ asset('storage/' . ($karya->fotos->firstWhere('cover', 1)?->file_foto ?? 'images/default.jpg')) }}" alt="{{ $karya->judul }}" class="cover-image">

    <div class="portfolio-content">
      <span class="badge badge-primary mb-2">Karya</span>
      <h2>{{ $karya->judul }}</h2>
      <p class="text-muted">{{ $karya->deskripsi }}</p>
      <p class="mb-1 fw-semibold">Oleh: <span class="text-dark">{{ $karya->user->name }}</span></p>
      <p class="text-muted small">Diposting pada {{ \Carbon\Carbon::parse($karya->created_at)->translatedFormat('d F Y') }}</p>
      <a href="/" class="btn btn-primary rounded-pill px-4 mt-3">← Kembali</a>

      @if($karya->fotos->where('cover', 0)->count())
      <h4 class="mt-5 mb-3 fw-bold" style="color: var(--primary-color)">Galeri Foto</h4>
      <div class="row g-3 gallery">
        @foreach ($karya->fotos->where('cover', 0) as $foto)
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
  <div class="section-card">
    <h3>Karya Terbaru</h3>
  </div>
  <div class="row g-4">
    @foreach($latestKaryas as $item)
      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 card-clickable rounded-4">
          <img src="{{ asset('storage/' . ($item->fotos->first()?->file_foto ?? 'images/default.jpg')) }}" 
               class="card-img-top rounded-top" alt="{{ $item->judul }}">
          <div class="card-body">
            <span class="badge badge-primary mb-2">Karya</span>
            <h5 class="fw-bold">{{ $item->judul }}</h5>
            <p class="text-muted small">{{ Str::limit($item->deskripsi, 80, '...') }}</p>
            <a href="{{ route('karya.detail', $item->slug) }}" class="stretched-link"></a>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox.umd.js"></script>
<script>
  Fancybox.bind("[data-fancybox='gallery']", { loop: true });
</script>

</body>
</html>
