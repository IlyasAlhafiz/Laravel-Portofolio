@include('admin.layouts.navbar')
@include('admin.layouts.sidebar')

<div class="layout-page">
  @include('admin.layouts.navbar2')

  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
      <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom">
          <h5 class="mb-0 fw-bold text" style="font-size: 1.25rem; color: #00bfff;">
            <i class="bx bx-file"></i> Detail Verifikasi
          </h5>
          <a href="{{ route('admin.verifikasi.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
            <i class="bx bx-arrow-back"></i> Kembali
          </a>
        </div>

        <div class="card-body">
          <table class="table table-borderless table-sm mb-4">
            <tbody>
              <tr>
                <th class="text-muted" width="200">ID</th>
                <td>{{ $verifikasi->id }}</td>
              </tr>
              <tr>
                <th class="text-muted">Tipe</th>
                <td>{{ class_basename($verifikasi->verifiable_type) }}</td>
              </tr>
              <tr>
                <th class="text-muted">Nama / Judul</th>
                <td>{{ $verifikasi->verifiable->judul ?? $verifikasi->verifiable->nama ?? '-' }}</td>
              </tr>
              <tr>
                <th class="text-muted">Status</th>
                <td>
                  @if($verifikasi->status == 'menunggu')
                    <span class="badge bg-warning text-dark rounded-pill">Menunggu</span>
                  @elseif($verifikasi->status == 'diverifikasi')
                    <span class="badge bg-success rounded-pill">Diterima</span>
                  @elseif($verifikasi->status == 'pengajuan')
                    <span class="badge bg-secondary rounded-pill">Pengajuan</span>
                  @else
                    <span class="badge bg-danger rounded-pill">Ditolak</span>
                  @endif
                </td>
              </tr>

              @if(class_basename($verifikasi->verifiable_type) === 'Karya')
                <tr>
                  <th class="text-muted">Deskripsi</th>
                  <td>{{ $verifikasi->verifiable->deskripsi ?? '-' }}</td>
                </tr>
              @elseif(class_basename($verifikasi->verifiable_type) === 'Prestasi')
                <tr>
                  <th class="text-muted">Penyelenggara</th>
                  <td>{{ $verifikasi->verifiable->penyelenggara ?? '-' }}</td>
                </tr>
                <tr>
                  <th class="text-muted">Tingkat</th>
                  <td>{{ $verifikasi->verifiable->tingkat ?? '-' }}</td>
                </tr>
              @endif
            </tbody>
          </table>

          <div class="mb-4">
            <h6 class="fw-bold text-muted mb-3">Foto</h6>
            <div class="d-flex flex-wrap gap-2">
              @forelse ($verifikasi->verifiable->fotos ?? [] as $foto)
                <img src="{{ asset('storage/' . $foto->file_foto) }}" 
                     class="rounded border shadow-sm" 
                     width="150" height="150" 
                     style="object-fit: cover;" alt="Foto">
              @empty
                <p class="text-muted">Tidak ada foto tersedia.</p>
              @endforelse
            </div>
          </div>

          <div class="mt-4">
            @if($verifikasi->status == 'menunggu')
              <form action="{{ route('admin.verifikasi.aksi', [$verifikasi->verifiable->slug, 'diverifikasi']) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success rounded-pill shadow-sm">
                  <i class="bx bx-check"></i> Verifikasi
                </button>
              </form>

              <form action="{{ route('admin.verifikasi.aksi', [$verifikasi->verifiable->slug, 'ditolak']) }}" method="POST" class="d-inline ms-2">
                @csrf
                <button type="submit" class="btn btn-danger rounded-pill shadow-sm">
                  <i class="bx bx-x"></i> Tolak
                </button>
              </form>

            @elseif($verifikasi->status == 'pengajuan')
              <form action="{{ route('admin.verifikasi.aksi', [$verifikasi->verifiable->slug, 'menunggu']) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-info rounded-pill shadow-sm">
                  <i class="bx bx-check"></i> Terima Pengajuan
                </button>
              </form>

              <form action="{{ route('admin.verifikasi.aksi', [$verifikasi->verifiable->slug, 'diverifikasi']) }}" method="POST" class="d-inline ms-2">
                @csrf
                <button type="submit" class="btn btn-secondary rounded-pill shadow-sm">
                  <i class="bx bx-x"></i> Tolak Pengajuan
                </button>
              </form>

            @else
              <div class="alert alert-info rounded-3 shadow-sm">
                <i class="bx bx-info-circle me-2"></i> Tindakan sudah dilakukan sebelumnya.
              </div>
            @endif
          </div>


        </div>
      </div>
    </div>
  </div>

  @include('admin.layouts.footer')
</div>
