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
        <h4 class="mb-2 text-center">Lupa Password?</h4>
        <p class="mb-4 text-center">Masukkan email akun kamu, dan kami akan mengirimkan link reset.</p>

        @if (session('status'))
          <div class="alert alert-success" role="alert">
            {{ session('status') }}
          </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
          @csrf

          <div class="mb-3">
            <label for="email" class="form-label">Alamat Email</label>
            <input id="email" type="email"
                   class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
            @enderror
          </div>

          <div class="mb-3">
            <button type="submit" class="btn d-grid w-100" style="color: #ffffff; background-color: #00bfff;">
              Kirim Link Reset Password
            </button>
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
