<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending</title>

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


<h4 class="fw-bold mb-0" style="color: #00bfff;">{{ $prestasiCount }}</h4>
<h4 class="fw-bold mb-0" style="color: #00bfff;">{{ $karyaCount }}</h4>



<div class="container my-5">
  <div class="prestasi-card">
    <div class="prestasi-content">
    @foreach($karya as $data)
      <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 card-clickable rounded-4">
                                                <span class="position-absolute top-0 end-0 m-2 badge 
                                        @if ($data->status === 'menunggu') bg-warning
                                        @elseif ($data->status === 'diverifikasi') bg-success
                                        @elseif($data->status == 'pengajuan') bg-secondary
                                        @else bg-danger @endif
                                        rounded-pill">
                                        
                                        @if ($data->status === 'diverifikasi')
                                            Diterima
                                        @else
                                            {{ ucfirst($data->status) }}
                                        @endif
                                    </span>
          <img src="{{ asset('storage/' . ($data->fotos->first()?->file_foto ?? 'images/default.jpg')) }}" 
               class="card-img-top rounded-top" alt="{{ $data->judul }}">
          <div class="card-body">
            <span class="badge badge-primary mb-2">Karya</span>
            <h5 class="fw-bold">{{ $data->judul }}</h5>
            <p class="text-muted small">{{ Str::limit($data->deskripsi, 80, '...') }}</p>
            <a href="{{ route('karya.detail', $data->slug) }}" class="stretched-link"></a>
          </div>
        </div>
      </div>
    @endforeach
    </div>
  </div>
</div>
<div class="container my-5">
  <div class="prestasi-card">
    <div class="prestasi-content">
    @foreach($prestasi as $data)
      <div class="col-md-4"><br>
        <div class="card border-0 shadow-sm h-100 card-clickable rounded-4">
                                                <span class="position-absolute top-0 end-0 m-2 badge 
                                        @if ($data->status === 'menunggu') bg-warning
                                        @elseif ($data->status === 'diverifikasi') bg-success
                                        @elseif($data->status == 'pengajuan') bg-secondary
                                        @else bg-danger @endif
                                        rounded-pill">
                                        
                                        @if ($data->status === 'diverifikasi')
                                            Diterima
                                        @else
                                            {{ ucfirst($data->status) }}
                                        @endif
                                    </span>
          <img src="{{ asset('storage/' . ($data->fotos->first()?->file_foto ?? 'images/default.jpg')) }}" 
               class="card-img-top rounded-top" alt="{{ $data->nama }}">
          <div class="card-body">
            <span class="badge badge-primary mb-2">Prestasi</span>
            <h5 class="fw-bold">{{ $data->nama }}</h5>
            <p class="text-muted small">{{ Str::limit($data->tingkat, 80, '...') }}</p>
            <a href="{{ route('karya.detail', $data->slug) }}" class="stretched-link"></a>
          </div>
        </div>
      </div>
    @endforeach
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox.umd.js"></script>

</body>
</html>
