@include('admin.layouts.navbar')
@include('admin.layouts.sidebar')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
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
        .table thead th {
            background-color: #f1f5f9;
            cursor: pointer;
        }
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border-radius: 0.375rem;
            border: 1px solid #dee2e6;
            padding: 0.4rem 0.75rem;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.3rem 0.7rem;
            border-radius: 0.375rem;
            margin: 0 2px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #00bfff;
            color: #fff !important;
        }
        .btn-outline {
            color: #00bfff;
            border: 1px solid #00bfff;
        }
        .btn-outline:hover {
            background-color: #00bfff;
            color: #fff;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(function () {
            if ($('#prestasiTable').length) {
                $('#prestasiTable').DataTable({
                    responsive: true,
                    autoWidth: false,
                    pageLength: 5,
                    lengthMenu: [5, 10, 25, 50],
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data per halaman",
                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                        paginate: {
                            first: "Awal",
                            last: "Akhir",
                            next: "Berikutnya",
                            previous: "Sebelumnya"
                        },
                        zeroRecords: "Data tidak ditemukan",
                        infoEmpty: "Tidak ada data tersedia",
                        infoFiltered: "(difilter dari total _MAX_ data)"
                    }
                });
            }
        });
    </script>
@endpush

<div class="layout-page">
    @include('admin.layouts.navbar2')

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text mb-0" style="font-size: 1.25rem; color: #00bfff;">
                        <i class="bx bx-trophy"></i> Daftar Prestasi Pengguna
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="prestasiTable" class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama User</th>
                                    <th>Nama Prestasi</th>
                                    <th>Tingkat</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach ($prestasiList as $prestasi)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td class="fw-semibold">{{ $prestasi->user->name }}</td>
                                        <td>{{ $prestasi->nama }}</td>
                                        <td>{{ $prestasi->tingkat }}</td>
                                        <td>
                                            @if ($prestasi->status === 'menunggu')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif ($prestasi->status === 'diverifikasi')
                                                <span class="badge bg-success">Diterima</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalFoto{{ $prestasi->id }}">
                                                <i class="bx bx-image"></i> Foto
                                            </button>
                                            <a href="{{ route('admin.verifikasi.show', $prestasi->slug) }}" class="btn btn-sm btn-outline"  style="color: #ffffff; background-color: #00bfff;">
                                                <i class="bx bx-detail"></i> Detail
                                            </a>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="modalFoto{{ $prestasi->id }}" tabindex="-1" aria-labelledby="modalFotoLabel{{ $prestasi->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content rounded-4 shadow-lg">
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title fw-bold text-primary" id="modalFotoLabel{{ $prestasi->id }}">
                                                        <i class="bx bx-photo-album"></i> Foto Prestasi: {{ $prestasi->nama }}
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body d-flex flex-wrap gap-2 justify-content-center">
                                                    @if ($prestasi->fotos->count())
                                                        @foreach ($prestasi->fotos as $foto)
                                                            <img src="{{ asset('storage/' . $foto->file_foto) }}" class="rounded border shadow-sm" width="180" height="auto" alt="Foto">
                                                        @endforeach
                                                    @else
                                                        <p class="text-muted text-center">Tidak ada foto.</p>
                                                    @endif
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                        <i class="bx bx-x"></i> Tutup
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                @if ($prestasiList->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada prestasi.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.layouts.footer')
    </div>
</div>
