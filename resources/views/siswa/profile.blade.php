<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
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

        .card-profile {
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.05);
            background-color: white;
            width: 100%;
            max-width: 500px;
            overflow: hidden;
        }

        .profile-header {
            background-color: #d63384;
            padding: 30px;
            text-align: center;
            color: white;
        }

        .profile-avatar {
            width: 90px;
            height: 90px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .info-section {
            padding: 30px;
        }

        .info-box {
            margin-bottom: 20px;
        }

        .info-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #d63384;
            text-transform: uppercase;
            margin-bottom: 5px;
            display: block;
        }

        /* Input yang bisa diedit */
        .edit-input {
            background-color: white !important;
            border: 1px solid #eee !important;
            border-radius: 12px !important;
            padding: 12px 15px !important;
            color: #333 !important;
            font-weight: 500 !important;
            width: 100%;
        }

        .edit-input:focus {
            border-color: #d63384 !important;
            box-shadow: 0 0 0 0.2rem rgba(214, 51, 132, 0.1) !important;
            outline: none;
        }

        /* Input yang dikunci (NIS & KELAS) */
        .locked-input {
            background-color: #f8f9fa !important;
            border: 1px solid #eee !important;
            border-radius: 12px !important;
            padding: 12px 15px !important;
            color: #888 !important;
            cursor: not-allowed;
            width: 100%;
        }

        .btn-pink-save {
            background-color: #d63384;
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px;
            width: 100%;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-pink-save:hover {
            background-color: #c22575;
            transform: translateY(-2px);
        }

        .btn-back-custom {
            background-color: #6c757d;
            color: white !important;
            border: none;
            border-radius: 12px;
            padding: 12px;
            width: 100%;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="card-profile">
    <div class="profile-header">
        <div class="profile-avatar">👤</div>
        <h4 class="mb-0 fw-bold">Profil Siswa</h4>
        <small style="opacity: 0.8;">Data Terdaftar di Sistem</small>
    </div>

    <div class="info-section">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-3 text-center" style="border-radius: 12px; background-color: #d1e7dd; color: #0f5132; font-size: 0.85rem;">
                🌸 {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('siswa.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="info-box">
                <span class="info-label">Nama Lengkap</span>
                <input type="text" name="name" class="edit-input" value="{{ $user->name }}">
            </div>

            <div class="row">
                <div class="col-6 info-box">
                    <span class="info-label">NIS</span>
                    <input type="text" class="locked-input" value="{{ $siswa->nis ?? '-' }}" readonly>
                </div>
                <div class="col-6 info-box">
                    <span class="info-label">Kelas</span>
                    <input type="text" class="locked-input" value="{{ $siswa->kelas ?? '-' }}" readonly>
                </div>
            </div>

            <div class="info-box">
                <span class="info-label">Email Aktif</span>
                <input type="email" name="email" class="edit-input" value="{{ $user->email }}">
            </div>

            <hr class="my-4" style="opacity: 0.1;">

            <button type="submit" class="btn-pink-save mb-2">
                💾 Simpan Perubahan
            </button>

            <a href="javascript:history.back()" class="btn-back-custom">
                ← Kembali
            </a>
        </form>
    </div>
</div>

</body>
</html>
