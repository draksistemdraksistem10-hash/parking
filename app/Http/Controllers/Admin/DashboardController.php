<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Tb_kendaraan;
use App\Models\Tb_area_parkir;
use App\Models\Tb_transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $today = Carbon::today();

        $total_Users = User::count();
        $total_area = Tb_area_parkir::count();
        $total_kendaraan = Tb_kendaraan::count();
        $total_transaksi = Tb_transaksi::count();
        $parkir_aktif = Tb_transaksi::where('status', 'masuk')->count();
        $pendapatan_hari_ini = Tb_transaksi::whereDate('waktu_keluar', $today)
            ->where('status', 'keluar')
            ->sum('biaya_total');

        return view('admin.dashboard', compact(
            'total_Users',
            'total_area',
            'total_kendaraan',
            'total_transaksi',
            'parkir_aktif',
            'pendapatan_hari_ini'
        ));
    }
}
