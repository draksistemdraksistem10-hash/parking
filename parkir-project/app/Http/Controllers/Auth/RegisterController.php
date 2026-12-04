<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tb_log_aktivitas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|unique:users,username',
            'password' => 'required|min:6',
            'role' => 'required',
        ]);

        $user = User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status_active' => 1,
        ]);
        // AKTIVITAS
            Tb_log_aktivitas::create([
                'id_user' => $user->id,
                'aktivitas' => 'Register ke sistem',
                'waktu_aktivitas' => now()
            ]);
        //Login otomatis setelah register
        Auth::login($user);
        //Redirect ke dashboard sesuai role yang dipilih saat register
        return redirect('/' . $user->role . '/dashboard')->with('success', 'berhasil!');
    }
}
