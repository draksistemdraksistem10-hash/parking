@extends('layouts.app-petugas')
@section('title', 'Dashboard Petugas')

@section('content')
<div class="animate__animated p-6">

    <div class="mb-6">
        <h2 class="text-2xl font-semibold dark:text-white-light">
            <i class="fas fa-chart-line mr-2"></i> Dashboard Petugas
        </h2>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">

        <div class="panel">
            <div class="flex items-center">
                <div class="mr-3 text-primary text-3xl">
                    <i class="fas fa-receipt"></i>
                </div>
                <div>
                    <p class="text-white-dark">Transaksi Hari Ini</p>
                    <h5 class="text-xl font-bold dark:text-white-light">{{ $transaksi_hari_ini }}</h5>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="flex items-center">
                <div class="mr-3 text-warning text-3xl">
                    <i class="fas fa-parking"></i>
                </div>
                <div>
                    <p class="text-white-dark">Kendaraan Masih Parkir</p>
                    <h5 class="text-xl font-bold dark:text-white-light">{{ $parkir_aktif }}</h5>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="flex items-center">
                <div class="mr-3 text-success text-3xl">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div>
                    <p class="text-white-dark">Pendapatan Hari Ini</p>
                    <h5 class="text-xl font-bold dark:text-white-light">Rp{{ number_format($pendapatan_hari_ini, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>

    </div>

    <div class="grid gap-6 sm:grid-cols-1 mt-6">
        <a href="{{ route('petugas.transaksi.create') }}" class="panel hover:bg-primary hover:text-white transition duration-300">
            <div class="flex items-center">
                <i class="fas fa-plus-circle text-3xl mr-4"></i>
                <div>
                    <h5 class="font-semibold">Check-in Kendaraan</h5>
                    <p class="text-sm">Catat kendaraan baru masuk parkir</p>
                </div>
            </div>
        </a>
    </div>

    <div class="panel mt-6">
        <div class="flex items-center justify-between mb-5">
            <h5 class="text-lg font-semibold dark:text-white-light">Daftar Transaksi</h5>
        </div>

        @if (session('success'))
            <div class="alert alert-success mb-5">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger mb-5">{{ $errors->first() }}</div>
        @endif

        <div class="table-responsive">
            <table class="table-hover whitespace-nowrap">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Plat Nomor</th>
                        <th>Area</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $trx)
                    <tr>
                        <td>{{ $trx->id }}</td>
                        <td class="font-semibold">{{ $trx->kendaraan->plat_nomor ?? '-' }}</td>
                        <td>{{ $trx->area->nama_area ?? '-' }}</td>
                        <td>{{ $trx->waktu_masuk }}</td>
                        <td>{{ $trx->waktu_keluar ?? '-' }}</td>
                        <td>{{ $trx->biaya_total ? 'Rp' . number_format($trx->biaya_total, 0, ',', '.') : '-' }}</td>
                        <td>
                            @if ($trx->status === 'masuk')
                                <span class="badge bg-warning">Masuk</span>
                            @else
                                <span class="badge bg-success">Keluar</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($trx->status === 'masuk')
                                <form action="{{ route('petugas.transaksi.keluar', $trx->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Catat kendaraan ini keluar sekarang?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-sign-out-alt mr-1"></i>Check-out
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('petugas.transaksi.struk', $trx->id) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-receipt mr-1"></i>Struk
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-white-dark py-6">Belum ada transaksi parkir.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
