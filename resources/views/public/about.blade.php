@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-header text-center py-4" style="background-color: var(--primary-color); color: var(--secondary-color);">
                <h2 class="mb-0 fw-bold">Tentang Saya</h2>
                <p class="mb-0 text-white-50">Pengembang Aplikasi</p>
            </div>
            <div class="card-body p-5">
                <div class="row align-items-center">
                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 150px; height: 150px;">
                            <span class="display-1 text-secondary">👤</span>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <h4 class="mb-3" style="color: var(--primary-color);">Data Mahasiswa</h4>
                        <table class="table table-borderless">
                            <tr>
                                <th class="ps-0 text-muted" style="width: 120px;">NIM</th>
                                <td class="fw-bold fs-5">2357401024</td>
                            </tr>
                            <tr>
                                <th class="ps-0 text-muted">Nama</th>
                                <td class="fw-bold fs-5">Ridodudin</td>
                            </tr>
                            <tr>
                                <th class="ps-0 text-muted">Kelas</th>
                                <td class="fw-bold fs-5">MI 23</td>
                            </tr>
                            <tr>
                                <th class="ps-0 text-muted">Github</th>
                                <td>
                                    <a href="https://github.com/ridhooo777/uas_laravel_mi23.git" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                        <i class="fab fa-github me-1"></i> Kunjungi Profil
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-light text-center py-3 border-top-0">
                <small class="text-muted">Dibuat untuk memenuhi tugas UAS Mata Kuliah PHP Framework</small>
            </div>
        </div>
    </div>
</div>
@endsection
