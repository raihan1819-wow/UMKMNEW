@extends('layouts.owner')

@section('title', 'Edit Profil UMKM')

@section('content')
<h1 class="mb-4">Edit Profil UMKM</h1>

<div class="card" style="max-width: 700px;">
    <form action="{{ route('owner.umkm.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Nama Usaha *</label>
            <input type="text" name="nama_usaha" class="form-control" value="{{ old('nama_usaha', $umkm->nama_usaha) }}" required>
            @error('nama_usaha') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Alamat *</label>
            <textarea name="alamat" class="form-control" required>{{ old('alamat', $umkm->alamat) }}</textarea>
            @error('alamat') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="grid grid-2 gap-3" style="grid-template-columns: 1fr 1fr;">
            <div class="form-group">
                <label class="form-label">Telepon *</label>
                <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $umkm->telepon) }}" required>
                @error('telepon') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Email Usaha</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $umkm->email) }}">
                @error('email') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
            @error('deskripsi') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Logo</label>
            @if($umkm->logo)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $umkm->logo) }}" alt="Logo" style="width: 100px; height: 100px; border-radius: var(--radius-md); object-fit: cover;">
                </div>
            @endif
            <input type="file" name="logo" class="form-control" accept="image/*">
            <small class="text-muted">Kosongkan jika tidak ingin mengubah logo. Format: JPG, PNG, GIF. Max: 2MB</small>
            @error('logo') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
