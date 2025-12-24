@extends('layouts.admin')

@section('title', 'Tambah UMKM')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="m15 18-6-6 6-6"></path>
        </svg>
    </a>
    <h1 style="margin-bottom: 0;">Tambah UMKM</h1>
</div>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('admin.umkm.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <h4 class="mb-3">Data Pemilik</h4>
        <div class="grid grid-2 gap-3" style="grid-template-columns: 1fr 1fr;">
            <div class="form-group">
                <label class="form-label">Nama Pemilik *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Password *</label>
            <input type="password" name="password" class="form-control" required>
            @error('password') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <hr style="border-color: var(--border-color); margin: 1.5rem 0;">
        
        <h4 class="mb-3">Data UMKM</h4>
        <div class="form-group">
            <label class="form-label">Nama Usaha *</label>
            <input type="text" name="nama_usaha" class="form-control" value="{{ old('nama_usaha') }}" required>
            @error('nama_usaha') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Alamat *</label>
            <textarea name="alamat" class="form-control" required>{{ old('alamat') }}</textarea>
            @error('alamat') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="grid grid-2 gap-3" style="grid-template-columns: 1fr 1fr;">
            <div class="form-group">
                <label class="form-label">Telepon *</label>
                <input type="text" name="telepon" class="form-control" value="{{ old('telepon') }}" required>
                @error('telepon') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email Usaha</label>
                <input type="email" name="email_usaha" class="form-control" value="{{ old('email_usaha') }}">
                @error('email_usaha') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Logo</label>
            <input type="file" name="logo" class="form-control" accept="image/*">
            <small class="text-muted">Format: JPG, PNG, GIF. Max: 2MB</small>
            @error('logo') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan UMKM</button>
    </form>
</div>

@push('styles')
<style>
    @media (max-width: 768px) {
        .grid[style*="grid-template-columns: 1fr 1fr"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endpush
@endsection
