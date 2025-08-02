@push('styles')
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        .layout-page {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f8fafc;
            }
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 0.375rem;
            padding: 0.4rem 0.75rem;
            border: 1px solid #dee2e6;
        }

        .dataTables_wrapper .dataTables_length select {
            border-radius: 0.375rem;
            padding: 0.35rem;
            border: 1px solid #dee2e6;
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

        table.dataTable tbody tr:hover {
            background-color: #f1f5f9;
        }

        .badge {
            font-size: 0.75rem;
            padding: 0.35em 0.6em;
        }

        .btn-sm {
            border-radius: 0.375rem;
        }
    </style>
@endpush

@push('scripts')
    @include('sweetalert::alert')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#verifikasiTable').DataTable({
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
        });
    </script>
@endpush

@include('admin.layouts.navbar')
@include('admin.layouts.sidebar')

<div class="layout-page">
    @include('admin.layouts.navbar2')

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card border-0 shadow-sm rounded-4">
                <h5 class="card-header fw-bold text" style="font-size: 1.25rem; color: #00bfff;">
                    <i class="bx bx-check-circle"></i> Verifikasi Karya & Prestasi
                </h5>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="verifikasiTable" class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach($verifikasis as $data)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $data->verifiable->judul ?? $data->verifiable->nama ?? '-' }}</td>
                                        <td>
                                            @if($data->status == 'menunggu')
                                                <span class="badge bg-warning">Menunggu</span>
                                            @elseif($data->status == 'diverifikasi')
                                                <span class="badge bg-success">Diterima</span>
                                            @elseif($data->status == 'pengajuan')
                                                <span class="badge bg-secondary">Pengajuan</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($data->verifiable)
                                                <a href="{{ route('admin.verifikasi.show', $data->verifiable->slug) }}"
                                                   class="btn btn-sm btn" style="color: #ffffff; background-color: #00bfff;">
                                                    <i class="bx bx-detail"></i> Lihat Detail
                                                </a>
                                            @else
                                                <span class="text-muted">Data tidak tersedia</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @include('admin.layouts.footer')
    </div>
</div>
