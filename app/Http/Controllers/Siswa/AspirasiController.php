<?php

namespace App\Http\Controllers\Siswa;

use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AspirasiController extends Controller
{
    // menampilkan aspirasi siswa sendiri
    public function index()
    {
        $aspirasis = Aspirasi::with('kategori')
            ->where('user_id', auth::id())
            ->whereIn('status', ['menunggu', 'diproses'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('siswa.aspirasi.index', compact('aspirasis'));
    }

    // menampilkan form input aspirasi
    public function create()
    {
        $user = Auth::user();
        $siswa = $user->siswa; // mengambil data siswa
        $kategoris = Kategori::all();
        return view('siswa.aspirasi.create', compact('user', 'siswa', 'kategoris'));
    }

    // menyimpan
    public function store(Request $request)
    {

        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'lokasi' => 'required|string',
            'ket' => 'required|string',
        ]);

        Aspirasi::create([
            'user_id' => Auth::id(),
            'kategori_id' => $request->kategori_id,
            'lokasi' => $request->lokasi,
            'ket' => $request->ket,
            'status' => 'menunggu',
        ]);

        return redirect()->route('siswa.aspirasi.index')->with('success', 'Aspirasi berhasil dikirim!');
    }

    // detail aspirasi
    public function show($id)
    {
        $aspirasi = Aspirasi::with('kategori')
            ->where('id', $id)
            ->where('user_id', auth::id())
            ->firstOrFail();

        return view('siswa.aspirasi.show', compact('aspirasi'));
    }

    // histori aspirasi
    public function histori()
    {
        $aspirasis = Aspirasi::with('kategori')
            ->where('user_id', auth::id())
            ->where('status', 'selesai')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('siswa.histori.index', compact('aspirasis'));
    }

}
