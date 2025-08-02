@include('user.layouts.navbar')
@include('user.layouts.sidebar')

<style>
/* Layout dasar */
.layout-page {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
    background-color: #f8fafc;
}
.content-wrapper {
    flex: 1;
}
.card {
    border: none;
    border-radius: 1rem;
    box-shadow: 0 10px 30px rgba(0, 191, 255, 0.08);
}
.card-header {
    background-color: #ffffff;
    border-radius: 1rem 1rem 0 0;
    border-bottom: 1px solid #e9ecef;
    font-weight: 600;
    font-size: 1.2rem;
    color: #00bfff;
    display: flex;
    align-items: center;
}
.card-header i {
    margin-right: 0.5rem;
}

/* Input & Select */
.form-control, .form-select {
    border-radius: 0.5rem;
    transition: all 0.3s ease;
}
.form-control:focus, .form-select:focus {
    border-color: #00bfff;
    box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.2);
}
textarea.form-control {
    resize: none;
}

/* Button style */
.btn-primary {
    background-color: #00bfff;
    border-color: #00bfff;
    border-radius: 0.5rem;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background-color: #009acd;
    border-color: #009acd;
}
.btn-secondary {
    border-radius: 0.5rem;
    transition: all 0.3s ease;
}
.btn-secondary:hover {
    background-color: #e9ecef;
}

/* Divider style */
.form-divider {
    border-top: 1px solid #e9ecef;
    margin: 1.5rem 0;
}

/* Preview image */
.img-preview {
    width: 150px;
    height: 100px;
    object-fit: cover;
    border-radius: 0.5rem;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    margin-top: 0.5rem;
}
</style>

<div class="layout-page">
    @include('user.layouts.navbar2')

    <div class="content-wrapper">
        <div class="container-xxl py-4">
            @include('sweetalert::alert')

            <div class="card shadow-sm rounded-4">
                <div class="card-header">
                    <i class="bx bx-award"></i> Tambah Prestasi Baru
                </div>
                <div class="card-body">
                    <form id="formPrestasi" action="{{ route('user.prestasi.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Prestasi</label>
                            <input type="text" name="nama" id="input-nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" placeholder="Contoh: Juara 1 Lomba Menulis Tingkat Nasional">
                            @error('nama')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tingkat" class="form-label fw-semibold">Tingkat</label>
                            <select name="tingkat" class="form-select @error('tingkat') is-invalid @enderror">
                                <option value="">-- Pilih Tingkat --</option>
                                <option value="Kecamatan" {{ old('tingkat') == 'Kecamatan' ? 'selected' : '' }}>Kecamatan</option>
                                <option value="Kabupaten" {{ old('tingkat') == 'Kabupaten' ? 'selected' : '' }}>Kabupaten</option>
                                <option value="Provinsi" {{ old('tingkat') == 'Provinsi' ? 'selected' : '' }}>Provinsi</option>
                                <option value="Nasional" {{ old('tingkat') == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                            </select>
                            @error('tingkat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="penyelenggara" class="form-label fw-semibold">Penyelenggara</label>
                            <textarea name="penyelenggara" class="form-control @error('penyelenggara') is-invalid @enderror" rows="4" placeholder="Nama penyelenggara kegiatan">{{ old('penyelenggara') }}</textarea>
                            @error('penyelenggara')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-divider"></div>

                        <div class="mb-3">
                            <label for="cover" class="form-label fw-semibold">Foto Cover</label>
                            <input type="file" name="cover" id="cover" class="form-control @error('cover') is-invalid @enderror" accept="image/*" onchange="previewImage(event, 'cover-preview')">
                            <img id="cover-preview" class="img-preview d-none">
                            @error('cover')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3 d-none" id="foto-tambahan-wrapper">
                            <label id="labelFotoTambahan" class="form-label fw-semibold d-none">Foto Tambahan</label>
                            <div id="foto-container">
                                <input type="file" name="file_foto[]" class="form-control mb-2" accept="image/*">
                            </div>
                            <small id="fotoError" class="text-danger d-none">Wajib upload minimal 1 foto tambahan.</small>
                        </div>

                        <input type="hidden" name="status" value="menunggu">

                        <div class="mt-4 d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary shadow-sm px-4">
                                <i class="bx bx-save"></i> Simpan
                            </button>
                            <a href="{{ route('user.prestasi.index') }}" class="btn btn-secondary shadow-sm px-4">
                                <i class="bx bx-arrow-back"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                function previewImage(event, previewId) {
                    const reader = new FileReader();
                    reader.onload = function(){
                        const output = document.getElementById(previewId);
                        output.src = reader.result;
                        output.classList.remove('d-none');
                    };
                    reader.readAsDataURL(event.target.files[0]);
                }
            </script>
            <script src="{{ asset('/js/prestasi.js')}}"></script>
        @endpush

        @include('user.layouts.footer')
    </div>
</div>
