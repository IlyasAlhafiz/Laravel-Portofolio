<!DOCTYPE html>
<html>
<head>
	<title>Portfo - Free Creative Portfolio HTML CSS Bootstrap Template</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="format-detection" content="telephone=no">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="description" content="Website E-Portofolio karya dan prestasi siswa SMK. Lihat dokumentasi dan pencapaian terbaik mereka.">

  <link rel="stylesheet" type="text/css" href="{{ asset('welcome/assets/icomoon/icomoon.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('welcome/assets/vendor/bootstrap-5.1.3/css/bootstrap.min.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('welcome/assets/vendor/chocolat/css/chocolat.css')}}">
  <link rel="stylesheet" type="text/css" href="{{ asset('welcome/css/vendor.css')}}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Work+Sans:wght@300;400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="{{ asset('welcome/style.css')}}">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <script src="{{ asset('welcome/js/modernizr.js')}}"></script>
</head>
<body>
<style>
  html {
  scroll-behavior: smooth;
}
<style>
  html {
    scroll-behavior: smooth;
  }
  .navbar-nav .nav-link {
    position: relative;
    transition: color 0.3s ease, font-weight 0.3s ease;
  }
  .navbar-nav .nav-link.active {
    font-weight: 600;
    color: #00BFFF !important;
  }
  .navbar-nav .nav-link.active::after {
    content: "";
    position: absolute;
    width: 100%;
    height: 2px;
    background-color: #00BFFF;
    left: 0;
    bottom: 0;
    transition: width 0.3s ease;
  }

.card:hover img {
  transform: scale(1.05);
  transition: transform 0.3s ease;
}
.card:hover {
  box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}
:root {
  --bs-primary: #5ecfff;
  --bs-primary-rgb: 94, 207, 255;
}

.text-primary {
  color: var(--bs-primary) !important;
}

.bg-primary {
  background-color: var(--bs-primary) !important;
}

.btn-primary {
  background-color: var(--bs-primary);
  border-color: var(--bs-primary);
}

.btn-outline-primary {
  color: var(--bs-primary);
  border-color: var(--bs-primary);
}

.btn-outline-primary:hover {
  background-color: var(--bs-primary);
  color: #fff;
}

.badge.bg-primary {
  background-color: var(--bs-primary);
}
.navbar-brand {
  color: var(--bs-primary) !important;
}
.card h5 {
  min-height: 3rem;
}
.card .btn {
  border-radius: 8px;
}
.supported-logo {
  max-height: 80px;
  transition: filter 0.3s ease, transform 0.3s ease;
}

.supported-logo:hover {
  filter: grayscale(0%);
  transform: scale(1.1);
}

.bg-light {
  background-color: #f8f9fa !important;
}

.shadow {
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

i {
  transition: transform 0.3s ease;
}

i:hover {
  transform: scale(1.2);
}

  .filter-button {
    background: #00bfff;
    color: #fff;
    border: none;
    border-radius: 50px;
    padding: 8px 20px;
    transition: all 0.3s ease;
  }
  .filter-button.active,
  .filter-button:hover {
    background: linear-gradient(90deg, #0095ff, #007acc);
    box-shadow: 0 8px 20px rgb(255, 255, 255);
  }

  .portfolio-card {
    position: relative;
    height: 350px;
    border-radius: 1rem;
    overflow: hidden;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    cursor: pointer;
  }
  .portfolio-card img {
    object-fit: cover;
    height: 100%;
    transition: transform 0.4s ease;
  }
  .portfolio-card:hover {
    transform: scale(1.03);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.2);
  }
  .portfolio-card:hover img {
    transform: scale(1.05);
  }

  .portfolio-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.8) 100%);
    opacity: 1;
    display: flex;
    flex-direction: column;
    justify-content: end;
    padding: 1rem;
  }

  .badge-custom {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
    color: #fff;
  }
</style>

