@extends('layouts.owner')

@section('title', 'Dashboard')

@section('content')
<h1 class="mb-4">Dashboard</h1>

<div class="card mb-4">
    <div class="d-flex align-items-center gap-3">
        @if($umkm->logo)
            <img src="{{ asset('storage/' . $umkm->logo) }}" alt="{{ $umkm->nama_usaha }}" style="width: 80px; height: 80px; border-radius: var(--radius-lg); object-fit: cover;">
        @else
            <div style="width: 80px; height: 80px; border-radius: var(--radius-lg); background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                </svg>
            </div>
        @endif
        <div>
            <h2 style="margin-bottom: 0.25rem;">{{ $umkm->nama_usaha }}</h2>
            <p class="text-muted" style="margin-bottom: 0;">{{ $umkm->alamat }}</p>
        </div>
        <a href="{{ route('owner.umkm.edit') }}" class="btn btn-secondary btn-sm" style="margin-left: auto;">Edit Profil</a>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
            </svg>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['total_products'] }}</h3>
            <p>Total Produk</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon success">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
            </svg>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['active_products'] }}</h3>
            <p>Produk Aktif</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                <line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line>
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
            </svg>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['total_stock'] }}</h3>
            <p>Total Stok</p>
        </div>
    </div>
</div>

<!-- Recent Products -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Produk Terbaru</h3>
        <a href="{{ route('owner.products.create') }}" class="btn btn-primary btn-sm">Tambah Produk</a>
    </div>
    
    @forelse($recentProducts as $product)
        <div class="d-flex align-items-center gap-3 mb-3">
            @if($product->photos->first())
                <img src="{{ asset('storage/' . $product->photos->first()->photo_path) }}" alt="{{ $product->nama_produk }}" style="width: 50px; height: 50px; border-radius: var(--radius-md); object-fit: cover;">
            @else
                <div style="width: 50px; height: 50px; border-radius: var(--radius-md); background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                    </svg>
                </div>
            @endif
            <div class="flex-1">
                <strong>{{ $product->nama_produk }}</strong>
                <p class="text-muted mb-0" style="font-size: 0.75rem;">Stok: {{ $product->stok }}</p>
            </div>
            <span class="text-primary" style="font-weight: 600;">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
            <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}">
                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
            <a href="{{ route('owner.products.edit', $product) }}" class="btn btn-secondary btn-sm">Edit</a>
        </div>
    @empty
        <div class="text-center text-muted" style="padding: 2rem;">
            <p>Belum ada produk. <a href="{{ route('owner.products.create') }}">Tambah produk pertama Anda!</a></p>
        </div>
    @endforelse
    
    @if($recentProducts->count() > 0)
        <div class="text-center mt-3">
            <a href="{{ route('owner.products.index') }}" class="btn btn-secondary">Lihat Semua Produk</a>
        </div>
    @endif
</div>
@endsection
