<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tb_tarif;
use App\Models\Tb_log_aktivitas;
use Illuminate\Support\Facades\Auth;

class TarifController extends Controller
{
    public function index()
    {
        $tarif = Tb_tarif::select('id', 'jenis_kendaraan', 'tarif_per_jam')->get();
        return view('admin.tarif.index', compact('tarif'));
    }

    public function create()
    {
        return view('admin.tarif.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_kendaraan' => 'required|string|max:50',
            'tarif_per_jam'   => 'required|numeric|min:0',
        ]);

        Tb_tarif::create([
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'tarif_per_jam'   => $request->tarif_per_jam,
        ]);
        //aktivitas
        Tb_log_aktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Menambahkan tarif parkir',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $tarif = Tb_tarif::findOrFail($id);

        return view('admin.tarif.edit', compact('tarif'));
    }

    public function update(Request $request, $id)
    {


        $validated = $request->validate([
            'jenis_kendaraan' => 'required|string|max:50',
            'tarif_per_jam'   => 'required|numeric|min:0',
        ]);
        $tarif = Tb_tarif::findOrFail($id);
        $tarif->update($validated);
        //aktivitas
        Tb_log_aktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Mengubah tarif parkir',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Tb_tarif::destroy($id);
        //AKTIVITAS 
        Tb_log_aktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Menghapus tarif parkir',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil dihapus!');
    }
}