<header>
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow fixed-top navbar-custom">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="/">
        <img src="{{ asset('image/WorkFolio.png') }}" alt="WorkFolio Logo" width="120" height="40" class="me-2">
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" href="#billboard">Beranda</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#karya-terbaru-section">Karya</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#featured-prestasi">Prestasi</a>
          </li>
        </ul>

        <div class="d-flex">
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
            @else
                @if (Auth::user()->is_admin)
                    <a href="{{ route('admin.beranda.index') }}" class="btn btn-outline-primary me-2">Dashboard Admin</a>
                @else
                    <a href="{{ route('user.beranda.index') }}" class="btn btn-outline-primary me-2">Dashboard</a>
                @endif
            @endguest
        </div>
      </div>
    </div>
  </nav>
</header>

<div id="billboard" class="position-relative vh-100 overflow-hidden">
  <img src="{{ asset('welcome/images/banner2.jpg') }}" 
       alt="Banner" 
       class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" 
       style="z-index: 1;">

<div class="position-absolute top-0 start-0 w-100 h-100" 
       style="background: rgba(0, 191, 255, 0.2); z-index: 2;"></div>

  <div class="container h-100 position-relative" style="z-index: 3;">
    <div class="d-flex justify-content-center align-items-center text-center h-100">
      <div class="p-5 rounded-4 shadow" 
           style="backdrop-filter: blur(30px); background: rgba(158, 209, 221, 0.3); border-radius: 20px;">
          <h1 class="display-4 fw-bold mb-3 text-white">
            Selamat Datang di <b>WorkFolio</b>
          </h1>
          <p class="fs-5 text-light mb-4">
            Pengumpulan Karya dan Prestasi Siswa
          </p>
        <a href="#karya-prestasi" 
           class="btn btn-lg rounded-pill px-5"
           style="background-color: #00BFFF; color: #fff; border: none;">
          Jelajahi
        </a>
      </div>
    </div>
  </div>
</div>

<section id="karya-prestasi" class="py-5" style="background: linear-gradient(135deg, #f0f4f8, #ffffff);">
  <div class="container">

    <div class="text-center mb-5" data-aos="fade-up">
      <span class="d-inline-block px-3 py-1 rounded-pill text-white fw-semibold"
            style="background: #00bfff; letter-spacing: 1px;">
        PORTOFOLIO
      </span>
      <h2 class="fw-bold display-5 mt-3" style="color:#333;">Karya & Prestasi</h2>
      <p class="text-muted lead">Kumpulan hasil karya dan pencapaian terbaik siswa</p>
    </div>

    <div class="text-center mb-4">
      <p class="text-muted fst-italic">Filter berdasarkan jenis portofolio</p>
      <div class="d-inline-flex flex-wrap justify-content-center gap-2">
        <button class="btn btn filter-button active rounded-pill px-4 py-2"
                data-filter="all" data-aos="zoom-in" data-aos-delay="100">
          Semua
        </button>
        <button class="btn btn-outline filter-button rounded-pill px-4 py-2"
                data-filter="karya" data-aos="zoom-in" data-aos-delay="200">
          Karya
        </button>
        <button class="btn btn-outline filter-button rounded-pill px-4 py-2"
                data-filter="prestasi" data-aos="zoom-in" data-aos-delay="300">
          Prestasi
        </button>
      </div>
    </div>

    <div class="row g-4">
      @php $delay = 100; @endphp

      {{-- KARYA --}}
      @isset($karyas)
        @forelse ($karyas as $karya)
        <div class="col-md-6 col-lg-4 filter-item karya" data-aos="fade-up" data-aos-delay="{{ $delay }}">
          <a href="{{ route('karya.detail', $karya->slug) }}" class="text-decoration-none">
            <div class="portfolio-card position-relative overflow-hidden rounded-4 shadow-lg">
              <img src="{{ asset('storage/' . ($karya->fotos->firstWhere('cover', 1)?->file_foto ?? 'images/default.jpg')) }}"
                   class="w-100 h-100 object-fit-cover" alt="{{ $karya->judul }}">
              <div class="portfolio-overlay d-flex flex-column justify-content-end p-3">
                <h5 class="text-white fw-bold mb-1">{{ $karya->judul }}</h5>
                <p class="text-white-50 small mb-0">Oleh: {{ $karya->user->name }}</p>
                <span class="badge badge-custom mb-2">Karya</span>
              </div>
            </div>
          </a>
        </div>
        @php $delay += 100; @endphp
        @empty
        <div class="col-12 text-center text-muted fst-italic">Belum ada karya yang ditambahkan.</div>
        @endforelse
      @endisset

      @isset($prestasis)
        @forelse ($prestasis as $prestasi)
        <div class="col-md-6 col-lg-4 filter-item prestasi" data-aos="fade-up" data-aos-delay="{{ $delay }}">
          <a href="{{ route('prestasi.detail', $prestasi->slug) }}" class="text-decoration-none">
            <div class="portfolio-card position-relative overflow-hidden rounded-4 shadow-lg">
              @php
                $coverFoto = $prestasi->fotos && $prestasi->fotos instanceof \Illuminate\Support\Collection
                            ? $prestasi->fotos->firstWhere('cover', 1)?->file_foto
                            : null;
              @endphp
              <img src="{{ asset('storage/' . ($prestasi->fotos->firstWhere('cover', 1)?->file_foto ?? 'images/default.jpg')) }}"
                   class="w-100 h-100 object-fit-cover" alt="{{ $prestasi->nama }}">
              <div class="portfolio-overlay d-flex flex-column justify-content-end p-3">
                <h5 class="text-white fw-bold mb-1">{{ $prestasi->nama }}</h5>
                <p class="text-white-50 small mb-0">Tingkat: {{ $prestasi->tingkat }}</p>
                <span class="badge badge-custom mb-2">Prestasi</span>
              </div>
            </div>
          </a>
        </div>
        @php $delay += 100; @endphp
        @empty
        <div class="col-12 text-center text-muted fst-italic">Belum ada prestasi yang ditambahkan.</div>
        @endforelse
      @endisset

    </div>
  </div>
