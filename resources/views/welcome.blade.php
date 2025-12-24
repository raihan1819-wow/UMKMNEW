@extends('layouts.app')

@section('title', 'UMKM Hub - Platform UMKM & Produk Lokal')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="container hero-content">
        <h1 class="animate-fade-in">Temukan Produk UMKM Lokal Terbaik</h1>
        <p class="animate-fade-in">Platform untuk menghubungkan UMKM dengan pelanggan. Dukung produk lokal Indonesia!</p>
        
        <form action="{{ route('search') }}" method="GET" class="search-box animate-slide-up">
            <input type="text" name="q" class="form-control" placeholder="Cari produk...">
            <button type="submit" class="btn btn-primary">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
                Cari
            </button>
        </form>
    </div>
</section>

<!-- Stats Section -->
<section class="container" style="margin-top: -40px; position: relative; z-index: 10;">
    <div class="stats-grid">
        <div class="stat-card animate-slide-up">
            <div class="stat-icon primary">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                </svg>
            </div>
            <div class="stat-content">
                <h3>{{ $stats['total_umkm'] }}</h3>
                <p>UMKM Terdaftar</p>
            </div>
        </div>
        <div class="stat-card animate-slide-up">
            <div class="stat-icon success">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                </svg>
            </div>
            <div class="stat-content">
                <h3>{{ $stats['total_products'] }}</h3>
                <p>Produk Tersedia</p>
            </div>
        </div>
        <div class="stat-card animate-slide-up">
            <div class="stat-icon warning">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                    <line x1="8" y1="6" x2="21" y2="6"></line>
                    <line x1="8" y1="12" x2="21" y2="12"></line>
                    <line x1="8" y1="18" x2="21" y2="18"></line>
                </svg>
            </div>
            <div class="stat-content">
                <h3>{{ $stats['total_categories'] }}</h3>
                <p>Kategori</p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="container" style="padding: 3rem 0;">
    <h2 class="text-center mb-4">Kategori Produk</h2>
    <div class="d-flex flex-wrap gap-3" style="justify-content: center;">
        @forelse($categories as $category)
            <a href="{{ route('search', ['category' => $category->id]) }}" class="btn btn-secondary">
                {{ $category->nama_kategori }}
                <span class="badge badge-primary">{{ $category->products_count }}</span>
            </a>
        @empty
            <p class="text-muted">Belum ada kategori</p>
        @endforelse
    </div>
</section>

<!-- Featured Products Section -->
<section class="container" style="padding: 3rem 0;">
    <div class="d-flex justify-between align-items-center mb-4">
        <h2 style="margin-bottom: 0;">Produk Terbaru</h2>
        <a href="{{ route('search') }}" class="btn btn-secondary">Lihat Semua</a>
    </div>
    
    <div class="product-grid">
        @forelse($featuredProducts as $product)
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
                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                </svg>
                <h3>Belum Ada Produk</h3>
                <p>Produk akan muncul di sini setelah UMKM menambahkannya.</p>
            </div>
        @endforelse
    </div>
</section>

<!-- Featured UMKM Section -->
<section style="background: var(--bg-secondary); padding: 3rem 0;">
    <div class="container">
        <div class="d-flex justify-between align-items-center mb-4">
            <h2 style="margin-bottom: 0;">UMKM Terbaru</h2>
        </div>
        
        <div class="product-grid" style="grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));">
            @forelse($featuredUmkms as $umkm)
                <div class="card">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        @if($umkm->logo)
                            <img src="{{ asset('storage/' . $umkm->logo) }}" alt="{{ $umkm->nama_usaha }}" style="width: 60px; height: 60px; border-radius: var(--radius-lg); object-fit: cover;">
                        @else
                            <div style="width: 60px; height: 60px; border-radius: var(--radius-lg); background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                </svg>
                            </div>
                        @endif
                        <div>
                            <h4 style="margin-bottom: 0.25rem;">{{ $umkm->nama_usaha }}</h4>
                            <p class="text-muted" style="margin-bottom: 0; font-size: 0.875rem;">{{ $umkm->products_count }} Produk</p>
                        </div>
                    </div>
                    <p class="text-muted" style="font-size: 0.875rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        {{ $umkm->deskripsi ?? $umkm->alamat }}
                    </p>
                    <a href="{{ route('search', ['umkm' => $umkm->id]) }}" class="btn btn-secondary btn-sm">Lihat Produk</a>
                </div>
            @empty
                <div class="empty-state" style="grid-column: 1/-1;">
                    <p>Belum ada UMKM terdaftar.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="container text-center" style="padding: 4rem 0;">
    <h2>Punya UMKM? Daftarkan Sekarang!</h2>
    <p class="text-muted" style="max-width: 600px; margin: 0 auto 1.5rem;">Promosikan produk lokal Anda ke ribuan pelanggan potensial. Pendaftaran gratis dan mudah!</p>
    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Daftar UMKM Gratis</a>
</section>
@endsection
