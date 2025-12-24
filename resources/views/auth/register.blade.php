@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon">
                <i class="ri-user-add-line"></i>
            </div>
            <h1>Daftar Akun</h1>
            <p>Buat akun untuk mulai mempromosikan UMKM Anda</p>
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                <i class="ri-error-warning-line"></i>
                <ul style="margin: 0; padding-left: 1rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <div class="input-icon">
                    <i class="ri-user-line"></i>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama lengkap Anda">
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-icon">
                    <i class="ri-mail-line"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-icon">
                    <i class="ri-lock-password-line"></i>
                    <input type="password" id="password" name="password" required placeholder="Minimal 8 karakter">
                </div>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <div class="input-icon">
                    <i class="ri-lock-password-line"></i>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Ulangi password">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="ri-user-add-line"></i> Daftar Sekarang
            </button>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </div>
    </div>
</div>

@push('styles')
<style>
    .auth-container {
        min-height: calc(100vh - 70px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    }

    .auth-card {
        background: white;
        border-radius: 1.5rem;
        box-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.15);
        padding: 2.5rem;
        width: 100%;
        max-width: 420px;
    }

    .auth-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .auth-icon {
        width: 70px;
        height: 70px;
        background: var(--gradient);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }

    .auth-icon i {
        font-size: 2rem;
        color: white;
    }

    .auth-header h1 {
        font-size: 1.75rem;
        margin-bottom: 0.5rem;
    }

    .auth-header p {
        color: var(--gray);
    }

    .auth-form .form-group {
        margin-bottom: 1.25rem;
    }

    .auth-form label {
        display: block;
        font-weight: 500;
        margin-bottom: 0.5rem;
        color: var(--dark);
    }

    .input-icon {
        position: relative;
    }

    .input-icon i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray);
    }

    .input-icon input {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 2.75rem;
        border: 2px solid var(--gray-light);
        border-radius: 0.75rem;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .input-icon input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .btn-block {
        width: 100%;
        padding: 1rem;
        font-size: 1rem;
    }

    .auth-footer {
        text-align: center;
        margin-top: 1.5rem;
        color: var(--gray);
    }

    .auth-footer a {
        color: var(--primary);
        font-weight: 500;
    }

    .auth-footer a:hover {
        text-decoration: underline;
    }
</style>
@endpush
@endsection
