<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tb_log_aktivitas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            // ✅ Ambil user yang sedang login
            /** @var User $user */
            $user = Auth::user();

            // LOG AKTIVITAS LOGIN
            Tb_log_aktivitas::create([
                'id_user' => $user->id,
                'aktivitas' => 'Login ke sistem',
                'waktu_aktivitas' => now()
            ]);

            // ✅ Update status jadi aktif
            $user->update(['status_active' => 1]);

            return redirect('/' . $user->role . '/dashboard');
        }

        return back()
            ->withErrors(['username' => 'Username atau password salah'])
            ->onlyInput('username');
    }

    public function logout(Request $request)
    {
        // 🔥 Ubah status jadi inactive sebelum logout
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            $user->update(['status_active' => 0]);

            Tb_log_aktivitas::create([
                'id_user' => $user->id,
                'aktivitas' => 'Logout dari sistem',
                'waktu_aktivitas' => now()
            ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout!');
    }
}
