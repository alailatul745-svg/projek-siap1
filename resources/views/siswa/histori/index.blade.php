@extends('layouts.siswa')

@section('content')
<style>
    /* Style khusus histori */
    h4 {
        color: #ec4899;
        font-weight: 600;
    }
    .card-histori {
        border-radius: 16px;
        border: none;
        box-shadow: 0 12px 28px rgba(236,72,153,.15);
        background: white;
    }
    .table thead {
        background-color: #f9a8d4;
        color: white;
    }
    .table tbody tr:hover {
        background-color: #ffe4ec;
    }
    .btn-detail {
        background-color: #ec4899;
        color: white;
        border: none;
        border-radius: 8px;
    }
    .btn-detail:hover {
        background-color: #db2777;
        color: white;
    }
</style>

<div class="container py-4">
    <h4 class="mb-4">📜 Histori Aspirasi Saya</h4>

    <div class="card card-histori p-3">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($aspirasis as $a)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td class="fw-medium">{{ $a->kategori->nama ?? '-' }}</td>
                        <td>{{ $a->lokasi }}</td>
                        <td class="text-center">
                            <small class="text-muted">{{ $a->created_at->format('d-m-Y') }}</small>
                        </td>
                        <td class="text-center">
                            @php
                                $status = strtolower(trim($a->status));
                                $bg = '';
                                $color = '';

                                if($status == 'menunggu') {
                                    $bg = '#fef3c7'; // Kuning Pastel
                                    $color = '#92400e';
                                } elseif($status == 'diproses') {
                                    $bg = '#e0f2fe'; // Biru Pastel
                                    $color = '#075985';
                                } elseif($status == 'selesai') {
                                    $bg = '#dcfce7'; // Hijau Pastel
                                    $color = '#166534';
                                } else {
                                    $bg = '#f3f4f6';
                                    $color = '#374151';
                                }
                            @endphp

                            <div style="
                                background-color: {{ $bg }} !important;
                                color: {{ $color }} !important;
                                font-weight: 700 !important;
                                text-transform: uppercase !important;
                                text-align: center !important;
                                width: 95px !important;
                                padding: 6px 0 !important;
                                border-radius: 12px !important;
                                display: inline-block !important;
                                font-size: 10px !important;
                                letter-spacing: 0.5px !important;
                            ">
                                {{ $status }}
                            </div>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('siswa.aspirasi.show', $a->id) }}" class="btn btn-sm btn-detail px-3 shadow-sm">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            💭 Belum ada riwayat aspirasi.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('siswa.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">
            ⬅ Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
