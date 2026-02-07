<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Buat Aspirasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fdf2f8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .card {
            border: none;
            border-radius: 20px; /* Lebih melengkung agar estetik */
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 600px;
        }

        .text-header {
            color: #d63384;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-label {
            font-weight: 500;
            color: #444;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid #dee2e6;
            padding: 12px 15px;
            background-color: #fff;
        }

        .form-control:focus {
            border-color: #d63384;
            box-shadow: 0 0 0 0.25rem rgba(214, 51, 132, 0.1);
        }

        /* Container Tombol di dalam Card */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-kirim {
            background-color: #d63384;
            border: none;
            color: white;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-kirim:hover {
            background-color: #b82a6f;
            transform: translateY(-2px);
        }

        .btn-kembali {
            background-color: #6c757d;
            border: none;
            color: white;
            border-radius: 12px;
            padding: 12px;
            font-weight: 500;
            width: 100%;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-kembali:hover {
            background-color: #5a6268;
            color: white;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-body p-4 p-md-5">

        <h3 class="text-header mb-4">📝 Buat Aspirasi</h3>

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('siswa.aspirasi.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Siswa</label>
                    <input type="text" class="form-control bg-light" value="{{ $user->name }}" readonly>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">NIS</label>
                    <input type="text" class="form-control bg-light" value="{{ $siswa->nis }}" readonly>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <input type="text" class="form-control bg-light" value="{{ $siswa->kelas }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="lokasi" class="form-control" placeholder="Lokasi kejadian" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Keluhan</label>
                <textarea name="ket" class="form-control" rows="4" placeholder="Jelaskan aspirasi Anda..." required>{{ old('ket') }}</textarea>
            </div>

            <div class="action-buttons">
                <button type="submit" class="btn-kirim">Kirim Aspirasi</button>
                <button type="button" onclick="history.back()" class="btn-kembali">← Kembali</button>
            </div>
        </form>

    </div>
</div>

</body>
</html>
