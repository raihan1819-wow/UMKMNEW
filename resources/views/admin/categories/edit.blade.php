@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="m15 18-6-6 6-6"></path>
        </svg>
    </a>
    <h1 style="margin-bottom: 0;">Edit Kategori</h1>
</div>

<div class="card" style="max-width: 500px;">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label class="form-label">Nama Kategori *</label>
            <input type="text" name="nama_kategori" class="form-control" value="{{ old('nama_kategori', $category->nama_kategori) }}" required>
            @error('nama_kategori') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $category->deskripsi) }}</textarea>
            @error('deskripsi') <span class="form-error">{{ $message }}</span> @enderror
        </div>
        
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection
