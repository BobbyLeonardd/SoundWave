@extends('layouts.app')

@section('content')
<style>
    .forgot-card {
        max-width: 520px;
        margin: 40px auto;
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    .forgot-card .card-header {
        background: #111;
        color: #fff;
        border: none;
        padding: 24px 28px;
    }

    .forgot-card .card-body {
        padding: 28px;
    }

    .forgot-card label {
        font-size: 13px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .forgot-card .form-control {
        min-height: 48px;
        border-radius: 6px;
    }

    .btn-reset-link {
        background: #03e9f4;
        border: none;
        color: #000;
        font-weight: 700;
        border-radius: 999px;
        padding: 12px 22px;
    }

    .btn-reset-link:hover {
        background: #111;
        color: #03e9f4;
    }
</style>

<div class="container">
    <div class="card forgot-card">
        <div class="card-header">
            <h4 class="fw-bold mb-1">Lupa Akun atau Password?</h4>
            <p class="mb-0 text-white-50">Masukkan email akun kamu untuk menerima link reset password.</p>
        </div>

        <div class="card-body">
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-4">
                    <label for="email">Email Akun</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="d-grid gap-3">
                    <button type="submit" class="btn btn-reset-link">
                        Kirim Link Reset Password
                    </button>

                    <a href="{{ route('login') }}" class="text-center text-decoration-none">
                        Kembali ke Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
