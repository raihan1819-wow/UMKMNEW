@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div style="min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 2rem;">
    <div class="card" style="max-width: 420px; width: 100%;">
        <div class="text-center mb-4">
            <h2>Selamat Datang</h2>
            <p class="text-muted">Masuk ke akun Anda</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="nama@email.com">
                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="••••••••">
                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="remember" class="form-check-input">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-full btn-lg">
                Masuk
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="text-muted">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai UMKM</a></p>
        </div>
    </div>
</div>
@endsection
