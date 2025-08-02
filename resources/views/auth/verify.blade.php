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
      <div class="card-body text-center">
        <h4 class="mb-2">Verifikasi Email 📩</h4>

        @if (session('resent'))
          <div class="alert alert-success" role="alert">
            {{ __('Link verifikasi baru telah dikirim ke email kamu.') }}
          </div>
        @endif

        <p class="mb-3">
          Sebelum melanjutkan, silakan cek email kamu untuk verifikasi.
        </p>
        <p class="mb-4">
          Tidak menerima email?
        </p>

        <form method="POST" action="{{ route('verification.resend') }}">
          @csrf
          <button type="submit" class="btn d-grid w-100" style="color: #ffffff; background-color: #00bfff;">
            Kirim Ulang Link Verifikasi
          </button>
        </form>

        <p class="mt-4">
          <a href="{{ route('logout') }}"
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            ← Kembali ke Logout
          </a>
        </p>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none; color: #ffffff; color: #00bfff;">
          @csrf
        </form>
      </div>
    </div>
  </div>
</div>

@include('user.layouts.footer')
