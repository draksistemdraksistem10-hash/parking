<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tb_log_aktivitas extends Model
{
    protected $table = 'tb_log_aktivitas';
    protected $fillable = [
        'id_user',
        'aktivitas',
        'waktu_aktivitas'
    ];
    // Relasi ke user 
    public function user() { 
        return $this->belongsTo(User::class, 'id_user'); 
    }
}
