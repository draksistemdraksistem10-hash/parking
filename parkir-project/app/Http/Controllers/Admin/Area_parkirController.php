<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tb_area_parkir;
use App\Models\Tb_log_aktivitas;
use Illuminate\Support\Facades\Auth;

class Area_parkirController extends Controller
{
    public function index()
    {
        $area_parkir = Tb_area_parkir::select('id', 'nama_area', 'kapasitas', 'terisi')->get();
        return view('admin.area_parkir.index', compact('area_parkir'));
    }

    public function create()
    {
        return view('admin.area_parkir.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_area' => 'required|string|max:50',
            'kapasitas' => 'required|integer|min:1',
        ]);

        Tb_area_parkir::create([
            'nama_area' => $request->nama_area,
            'kapasitas' => $request->kapasitas,
            'terisi' => 0,
        ]);
        //aktivitas
        Tb_log_aktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Menambahkan area parkir',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.area_parkir.index')->with('success', 'Area Parkir berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $area_parkir = Tb_area_parkir::findOrFail($id);
        return view('admin.area_parkir.edit', compact('area_parkir'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_area' => 'required|string|max:50',
            'kapasitas' => 'required|integer|min:1',
        ]);

        $area_parkir = Tb_area_parkir::findOrFail($id);
        $area_parkir->update($request->all());

        //aktivitas
        Tb_log_aktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Mengubah area parkir',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.area_parkir.index')->with('success', 'Area Parkir berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Tb_area_parkir::destroy($id);

        //aktivitas
        Tb_log_aktivitas::create([
            'id_user' => Auth::id(),
            'aktivitas' => 'Menghapus area parkir',
            'waktu_aktivitas' => now()
        ]);

        return redirect()->route('admin.area_parkir.index')->with('success', 'Area Parkir berhasil dihapus!');
    }
}
