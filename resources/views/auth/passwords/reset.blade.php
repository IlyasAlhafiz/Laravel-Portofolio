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
        <h4 class="mb-2 text-center">Reset Password 🔐</h4>
        <p class="mb-4 text-center">Silakan masukkan password baru Anda.</p>

        <form method="POST" action="{{ route('password.update') }}">
          @csrf

          <input type="hidden" name="token" value="{{ $token }}">

          <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ $email ?? old('email') }}"
                   required autofocus>
            @error('email')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password Baru</label>
            <input id="password" type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   name="password" required autocomplete="new-password">
            @error('password')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror
          </div>

          <div class="mb-3">
            <label for="password-confirm" class="form-label" style="color: #ffffff; color: #00bfff;">Konfirmasi Password</label>
            <input id="password-confirm" type="password"
                   class="form-control"
                   name="password_confirmation"
                   required autocomplete="new-password">
          </div>

          <div class="mb-3">
            <button type="submit" class="btn d-grid w-100" style="color: #ffffff; background-color: #00bfff;">Reset Password</button>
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
