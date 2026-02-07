@extends('layouts.admin')

@section('content')
<style>
    h3 { color: #d63384; font-weight: 600; }
    .card { border-radius: 15px; box-shadow: 0 8px 20px rgba(214, 51, 132, 0.15); border: none; }
    .text-peach { color: #f3a6b6 !important; }
</style>

<h3>💌 Detail Aspirasi Siswa</h3>

@if (session('success'))
    <div class="alert alert-success text-center">🌸 {{ session('success') }} 🌸</div>
@endif

<div class="card p-4">
    <div class="d-flex align-items-center mb-4">
        <div class="me-3 bg-fuchsia-100 p-3 rounded-circle" style="background: #fdf2f8;">
            <span style="font-size: 1.5rem;">👤</span>
        </div>
        <div>
            <h4 class="fw-bold mb-0 text-dark">{{ $aspirasi->user->name }}</h4>
            <small class="text-muted">
                <i class="far fa-calendar-alt text-peach me-1"></i> {{ $aspirasi->created_at->format('l, d F Y') }}
                <span class="mx-2 text-peach">|</span>
                <i class="far fa-clock text-peach me-1"></i> {{ $aspirasi->created_at->format('H:i') }} WIB
            </small>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <p class="mb-1"><b>Kategori:</b> {{ $aspirasi->kategori->nama }}</p>
            <p class="mb-1"><b>Lokasi:</b> <span class="badge bg-light text-dark border">{{ $aspirasi->lokasi }}</span></p>
        </div>
    </div>

    <div class="mb-4">
        <label class="fw-bold text-muted small">KELUHAN SISWA:</label>
        <div class="p-3 mt-1 bg-light rounded-3 shadow-sm" style="border-left: 4px solid #f3a6b6; font-style: italic;">
            "{{ $aspirasi->ket }}"
        </div>
    </div>

    <hr class="my-4">

    <form action="{{ route('admin.aspirasi.update', $aspirasi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="fw-bold mb-2">Update Status</label>
            <select name="status" class="form-select">
                <option value="menunggu" {{ trim(strtolower($aspirasi->status)) == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="diproses" {{ trim(strtolower($aspirasi->status)) == 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ trim(strtolower($aspirasi->status)) == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="fw-bold mb-2">Feedback Admin</label>
            <textarea name="feedback" rows="4" class="form-control" placeholder="Tulis feedback dengan sopan ya 💖">{{ $aspirasi->feedback }}</textarea>
        </div>

        <div class="row g-2 mt-4">
            <div class="col-md-9">
                <button type="submit" class="btn w-100 py-3 fw-bold shadow-sm"
                        style="background: linear-gradient(to right, #ff85a1 0%, #f3a6b6 100%); color: white; border: none; border-radius: 15px;">
                    💾 Simpan Feedback & Update Status
                </button>
            </div>
            <div class="col-md-3">
                <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-light w-100 py-3 fw-bold shadow-sm" style="border-radius: 15px;">
                    ⬅️ Kembali
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
