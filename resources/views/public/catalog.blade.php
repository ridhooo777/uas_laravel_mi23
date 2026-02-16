@extends('layouts.app')

@section('content')
<div class="row mb-5">
    <div class="col-12 text-center py-5 rounded-3" style="background: linear-gradient(135deg, var(--primary-color), #2c6e5b); color: white;">
        <h1 class="display-4 fw-bold">Pusat Oleh-Oleh Haji & Umroh</h1>
        <p class="lead">Menyediakan berbagai macam kebutuhan dan buah tangan dari Tanah Suci</p>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-4 d-flex justify-content-between align-items-center">
        <h2 style="color: var(--primary-color); border-bottom: 3px solid var(--secondary-color); display: inline-block; padding-bottom: 5px;">
            Katalog Produk
        </h2>
    </div>

    @forelse($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm hover-card">
                <div class="position-relative overflow-hidden" style="height: 250px;">
                    @if($product->gambar)
                        <img src="{{ asset('storage/' . $product->gambar) }}" class="card-img-top w-100 h-100 object-fit-cover" alt="{{ $product->nama_produk }}">
                    @else
                        <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center text-secondary">
                            <i class="fas fa-image fa-3x"></i>
                        </div>
                    @endif
                    <div class="position-absolute top-0 end-0 bg-warning text-dark px-3 py-1 m-2 rounded-pill fw-bold shadow-sm" style="font-family: 'Amiri', serif;">
                        Terlaris
                    </div>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold text-dark" style="font-family: 'Amiri', serif; font-size: 1.4rem;">{{ $product->nama_produk }}</h5>
                    <p class="card-text text-muted flex-grow-1" style="font-size: 0.95rem;">{{ Str::limit($product->deskripsi_produk, 100) }}</p>
                    <a href="#" class="btn btn-outline-success w-100 mt-3 rounded-pill">Lihat Detail</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center py-4 rounded-3 border-0 shadow-sm">
                <h4>Belum ada produk tersedia saat ini.</h4>
                <p>Silakan kunjungi kami lagi nanti.</p>
            </div>
        </div>
    @endforelse
</div>

<style>
    .hover-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .object-fit-cover {
        object-fit: cover;
    }
</style>
@endsection
