@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h3 class="fw-bold mb-4" style="color: #d63384;">👤 Profil Admin</h3>

    <div class="card border-0 shadow-sm" style="border-radius: 20px; background: white;">
        <div class="card-body p-5 text-center">
            <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=f472b6&color=fff&size=128"
                 class="rounded-circle mb-3 shadow-sm" style="border: 5px solid #fdf2f8;">

            <h4 class="fw-bold text-dark">{{ $user->name }}</h4>
            <p class="text-muted mb-4">{{ $user->email }}</p>

            <div class="badge px-4 py-2 rounded-pill" style="background-color: #fce7f3; color: #d63384; font-weight: 600;">
                ✨ Administrator System
            </div>

            <hr class="my-5" style="opacity: 0.1;">

            <div class="row text-start justify-content-center">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="small fw-bold text-muted text-uppercase">Username</label>
                        <p class="border-bottom pb-2 fw-medium">{{ $user->username ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted text-uppercase">Tanggal Terdaftar</label>
                        <p class="border-bottom pb-2 fw-medium">{{ $user->created_at->format('d F Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
