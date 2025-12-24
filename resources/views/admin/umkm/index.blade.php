@extends('layouts.admin')

@section('title', 'Kelola UMKM')

@section('content')
<div class="d-flex justify-between align-items-center mb-4">
    <h1 style="margin-bottom: 0;">Kelola UMKM</h1>
    <a href="{{ route('admin.umkm.create') }}" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Tambah UMKM
    </a>
</div>

<!-- Search -->
<div class="card mb-4">
    <form action="{{ route('admin.umkm.index') }}" method="GET" class="d-flex gap-3">
        <input type="text" name="search" class="form-control" placeholder="Cari UMKM..." value="{{ request('search') }}" style="max-width: 300px;">
        <button type="submit" class="btn btn-secondary">Cari</button>
    </form>
</div>

<!-- Table -->
<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>UMKM</th>
                    <th>Pemilik</th>
                    <th>Kontak</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($umkms as $umkm)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if($umkm->logo)
                                    <img src="{{ asset('storage/' . $umkm->logo) }}" alt="{{ $umkm->nama_usaha }}" style="width: 40px; height: 40px; border-radius: var(--radius-md); object-fit: cover;">
                                @else
                                    <div style="width: 40px; height: 40px; border-radius: var(--radius-md); background: var(--bg-tertiary); display: flex; align-items: center; justify-content: center;">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                        </svg>
                                    </div>
                                @endif
                                <div>
                                    <strong>{{ $umkm->nama_usaha }}</strong>
                                    <p class="text-muted mb-0" style="font-size: 0.75rem;">{{ Str::limit($umkm->alamat, 30) }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span>{{ $umkm->user->name }}</span><br>
                            <small class="text-muted">{{ $umkm->user->email }}</small>
                        </td>
                        <td>{{ $umkm->telepon }}</td>
                        <td>
                            <span class="badge {{ $umkm->is_active ? 'badge-success' : 'badge-danger' }}">
                                {{ $umkm->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form action="{{ route('admin.umkm.destroy', $umkm) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus UMKM ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada UMKM</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div style="padding: 1rem;">
        {{ $umkms->links() }}
    </div>
</div>
@endsection
