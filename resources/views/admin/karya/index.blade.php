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
            if ($('#karyaTable').length) {
                $('#karyaTable').DataTable({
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
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text mb-0" style="font-size: 1.25rem; color: #00bfff;">
                        <i class="bx bx-collection"></i> Daftar Karya Pengguna
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="karyaTable" class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama User</th>
                                    <th>Judul Karya</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach ($karyaList as $karya)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td class="fw-semibold">{{ $karya->user->name }}</td>
                                        <td>{{ $karya->judul }}</td>
                                        <td>{{ $karya->kategori }}</td>
                                        <td>
                                            @if ($karya->status === 'menunggu')
                                                <span class="badge bg-warning text-dark">Menunggu</span>
                                            @elseif ($karya->status === 'diverifikasi')
                                                <span class="badge bg-success">Diterima</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-info rounded-3" data-bs-toggle="modal" data-bs-target="#modalFoto{{ $karya->id }}">
                                                <i class="bx bx-image"></i> Foto
                                            </button>
                                            <a href="{{ route('admin.verifikasi.show', $karya->slug) }}" class="btn btn-sm btn-outline rounded-3"  style="color: #ffffff; background-color: #00bfff;">
                                                <i class="bx bx-detail"></i> Detail
                                            </a>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="modalFoto{{ $karya->id }}" tabindex="-1" aria-labelledby="modalFotoLabel{{ $karya->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content rounded-4 shadow-lg">
                                                <div class="modal-header border-0">
                                                    <h5 class="modal-title fw-bold text-primary" id="modalFotoLabel{{ $karya->id }}">
                                                        <i class="bx bx-photo-album"></i> Foto Karya: {{ $karya->judul }}
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body d-flex flex-wrap gap-3 justify-content-center">
                                                    @if ($karya->fotos->count())
                                                        @foreach ($karya->fotos as $foto)
                                                            <img src="{{ asset('storage/' . $foto->file_foto) }}" class="rounded border shadow-sm" width="150" height="auto" alt="Foto">
                                                        @endforeach
                                                    @else
                                                        <p class="text-muted text-center">Tidak ada foto.</p>
                                                    @endif
                                                </div>
                                                <div class="modal-footer border-0">
                                                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">
                                                        <i class="bx bx-x"></i> Tutup
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                @if ($karyaList->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Belum ada karya.</td>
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
