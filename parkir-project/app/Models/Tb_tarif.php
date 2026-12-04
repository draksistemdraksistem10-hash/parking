<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tb_tarif extends Model
{
    protected $table = 'tb_tarif';
    protected $fillable = [
        'jenis_kendaraan',
        'tarif_per_jam',
    ];
}
