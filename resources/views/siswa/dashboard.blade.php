@extends('layouts.siswa')

@section('content')
<style>
    .card {
        border: none;
        border-radius: 20px;
        transition: transform 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
    }
    .welcome-banner {
        background: linear-gradient(135deg, #f472b6 0%, #db2777 100%);
        color: white;
        border-radius: 25px;
    }

    /* INI KUNCIANYA, LAA. Kita paksa selektornya sampai ke dalam tabel */
    .table tbody tr td .kapsul-status {
        color: #ffffff !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        text-align: center !important;
        width: 100px !important;
        padding: 6px 0 !important;
        border-radius: 50px !important;
        display: inline-block !important;
        font-size: 10px !important;
    }

    /* Kita kasih warna spesifik per class */
    .bg-menunggu { background-color: #FFB800 !important; }
    .bg-diproses { background-color: #00A3FF !important; }
    .bg-selesai { background-color: #00C853 !important; }

    .table thead th {
        background-color: #fdf2f8;
        color: #db2777;
        border: none;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }
</style>

<div class="container py-3">
    {{-- 1. BANNER UTAMA --}}
    <div class="card welcome-banner shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="fw-bold">Halo, {{ auth()->user()->name ?? 'Lailaa' }}! 👋</h2>
                    <p class="fs-5 opacity-90">Suaramu adalah langkah awal perubahan sekolah kita. Yuk, sampaikan aspirasimu!</p>
                    <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-light fw-bold px-4 py-2 mt-2" style="color: #db2777; border-radius: 12px;">
                        ✍️ Kirim Aspirasi Baru
                    </a>
                </div>
                <div class="col-md-4 d-none d-md-block text-end">
                    <span style="font-size: 80px;">🌸</span>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. STATISTIK --}}
    <div class="row g-3 mb-4 text-center">
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body py-3">
                    <small class="text-muted d-block mb-1 fw-bold">TOTAL</small>
                    <h3 class="fw-bold mb-0" style="color: #f472b6">{{ $total }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body py-3">
                    <small class="text-muted d-block mb-1 fw-bold">MENUNGGU</small>
                    <h3 class="fw-bold mb-0" style="color: #fbbf24">{{ $menunggu }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body py-3">
                    <small class="text-muted d-block mb-1 fw-bold">DIPROSES</small>
                    <h3 class="fw-bold mb-0" style="color: #38bdf8">{{ $diproses }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body py-3">
                    <small class="text-muted d-block mb-1 fw-bold">SELESAI</small>
                    <h3 class="fw-bold mb-0" style="color: #34d399">{{ $selesai }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. TABEL ASPIRASI (FULL WIDTH) --}}
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">🕒 Aktivitas Terbarumu</h5>
            <a href="{{ route('siswa.aspirasi.index') }}" class="text-decoration-none small fw-bold" style="color: #db2777;">Lihat Semua →</a>
        </div>
        <div class="card-body px-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Aspirasi</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Status</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($aspirasiTerbaru as $at)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark">{{ Str::limit($at->ket, 70) }}</div>
                                <small class="text-muted">Kategori: {{ $at->kategori->nama ?? 'Umum' }}</small>
                            </td>
                            <td class="text-center">
                                <small class="text-muted text-nowrap">{{ $at->created_at->format('d M Y') }}</small>
                            </td>
                            <td class="text-center">
                                @php
                                    $status = strtolower($at->status);
                                    $bg = '';
                                    $color = '';

                                    if($status == 'menunggu') {
                                        $bg = '#fef3c7'; // Kuning Pastel Soft
                                        $color = '#92400e';
                                    } elseif($status == 'diproses') {
                                        $bg = '#e0f2fe'; // Biru Pastel Soft
                                        $color = '#075985';
                                    } elseif($status == 'selesai') {
                                        $bg = '#dcfce7'; // Hijau Pastel Soft
                                        $color = '#166534';
                                    } else {
                                        $bg = '#f3f4f6'; // Abu-abu Soft
                                        $color = '#374151';
                                    }
                                @endphp

                                <div style="
                                    background-color: {{ $bg }} !important;
                                    color: {{ $color }} !important;
                                    font-weight: 700 !important;
                                    text-transform: uppercase !important;
                                    text-align: center !important;
                                    width: 100px !important;
                                    padding: 6px 0 !important;
                                    border-radius: 12px !important; /* Agak kotak dikit biar modern */
                                    display: inline-block !important;
                                    font-size: 10px !important;
                                    letter-spacing: 0.5px !important;
                                ">
                                    {{ $at->status }}
                                </div>
                            </td>
                            <td class="text-center pe-4">
                                <a href="{{ route('siswa.aspirasi.show', $at->id) }}" class="btn btn-sm fw-bold px-3 shadow-sm" style="background-color: #fdf2f8; color: #db2777; border-radius: 8px; border: 1px solid #f9a8d4;">
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Belum ada aspirasi yang dikirim.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- 4. INFORMASI & TIPS --}}
    <div class="row g-3">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="fw-bold mb-3" style="color: #db2777;">ℹ️ Informasi Sistem</h6>
                    <ul class="small text-muted mb-0">
                        <li>Aspirasi dicek berkala oleh admin sekolah.</li>
                        <li>Status akan berubah otomatis saat ditanggapi.</li>
                        <li>Klik <b>Detail</b> untuk melihat balasan admin.</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100" style="background-color: #fff9db;">
                <div class="card-body">
                    <h6 class="fw-bold mb-3 text-dark">💡 Tips Menulis</h6>
                    <ul class="small text-dark mb-0 opacity-75">
                        <li>Gunakan bahasa yang sopan dan jelas ya, Lailaa.</li>
                        <li>Sertakan lokasi kejadian secara detail agar mudah dicek.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center py-5">
        <p class="fst-italic mb-1 text-muted">“Aspirasi kecil hari ini bisa membawa perubahan besar.”</p>
        <small class="text-muted">— Sistem Aspirasi Sekolah ✨</small>
    </div>
</div>
@endsection
