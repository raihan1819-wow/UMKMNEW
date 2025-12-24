@extends('layouts.app')

@section('title', 'Cari Produk - UMKM Hub')

@section('content')
<div class="container" style="padding: 2rem 0;">
    <h1 class="mb-4">Cari Produk</h1>
    
    <!-- Search & Filter -->
    <div class="card mb-4">
        <form action="{{ route('search') }}" method="GET">
            <div class="grid gap-3" style="grid-template-columns: 1fr auto;">
                <input type="text" name="q" class="form-control" placeholder="Cari produk..." value="{{ request('q') }}">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
            
            <div class="d-flex flex-wrap gap-3 mt-3">
                <select name="category" class="form-control" style="max-width: 200px;">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                
                <select name="umkm" class="form-control" style="max-width: 200px;">
                    <option value="">Semua UMKM</option>
                    @foreach($umkms as $umkm)
                        <option value="{{ $umkm->id }}" {{ request('umkm') == $umkm->id ? 'selected' : '' }}>
                            {{ $umkm->nama_usaha }}
                        </option>
                    @endforeach
                </select>
                
                <select name="sort" class="form-control" style="max-width: 200px;">
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                    <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
                </select>
                
                <input type="number" name="min_price" class="form-control" placeholder="Harga Min" style="max-width: 150px;" value="{{ request('min_price') }}">
                <input type="number" name="max_price" class="form-control" placeholder="Harga Max" style="max-width: 150px;" value="{{ request('max_price') }}">
            </div>
        </form>
    </div>
    
    <!-- Results -->
    <p class="text-muted mb-4">Menampilkan {{ $products->total() }} produk</p>
    
    <div class="product-grid">
        @forelse($products as $product)
            <a href="{{ route('product.show', $product) }}" class="product-card">
                @if($product->photos->first())
                    <img src="{{ asset('storage/' . $product->photos->first()->photo_path) }}" alt="{{ $product->nama_produk }}" class="product-image">
                @else
                    <div class="product-image img-placeholder">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                    </div>
                @endif
                <div class="product-body">
                    <h4 class="product-title">{{ $product->nama_produk }}</h4>
                    <p class="product-umkm">{{ $product->umkm->nama_usaha }}</p>
                    <p class="product-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                    <div class="product-categories">
                        @foreach($product->categories->take(2) as $category)
                            <span class="badge badge-primary">{{ $category->nama_kategori }}</span>
                        @endforeach
                    </div>
                </div>
            </a>
        @empty
            <div class="empty-state" style="grid-column: 1/-1;">
                <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
                <h3>Produk Tidak Ditemukan</h3>
                <p>Coba ubah kata kunci atau filter pencarian Anda.</p>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    <div class="pagination">
        {{ $products->links() }}
    </div>
</div>
@endsection
