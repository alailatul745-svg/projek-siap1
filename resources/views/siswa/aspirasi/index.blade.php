@extends('layouts.siswa')

@section('content')
<style>
    /* Style tabel pink kamu */
    .table thead { background-color: #f783ac; color: white; }
    .card-table { border-radius: 18px; box-shadow: 0 10px 25px rgba(214, 51, 132, 0.1); border: none; }
    .btn-pink { background-color: #d63384; color: white; }
    .btn-pink:hover { background-color: #c22575; color: white; }
    .badge-menunggu { background-color: #f06595; }
    .badge-diproses { background-color: #cc5de8; }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold" style="color: #d63384;">📝 Aspirasi Saya</h3>
        <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-pink rounded-pill px-4 shadow-sm">
            ➕ Buat Aspirasi
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success text-center shadow-sm">
            🌸 {{ session('success') }} 🌸
        </div>
    @endif

    <div class="card card-table p-3">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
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
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $a->kategori->nama ?? '-' }}</td>
                        <td>{{ $a->lokasi }}</td>
                        <td class="text-center">{{ $a->created_at->format('d-m-Y') }}</td>
                        <td class="text-center">
                            @php
                                $status = strtolower(trim($a->status));
                                $bg = '';
                                $color = '';

                                if($status == 'menunggu') {
                                    $bg = '#fef3c7'; // Kuning Pastel Soft
                                    $color = '#92400e';
                                } elseif($status == 'diproses') {
                                    $bg = '#e0f2fe'; // Biru Pastel Soft
                                    $color = '#075985';
                                } else {
                                    // Jaga-jaga kalau ada status lain, warnanya netral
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
                                width: 100px !important;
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
                            <a href="{{ route('siswa.aspirasi.show', $a->id) }}" class="btn btn-sm btn-outline-danger px-3">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">💭 Belum ada aspirasi</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
