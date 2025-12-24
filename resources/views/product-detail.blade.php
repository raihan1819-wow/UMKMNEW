@extends('layouts.app')

@section('title', $product->nama_produk . ' - UMKM Hub')

@section('content')
<div class="container" style="padding: 2rem 0;">
    <a href="{{ route('search') }}" class="btn btn-secondary mb-4">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="m15 18-6-6 6-6"></path>
        </svg>
        Kembali
    </a>
    
    <div class="grid gap-4" style="grid-template-columns: 1fr 1fr;">
        <!-- Product Images -->
        <div>
            @if($product->photos->count() > 0)
                <div style="border-radius: var(--radius-xl); overflow: hidden; margin-bottom: 1rem;">
                    <img src="{{ asset('storage/' . ($product->photos->where('is_primary', true)->first()?->photo_path ?? $product->photos->first()->photo_path)) }}" 
                         alt="{{ $product->nama_produk }}" 
                         style="width: 100%; height: 400px; object-fit: cover;"
                         id="mainImage">
                </div>
                @if($product->photos->count() > 1)
                    <div class="d-flex gap-2 flex-wrap">
                        @foreach($product->photos as $photo)
                            <img src="{{ asset('storage/' . $photo->photo_path) }}" 
                                 alt="{{ $product->nama_produk }}"
                                 style="width: 80px; height: 80px; object-fit: cover; border-radius: var(--radius-md); cursor: pointer; border: 2px solid transparent;"
                                 onclick="document.getElementById('mainImage').src = this.src; this.style.borderColor = 'var(--primary)'; [...this.parentElement.children].forEach(el => { if(el !== this) el.style.borderColor = 'transparent'; })">
                        @endforeach
                    </div>
                @endif
            @else
                <div class="img-placeholder" style="height: 400px; border-radius: var(--radius-xl);">
                    <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                </div>
            @endif
        </div>
        
        <!-- Product Info -->
        <div>
            <div class="product-categories mb-3">
                @foreach($product->categories as $category)
                    <span class="badge badge-primary">{{ $category->nama_kategori }}</span>
                @endforeach
            </div>
            
            <h1 style="margin-bottom: 0.5rem;">{{ $product->nama_produk }}</h1>
            <p class="text-muted">dari {{ $product->umkm->nama_usaha }}</p>
            
            <h2 class="text-primary" style="font-size: 2rem; margin: 1.5rem 0;">
                Rp {{ number_format($product->harga, 0, ',', '.') }}
            </h2>
            
            <div class="d-flex gap-3 mb-4">
                <span class="badge {{ $product->stok > 0 ? 'badge-success' : 'badge-danger' }}">
                    {{ $product->stok > 0 ? 'Stok: ' . $product->stok : 'Stok Habis' }}
                </span>
            </div>
            
            @if($product->deskripsi)
                <div class="mb-4">
                    <h4>Deskripsi</h4>
                    <p class="text-muted">{{ $product->deskripsi }}</p>
                </div>
            @endif
            
            <!-- UMKM Info -->
            <div class="card">
                <h4>Tentang UMKM</h4>
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($product->umkm->logo)
                        <img src="{{ asset('storage/' . $product->umkm->logo) }}" alt="{{ $product->umkm->nama_usaha }}" style="width: 50px; height: 50px; border-radius: var(--radius-lg); object-fit: cover;">
                    @else
                        <div style="width: 50px; height: 50px; border-radius: var(--radius-lg); background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center;">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            </svg>
                        </div>
                    @endif
                    <div>
                        <strong>{{ $product->umkm->nama_usaha }}</strong>
                        <p class="text-muted mb-0" style="font-size: 0.875rem;">{{ $product->umkm->alamat }}</p>
                    </div>
                </div>
                @if($product->umkm->telepon)
                    <p class="mb-2"><strong>Telepon:</strong> {{ $product->umkm->telepon }}</p>
                @endif
                @if($product->umkm->email)
                    <p class="mb-2"><strong>Email:</strong> {{ $product->umkm->email }}</p>
                @endif
                <a href="{{ route('search', ['umkm' => $product->umkm->id]) }}" class="btn btn-secondary">
                    Lihat Produk Lainnya
                </a>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div style="margin-top: 3rem;">
            <h2 class="mb-4">Produk Terkait</h2>
            <div class="product-grid">
                @foreach($relatedProducts as $related)
                    <a href="{{ route('product.show', $related) }}" class="product-card">
                        @if($related->photos->first())
                            <img src="{{ asset('storage/' . $related->photos->first()->photo_path) }}" alt="{{ $related->nama_produk }}" class="product-image">
                        @else
                            <div class="product-image img-placeholder">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                </svg>
                            </div>
                        @endif
                        <div class="product-body">
                            <h4 class="product-title">{{ $related->nama_produk }}</h4>
                            <p class="product-price">Rp {{ number_format($related->harga, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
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
