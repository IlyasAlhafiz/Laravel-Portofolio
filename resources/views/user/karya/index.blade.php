@include('user.layouts.navbar')
@include('user.layouts.sidebar')

<style>
.layout-page {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
  background-color: #f8fafc;
}
.content-wrapper {
  flex: 1;
}

.transition-hover {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.transition-hover:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 24px rgba(0, 191, 255, 0.1);
}

.card-header {
  background-color: #ffffff;
  border: none;
  box-shadow: 0 1px 4px rgba(0,191,255,0.08);
  border-radius: 1rem 1rem 0 0;
}

.badge {
  font-size: 0.8rem;
  padding: 0.4em 0.8em;
}

.btn-outline-primary:hover {
  background-color: #00bfff;
  color: white;
  border-color: #00bfff;
}

.modal-content {
  animation: fadeSlideUp 0.3s ease;
}
@keyframes fadeSlideUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

footer.footer {
  background-color: #ffffff;
  box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.05);
  border-top: 1px solid #e9ecef;
  text-align: center;
}
footer.footer p {
  margin: 0;
  font-size: 0.9rem;
  color: #6c757d;
}
</style>

<div class="layout-page">
    @include('user.layouts.navbar2')

    <div class="content-wrapper">
        <div class="container-xxl py-4">

            @include('sweetalert::alert')

            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text" style="font-size: 1.25rem; color: #00bfff;">
                        <i class="bx bx-collection"></i> Daftar Karya Saya
                    </h5>
                    @if (!Auth::user()->is_admin)
                        <a href="{{ route('user.karya.create') }}" class="btn rounded-3 shadow-sm" style="color: #ffffff; background-color: #00bfff;">
                            <i class="bx bx-plus" style="color: #ffffff;"></i> Tambah Karya
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        @forelse ($karya as $data)
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm rounded-4 h-100 transition-hover">
                                    @php
                                        $cover = $data->fotos->firstWhere('cover', true);
                                    @endphp

                                    <div class="position-relative">
                                        @if ($cover)
                                            <img src="{{ asset('storage/' . $cover->file_foto) }}"
                                                 class="card-img-top rounded-top-4"
                                                 style="height: 180px; object-fit: cover;">
                                        @elseif ($data->fotos->count())
                                            <img src="{{ asset('storage/' . $data->fotos->first()->file_foto) }}"
                                                 class="card-img-top rounded-top-4"
                                                 style="height: 180px; object-fit: cover;">
                                        @else
                                            <img src="https://via.placeholder.com/360x180?text=Tidak+Ada+Foto"
                                                 class="card-img-top rounded-top-4"
                                                 alt="Tidak ada foto">
                                        @endif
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
                                    </div>

                                    <div class="card-body text-center">
                                        <h6 class="fw-bold text-truncate mb-1" title="{{ $data->judul }}">
                                            {{ $data->judul }}
                                        </h6>
                                        <small class="text-muted d-block mb-2">
                                            Kategori: {{ $data->kategori }}
                                        </small>
                                        <button class="btn btn-outline btn-sm w-100 rounded-3"
                                                data-bs-toggle="modal"
                                                style="color: #ffffff; background-color: #00bfff;"
                                                data-bs-target="#modalKarya{{ $data->id }}">
                                            <i class="bx bx-info-circle"></i> Detail
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="modalKarya{{ $data->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content rounded-4 shadow-lg">
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title fw-bold text" style="font-size: 1.25rem; color: #00bfff;">
                                                <i class="bx bx-detail"></i> Detail Karya
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <h5 class="fw-bold mb-3">{{ $data->judul }}</h5>
                                            <p><strong>Slug:</strong> {{ $data->slug }}</p>
                                            <p><strong>Deskripsi:</strong> {{ $data->deskripsi }}</p>
                                            <p><strong>Kategori:</strong> {{ $data->kategori }}</p>
                                            <p><strong>Status:</strong>
                                                @if ($data->status === 'menunggu')
                                                    <span class="badge bg-warning">Menunggu</span>
                                                @elseif ($data->status === 'diverifikasi')
                                                    <span class="badge bg-success">Diterima</span>
                                                @elseif($data->status == 'pengajuan')
                                                    <span class="badge bg-secondary">Pengajuan</span>
                                                @else
                                                    <span class="badge bg-danger">Ditolak</span>
                                                @endif
                                            </p>
                                            <hr>
                                            <h6 class="fw-bold">Foto Karya:</h6>
                                            <div class="d-flex flex-wrap gap-2">
                                                @forelse ($data->fotos as $foto)
                                                    <img src="{{ asset('storage/' . $foto->file_foto) }}" class="img-thumbnail rounded" width="150">
                                                @empty
                                                    <p class="text-muted">Tidak ada foto.</p>
                                                @endforelse
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 d-flex justify-content-between">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            @if ($data->status !== 'diverifikasi')
                                                <div>
                                                    <a href="{{ route('user.karya.edit', $data->id) }}" class="btn btn-warning rounded-3">
                                                        <i class="bx bx-edit-alt"></i> Edit
                                                    </a>
                                                    <form action="{{ route('user.karya.destroy', $data->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus karya ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-danger rounded-3">
                                                            <i class="bx bx-trash"></i> Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info text-center rounded-3 shadow-sm">
                                    Belum ada data karya.
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        @include('user.layouts.footer')
    </div>
</div>
