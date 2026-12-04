<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tb_transaksi;
use App\Models\Tb_kendaraan;
use App\Models\Tb_tarif;
use App\Models\Tb_area_parkir;
use App\Models\Tb_log_aktivitas;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    // Menampilkan form untuk mencatat kendaraan masuk (check-in)
    public function create()
    {
        $kendaraan = Tb_kendaraan::all();
        $area_parkir = Tb_area_parkir::all();
        $tarif = Tb_tarif::all();

        return view('petugas.transaksi.create', compact('kendaraan', 'area_parkir', 'tarif'));
    }

    // Menyimpan transaksi baru = kendaraan masuk parkir (check-in)
    public function store(Request $request)
    {
        $request->validate([
            'id_kendaraan' => 'required|exists:tb_kendaraan,id',
            'id_area'      => 'required|exists:tb_area_parkir,id',
            'id_tarif'     => 'required|exists:tb_tarif,id',
        ]);

        $area = Tb_area_parkir::findOrFail($request->id_area);

        // Cegah kendaraan masuk kalau area parkir sudah penuh
        if ($area->terisi >= $area->kapasitas) {
            return back()->withErrors(['id_area' => 'Area parkir ini sudah penuh, pilih area lain.']);
        }

        Tb_transaksi::create([
            'id_kendaraan' => $request->id_kendaraan,
            'waktu_masuk'  => now(),
            'id_tarif'     => $request->id_tarif,
            'status'       => 'masuk',
            'id_user'      => Auth::id(),
            'id_area'      => $request->id_area,
        ]);

        $area->increment('terisi');

        Tb_log_aktivitas::create([
            'id_user'         => Auth::id(),
            'aktivitas'       => 'Mencatat kendaraan masuk parkir',
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('petugas.dashboard')->with('success', 'Kendaraan berhasil dicatat masuk!');
    }

    // Memproses kendaraan keluar (check-out): hitung durasi & biaya, ubah status jadi keluar
    public function keluar($id)
    {
        $transaksi = Tb_transaksi::with('tarif')->findOrFail($id);

        if ($transaksi->status === 'keluar') {
            return back()->withErrors(['status' => 'Transaksi ini sudah selesai (kendaraan sudah keluar).']);
        }

        $waktuKeluar = Carbon::now();
        $waktuMasuk = Carbon::parse($transaksi->waktu_masuk);

        // Hitung durasi parkir dalam jam, dibulatkan ke atas, minimal 1 jam
        $durasiJam = (int) ceil($waktuMasuk->diffInMinutes($waktuKeluar) / 60);
        if ($durasiJam < 1) {
            $durasiJam = 1;
        }

        $biayaTotal = $durasiJam * $transaksi->tarif->tarif_per_jam;

        $transaksi->update([
            'waktu_keluar' => $waktuKeluar,
            'durasi_jam'   => $durasiJam,
            'biaya_total'  => $biayaTotal,
            'status'       => 'keluar',
        ]);

        $area = Tb_area_parkir::find($transaksi->id_area);
        if ($area && $area->terisi > 0) {
            $area->decrement('terisi');
        }

        Tb_log_aktivitas::create([
            'id_user'         => Auth::id(),
            'aktivitas'       => 'Mencatat kendaraan keluar parkir',
            'waktu_aktivitas' => now(),
        ]);

        return redirect()->route('petugas.dashboard')->with('success', "Kendaraan berhasil keluar. Biaya: Rp" . number_format($biayaTotal, 0, ',', '.'));
    }

    // Menampilkan struk parkir yang bisa dicetak (print) untuk satu transaksi
    public function struk($id)
    {
        $transaksi = Tb_transaksi::with(['kendaraan', 'area', 'tarif'])->findOrFail($id);

        return view('petugas.transaksi.struk', compact('transaksi'));
    }
}
