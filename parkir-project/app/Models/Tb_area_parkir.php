<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tb_area_parkir extends Model
{
    protected $table = 'tb_area_parkir';
    protected $fillable = [
        'nama_area',
        'kapasitas',
        'terisi'
    ];
}
