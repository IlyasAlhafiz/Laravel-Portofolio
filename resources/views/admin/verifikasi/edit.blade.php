@extends('layouts.app')

@section('content')
<div class="container">
    @include('sweetalert::alert')
    <h2>Verifikasi {{ ucfirst($verifikasi->verifikasi_type) }}</h2>

    <div class="card mt-3">
        <div class="card-header">
            Data {{ ucfirst($verifikasi->verifikasi_type) }}
        </div>
        <div class="card-body">
            <p><strong>Nama Pengguna:</strong> {{ $verifikasi->verifikasiable->user->nama ?? '-' }}</p>
            @if ($verifikasi->verifikasi_type === 'karya')
                <p><strong>Judul:</strong> {{ $verifikasi->verifikasiable->judul }}</p>
                <p><strong>Deskripsi:</strong> {{ $verifikasi->verifikasiable->deskripsi }}</p>
                <p><strong>Gambar:</strong><br>
                    <img src="{{ asset('storage/' . $verifikasi->verifikasiable->file_foto) }}" width="200" class="img-thumbnail mt-2">
                </p>
            @elseif ($verifikasi->verifikasi_type === 'prestasi')
                <p><strong>Nama Prestasi:</strong> {{ $verifikasi->verifikasiable->nama }}</p>
                <p><strong>Tingkat:</strong> {{ $verifikasi->verifikasiable->tingkat }}</p>
                <p><strong>Penyelenggara:</strong> {{ $verifikasi->verifikasiable->penyelenggara }}</p>
                <p><strong>Sertifikat:</strong><br>
                    <img src="{{ asset('storage/' . $verifikasi->verifikasiable->file_foto) }}" width="200" class="img-thumbnail mt-2">
                </p>
            @endif
        </div>
    </div>

    <form action="{{ route('verifikasi.update', $verifikasi->id) }}" method="POST" class="mt-4">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="status" class="form-label">Status Verifikasi</label>
            <select name="status" id="status" class="form-select" required>
                <option value="">-- Pilih Status --</option>
                <option value="diverifikasi" {{ $verifikasi->status == 'diverifikasi' ? 'selected' : '' }}>Diverifikasi</option>
                <option value="ditolak" {{ $verifikasi->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="catatan" class="form-label">Catatan / Alasan</label>
            <textarea name="catatan" id="catatan" class="form-control" rows="3">{{ $verifikasi->catatan }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan Verifikasi</button>
        <a href="{{ route('verifikasi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
