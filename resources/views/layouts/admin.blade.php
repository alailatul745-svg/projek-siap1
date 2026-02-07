<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff7fb;
            overflow-x: hidden;
        }

        /* Sidebar Styling - Menggunakan gradasi pink sesuai SS */
        #sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #f472b6, #f9a8d4);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
        }

        #sidebar.active {
            margin-left: -250px;
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
        }

        .sidebar-header h4 {
            font-weight: 700;
            letter-spacing: 2px;
            margin: 0;
            color: white;
        }

        .sidebar-menu a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            margin: 8px 15px;
            border-radius: 12px;
            transition: 0.3s;
            font-size: 0.95rem;
        }

        /* Style untuk menu yang sedang aktif */
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.4); /* Sedikit lebih terang biar kontras */
            font-weight: 600;
            border-left: 5px solid white; /* Garis putih tegas di kiri */
            margin-left: 10px; /* Kasih jarak dikit biar gak nempel tembok sidebar */
            border-radius: 12px 0 0 12px; /* Melengkung di kiri saja biar estetik */
        }

        .sidebar-menu a:hover {
            background: rgba(255, 255, 255, 0.2);
            padding-left: 25px;
            transition: 0.3s;
        }

        /* Content Area */
        #content {
            width: 100%;
            min-height: 100vh;
            background-color: #fdf2f8;
            transition: all 0.3s;
        }

        /* Top Navbar */
        .navbar-custom {
            background-color: white;
            padding: 15px 25px;
            border-bottom: 1px solid #fce7f3;
        }

        .btn-toggle {
            background-color: #f472b6;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 5px 12px;
            transition: 0.3s;
        }

        .btn-toggle:hover {
            background-color: #db2777;
        }

        /* Avatar & Dropdown */
        .avatar-admin {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: 2px solid #f472b6;
        }

        .dropdown-menu {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>

<div class="d-flex">
    <nav id="sidebar">
        <div class="sidebar-header">
            <h4>ADMIN</h4>
        </div>

        <div class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}"
            class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            🏠 Dashboard
            </a>

            <a href="{{ route('admin.aspirasi.index') }}"
            class="{{ request()->routeIs('admin.aspirasi.index') || request()->routeIs('admin.aspirasi.show') ? 'active' : '' }}">
            📂 Kelola Aspirasi
            </a>

            <a href="{{ route('admin.kategori.index') }}"
            class="{{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
            🏷️ Kategori
            </a>

            <a href="{{ route('admin.aspirasi.histori') }}"
            class="{{ request()->routeIs('admin.aspirasi.histori') ? 'active' : '' }}">
            📜 Histori Aspirasi
            </a>
        </div>
    </nav>

    <div id="content">
        <nav class="navbar navbar-expand navbar-custom shadow-sm">
            <div class="container-fluid">
                <button type="button" id="sidebarCollapse" class="btn-toggle">
                    ☰
                </button>

                <div class="ms-auto">
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                            <span class="me-2 d-none d-md-inline fw-bold">Admin System</span>
                            <img src="https://ui-avatars.com/api/?name=Admin&background=f472b6&color=fff" class="avatar-admin">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.profile') }}">
                                    👤 My Profile
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">🚪 Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <div class="p-4">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const sidebar = document.getElementById('sidebar');
        const sidebarCollapse = document.getElementById('sidebarCollapse');

        sidebarCollapse.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    });
</script>

</body>
</html>
