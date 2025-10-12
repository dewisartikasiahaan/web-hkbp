<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan form login.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Proses login user.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // cek apakah email terdaftar
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Akun tidak ditemukan.']);
        }

        // coba login
        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['password' => 'Password salah.']);
        }

        $request->session()->regenerate();

        // arahkan berdasarkan role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'pendeta') {
            return redirect()->route('pendeta.dashboard');
        } elseif ($user->role === 'jemaat') {
            return redirect()->route('jemaat.dashboard');
        }

        // jika role tidak dikenali
        Auth::logout();
        return redirect()->route('login')->withErrors(['email' => 'Role tidak dikenali.']);
    }

    /**
     * Logout user.
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
