<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | Aspirasi Siswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f9c5d1 0%, #fdecef 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        /* Dekorasi Lingkaran biar gak sepi */
        body::before, body::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            z-index: -1;
        }
        body::before { top: -100px; left: -100px; }
        body::after { bottom: -100px; right: -100px; }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 15px 35px rgba(243, 166, 182, 0.3);
            overflow: hidden;
            transition: 0.3s;
        }

        .login-header {
            background-color: #f3a6b6;
            padding: 30px;
            text-align: center;
            color: white;
        }

        .login-header i {
            font-size: 50px;
            margin-bottom: 10px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #f9c5d1;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25 red rgba(243, 166, 182, 0.25);
            border-color: #f3a6b6;
        }

        .btn-login {
            background-color: #f3a6b6;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            color: white;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #e092a2;
            transform: translateY(-2px);
            color: white;
        }

        .text-peach { color: #f3a6b6; }
    </style>
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">

                <div class="login-card">
                    <div class="login-header">
                        <i class="fas fa-user-graduate"></i>
                        <h4 class="fw-bold mb-0 text-white">E-Aspirasi</h4>
                        <small>Suaramu, Perubahan Sekolahmu 🍑</small>
                    </div>

                    <div class="card-body p-4">
                         @if (session('error'))
                            <div class="alert alert-danger py-2 small text-center">
                                <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                            </div>
                        @endif

                        <form method="POST" action="login">
                            @csrf

                            <div class="mb-3">
                                <label class="small fw-bold text-muted mb-1">Email Siswa / Admin</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-peach">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input type="email" name="email"
                                        class="form-control border-start-0"
                                        placeholder="nama@sekolah.com"
                                        required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="small fw-bold text-muted mb-1">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0 text-peach">
                                        <i class="fas fa-lock"></i>
                                    </span>
                                    <input type="password" name="password"
                                        class="form-control border-start-0"
                                        placeholder="••••••••"
                                        required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-login w-100 mb-3 shadow-sm">
                                Masuk Sekarang <i class="fas fa-arrow-right ms-2"></i>
                            </button>

                            <p class="text-center small text-muted">
                                Belum punya akun? <a href="#" class="text-peach fw-bold text-decoration-none">Daftar di sini</a>
                            </p>
                        </form>
                    </div>
                </div>

                <p class="text-center mt-4 text-muted small">
                    &copy; 2026 E-Aspirasi Siswa v1.0
                </p>

            </div>
        </div>
    </div>

</body>
</html>
