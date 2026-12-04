<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tb_transaksi;
use Carbon\Carbon;

class RekapController extends Controller
{
    // Menampilkan rekap transaksi, bisa difilter berdasarkan rentang tanggal
    public function index(Request $request)
    {
        $request->validate([
            'dari'   => 'nullable|date',
            'sampai' => 'nullable|date|after_or_equal:dari',
        ]);

        // Default: kalau tidak ada filter, tampilkan 30 hari terakhir
        $dari   = $request->filled('dari') ? Carbon::parse($request->dari)->startOfDay() : Carbon::now()->subDays(30)->startOfDay();
        $sampai = $request->filled('sampai') ? Carbon::parse($request->sampai)->endOfDay() : Carbon::now()->endOfDay();

        $transaksi = Tb_transaksi::with(['kendaraan', 'area', 'user'])
            ->whereBetween('waktu_masuk', [$dari, $sampai])
            ->orderBy('waktu_masuk', 'desc')
            ->get();

        $total_transaksi = $transaksi->count();
        $total_pendapatan = $transaksi->where('status', 'keluar')->sum('biaya_total');

        return view('owner.rekap.index', compact(
            'transaksi',
            'total_transaksi',
            'total_pendapatan',
            'dari',
            'sampai'
        ));
    }
}