</section>

  <section id="portfolio" class="overflow-hidden pb-5 mb-5">
  </section>

  <section class="bg-light py-5">
    <div class="container">
      <div class="row mb-5">
        <div class="col text-center">
          <h2 class="display-6 fw-bold mb-2" data-aos="fade-up" data-aos-delay="100">Didukung Oleh</h2>
          <p class="text-muted" data-aos="fade-up" data-aos-delay="100">Berbagai instansi dan lembaga yang mendukung perkembangan siswa</p>
        </div>
      </div>
      <div class="row justify-content-center align-items-center g-4">
        <div class="col-4 col-md-2 text-center">
          <img src="{{ asset('image/smk_assalaam.png') }}"
              class="img-fluid supported-logo"
              data-aos="fade-up" data-aos-delay="100"
              alt="SMK Assalaam">
        </div>
        <div class="col-4 col-md-2 text-center">
          <img src="{{ asset('image/smk_bisa.png') }}"
              class="img-fluid supported-logo"
              data-aos="fade-up" data-aos-delay="100"
              alt="SMK Bisa">
        </div>
    </div>
  </section>

<section id="karya-terbaru-section" class="py-5 bg-white">
  <div class="container">
    <div class="row justify-content-center align-items-center g-4">

      <div class="col-lg-5 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="100">
        <small class="text-uppercase text-primary fw-semibold">Karya Terbaru</small>
        <h2 class="display-5 fw-bold mt-2 mb-3">
          {{ $karyaTerbaru->judul }}
        </h2>
        <p class="fs-5 text-muted mb-4">
          {{ Str::limit($karyaTerbaru->deskripsi, 250, '...') }}
        </p>
        <p class="text-muted mb-3">
          Oleh: <strong>{{ $karyaTerbaru->user->name }}</strong><br>
          <small class="text-muted">Diposting pada {{ \Carbon\Carbon::parse($karyaTerbaru->created_at)->translatedFormat('d F Y') }}</small>
        </p>
        <a href="{{ route('karya.detail', $karya->slug) }}" 
           class="btn btn-primary px-5 py-3 fw-semibold rounded-pill shadow-sm">
          Lihat Detail
        </a>
      </div>

      <div class="col-lg-7" data-aos="fade-up" data-aos-delay="200">
        <div class="position-relative rounded-4 overflow-hidden shadow">
          <img src="{{ asset('storage/' . ($karyaTerbaru->fotos->firstWhere('cover', 1)?->file_foto ?? 'images/default.jpg')) }}" 
               alt="{{ $karyaTerbaru->judul }}" 
               class="img-fluid w-100"
               style="max-height: 500px; object-fit: cover;">
          <div class="position-absolute top-0 start-0 w-100 h-100" 
               style="background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.3) 100%);">
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="py-5 bg-light">
  <div class="container">
    <div class="row text-center justify-content-center align-items-center g-4">

      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="p-4 shadow rounded-4 bg-white">
          <div class="mb-2">
            <i class="bi bi-people-fill fs-1 text-primary"></i>
          </div>
          <h3 class="fw-bold display-5">{{ $jumlahSiswa }}+</h3>
          <p class="text-muted">Siswa Terdaftar</p>
        </div>
      </div>

      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="p-4 shadow rounded-4 bg-white">
          <div class="mb-2">
            <i class="bi bi-pencil-square fs-1 text-success"></i>
          </div>
          <h3 class="fw-bold display-5">{{ $jumlahKarya }}+</h3>
          <p class="text-muted">Karya Diunggah</p>
        </div>
      </div>

      <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="p-4 shadow rounded-4 bg-white">
          <div class="mb-2">
            <i class="bi bi-award-fill fs-1 text-warning"></i>
          </div>
          <h3 class="fw-bold display-5">{{ $jumlahPrestasi }}+</h3>
          <p class="text-muted">Prestasi Tercatat</p>
        </div>
      </div>

    </div>
  </div>
