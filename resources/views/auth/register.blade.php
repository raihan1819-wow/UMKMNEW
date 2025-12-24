@extends('layouts.app')

@section('title', 'Daftar UMKM')

@section('content')
<div style="min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 2rem;">
    <div class="card" style="max-width: 500px; width: 100%;">
        <div class="text-center mb-4">
            <h2>Daftar UMKM</h2>
            <p class="text-muted">Daftarkan usaha Anda dan mulai promosikan produk lokal</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="grid grid-2 gap-3" style="grid-template-columns: 1fr 1fr;">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Nama Anda">
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="nama@email.com">
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Nama Usaha/UMKM</label>
                <input type="text" name="nama_usaha" class="form-control" value="{{ old('nama_usaha') }}" required placeholder="Nama usaha Anda">
                @error('nama_usaha')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Alamat Usaha</label>
                <textarea name="alamat" class="form-control" required placeholder="Alamat lengkap usaha" style="min-height: 80px;">{{ old('alamat') }}</textarea>
                @error('alamat')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}" required placeholder="08xxxxxxxxxx">
                @error('telepon')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="grid grid-2 gap-3" style="grid-template-columns: 1fr 1fr;">
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Min. 8 karakter">
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password">
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-full btn-lg">
                Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="text-muted">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        </div>
    </div>
</div>
@endsection
