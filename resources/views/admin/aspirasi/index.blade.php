@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <style>
        .card-custom { border-radius: 20px; box-shadow: 0 10px 30px rgba(244, 114, 182, 0.1); border: none; background-color: white; overflow: hidden; }
        .card-header-pink { background-color: #fce7f3; color: #d63384; font-weight: 700; border: none; padding: 20px; }
        .table-custom thead th { background-color: #fdf2f8; color: #d63384; border-bottom: 2px solid #fce7f3; text-transform: uppercase; font-size: 0.8rem; padding: 15px; }
        .table-custom tbody td { padding: 15px; vertical-align: middle; color: #555; border-bottom: 1px solid #fdf2f8; }
        .badge-status { padding: 6px 15px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .status-menunggu { background-color: #fff3cd; color: #856404; }
        .status-diproses { background-color: #cfe2ff; color: #084298; }
        .status-selesai { background-color: #d1e7dd; color: #0f5132; }
        .btn-detail { background-color: white; border: 1.5px solid #f472b6; color: #f472b6; border-radius: 10px; transition: 0.3s; font-weight: 500; }
        .btn-detail:hover { background-color: #f472b6; color: white; }
    </style>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0" style="color: #d63384;">📂 Kelola Aspirasi</h3>
        <a href="{{ url()->previous() }}" class="btn btn-sm btn-light border-0 shadow-sm px-3 text-muted fw-bold">← Kembali</a>
    </div>

    <div class="card-custom">
        <div class="card-header-pink text-center">
            <h5 class="mb-0">Daftar Masukan & Aspirasi Siswa</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-custom text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th class="text-start">Siswa & Waktu</th> <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($aspirasis as $a)
                    <tr>
                        <td class="fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td class="text-start">
                            <div class="fw-bold text-dark">{{ $a->user->name ?? 'Anonim' }}</div>
                            <div class="small text-muted">
                                <i class="far fa-clock me-1 text-pink"></i> {{ $a->created_at->format('d/m/Y H:i') }}
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark border px-2 py-1">{{ $a->lokasi }}</span></td>
                        <td class="text-truncate" style="max-width: 200px;">{{ Str::limit($a->ket, 50) }}</td>
                        <td>
                            @php $status = strtolower($a->status); @endphp
                            <span class="badge-status status-{{ $status }}">
                                {{ ucfirst($status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.aspirasi.show', $a->id) }}" class="btn btn-sm btn-detail px-3">Detail</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
