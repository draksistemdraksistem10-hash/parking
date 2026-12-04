<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tb_transaksi;
use App\Models\Tb_area_parkir;
use Carbon\Carbon;

class OwnerController extends Controller
{
    // Dashboard owner: ringkasan singkat kondisi parkir hari ini
    public function dashboard()
    {
        $today = Carbon::today();

        $transaksi_hari_ini = Tb_transaksi::whereDate('waktu_masuk', $today)->count();

        $pendapatan_hari_ini = Tb_transaksi::whereDate('waktu_keluar', $today)
            ->where('status', 'keluar')
            ->sum('biaya_total');

        $kendaraan_masuk_sekarang = Tb_transaksi::where('status', 'masuk')->count();

        $total_area = Tb_area_parkir::count();

        return view('owner.dashboard', compact(
            'transaksi_hari_ini',
            'pendapatan_hari_ini',
            'kendaraan_masuk_sekarang',
            'total_area'
        ));
    }
}
