@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body p-4">
            <h4 class="fw-bold" style="color: #db2777;">📁 Kelola Kategori</h4>
            <p class="text-muted">Tambah atau hapus kategori yang bisa dipilih oleh siswa.</p>

            <form action="{{ route('admin.kategori.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-8">
                    <input type="text" name="nama" class="form-control" placeholder="Tulis nama kategori baru (contoh: Sarpras, Lingkungan)..." required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100 fw-bold" style="background-color: #db2777; border: none;">
                        + Tambah Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #fdf2f8;">
                        <tr>
                            <th class="ps-4 py-3">No</th>
                            <th>Nama Kategori</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategori as $k)
                        <tr>
                            <td class="ps-4">{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ $k->nama }}</td>
                            <td class="text-center">
                                <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
