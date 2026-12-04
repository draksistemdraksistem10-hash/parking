<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller
;use App\Models\Tb_log_aktivitas;
use Illuminate\Http\Request;

class Log_aktivitasController extends Controller
{
    public function index()
    {
        $log_aktivitas = Tb_log_aktivitas::with('user')->orderBy('waktu_aktivitas', 'desc')->get();

        return view('admin.log_aktivitas.index', compact('log_aktivitas'));
    }
}
