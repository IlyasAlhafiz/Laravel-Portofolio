@include('user.layouts.navbar')
@include('user.layouts.sidebar')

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
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
}
.card-header {
    background-color: #ffffff;
    border-bottom: 1px solid #e9ecef;
    font-weight: 600;
    font-size: 1.25rem;
    color: #00bfff;
}
.table {
    border-radius: 0.75rem;
    overflow: hidden;
}
.table thead {
    background-color: #f1f5f9;
}
.table tbody tr:hover {
    background-color: #f8f9fa;
    transition: background-color 0.2s ease;
}
.badge {
    border-radius: 999px;
    font-size: 0.75rem;
    padding: 0.35em 0.75em;
}
.badge.bg-warning {
    background-color: #fff3cd;
    color: #856404;
}
.badge.bg-success {
    background-color: #d4edda;
    color: #155724;
}
.badge.bg-danger {
    background-color: #f8d7da;
    color: #721c24;
}
.badge.bg-secondary {
    background-color: #6c757d;
    color: #fff;
}
.btn-sm {
    border-radius: 0.5rem;
    padding: 0.25rem 0.75rem;
    font-size: 0.8rem;
}
.btn-warning {
    background-color: #ffc107;
    border: none;
    color: #212529;
}
.btn-danger {
    background-color: #dc3545;
    border: none;
    color: #fff;
}
.btn-primary {
    background-color: #007bff;
    border: none;
    color: #fff;
}
.btn i {
    margin-right: 0.3rem;
}
</style>

<div class="layout-page">
    @include('user.layouts.navbar2')

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            @include('sweetalert::alert')

            <div class="card">
                <h5 class="card-header">
                    <i class="bx bx-collection"></i> Daftar Karya & Prestasi Saya
                </h5>

                <div class="card-body">
                    <div class="table-responsive text-nowrap">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Tipe</th>
                                    <th>Judul / Nama</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @forelse($verifikasis as $data)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ ucfirst(class_basename($data->verifiable_type)) }}</td>
                                        <td>{{ $data->verifiable->judul ?? $data->verifiable->nama ?? '-' }}</td>
                                        <td>
                                            @if($data->status == 'menunggu')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif($data->status == 'diverifikasi')
                                                <span class="badge bg-success">Diterima</span>
                                            @elseif($data->status == 'pengajuan')
                                                <span class="badge bg-secondary">Pengajuan</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($data->status === 'diverifikasi')
                                            <form id="pengajuan-form-{{ $data->id }}" 
                                                action="{{ route('user.pengajuan.update', $data->id) }}" 
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="button" 
                                                        class="btn btn-sm btn-info" 
                                                        onclick="confirmPengajuan({{ $data->id }})">
                                                    <i class="bx bx-refresh"></i> Ajukan Perubahan
                                                </button>
                                            </form>
                                            @elseif($data->status === 'pengajuan')
                                                <span class="badge bg-secondary">Sedang meminta pengajuan</span>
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

                                                <a href="{{ $editRoute }}" class="btn btn-sm btn-warning text-white">
                                                    <i class="bx bx-edit"></i> Edit
                                                </a>

                                                <form action="{{ $deleteRoute }}" method="POST" class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" data-confirm-delete="true">
                                                        <i class="bx bx-trash"></i> Hapus
                                                    </button>
                                                </form>

                                                <a href="{{ $showRoute }}" class="btn btn-sm text-white" style="background-color: #00bfff;">
                                                    <i class="bx bx-show"></i> Lihat
                                                </a>
                                            @endif
                                        </td>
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

        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            <script>
                function confirmPengajuan(id) {
                    Swal.fire({
                        title: 'Minta Pengajuan Ubah',
                        text: 'Apakah Anda yakin ingin mengajukan perubahan?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#00bfff',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Ajukan',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            document.getElementById('pengajuan-form-' + id).submit();
                        }
                    });
                }
            </script>
            <script>
            document.addEventListener('DOMContentLoaded', function () {
                const deleteForms = document.querySelectorAll('.delete-form');

                deleteForms.forEach(form => {
                    form.addEventListener('submit', function (e) {
                        e.preventDefault();

                        Swal.fire({
                            title: 'Hapus Data Karya!',
                            text: "Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak bisa dibatalkan!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#dc3545',
                            cancelButtonColor: '#6c757d',
                            confirmButtonText: 'Ya, Hapus!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    });
                });
            });
            </script>
        @endpush
        @include('user.layouts.footer')
    </div>
</div>
