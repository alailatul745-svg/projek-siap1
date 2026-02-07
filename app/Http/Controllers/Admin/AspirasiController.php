<?php

namespace App\Http\Controllers\Admin;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AspirasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Aspirasi::with(['user.siswa', 'kategori'])->whereIn('status', ['menunggu', 'diproses']);

        // filter per tgl
        if ($request->tanggal) {
            $query->whereDate('created_at', $request->tanggal);
        }

        // per bulan
        if ($request->bulan) {
            $query->whereMonth('created_at', $request->bulan);
        }

        // per kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $aspirasis = $query->latest()->get();
        $categories = Kategori::all(); // untuk mengambil semua kategori untuk dropdown

        return view('admin.aspirasi.index', compact('aspirasis', 'categories'));
    }

    public function show($id)
    {
        $aspirasi = Aspirasi::with('user.siswa', 'kategori')->findOrFail($id);
        return view('admin.aspirasi.show', compact('aspirasi'));
    }

    public function update(Request $request, $id)
    {
        $aspirasi = Aspirasi::findOrFail($id);

        $aspirasi->update([
            'feedback' => $request->feedback, // Simpan isi feedback
            'status'   => $request->status,   // INI YANG PENTING: Ambil status dari pilihan Admin
        ]);

        if ($request->status == 'selesai')
        {
            return redirect()
                ->route('admin.aspirasi.index')
                ->with('success', 'Aspirasi selesai dan telah dipindahkan ke Histori! ✨');
        }

        return redirect()
            ->back()
            ->with('success', 'Feedback berhasil disimpan 💖');
    }

    public function histori()
    {
        $aspirasis = Aspirasi::with(['user', 'kategori'])
        ->where('status', 'selesai')
        ->latest()
        ->get();

    return view('admin.aspirasi.histori', compact('aspirasis'));
    }
}
