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
  box-shadow: 0 8px 20px rgba(0, 191, 255, 0.08);
}
.card-header {
  background-color: #ffffff;
  border-radius: 1rem 1rem 0 0;
  border-bottom: 1px solid #e9ecef;
  font-weight: 600;
  font-size: 1.25rem;
  color: #00bfff;
  display: flex;
  align-items: center;
}
.form-control, .form-select {
  border-radius: 0.5rem;
  transition: all 0.3s ease;
}
.form-control:focus, .form-select:focus {
  border-color: #00bfff;
  box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.2);
}

.foto-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
  gap: 1rem;
}
.foto-item {
  position: relative;
  border-radius: 0.75rem;
  overflow: hidden;
  box-shadow: 0 4px 15px rgba(0,0,0,0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.foto-item:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.foto-item img {
  width: 100%;
  height: 130px;
  object-fit: cover;
  display: block;
  border-radius: 0.75rem;
}

.foto-actions {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.4);
  opacity: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 0.5rem;
  transition: opacity 0.3s ease;
}
.foto-item:hover .foto-actions {
  opacity: 1;
}
.foto-actions button, .foto-actions form {
  display: inline-block;
}
.foto-actions .btn {
  border-radius: 50%;
  width: 36px;
  height: 36px;
  padding: 0;
  display: flex;
  justify-content: center;
  align-items: center;
}

.badge-cover {
  position: absolute;
  top: 0.5rem;
  left: 0.5rem;
  background-color: #28a745;
  color: #fff;
  font-size: 0.75rem;
  padding: 0.3em 0.6em;
  border-radius: 999px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

#preview-container {
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
  margin-top: 0.5rem;
}
#preview-container img {
  width: 160px;
  height: 130px;
  object-fit: cover;
  border-radius: 0.75rem;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
#preview-container img:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

</style>

<div class="layout-page">
  @include('user.layouts.navbar2')

  <div class="content-wrapper">
    <div class="container-xxl py-4">
      @include('sweetalert::alert')

      <div class="card rounded-4 shadow-sm">
        <div class="card-header">
          <i class="bx bx-edit-alt"></i> Edit Karya
        </div>

        <div class="card-body">
          @if ($errors->any())
            <div class="alert alert-danger rounded-3 shadow-sm">
              <strong>Terjadi kesalahan:</strong>
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form action="{{ route('user.karya.update', $karya->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
              <label for="judul" class="form-label fw-semibold">Judul Karya</label>
              <input type="text" name="judul" class="form-control" id="judul" value="{{ old('judul', $karya->judul) }}" required>
            </div>

            <div class="mb-3">
              <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
              <textarea name="deskripsi" class="form-control" id="deskripsi" rows="4" required>{{ old('deskripsi', $karya->deskripsi) }}</textarea>
            </div>

            <div class="mb-3">
              <label for="kategori" class="form-label fw-semibold">Kategori</label>
              <select name="kategori" id="kategori" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Seni" {{ old('kategori', $karya->kategori) == 'Seni' ? 'selected' : '' }}>Seni</option>
                <option value="Teknologi" {{ old('kategori', $karya->kategori) == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                <option value="Olahraga" {{ old('kategori', $karya->kategori) == 'Olahraga' ? 'selected' : '' }}>Olahraga</option>
                <option value="Lainnya" {{ old('kategori', $karya->kategori) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="file_foto" class="form-label fw-semibold">Unggah Gambar Baru (opsional)</label>
              <input type="file" name="file_foto[]" class="form-control" id="file_foto" accept="image/*" multiple onchange="previewImage(event)">
              <small class="text-muted">Biarkan kosong jika tidak ingin menambah gambar baru.</small>
              <div id="preview-container" class="d-flex flex-wrap gap-2 mt-2"></div>
            </div>

            <input type="hidden" name="status" value="menunggu">

            <div class="mt-4 d-flex justify-content-between">
              <button type="submit" class="btn px-4 rounded-3 shadow-sm" style="color: #ffffff; background-color: #00bfff;">
                <i class="bx bx-save"></i> Perbarui
              </button>
              <a href="{{ route('user.karya.index') }}" class="btn btn-secondary px-4 rounded-3 shadow-sm">
                <i class="bx bx-arrow-back"></i> Batal
              </a>
            </div>
          </form>

          <hr class="my-4">

          <div class="mb-3">
            <label class="form-label fw-semibold">Foto Saat Ini</label>
            <div class="foto-grid">
              @forelse ($karya->fotos as $foto)
                <div class="foto-item">
                  <img src="{{ asset('storage/' . $foto->file_foto) }}" alt="Foto Karya">
                  @if ($foto->cover)
                    <span class="badge-cover">Cover</span>
                  @endif
                  <div class="foto-actions">
                    @if (!$foto->cover)
                      <form action="{{ route('user.karya.cover.set', $foto->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-outline-light" title="Jadikan Cover">
                          <i class="bx bx-image-add"></i>
                        </button>
                      </form>
                    @endif
                    <form action="{{ route('user.karya.foto.destroy', $foto->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-danger" title="Hapus Foto">
                        <i class="bx bx-trash"></i>
                      </button>
                    </form>
                  </div>
                </div>
              @empty
                <p class="text-muted">Belum ada foto yang diunggah.</p>
              @endforelse
            </div>
          </div>

        </div>
      </div>
    </div>

    @include('user.layouts.footer')
  </div>
</div>
<script>
function previewImage(event) {
  const container = document.getElementById("preview-container");
  container.innerHTML = "";

  Array.from(event.target.files).forEach(file => {
    const reader = new FileReader();
    reader.onload = function (e) {
      const img = document.createElement("img");
      img.src = e.target.result;
      container.appendChild(img);
    };
    reader.readAsDataURL(file);
  });
}
</script>
