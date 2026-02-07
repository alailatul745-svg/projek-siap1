<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // untuk membedakan tampilan berdasarkan role
        if ($user->role == 'admin') {
            return view('admin.profile', compact('user'));
        }

        $siswa = $user->siswa;
        return view('siswa.profile.index', compact('user'));
    }

    public function profile()
    {
        $user = Auth::user(); // Mengambil data user yang login
        $siswa = $user->siswa;  // Jika ada relasi ke tabel siswa

        return view('siswa.profile', compact('user', 'siswa'));
    }

    public function update(Request $request)
{
    // Ambil ID user yang login
    $id = auth::id();

    // Cari user langsung lewat Model (ini cara paling disukai VS Code)
    $user = \App\Models\User::where('id', $id)->first();

    // Validasi input
    $request->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
    ]);

    // Update data
    if ($user) {
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save(); // Pakai save() biasanya lebih manjur buat ngusir garis merah daripada update()
    }

    return redirect()->back()->with('success', 'Profil berhasil diperbarui! ✨');
}
}