</section>


<section id="featured-prestasi" class="py-5 bg-white">
  <div class="container">
    <div class="row align-items-center g-4">

      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <div class="position-relative">
          <img src="{{ asset('storage/' . $prestasi->fotos->first()?->file_foto ?? 'images/default.jpg') }}"
               alt="{{ $prestasi->nama }}"
               class="img-fluid rounded-4 shadow-lg w-100"
               style="max-height: 450px; object-fit: cover;">
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
        <small class="text-uppercase text-primary fw-semibold">Prestasi Terbaru</small>
        <h2 class="display-5 fw-bold mb-3 mt-2">{{ $prestasi->nama }}</h2>
        <blockquote class="fs-5 fst-italic text-muted border-start border-4 ps-3 mb-4">
          “{{ $prestasi->deskripsi ?? 'Prestasi ini merupakan pencapaian luar biasa.' }}”
        </blockquote>
        <p class="fw-bold mb-1">{{ $prestasi->user->name }}</p>
        <p class="text-muted mb-4">
          <i class="bi bi-calendar-event"></i>
          {{ \Carbon\Carbon::parse($prestasi->tanggal)->translatedFormat('d F Y') }}
        </p>
        <a href="{{ route('prestasi.detail', $prestasi->slug) }}" 
           class="btn btn-primary px-5 py-3 fw-semibold rounded-pill shadow-sm">
          Lihat Detail
        </a>
      </div>

    </div>
  </div>
</section>

<section class="py-5 bg-light">
  <div class="container text-center">
    <h2 class="display-5 fw-bold mb-3" data-aos="fade-up" data-aos-delay="100">Tertarik Bergabung?</h2>
    <p class="fs-5 mb-4 text-muted" data-aos="fade-up" data-aos-delay="100">Yuk mulai unggah karya dan prestasi terbaikmu sekarang juga!</p>
    <a href="{{ route('register') }}" class="btn btn-primary fw-semibold px-4 py-2 rounded-pill shadow-sm" data-aos="fade-up" data-aos-delay="100">
      Daftar Sekarang
    </a>
  </div>
</section>

