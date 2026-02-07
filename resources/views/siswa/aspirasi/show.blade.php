<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Aspirasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff0f6;
        }

        h3 {
            color: #d63384;
            font-weight: 600;
        }

        .card {
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(214, 51, 132, 0.18);
        }

        .label {
            font-weight: 500;
            color: #c22575;
        }

        .value {
            margin-bottom: 12px;
        }

        .badge-menunggu {
            background-color: #f06595;
        }

        .badge-diproses {
            background-color: #cc5de8;
        }

        .badge-selesai {
            background-color: #51cf66;
        }

        .btn-pink {
            background-color: #d63384;
            color: white;
        }

        .btn-pink:hover {
            background-color: #c22575;
            color: white;
        }
    </style>
</head>
<body>

<div class="container-fluid px-5 py-4">
    <h3 class="mb-4">💗 Detail Aspirasi</h3>

    <div class="card p-4">
        <div class="row">
            <div class="col-md-6">
                <div class="value">
                    <span class="label">Kategori:</span><br>
                    {{ $aspirasi->kategori->nama ?? '-' }}
                </div>

                <div class="value">
                    <span class="label">Lokasi:</span><br>
                    {{ $aspirasi->lokasi }}
                </div>

                <div class="value">
                    <span class="label">Tanggal Kirim:</span><br>
                    {{ $aspirasi->created_at->format('d-m-Y') }}
                </div>

                @php
                    $status = strtolower(trim($aspirasi->status));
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

                <span class="label">Status:</span><br>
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
                    margin-top: 5px;
                ">
                    {{ $status }}
                </div>

            <div class="col-md-6">
                <div class="value">
                    <span class="label">Isi Aspirasi:</span>
                    <div class="border rounded p-3 bg-light">
                        {{ $aspirasi->ket }}
                    </div>
                </div>

                <div class="value">
                    <span class="label">Feedback Admin:</span>
                    <div class="border rounded p-3 bg-white">
                        {{ $aspirasi->feedback ?? 'Belum ada feedback 💌' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                ← Kembali
            </a>
        </div>
    </div>
</div>

</body>
</html>
