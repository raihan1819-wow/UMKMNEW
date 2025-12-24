@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<h1 class="mb-4">Dashboard Admin</h1>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
            </svg>
        </div>
        <div class="stat-content">
            <h3>{{ $stats['total_umkm'] }}</h3>
            <p>Total UMKM</p>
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
            <h3>{{ $stats['active_umkm'] }}</h3>
            <p>UMKM Aktif</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon warning">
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
        <div class="stat-icon info">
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

<div class="grid gap-4" style="grid-template-columns: 1fr 1fr;">
    <!-- Recent UMKM -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">UMKM Terbaru</h3>
            <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>
        @forelse($recentUmkms as $umkm)
            <div class="d-flex align-items-center gap-3 mb-3">
                @if($umkm->logo)
                    <img src="{{ asset('storage/' . $umkm->logo) }}" alt="{{ $umkm->nama_usaha }}" style="width: 40px; height: 40px; border-radius: var(--radius-md); object-fit: cover;">
                @else
                    <div style="width: 40px; height: 40px; border-radius: var(--radius-md); background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        </svg>
                    </div>
                @endif
                <div class="flex-1">
                    <strong>{{ $umkm->nama_usaha }}</strong>
                    <p class="text-muted mb-0" style="font-size: 0.75rem;">{{ $umkm->user->name }}</p>
                </div>
                <span class="badge {{ $umkm->is_active ? 'badge-success' : 'badge-danger' }}">
                    {{ $umkm->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
        @empty
            <p class="text-muted">Belum ada UMKM</p>
        @endforelse
    </div>

    <!-- Recent Products -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Produk Terbaru</h3>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
        </div>
        @forelse($recentProducts as $product)
            <div class="d-flex align-items-center gap-3 mb-3">
                @if($product->photos->first())
                    <img src="{{ asset('storage/' . $product->photos->first()->photo_path) }}" alt="{{ $product->nama_produk }}" style="width: 40px; height: 40px; border-radius: var(--radius-md); object-fit: cover;">
                @else
                    <div style="width: 40px; height: 40px; border-radius: var(--radius-md); background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        </svg>
                    </div>
                @endif
                <div class="flex-1">
                    <strong>{{ $product->nama_produk }}</strong>
                    <p class="text-muted mb-0" style="font-size: 0.75rem;">{{ $product->umkm->nama_usaha }}</p>
                </div>
                <span class="text-primary" style="font-weight: 600;">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
            </div>
        @empty
            <p class="text-muted">Belum ada produk</p>
        @endforelse
    </div>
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
