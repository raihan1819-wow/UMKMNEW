@extends('layouts.owner')

@section('title', 'Edit Produk')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('owner.products.index') }}" class="btn btn-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="m15 18-6-6 6-6"></path>
        </svg>
    </a>
    <h1 style="margin-bottom: 0;">Edit Produk</h1>
</div>

<div class="card" style="max-width: 700px;">
    <form action="{{ route('owner.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Nama Produk *</label>
            <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $product->nama_produk) }}" required>
            @error('nama_produk') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $product->deskripsi) }}</textarea>
            @error('deskripsi') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="grid grid-2 gap-3" style="grid-template-columns: 1fr 1fr;">
            <div class="form-group">
                <label class="form-label">Harga (Rp) *</label>
                <input type="number" name="harga" class="form-control" value="{{ old('harga', $product->harga) }}" min="0" required>
                @error('harga') <span class="form-error">{{ $message }}</span> @enderror
            </div>
            <div class="form-group">
                <label class="form-label">Stok *</label>
                <input type="number" name="stok" class="form-control" value="{{ old('stok', $product->stok) }}" min="0" required>
                @error('stok') <span class="form-error">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="form-group">
            <label class="form-label">Kategori</label>
            <div class="d-flex flex-wrap gap-2">
                @foreach($categories as $category)
                    <label class="form-check">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="form-check-input" {{ $product->categories->contains($category->id) ? 'checked' : '' }}>
                        <span>{{ $category->nama_kategori }}</span>
                    </label>
                @endforeach
            </div>
        </div>
        
        @if($product->photos->count() > 0)
            <div class="form-group">
                <label class="form-label">Foto Saat Ini</label>
                <div class="photo-gallery">
                    @foreach($product->photos as $photo)
                        <div class="photo-item">
                            <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="Foto">
                            @if($photo->is_primary)
                                <span class="photo-primary">Utama</span>
                            @endif
                            <div class="photo-actions">
                                @if(!$photo->is_primary)
                                    <form action="{{ route('owner.products.photo.primary', $photo) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-secondary btn-sm" title="Jadikan Utama">★</button>
                                    </form>
                                @endif
                                <form action="{{ route('owner.products.photo.delete', $photo) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">✕</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        
        <div class="form-group">
            <label class="form-label">Tambah Foto</label>
            <input type="file" name="photos[]" class="form-control" accept="image/*" multiple>
            <small class="text-muted">Max 5 foto total.</small>
        </div>
        
        <div class="form-group">
            <label class="form-check">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $product->is_active ? 'checked' : '' }}>
                <span>Produk Aktif</span>
            </label>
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
