@extends('layouts.owner')

@section('title', 'Produk Saya')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <h1 style="margin-bottom: 0;">Produk Saya</h1>
    <a href="{{ route('owner.products.create') }}" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Tambah Produk
    </a>
</div>

<!-- Search & Filter -->
<div class="card mb-4">
    <form action="{{ route('owner.products.index') }}" method="GET" class="d-flex flex-wrap gap-3">
        <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}" style="max-width: 250px;">
        <select name="category" class="form-control" style="max-width: 180px;">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->nama_kategori }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>
</div>

<!-- Products Grid -->
<div class="product-grid">
    @forelse($products as $product)
        <div class="product-card" style="cursor: default;">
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
                <div class="d-flex justify-between mb-2">
                    <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}">
                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    <span class="text-muted" style="font-size: 0.75rem;">Stok: {{ $product->stok }}</span>
                </div>
                <h4 class="product-title">{{ $product->nama_produk }}</h4>
                <p class="product-price">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                <div class="product-categories mb-3">
                    @foreach($product->categories->take(2) as $category)
                        <span class="badge badge-primary">{{ $category->nama_kategori }}</span>
                    @endforeach
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('owner.products.edit', $product) }}" class="btn btn-secondary btn-sm flex-1">Edit</a>
                    <form action="{{ route('owner.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state" style="grid-column: 1/-1;">
            <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
            </svg>
            <h3>Belum Ada Produk</h3>
            <p>Mulai tambahkan produk untuk dipromosikan.</p>
            <a href="{{ route('owner.products.create') }}" class="btn btn-primary">Tambah Produk</a>
        </div>
    @endforelse
</div>

<div style="margin-top: 2rem;">
    {{ $products->links() }}
</div>
@endsection
