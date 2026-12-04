<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Halaman profile
    public function index()
    {
        $user = Auth::user(); // ambil user login
        return view('admin.profile', compact('user'));
    }

    // Update profile
    public function update(Request $request)
{
    $request->validate([
        'nama_lengkap' => 'required',
        'username' => 'required',
        'password' => 'nullable|min:6|confirmed',
    ]);

    $user = User::find(Auth::id());

    if (!$user) {
        return redirect('/login');
    }

    $user->nama_lengkap = $request->nama_lengkap;
    $user->username = $request->username;

    if ($request->password) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return back()->with('success', 'Profil berhasil diupdate!');
}
}
