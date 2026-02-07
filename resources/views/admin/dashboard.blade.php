@extends('layouts.admin')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid py-4">

    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm"
                 style="border-radius: 25px;
                        background: linear-gradient(to right, #ff85a1 0%, #f3a6b6 40%, #fff7fa 100%);
                        overflow: hidden;">
                <div class="row g-0 align-items-center">
                    <div class="col-md-8 p-4">
                        <h2 class="fw-bold text-white mb-1">👋 Selamat Datang, Admin!</h2>
                        <p class="text-white opacity-75 mb-0 small">Kelola suara siswa dengan penuh semangat hari ini! 🍑✨</p>
                    </div>
                    <div class="col-md-4 p-4 text-end">
                        <div class="pe-3">
                            <h2 class="fw-bold mb-0 text-peach" id="clock" style="letter-spacing: 2px; font-size: 2.5rem;">00:00:00</h2>
                            <p class="text-muted mb-0 small fw-bold">{{ date('l, d F Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; background: #fff;">
                <div class="card-body p-4 text-center">
                    <div class="icon-shape bg-primary-soft mb-3"><span style="font-size: 2.5rem;">📊</span></div>
                    <h6 class="text-muted fw-bold small">Total Aspirasi</h6>
                    <h2 class="fw-bold text-dark mb-0">{{ $total }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; background: #fff;">
                <div class="card-body p-4 text-center border-bottom border-warning border-5">
                    <div class="icon-shape bg-warning-soft mb-3"><span style="font-size: 2.5rem;">⏳</span></div>
                    <h6 class="text-warning fw-bold small uppercase">Menunggu</h6>
                    <h2 class="fw-bold text-warning mb-0">{{ $menunggu }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; background: #fff;">
                <div class="card-body p-4 text-center border-bottom border-info border-5">
                    <div class="icon-shape bg-info-soft mb-3"><span style="font-size: 2.5rem;">⚙️</span></div>
                    <h6 class="text-info fw-bold small">Diproses</h6>
                    <h2 class="fw-bold text-info mb-0">{{ $diproses }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 20px; background: #fff;">
                <div class="card-body p-4 text-center border-bottom border-success border-5">
                    <div class="icon-shape bg-success-soft mb-3"><span style="font-size: 2.5rem;">✅</span></div>
                    <h6 class="text-success fw-bold small">Selesai</h6>
                    <h2 class="fw-bold text-success mb-0">{{ $selesai }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-4"><i class="fas fa-bolt me-2 text-peach"></i>Aspirasi Terbaru</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr class="text-muted small">
                                    <th class="ps-0">SISWA & KATEGORI</th>
                                    <th class="text-center">TANGGAL</th>
                                    <th class="text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAspirasi as $ra)
                                <tr>
                                    <td class="ps-0 py-3">
                                        <div class="fw-bold text-dark">{{ $ra->user->name }}</div>
                                        <small class="badge bg-peach-soft text-peach">{{ $ra->kategori->nama }}</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="text-dark small fw-bold">{{ $ra->created_at->format('d M Y') }}</div>
                                        <small class="text-muted" style="font-size: 10px;">{{ $ra->created_at->format('H:i') }} WIB</small>
                                    </td>
                                    <td class="text-end pe-0">
                                        <a href="{{ route('admin.aspirasi.show', $ra->id) }}"
                                           class="btn btn-sm btn-peach rounded-pill px-4 shadow-sm"
                                           style="font-size: 11px;">Detail</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-4"><i class="fas fa-chart-line me-2 text-peach"></i>Tren Aspirasi Masuk (Minggu Ini)</h6>
                    <canvas id="trendChart" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .text-peach { color: #f3a6b6 !important; }
    .bg-peach-soft { background-color: #f3a6b622 !important; color: #f3a6b6; }
    .bg-warning-soft { background-color: #fff3cd !important; }
    .bg-info-soft { background-color: #cff4fc !important; }
    .bg-success-soft { background-color: #d1e7dd !important; }
    .bg-primary-soft { background-color: #e2e3ff !important; }

    .btn-peach { background: #f3a6b6; color: white; border: none; }
    .btn-peach:hover { background: #ff85a1; color: white; }

    .card { transition: all 0.3s ease-in-out; }
    .card:hover { transform: translateY(-3px); }
</style>

<script>
    function updateClock() {
        const now = new Date();
        const timeString = now.getHours().toString().padStart(2, '0') + ':' +
                           now.getMinutes().toString().padStart(2, '0') + ':' +
                           now.getSeconds().toString().padStart(2, '0');
        document.getElementById('clock').textContent = timeString;
    }
    setInterval(updateClock, 1000);
    updateClock();

    const ctxTrend = document.getElementById('trendChart').getContext('2d');
    new Chart(ctxTrend, {
        type: 'line',
        data: {
            labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            datasets: [{
                label: 'Aspirasi',
                data: [5, 12, 8, 15, 10, 4, 9],
                borderColor: '#f3a6b6',
                backgroundColor: 'rgba(243, 166, 182, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#f3a6b6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f8f9fa' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>

<div class="col-12 mt-4">
            <div class="card border-0 shadow-sm"
                 style="border-radius: 20px; background: #fff7fa; border: 1px dashed #f3a6b6 !important;">
                <div class="card-body p-4 text-center">
                    <div class="mb-2" style="font-size: 1.5rem;">✨</div>
                    <h5 class="fw-bold text-dark mb-1">"Suara Siswa adalah Kunci Kemajuan Sekolah"</h5>
                    <p class="text-muted small mb-0">
                        Terima kasih sudah mengelola aspirasi dengan hati hari ini, Admin! <br>
                        Jangan lupa istirahat dan tetap semangat ya! 🌸💖
                    </p>
                </div>
            </div>
        </div>
@endsection