<footer class="bg-dark text-light pt-5 pb-4">
  <div class="container">
    <div class="row">

      <div class="col-lg-4 mb-4">
        <a href="#" class="d-block mb-3">
          <img src="{{ asset('image/WorkFolio.png') }}" alt="WorkFolio Logo" width="120" height="40" class="me-2">
        </a>
        <p class="small">Subscribe untuk mendapatkan update terbaru seputar karya dan prestasi.</p>
        <form class="d-flex">
          <input type="email" class="form-control me-2 rounded-pill" placeholder="Email kamu">
          <button class="btn btn-primary rounded-pill">Subscribe</button>
        </form>
      </div>

      <div class="col-lg-2 mb-4">
        <h6 class="text-uppercase fw-semibold mb-3">Navigasi</h6>
        <ul class="list-unstyled">
          <li><a href="#" class="text-light text-decoration-none d-block mb-2">Beranda</a></li>
          <li><a href="#" class="text-light text-decoration-none d-block mb-2">Tentang</a></li>
          <li><a href="#" class="text-light text-decoration-none d-block mb-2">Portofolio</a></li>
          <li><a href="#" class="text-light text-decoration-none d-block mb-2">Layanan</a></li>
        </ul>
      </div>

      <div class="col-lg-2 mb-4">
        <h6 class="text-uppercase fw-semibold mb-3">Lainnya</h6>
        <ul class="list-unstyled">
          <li><a href="#" class="text-light text-decoration-none d-block mb-2">Blog</a></li>
          <li><a href="#" class="text-light text-decoration-none d-block mb-2">Kontak</a></li>
          <li><a href="#" class="text-light text-decoration-none d-block mb-2">FAQ</a></li>
          <li><a href="#" class="text-light text-decoration-none d-block mb-2">Kebijakan</a></li>
        </ul>
      </div>

      <div class="col-lg-4">
        <h6 class="text-uppercase fw-semibold mb-3">Hubungi Kami</h6>
        <p class="small">Jika kamu ingin berkolaborasi atau sekadar ngobrol, silakan hubungi:</p>
        <a href="mailto:contact@yourcompany.com" class="text-light fw-semibold">contact@workfolio.com</a>
      </div>

    </div>

    <div class="d-flex justify-content-between align-items-center pt-4 mt-4 border-top border-secondary">
      <small>© {{ date('Y') }} Workfolio. All rights reserved.</small>
      <div class="social-links">
        <a href="#" class="text-light me-3"><i class="bi bi-facebook fs-5"></i></a>
        <a href="#" class="text-light me-3"><i class="bi bi-twitter fs-5"></i></a>
        <a href="#" class="text-light me-3"><i class="bi bi-instagram fs-5"></i></a>
        <a href="#" class="text-light me-3"><i class="bi bi-youtube fs-5"></i></a>
      </div>
    </div>
  </div>
</footer>

<script>
  document.querySelectorAll('.filter-button').forEach(btn => {
    btn.addEventListener('click', function () {
      const filter = this.getAttribute('data-filter');

      document.querySelectorAll('.filter-button').forEach(b => b.classList.remove('active'));
      this.classList.add('active');

      document.querySelectorAll('.filter-item').forEach(item => {
        if (filter === 'all') {
          item.style.display = 'block';
        } else if (item.classList.contains(filter)) {
          item.style.display = 'block';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });

  const navbar = document.querySelector(".navbar-custom");

  window.addEventListener("scroll", function () {
    if (window.scrollY > 50) {
      navbar.classList.add("scrolled");
    } else {
      navbar.classList.remove("scrolled");
    }
      const sections = document.querySelectorAll("section");
  const navLinks = document.querySelectorAll(".nav-link");

  function activateNav() {
    let current = "";
    sections.forEach((section) => {
      const sectionTop = section.offsetTop - 120;
      if (window.scrollY >= sectionTop) {
        current = section.getAttribute("id");
      }
    });

    navLinks.forEach((link) => {
      link.classList.remove("active");
      if (link.getAttribute("href") === `#${current}`) {
        link.classList.add("active");
      }
    });
  }

  window.addEventListener("scroll", activateNav);
  activateNav(); 

  });
</script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>
<script src="{{ asset('welcome/js/jquery-1.11.0.min.js')}}"></script>
<script src="{{ asset('welcome/assets/vendor/bootstrap-5.1.3/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{ asset('welcome/assets/vendor/chocolat/js/chocolat.js')}}"></script>
<script src="{{ asset('welcome/js/plugins.js')}}"></script>
<script src="{{ asset('welcome/js/script.js')}}"></script>

</body>
</html>