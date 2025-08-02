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
  <div class="authentication-inner" style="width: 100%; max-width: 480px;">
    <div class="card px-sm-4 px-3">
      <div class="card-body">
        <h4 class="mb-2 text-center">Konfirmasi Password 🔐</h4>
        <p class="mb-4 text-center">Silakan masukkan password Anda untuk melanjutkan.</p>

        <form method="POST" action="{{ route('password.confirm') }}">
          @csrf

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group input-group-merge">
              <input id="password" type="password"
                     class="form-control @error('password') is-invalid @enderror"
                     name="password" required autocomplete="current-password">
              <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
            </div>
            @error('password')
              <span class="invalid-feedback d-block" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror
          </div>

          <div class="mb-3 d-flex justify-content-between align-items-center">
            @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}" style="color: #ffffff; color: #00bfff;">Lupa Password?</a>
            @endif
          </div>

          <div class="mb-3">
            <button type="submit" class="btn d-grid w-100" style="color: #ffffff; background-color: #00bfff;">Konfirmasi Password</button>
          </div>
        </form>

        <p class="text-center">
          <a href="{{ route('login') }}" style="color: #ffffff; color: #00bfff;">← Kembali ke Login</a>
        </p>
      </div>
    </div>
  </div>
</div>

@include('user.layouts.footer')
