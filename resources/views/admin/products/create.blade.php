@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="m15 18-6-6 6-6"></path>
        </svg>
    </a>
    <h1 style="margin-bottom: 0;">Tambah Produk</h1>
</div>

<div class="card" style="max-width: 800px;">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label class="form-label">UMKM *</label>
            <select name="umkm_id" class="form-control" required>
                <option value="">Pilih UMKM</option>
                @foreach($umkms as $umkm)
                    <option value="{{ $umkm->id }}" {{ old('umkm_id') == $umkm->id ? 'selected' : '' }}>{{ $umkm->nama_usaha }}</option>
                @endforeach
            </select>
            @error('umkm_id') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Nama Produk *</label>
            <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk') }}" required>
            @error('nama_produk') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="grid grid-2 gap-3" style="grid-template-columns: 1fr 1fr;">
            <div class="form-group">
                <label class="form-label">Harga (Rp) *</label>
                <input type="number" name="harga" class="form-control" value="{{ old('harga') }}" min="0" required>
                @error('harga') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Stok *</label>
                <input type="number" name="stok" class="form-control" value="{{ old('stok', 0) }}" min="0" required>
                @error('stok') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Kategori</label>
            <div class="d-flex flex-wrap gap-2">
                @foreach($categories as $category)
                    <label class="form-check">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="form-check-input" {{ in_array($category->id, old('categories', [])) ? 'checked' : '' }}>
                        <span>{{ $category->nama_kategori }}</span>
                    </label>
                @endforeach
            </div>
            @error('categories') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Foto Produk</label>
            <input type="file" name="photos[]" class="form-control" accept="image/*" multiple>
            <small class="text-muted">Max 5 foto. Format: JPG, PNG, GIF. Max: 2MB per foto.</small>
            @error('photos') <span class="form-error">{{ $message }}</span> @enderror
            @error('photos.*') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan Produk</button>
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
