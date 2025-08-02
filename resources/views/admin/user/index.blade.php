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
        .table {
            border-radius: 0.75rem;
            overflow: hidden;
        }
        .table thead th {
            background-color: #f1f5f9;
            cursor: pointer;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background-color: #00bfff;
            color: #fff !important;
        }
        .btn-detail {
            background-color: #00bfff;
            color: #fff;
            border: none;
            border-radius: 0.375rem;
            padding: 0.3rem 0.75rem;
            font-size: 0.875rem;
            transition: background-color 0.2s ease;
        }
        .btn-detail:hover {
            background-color: #0099cc;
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
            if ($('#userTable').length) {
                $('#userTable').DataTable({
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
                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                    <h5 class="mb-0 fw-bold text" style="font-size: 1.25rem; color: #00bfff;">
                        <i class="bx bx-user"></i> Daftar User & Karya / Prestasi
                    </h5>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table id="userTable" class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Jumlah Karya</th>
                                    <th>Jumlah Prestasi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $no = 1; @endphp
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td class="fw-semibold">{{ $user->name }}</td>
                                        <td class="text-muted">{{ $user->email }}</td>
                                        <td>
                                            <span class="badge" style="background-color: #00bfff; color: #fff;">
                                                {{ $user->karyas?->count() ?? 0 }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">{{ $user->prestasis?->count() ?? 0 }}</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.user.show', $user->id) }}"
                                                class="btn btn-sm btn" style="color: #ffffff; background-color: #00bfff;">
                                                <i class="bx bx-detail"></i> Lihat Detail
                                            </a>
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
