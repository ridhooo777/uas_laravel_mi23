@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 class="mb-4" style="color: var(--primary-color); border-bottom: 3px solid var(--secondary-color); display: inline-block;">Kelola Kategori</h2>
        
        @if(session('success'))
            <div class="alert alert-success rounded-3 shadow-sm border-0 mb-4">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm border-0 mb-4 rounded-3">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold" style="color: var(--primary-color);">Tambah Kategori Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="nama_kategori" class="form-control" placeholder="Masukkan Nama Kategori..." required maxlength="50">
                        <button class="btn btn-primary px-4 fw-bold" type="submit">
                            <i class="fas fa-plus me-1"></i> Tambah
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold" style="color: var(--primary-color);">Daftar Kategori</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Nama Kategori</th>
                            <th>Dibuat Pada</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td class="ps-4">{{ $category->id }}</td>
                                <td class="fw-bold">{{ $category->nama_kategori }}</td>
                                <td class="text-muted">{{ $category->created_at->format('d M Y') }}</td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                            <i class="fas fa-trash-alt me-1"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada kategori yang ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary text-decoration-none">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
