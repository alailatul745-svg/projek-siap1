<?php

use App\Models\Siswa;
use App\Models\Aspirasi;
use App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboard;
use App\Http\Controllers\Admin\AspirasiController as AdminAspirasiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\Siswa\AspirasiController as SiswaAspirasiController;

    Route::get('/', function () {
        return redirect('login');
    });

    // route login
    Route::get('/login', [LoginController::class, 'LoginForm'])->name('login');
    Route::post('/login', [Logincontroller::class, 'login']);
    // route logout
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'role:admin'])->group(function () {
        // dashboard admin
        Route::get('/admin/dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
        // aspirasi admin
        Route::get('/admin/aspirasi', [AdminAspirasiController::class, 'index'])->name('admin.aspirasi.index');
        // detail aspirasi
        Route::get('/admin/aspirasi/{id}', [AdminAspirasiController::class, 'show'])->name('admin.aspirasi.show');
        // update status/feedback
        Route::put('/admin/aspirasi/{id}', [AdminAspirasiController::class, 'update'])->name('admin.aspirasi.update');
        // histori aspirasi
        Route::get('/aspirasi/histori', [AdminAspirasiController::class, 'histori'])->name('admin.aspirasi.histori');
        // route kategori
        Route::resource('kategori', KategoriController::class)->names('admin.kategori');
        // route profile
        Route::get('/profile', [ProfileController::class, 'index'])->name('admin.profile');
        Route::put('/profile/update', [ProfileController::class, 'update'])->name('siswa.profile.update');
    });

    Route::middleware(['auth', 'role:siswa'])->group(function () {
        // dashboard siswa
        Route::get('/siswa/dashboard', [SiswaDashboard::class, 'index'])->name('siswa.dashboard');
        // aspirasi siswa
        Route::get('/siswa/aspirasi', [SiswaAspirasiController::class, 'index'])->name('siswa.aspirasi.index'); // aspirasi saya
        // buat aspirasi
        Route::get('/siswa/aspirasi/create', [SiswaAspirasiController::class, 'create'])->name('siswa.aspirasi.create');
        // menyimpan aspirasi
        Route::post('/siswa/aspirasi', [SiswaAspirasiController::class, 'store'])->name('siswa.aspirasi.store');
        // detail aspirasi
        Route::get('/siswa/aspirasi/{id}', [SiswaAspirasiController::class, 'show'])->name('siswa.aspirasi.show');
        // route aspirasi yang selesai/histori
        Route::get('/siswa/histori',[SiswaAspirasiController::class, 'histori'])->name('siswa.histori.index');
        // route profil
        Route::get('/siswa/profile', [ProfileController::class, 'profile'])->name('siswa.profile');
    });

