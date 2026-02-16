@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header text-center py-4" style="background-color: var(--primary-color); color: var(--secondary-color);">
                <h3 class="mb-0 fw-bold" style="font-family: 'Amiri', serif;">Login Akun</h3>
            </div>
            <div class="card-body p-4">
                @if(session('error'))
                    <div class="alert alert-danger rounded-3">
                        {{ session('error') }}
                    </div>
                @endif
                
                @if(session('success'))
                    <div class="alert alert-success rounded-3">
                        {{ session('success') }}
                    </div>
                @endif
                
                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold">Email Address</label>
                        <input type="email" name="email" class="form-control rounded-pill px-3" required placeholder="name@example.com">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control rounded-pill px-3" required placeholder="******">
                    </div>
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary rounded-pill py-2 fw-bold" style="font-size: 1.1rem;">Masuk</button>
                    </div>
                    <div class="text-center">
                        <p class="mb-0 text-muted">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: var(--primary-color);">Daftar disini</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
