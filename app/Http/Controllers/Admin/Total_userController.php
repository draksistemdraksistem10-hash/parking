<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tb_log_aktivitas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Total_userController extends Controller
{
    public function index()
    {
        $users = User::select('id', 'nama_lengkap', 'username', 'password', 'role', 'status_active')->get();
        return view('admin.total_user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.total_user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username'     => 'required|string|max:50|unique:users,username',
            'password'     => 'required|min:6',
            'role'         => 'required|in:admin,petugas,owner',
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username'     => $request->username,
            'password'     => Hash::make($request->password),
            'role'         => $request->role,
            'status_active' => 1
        ]);

        //aktivitas
        Tb_log_aktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Menambahkan User',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.total_user.index')->with('success', 'User berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $users = User::findOrFail($id);

        return view('admin.total_user.edit', compact('users'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'username'     => 'required|string|max:50|unique:users,username,' . $id,
            'role'         => 'required|in:admin,petugas,owner',
            'password'     => 'nullable|min:6',
        ]);

        // Jika password diisi
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        //aktivitas
        Tb_log_aktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Mengubah User',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.total_user.index')->with('success', 'User berhasil diperbarui!');
    }

    public function destroy($id)
    {
        User::destroy($id);

        //aktivitas
        Tb_log_aktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Menghapus User',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.total_user.index')->with('success', 'User berhasil dihapus!');
    }
}
