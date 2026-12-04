@extends('layouts.app-owner')
@section('title', 'Dashboard Owner')

@section('content')
<div class="animate__animated p-6">

    <div class="mb-6">
        <h2 class="text-2xl font-semibold dark:text-white-light">
            <i class="fas fa-chart-line mr-2"></i> Dashboard Owner
        </h2>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">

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
                <div class="mr-3 text-success text-3xl">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div>
                    <p class="text-white-dark">Pendapatan Hari Ini</p>
                    <h5 class="text-xl font-bold dark:text-white-light">Rp{{ number_format($pendapatan_hari_ini, 0, ',', '.') }}</h5>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="flex items-center">
                <div class="mr-3 text-warning text-3xl">
                    <i class="fas fa-car"></i>
                </div>
                <div>
                    <p class="text-white-dark">Kendaraan Masih Parkir</p>
                    <h5 class="text-xl font-bold dark:text-white-light">{{ $kendaraan_masuk_sekarang }}</h5>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="flex items-center">
                <div class="mr-3 text-secondary text-3xl">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div>
                    <p class="text-white-dark">Total Area Parkir</p>
                    <h5 class="text-xl font-bold dark:text-white-light">{{ $total_area }}</h5>
                </div>
            </div>
        </div>

    </div>

    <div class="grid gap-6 sm:grid-cols-1 mt-6">
        <a href="{{ route('owner.rekap.index') }}" class="panel hover:bg-primary hover:text-white transition duration-300">
            <div class="flex items-center">
                <i class="fas fa-chart-line text-3xl mr-4"></i>
                <div>
                    <h5 class="font-semibold">Rekap Transaksi</h5>
                    <p class="text-sm">Lihat rekap transaksi berdasarkan rentang tanggal</p>
                </div>
            </div>
        </a>
    </div>

</div>
@endsection
