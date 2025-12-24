@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <h1 style="margin-bottom: 0;">Kelola Produk</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Tambah Produk
    </a>
</div>

<!-- Search & Filter -->
<div class="card mb-4">
    <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex flex-wrap gap-3">
        <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}" style="max-width: 250px;">
        <select name="category" class="form-control" style="max-width: 180px;">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->nama_kategori }}</option>
            @endforeach
        </select>
        <select name="umkm" class="form-control" style="max-width: 180px;">
            <option value="">Semua UMKM</option>
            @foreach($umkms as $umkm)
                <option value="{{ $umkm->id }}" {{ request('umkm') == $umkm->id ? 'selected' : '' }}>{{ $umkm->nama_usaha }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
    </form>
</div>

<!-- Table -->
<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>UMKM</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if($product->photos->first())
                                    <img src="{{ asset('storage/' . $product->photos->first()->photo_path) }}" alt="{{ $product->nama_produk }}" style="width: 40px; height: 40px; border-radius: var(--radius-md); object-fit: cover;">
                                @else
                                    <div style="width: 40px; height: 40px; border-radius: var(--radius-md); background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                                        </svg>
                                    </div>
                                @endif
                                <strong>{{ $product->nama_produk }}</strong>
                            </div>
                        </td>
                        <td>{{ $product->umkm->nama_usaha }}</td>
                        <td>
                            @foreach($product->categories->take(2) as $category)
                                <span class="badge badge-primary">{{ $category->nama_kategori }}</span>
                            @endforeach
                        </td>
                        <td>Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                        <td>{{ $product->stok }}</td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada produk</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="padding: 1rem;">
        {{ $products->links() }}
    </div>
</div>
@endsection
