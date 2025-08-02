<style>
  .layout-page {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  background-color: #f8fafc;
}
  .btn-primary {
    background-color: #00bfff !important;
    border-color: #00bfff !important;
    color: #fff !important;
  }
  .btn-outline-primary {
    border-color: #00bfff !important;
    color: #00bfff !important;
  }
  .btn-outline-primary:hover {
    background-color: #00bfff !important;
    color: #fff !important;
  }
  .text-primary {
    color: #00bfff !important;
  }
</style>

@include('user.layouts.navbar')
@include('user.layouts.sidebar')

<div class="layout-page">

  @include('user.layouts.navbar2')

  <div class="content-wrapper">
    <div class="container-fluid flex-grow-1 container-p-y">
      <div class="layout-demo-wrapper row">
        <div class="col-xxl-12 mb-4 order-0">
          <div class="card shadow-sm rounded-lg border-0">
            <div class="d-flex align-items-start row">
              <div class="col-sm-7">
                <div class="card-body">
                  <h5 class="card-title text-primary mb-3 fw-bold" style="color: #00bfff !important;">Selamat Datang, {{ Auth::user()->name }}! 🎉</h5>
                  <p class="mb-4">
                    Kamu sudah menyelesaikan progres {{ $total }} portofolio.<br />Periksa badge barumu di profil.
                  </p>
                  <a href="/" class="btn btn-outline-primary" style="color: #00bfff; border-color: #00bfff;">Lihat Di Halaman</a>
                </div>
              </div>
              <div class="col-sm-5 text-center text-sm-left">
                <div class="card-body pb-0 px-0 px-md-4">
                  <img
                    src="https://cdn-icons-png.flaticon.com/512/6815/6815042.png"
                    height="150"
                    alt="View Badge User" />
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xxl-12 col-lg-12 col-md-4 order-1">
          <div class="row">
            <div class="col-lg-6 col-md-12 col-6 mb-6">
              <div class="card h-100 shadow-sm border-0 rounded-lg">
                <div class="card-body">
                  <div class="card-title d-flex align-items-start justify-content-between mb-4">
                    <div class="avatar flex-shrink-0">
                      <img
                        src="https://cdn-icons-png.flaticon.com/512/1157/1157002.png"
                        alt="Karya"
                        class="rounded" width="40" />
                    </div>
                  </div>
                  <p class="mb-1">Total Karya</p>
                  <h4 class="card-title mb-2 fw-bold" style="color: #00bfff;">{{ $karya ?? 0 }}</h4>
                </div>
              </div>
            </div>
            <div class="col-lg-6 col-md-12 col-6 mb-6">
              <div class="card h-100 shadow-sm border-0 rounded-lg">
                <div class="card-body">
                  <div class="card-title d-flex align-items-start justify-content-between mb-4">
                    <div class="avatar flex-shrink-0">
                      <img
                        src="https://cdn-icons-png.flaticon.com/512/190/190411.png"
                        alt="Prestasi"
                        class="rounded" width="40" />
                    </div>
                  </div>
                  <p class="mb-1">Total Prestasi</p>
                  <h4 class="card-title mb-2 fw-bold" style="color: #00bfff;">{{ $prestasi ?? 0 }}</h4>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row g-4">
          @forelse ($posts as $data)
              <div class="col-md-4">
                  <div class="card border-0 shadow-sm rounded-4 h-100 transition-hover">
                      @php
                          $cover = $data->fotos->firstWhere('cover', true) ?? $data->fotos->first();
                      @endphp

                      <div class="position-relative">
                          @if ($cover)
                              <img src="{{ asset('storage/' . $cover->file_foto) }}"
                                  class="card-img-top rounded-top-4"
                                  style="height: 180px; object-fit: cover;">
                          @else
                              <img src="https://via.placeholder.com/360x180?text=Tidak+Ada+Foto"
                                  class="card-img-top rounded-top-4"
                                  alt="Tidak ada foto">
                          @endif

                          <span class="position-absolute top-0 start-0 m-2 badge 
                              {{ $data instanceof \App\Models\Karya ? 'bg-primary' : 'bg-success' }}
                              rounded-pill">
                              {{ $data instanceof \App\Models\Karya ? 'Karya' : 'Prestasi' }}
                          </span>

                          <span class="position-absolute top-0 end-0 m-2 badge 
                              @if ($data->status === 'menunggu') bg-warning
                              @elseif ($data->status === 'diverifikasi') bg-success
                              @else bg-danger @endif
                              rounded-pill">
                              @if ($data->status === 'diverifikasi')
                                  Diterima
                              @else
                                  {{ ucfirst($data->status) }}
                              @endif
                          </span>
                      </div>

                      <div class="card-body text-center">
                          <h6 class="fw-bold text-truncate mb-1" title="{{ $data->judul ?? $data->nama }}">
                              {{ $data->judul ?? $data->nama }}
                          </h6>

                          <small class="text-muted d-block mb-2">
                              @if ($data instanceof \App\Models\Karya)
                                  Deskripsi: {{ $data->deskripsi ?? '-' }}
                              @else
                                  Penyelenggara: {{ $data->penyelenggara ?? '-' }}
                              @endif
                          </small>
                      </div>
                  </div>
              </div>
          @empty
              <div class="col-12">
                  <p class="text-center text-muted">Tidak ada data untuk ditampilkan.</p>
              </div>
          @endforelse
      </div>
    </div>
  </div>


    @include('user.layouts.footer')
  </div>
</div>
