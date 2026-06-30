@extends('layouts.app')

@section('content')
<style>
    .reset-card {
        max-width: 560px;
        margin: 40px auto;
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .reset-card .card-header {
        background: #111;
        color: #fff;
        border: none;
        padding: 24px 28px;
    }

    .reset-card .card-body {
        padding: 28px;
    }

    .reset-card label {
        font-size: 13px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .reset-card .form-control {
        min-height: 48px;
        border-radius: 6px;
    }

    .btn-reset-password {
        background: #03e9f4;
        border: none;
        color: #000;
        font-weight: 700;
        border-radius: 999px;
        padding: 12px 22px;
    }

    .btn-reset-password:hover {
        background: #111;
        color: #03e9f4;
    }
</style>

<div class="container">
    <div class="card reset-card">
        <div class="card-header">
            <h4 class="fw-bold mb-1">Buat Password Baru</h4>
            <p class="mb-0 text-white-50">Gunakan password baru untuk masuk kembali ke akun Sound Wave.</p>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-4">
                    <label for="email">Email Akun</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>

                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password">Password Baru</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                           name="password" required autocomplete="new-password">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password-confirm">Konfirmasi Password Baru</label>
                    <input id="password-confirm" type="password" class="form-control"
                           name="password_confirmation" required autocomplete="new-password">
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-reset-password">
                        Simpan Password Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
