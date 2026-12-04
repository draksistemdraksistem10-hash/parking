<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tb_tarif;
use App\Models\Tb_area_parkir;
use App\Models\Tb_transaksi;

class LandingController extends Controller
{
    /**
     * Menampilkan halaman utama landing page.
     */
    public function index()
    {
        // Mengambil data tarif dan 4 data area parkir terbaru untuk halaman Home
        $tarifs = Tb_tarif::all();
        $areas = Tb_area_parkir::take(3)->get(); // Diubah jadi 4 agar pas di grid home

        return view('landing.pages.index', compact('tarifs', 'areas'));
    }

    /**
     * Menampilkan halaman daftar seluruh area parkir.
     */
    public function areas()
    {
        $areas = Tb_area_parkir::all();
        return view('landing.pages.areas', compact('areas'));
    }

    /**
     * Menampilkan halaman detail/denah area parkir berdasarkan ID.
     */
    public function areaDetail($id)
    {
        $area = Tb_area_parkir::findOrFail($id);
        return view('landing.pages.area_detail', compact('area'));
    }

    /**
     * Menampilkan halaman khusus tarif parkir.
     */
    public function tariffs()
    {
        // Mengambil semua data tarif dari tabel tb_tarif menggunakan model Tb_tarif
        $tarifs = Tb_tarif::all();

        // Mengirim data tarif ke view landing.pages.tariffs
        return view('landing.pages.tariffs', compact('tarifs'));
    }

    /**
     * Menampilkan halaman dan proses pencarian Cek Tiket Parkir.
     */
    public function cekTiket(Request $request)
{
    $keyword = $request->input('keyword');
    $transaksi = null;

    if ($keyword) {
        $transaksi = Tb_transaksi::with(['kendaraan', 'tarif', 'area'])
            ->whereHas('kendaraan', function ($query) use ($keyword) {
                $query->where('plat_nomor', 'LIKE', "%{$keyword}%");
            })
            ->where('status', 'masuk')
            ->first();
    }

    return view('landing.pages.check_ticket', compact('transaksi', 'keyword'));
}
}