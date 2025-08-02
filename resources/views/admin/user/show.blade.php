@include('admin.layouts.navbar')
@include('admin.layouts.sidebar')

@push('styles')
<style>
  .layout-page {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    background-color: #f8fafc;
  }
  .card {
    border: none;
    border-radius: 1rem;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
  }
  .card-header {
    background-color: #ffffff;
    border-bottom: 1px solid #e9ecef;
    font-weight: 600;
    font-size: 1.25rem;
    color: #00bfff;
  }
  .badge.bg-primary {
    background-color: #00bfff !important;
  }
  .badge.bg-success {
    background-color: #00d4a8 !important;
  }
  .badge.bg-warning {
    background-color: #ffc107 !important;
    color: #212529;
  }
  .badge.bg-danger {
    background-color: #dc3545 !important;
  }
  .table thead {
    background-color: #f1f5f9;
  }
  .table tbody tr:hover {
    background-color: #f8f9fa;
    transition: background-color 0.2s ease;
  }
  .clock {
    font-weight: 600;
    color: #00bfff;
  }
</style>
@endpush

@push('scripts')
<script>
  // Jam realtime
  function updateClock() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', { hour12: false });
    document.getElementById('clock').textContent = timeString;
  }
  setInterval(updateClock, 1000);
  updateClock();
</script>
@endpush

<div class="layout-page">
  @include('admin.layouts.navbar2')

  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

      <div class="row g-4 mb-4">
        <div class="col-md-4">
          <div class="card text-center p-4">
            <div class="avatar-frame mb-3">
              <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=00bfff&color=fff&size=128" 
                   class="rounded-circle shadow-sm" width="120" height="120" alt="User Photo">
            </div>
            <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
            <p class="text-muted mb-1">{{ $user->email }}</p>

            <div class="d-flex justify-content-around mt-3">
              <div>
                <h6 class="mb-0 fw-bold">{{ $user->karyas->count() }}</h6>
                <small class="text-muted">Total Karya</small>
              </div>
              <div>
                <h6 class="mb-0 fw-bold">{{ $user->prestasis->count() }}</h6>
                <small class="text-muted">Total Prestasi</small>
              </div>
            </div>

            <div class="mt-4 text-start">
              <p><strong>Jenjang:</strong> {{ $user->jenjang }}</p>
              <p><strong>Kelas:</strong> {{ $user->kelas }}</p>
              <p class="clock mt-2">Jam: <span id="clock"></span></p>
            </div>
              <div class="mt-3 d-flex justify-content-center gap-2 flex-wrap">
                <a href="{{ route('admin.user.index') }}" class="btn btn-secondary btn-sm">
                  <i class="bx bx-arrow-back"></i> Kembali
                </a>
              </div>
          </div>
        </div>

        <div class="col-md-8">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0" style="color: #00bfff;">Daftar Karya & Prestasi</h5>
                <div>
                  <select class="form-select form-select-sm" style="width: auto;">
                    <option selected>7 Terakhir</option>
                    <option value="1">10 Terakhir</option>
                    <option value="2">Semua</option>
                  </select>
                </div>
              </div>

              <div class="table-responsive">
                <table class="table table-hover align-middle">
                  <thead class="table-light">
                    <tr>
                      <th>ID</th>
                      <th>Tipe</th>
                      <th>Judul/Nama</th>
                      <th>Status</th>
                      <th>Tanggal</th>
                      {{-- <th>Aksi</th> --}}
                    </tr>
                  </thead>
                  <tbody>
                    @php $no = 1; @endphp
                    @forelse($profil as $data)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ ucfirst(class_basename($data->verifiable_type)) }}</td>
                            <td>{{ $data->verifiable->judul ?? $data->verifiable->nama ?? '-' }}</td>
                            <td>
                                @if($data->status == 'menunggu')
                                    <span class="badge bg-warning">Menunggu</span>
                                @elseif($data->status == 'diverifikasi')
                                    <span class="badge bg-success">Diterima</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>{{ $data->created_at->format('d M Y') }}</td>
                                          {{-- <td>
                                            @if($data->status == 'ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @elseif ($data->status == 'menunggu')
                                                <span class="badge bg-warning">Menunggu</span>
                                            @else
                                                @php
                                                    $type = class_basename($data->verifiable_type);

                                                    if ($type === 'Karya') {
                                                        $editRoute = route('user.karya.edit', $data->verifiable->id);
                                                        $deleteRoute = route('user.karya.destroy', $data->verifiable->id);
                                                        $showRoute = route('user.karya.index', $data->verifiable->id);
                                                    } elseif ($type === 'Prestasi') {
                                                        $editRoute = route('user.prestasi.edit', $data->verifiable->id);
                                                        $deleteRoute = route('user.prestasi.destroy', $data->verifiable->id);
                                                        $showRoute = route('user.prestasi.index', $data->verifiable->id);
                                                    } else {
                                                        $editRoute = '#';
                                                        $deleteRoute = '#';
                                                        $showRoute = '#';
                                                    }
                                                @endphp

                                                <a href="{{ $editRoute }}" class="btn btn-sm btn-warning">
                                                    <i class="bx bx-edit"></i> Edit
                                                </a>

                                                <form action="{{ $deleteRoute }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus item ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="bx bx-trash"></i> Hapus
                                                    </button>
                                                </form>

                                                <a href="{{ $showRoute }}" class="btn btn-sm btn-primary">
                                                    <i class="bx bx-show"></i> Lihat
                                                </a>
                                            @endif
                                        </td> --}}
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data verifikasi.</td>
                        </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
    @include('admin.layouts.footer')
  </div>
</div>
