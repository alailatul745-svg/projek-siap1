<?php

namespace App\Http\Controllers\Auth;

use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // menampilkan halaman login
    public function Loginform()
    {
        return view('auth.login');
    }

    // login
    public function login(Request $request)
    {
            $request->validate([
            'email' => 'required|email',
            'password' => 'required',

        ]);

            if(Auth::attempt([
                'email' => $request->email,
                'password' => $request->password
            ])) { 
                $request->session()->regenerate();

                if(auth::user()->role ==='admin') {
                    return redirect('/admin/dashboard');
                }
                return redirect('/siswa/dashboard');
            }
        return back()->with('error', 'Email atau password salah');
    }

    // logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
