@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h2>Dashboard Admin</h2>
        <p>Selamat datang, {{ Auth::user()->name }}!</p>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card text-white h-100 shadow-sm" style="background-color: var(--primary-color);">
            <div class="card-body position-relative">
                <h5 class="card-title">Total Produk</h5>
                <h2 class="card-text display-4 fw-bold">{{ $productCount }}</h2>
                <a href="{{ route('admin.products') }}" class="stretched-link text-white text-decoration-none">Lihat Detail <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card text-white h-100 shadow-sm" style="background-color: #2c6e5b;">
            <div class="card-body position-relative">
                <h5 class="card-title">Total Kategori</h5>
                <h2 class="card-text display-4 fw-bold">{{ $categoryCount }}</h2>
                <a href="{{ route('categories.index') }}" class="stretched-link text-white text-decoration-none">Kelola Kategori <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-4">
        <div class="card text-dark h-100 shadow-sm" style="background-color: var(--secondary-color);">
            <div class="card-body position-relative">
                <h5 class="card-title">Total User</h5>
                <h2 class="card-text display-4 fw-bold">{{ $userCount }}</h2>
                <a href="{{ route('admin.users') }}" class="stretched-link text-dark text-decoration-none">Lihat Detail <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>
</div>
@endsection
