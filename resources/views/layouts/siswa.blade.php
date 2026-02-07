<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Siswa')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff7fb;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #f472b6, #f9a8d4);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
        }

        /* Kondisi Sidebar saat ditutup */
        #sidebar.active {
            margin-left: -250px;
        }

        .sidebar-header {
            padding: 20px;
            text-align: center;
        }

        .sidebar-header h5 {
            font-weight: 600;
            letter-spacing: 1px;
            margin: 0;
        }

        .sidebar-menu a {
        color: white;
        text-decoration: none;
        display: block;
        padding: 12px 20px;
        margin: 8px 15px;
        border-radius: 12px;
        transition: 0.3s;
    }

        .sidebar-menu a.active {
        background: rgba(255, 255, 255, 0.3); /* Putih transparan cantik */
        font-weight: 600;
        border-left: 5px solid white; /* Garis putih di kiri */
        padding-left: 25px; /* Geser dikit biar manis */
    }

        .sidebar-menu a:hover {
        background: rgba(255, 255, 255, 0.2);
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
        }

        .btn-toggle:hover {
            background-color: #db2777;
            color: white;
        }

        /* Profile Dropdown */
        .profile-dropdown .dropdown-toggle {
            color: #444;
            font-weight: 500;
            text-decoration: none;
        }

        .profile-dropdown .dropdown-toggle:after {
            display: none; /* Hilangkan panah default */
        }

        .avatar-nav {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #f472b6;
        }

        .dropdown-menu {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 10px;
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 8px 15px;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <nav id="sidebar">
        <div class="sidebar-header">
            <h5>PENGADUAN SEKOLAH</h5>
        </div>

        <div class="sidebar-menu">
            <a href="{{ route('siswa.dashboard') }}"
            class="{{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
            🏠 Dashboard
            </a>

            <a href="{{ route('siswa.aspirasi.index') }}"
            class="{{ request()->routeIs('siswa.aspirasi.index') || request()->routeIs('siswa.aspirasi.show') ? 'active' : '' }}">
            📝 Aspirasi Saya
            </a>

            <a href="{{ route('siswa.histori.index') }}"
            class="{{ request()->routeIs('siswa.histori.index') ? 'active' : '' }}">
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
                    <div class="dropdown profile-dropdown">
                        <a href="#" class="dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                            <span class="me-2 d-none d-md-inline">{{ auth()->user()->name }}</span>
                            @if(auth()->user()->foto)
                                <img src="{{ asset('storage/profile/' . auth()->user()->foto) }}" class="avatar-nav">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=f472b6&color=fff" class="avatar-nav">
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow">
                            <li><a class="dropdown-item" href="{{ route('siswa.profile') }}">👤 Profil Saya</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">🚪 Keluar</button>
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
