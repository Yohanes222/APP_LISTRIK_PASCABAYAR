<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    public function index(Request $request)
    {
        // Mengecek apakah admin sudah login
        if (Auth::guard('web')->check()) {
            // Jika sudah login, arahkan ke dashboard admin
            return redirect('/dashboard');
        }

        return view('halaman.login');
    }

    public function indexPelangganLogin(Request $request)
    {
        // Mengecek apakah pelanggan sudah login
        if (Auth::guard('pelanggan')->check()) {
            // Redirect ke dashboard pelanggan
            return redirect('/dashboard/pelanggan');
        }

        return view('halaman.login_pelanggan');
    }

    public function adminLogin(Request $request)
    {
        // Validasi input login
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Proses autentikasi admin
        if (Auth::guard('web')->attempt([
            'username' => $request->username,
            'password' => $request->password,
            'id_level' => 1
        ])) {
            // Regenerasi session untuk keamanan
            $request->session()->regenerate();
            // Redirect ke dashboard admin
            return redirect()->intended('/dashboard');
        }
        // Jika login gagal
        return back()->withErrors([
            'username' => 'Login admin gagal. Username atau password salah!',
        ]);
    }


    public function pelangganLogin(Request $request)
    {
        // Validasi input
        $validateData = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // dd($validateData);
        // Autentikasi pelanggan
        if (Auth::guard('pelanggan')->attempt([
            'username' => $request->username,
            'password' => $request->password,
        ])) {
            // Regenerasi session
            $request->session()->regenerate();
             // Redirect dashboard pelanggan
            return redirect()->intended('/dashboard/pelanggan');
        }
         // Jika gagal login
        return back()->withErrors([
            'username' => 'Login pelanggan gagal. Username atau password salah!',
        ]);
    }


    public function logout(Request $request)
    {  
        // Logout admin
        Auth::guard('web')->logout();
         // Hapus session
        $request->session()->invalidate();
         // Regenerasi token CSRF
        $request->session()->regenerateToken();
        // Redirect ke login admin
        return redirect('/login');
    }

    public function logoutPelanggan(Request $request)
    {
        // Logout pelanggan
        Auth::guard('pelanggan')->logout();
         // Hapus session
        $request->session()->invalidate();
        // Regenerasi token
        $request->session()->regenerateToken();
        // Redirect ke login pelanggan
        return redirect('/login/pelanggan');
    }
}
