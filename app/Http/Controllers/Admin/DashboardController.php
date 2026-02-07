<?php

namespace App\Http\Controllers\Admin;

use App\Models\Aspirasi;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'total' => Aspirasi::count(),
            'menunggu'  => Aspirasi::where('status', 'menunggu')->count(),
            'diproses'  => Aspirasi::where('status', 'diproses')->count(),
            'selesai'   => Aspirasi::where('status', 'selesai')->count(),
            'recentAspirasi' => Aspirasi::with(['user', 'kategori'])->latest()->take(5)->get()
        ]);

        return view('admin.dashboard', $data);
    }
}
