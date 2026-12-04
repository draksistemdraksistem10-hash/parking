<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tb_transaksi;
use Carbon\Carbon;

class PetugasController extends Controller
{
    // Dashboard petugas: kartu ringkasan + daftar semua transaksi
    public function dashboard()
    {
        $today = Carbon::today();

        $transaksi_hari_ini = Tb_transaksi::whereDate('waktu_masuk', $today)->count();
        $parkir_aktif = Tb_transaksi::where('status', 'masuk')->count();
        $pendapatan_hari_ini = Tb_transaksi::whereDate('waktu_keluar', $today)
            ->where('status', 'keluar')
            ->sum('biaya_total');

        $transaksi = Tb_transaksi::with(['kendaraan', 'area'])
            ->orderBy('waktu_masuk', 'desc')
            ->get();

        return view('petugas.dashboard', compact(
            'transaksi',
            'transaksi_hari_ini',
            'parkir_aktif',
            'pendapatan_hari_ini'
        ));
    }
}
