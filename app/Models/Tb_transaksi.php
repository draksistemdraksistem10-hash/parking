<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tb_transaksi extends Model
{
    protected $table = 'tb_transaksi';
    protected $fillable = [
        'id_kendaraan',
        'waktu_masuk',
        'waktu_keluar',
        'id_tarif',
        'durasi_jam',
        'biaya_total',
        'status',
        'id_user',
        'id_area',
    ];

    // Relasi ke kendaraan yang parkir
    public function kendaraan()
    {
        return $this->belongsTo(Tb_kendaraan::class, 'id_kendaraan');
    }

    // Relasi ke tarif yang dipakai saat transaksi ini dibuat
    public function tarif()
    {
        return $this->belongsTo(Tb_tarif::class, 'id_tarif');
    }

    // Relasi ke area parkir yang ditempati
    public function area()
    {
        return $this->belongsTo(Tb_area_parkir::class, 'id_area');
    }

    // Relasi ke user (petugas/admin) yang mencatat transaksi ini
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
