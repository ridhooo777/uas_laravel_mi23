@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header text-center py-4" style="background-color: var(--primary-color); color: var(--secondary-color);">
                <h3 class="mb-0 fw-bold" style="font-family: 'Amiri', serif;">Daftar Akun Baru</h3>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('register.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control rounded-pill px-3" required placeholder="Nama Anda">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control rounded-pill px-3" required placeholder="name@example.com">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control rounded-pill px-3" required placeholder="Minimal 6 karakter">
                    </div>
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary rounded-pill py-2 fw-bold" style="font-size: 1.1rem;">Daftar</button>
                    </div>
                    <div class="text-center">
                        <p class="mb-0 text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: var(--primary-color);">Login disini</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
