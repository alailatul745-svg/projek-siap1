@extends('layouts.admin')

@section('content')

<style>
    h3 {
        color: #d63384;
        font-weight: 600;
    }

    .table thead {
        background-color: #f783ac;
        color: white;
    }

    .table tbody tr:hover {
        background-color: #ffe3ec;
    }

    .badge-menunggu {
        background-color: #f06595;
    }

    .badge-diproses {
        background-color: #cc5de8;
    }

    .badge-selesai {
        background-color: #d63384;
    }

    .card {
        border-radius: 12px;
        box-shadow: 0 8px 20px rgba(214, 51, 132, 0.15);
    }
</style>

<h3 class="mb-3">
    📜 Histori Aspirasi
</h3>

<div class="card">
    <div class="card-body">

        <table class="table table-bordered table-hover">
            <thead class="text-center">
                <tr>
                    <th>No</th>
                    <th>Siswa</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($aspirasis as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td>{{ $item->kategori->nama ?? '-' }}</td>
                    <td>{{ $item->lokasi }}</td>

                   <td class="text-center">
                        @if ($item->status == 'menunggu')
                            <span class="badge bg-warning text-dark">Menunggu</span>
                        @elseif ($item->status == 'diproses')
                            <span class="badge bg-info text-dark">Diproses</span>
                        @else
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.aspirasi.show', $item->id) }}"
                           class="btn btn-sm btn-primary">
                            Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</div>

@endsection
