@extends('user.layouts.navbar')
@push('scripts')
  @include('sweetalert::alert')
@endpush

<style>
  html, body {
    height: 100%;
    background-color: #f8fafc; /* Soft background */
  }

  .authentication-inner {
    width: 100%;
    max-width: 450px;
  }

  .card {
    border: none;
    border-radius: 1rem; /* Rounded corners */
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08); /* Soft shadow */
  }

  .app-brand img {
    width: 180px;
    height: auto;
    margin-bottom: 1rem;
  }

  .btn-primary {
    background-color: #00bfff;
    border-color: #00bfff;
    font-weight: 600;
  }

  .btn-primary:hover {
    background-color: #009acd;
    border-color: #009acd;
  }

  .form-label {
    font-weight: 500;
    color: #4b5563;
  }

  .form-check-label, .text-muted {
    color: #6c757d !important;
  }

  .invalid-feedback {
    font-size: 0.875rem;
  }
  
</style>

<div class="d-flex justify-content-center align-items-center" style="height: 100vh;">
  <div class="authentication-inner">
    <div class="card px-4 py-4">
      <div class="card-body">
        <div class="app-brand justify-content-center mb-4">
          <a href="/" class="app-brand-link">
            <span class="app-brand-logo">
              <img src="{{ asset('image/WorkFolio.png') }}" alt="WorkFolio Logo" class="img-fluid">
            </span>
          </a>
        </div>

        <h4 class="mb-2 text-center fw-bold">Selamat datang kembali 👋</h4>
        <p class="mb-4 text-center text-muted">Silakan login untuk melanjutkan</p>

        <form method="POST" action="{{ route('login') }}">
          @csrf

          <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   required
                   autofocus />
            @error('email')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror
          </div>

          <div class="mb-3 form-password-toggle">
            <label for="password" class="form-label">Password</label>
            <div class="input-group input-group-merge">
              <input type="password"
                     id="password"
                     class="form-control @error('password') is-invalid @enderror"
                     name="password"
                     required />
              <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
            </div>
            @error('password')
              <span class="invalid-feedback d-block" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror
          </div>

          <div class="mb-3 d-flex justify-content-between align-items-center">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="remember" name="remember"
                     {{ old('remember') ? 'checked' : '' }}>
              <label class="form-check-label" for="remember">
                Ingat di halaman ini
              </label>
            </div>
            @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}" class="text-decoration-none" style="color: #ffffff; color: #00bfff;">Lupa Sandi?</a>
            @endif
          </div>

          <div class="mb-3">
            <button class="btn d-grid w-100" type="submit" style="color: #ffffff; background-color: #00bfff;">Login</button>
          </div>
        </form>

        <p class="text-center mt-3">
          <span>Belum punya akun?</span>
          <a href="{{ route('register') }}" class="text-decoration-none" style="color: #ffffff; color: #00bfff;">Daftar Sekarang</a>
        </p>
      </div>
    </div>
  </div>
</div>

