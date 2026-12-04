<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tb_kendaraan;
use App\Models\Tb_log_aktivitas;
use Illuminate\Support\Facades\Auth;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraan = Tb_kendaraan::select('id', 'plat_nomor', 'jenis_kendaraan', 'warna', 'pemilik', 'id_user')->get();
        return view('admin.kendaraan.index', compact('kendaraan'));
    }

    public function create()
    {
        return view('admin.kendaraan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'plat_nomor' => 'required|string|max:20|unique:tb_kendaraan,plat_nomor',
            'jenis_kendaraan' => 'required|string|max:50',
            'warna' => 'required|string|max:30',
            'pemilik' => 'required|string|max:100',
        ]);

        Tb_kendaraan::create([
            'plat_nomor' => $request->plat_nomor,
            'jenis_kendaraan'   => $request->jenis_kendaraan,
            'warna' => $request->warna,
            'pemilik'   => $request->pemilik,
            'id_user' => Auth::user()->id,
        ]);

        //aktivitas
        Tb_log_aktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Menambahkan kendaraan',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kendaraan = Tb_kendaraan::findOrFail($id);

        return view('admin.kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, $id)
    {

        $validated = $request->validate([
            'plat_nomor' => 'required|string|max:20|unique:tb_kendaraan,plat_nomor,' . $id,
            'jenis_kendaraan' => 'required|string|max:50',
            'warna' => 'required|string|max:30',
            'pemilik' => 'required|string|max:100',
        ]);

        $kendaraan = Tb_kendaraan::findOrFail($id);
        $kendaraan->update($validated);

        //aktivitas
        Tb_log_aktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Mengubah kendaraan',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Tb_kendaraan::destroy($id);

        //aktivitas
        Tb_log_aktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Menghapus kendaraan',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil dihapus!');
    }
}
