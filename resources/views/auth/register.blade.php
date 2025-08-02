@extends('user.layouts.navbar')
@push('scripts')
  @include('sweetalert::alert')
@endpush

<style>
  html, body {
    height: 100%;
    background-color: #f5f5f9;
  }
</style>

<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="authentication-inner" style="width: 100%; max-width: 500px;">
    <div class="card px-sm-4 px-3">
      <div class="card-body">
        <h4 class="mb-2 text-center">Buat Akun Baru 👋</h4>
        <p class="mb-4 text-center">Silakan isi data untuk mendaftar</p>

        <form method="POST" action="{{ route('register') }}">
          @csrf

          <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                   name="name" value="{{ old('name') }}" required autofocus>
            @error('name')
              <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email') }}" required>
            @error('email')
              <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          <div class="mb-3">
            <label for="jenjang" class="form-label">Jenjang</label>
            <input id="jenjang" type="text" class="form-control @error('jenjang') is-invalid @enderror"
                   name="jenjang" value="{{ old('jenjang') }}" required>
            @error('jenjang')
              <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          <div class="mb-3">
            <label for="kelas" class="form-label">Kelas</label>
            <input id="kelas" type="text" class="form-control @error('kelas') is-invalid @enderror"
                   name="kelas" value="{{ old('kelas') }}" required>
            @error('kelas')
              <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group input-group-merge">
              <input id="password" type="password"
                     class="form-control @error('password') is-invalid @enderror"
                     name="password" required>
              <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
            </div>
            @error('password')
              <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
          </div>

          <div class="mb-3">
            <label for="password-confirm" class="form-label">Konfirmasi Password</label>
            <input id="password-confirm" type="password"
                   class="form-control"
                   name="password_confirmation" required>
          </div>

          <div class="mb-3">
            <button type="submit" class="btn d-grid w-100" style="color: #ffffff; background-color: #00bfff;">Daftar</button>
          </div>
        </form>

        <p class="text-center">
          <span>Sudah punya akun?</span>
          <a href="{{ route('login') }}" style="color: #ffffff; color: #00bfff;">Login Sekarang</a>
        </p>
      </div>
    </div>
  </div>
</div>

