<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = \App\Models\Kategori::all();
        
        return view('admin.kategori.index', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|unique:kategoris,nama']);
        Kategori::create(['nama' => $request->nama]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        Kategori::destroy($id);

        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
