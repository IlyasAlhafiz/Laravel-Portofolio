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
.form-label {
    font-weight: 500;
    color: #495057;
}
.form-control {
    border-radius: 0.5rem;
    transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
.form-control:focus {
    border-color: #00bfff;
    box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.25);
}
.is-invalid {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}
.invalid-feedback {
    font-size: 0.875rem;
    color: #dc3545;
}
.btn-primary {
    background-color: #00bfff;
    border: none;
    border-radius: 0.5rem;
    transition: background-color 0.3s ease, box-shadow 0.3s ease;
}
.btn-primary:hover {
    background-color: #00aee0;
    box-shadow: 0 4px 10px rgba(0, 191, 255, 0.3);
}
</style>

<div class="layout-page">
    @include('user.layouts.navbar2')

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            @include('sweetalert::alert')

            <div class="card mb-4">
                <h5 class="card-header"><i class="bx bx-user-circle"></i> Profil Saya</h5>
                <div class="card-body">
                    <form action="{{ route('user.profil.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name) }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email) }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jenjang" class="form-label">Jenjang</label>
                            <input type="text" name="jenjang" class="form-control @error('jenjang') is-invalid @enderror" value="{{ old('jenjang', auth()->user()->jenjang) }}">
                            @error('jenjang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kelas" class="form-label">Kelas</label>
                            <input type="text" name="kelas" class="form-control @error('kelas') is-invalid @enderror" value="{{ old('kelas', auth()->user()->kelas) }}">
                            @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>

        </div>
        @include('user.layouts.footer')
    </div>
</div>
