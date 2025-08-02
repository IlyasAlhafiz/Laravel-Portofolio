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
.btn-primary {
  background-color: #00bfff;
  border-color: #00bfff;
  border-radius: 0.5rem;
}
.btn-primary:hover {
  background-color: #009acd;
  border-color: #009acd;
}
.btn-secondary {
  border-radius: 0.5rem;
}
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
          <i class="bx bx-plus-circle"></i> Tambah Karya Baru
        </div>

        <div class="card-body">
          <form id="formKarya" action="{{ route('user.karya.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
              <label for="judul" class="form-label fw-semibold">Judul Karya</label>
              <input type="text" name="judul" id="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" placeholder="Contoh: Aplikasi Absensi QR Code">
              @error('judul')
                <div class="invalid-feedback" id="judul-error">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
              <textarea name="deskripsi" id="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4" placeholder="Deskripsikan karya secara singkat...">{{ old('deskripsi') }}</textarea>
              @error('deskripsi')
                <div class="invalid-feedback" id="deskripsi-error" style="display:block;">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="kategori" class="form-label fw-semibold">Kategori</label>
              <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                <option value="">-- Pilih Kategori --</option>
                <option value="Seni" {{ old('kategori') == 'Seni' ? 'selected' : '' }}>Seni</option>
                <option value="Teknologi" {{ old('kategori') == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                <option value="Olahraga" {{ old('kategori') == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
              </select>
              @error('kategori')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="cover" class="form-label fw-semibold">Foto Cover</label>
              <input type="file" name="cover" class="form-control @error('cover') is-invalid @enderror" id="cover" accept="image/*" onchange="previewImage(event, 'cover-preview')">
              <img id="cover-preview" class="img-preview d-none" alt="Preview">
              @error('cover')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3 d-none" id="foto-tambahan-wrapper">
              <label id="labelFotoTambahan" class="form-label d-none">Foto Tambahan (minimal 1)</label>
              <div id="foto-container">
                <input type="file" name="file_foto[]" class="form-control mb-2" accept="image/*">
              </div>
              <small id="fotoError" class="text-danger d-none">Wajib upload minimal 1 foto tambahan.</small>
            </div>

            <div class="mt-4 d-flex justify-content-between">
              <button type="submit" class="btn btn-primary shadow-sm px-4">
                <i class="bx bx-save"></i> Simpan
              </button>
              <a href="{{ route('user.karya.index') }}" class="btn btn-secondary shadow-sm px-4">
                <i class="bx bx-arrow-back"></i> Batal
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>

    @push('scripts')
      <script>
        function previewImage(event, id) {
          const reader = new FileReader();
          reader.onload = function () {
            const preview = document.getElementById(id);
            preview.src = reader.result;
            preview.classList.remove("d-none");
          };
          reader.readAsDataURL(event.target.files[0]);
        }
      </script>
      <script src="{{ asset('/js/karya.js')}}"></script>
    @endpush

    @include('user.layouts.footer')
  </div>
</div>
