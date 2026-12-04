@extends('layouts.app-admin')
@section('title', 'Dashboard')

@section('content')
<div class="animate__animated p-6">

    <div class="mb-6">
        <h2 class="text-2xl font-semibold dark:text-white-light">
            <i class="fas fa-chart-line mr-2"></i> Dashboard Admin
        </h2>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">

        <div class="panel">
            <div class="flex items-center">
                <div class="mr-3 text-primary text-3xl">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p class="text-white-dark">Total Users</p>
                    <h5 class="text-xl font-bold dark:text-white-light">
                        {{ $total_Users }}
                    </h5>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="flex items-center">
                <div class="mr-3 text-success text-3xl">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div>
                    <p class="text-white-dark">Area Parkir</p>
                    <h5 class="text-xl font-bold dark:text-white-light">
                        {{ $total_area }}
                    </h5>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="flex items-center">
                <div class="mr-3 text-warning text-3xl">
                    <i class="fas fa-car"></i>
                </div>
                <div>
                    <p class="text-white-dark">Kendaraan</p>
                    <h5 class="text-xl font-bold dark:text-white-light">
                        {{ $total_kendaraan }}
                    </h5>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="flex items-center">
                <div class="mr-3 text-danger text-3xl">
                    <i class="fas fa-receipt"></i>
                </div>
                <div>
                    <p class="text-white-dark">Transaksi</p>
                    <h5 class="text-xl font-bold dark:text-white-light">
                        {{ $total_transaksi }}
                    </h5>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="flex items-center">
                <div class="mr-3 text-secondary text-3xl">
                    <i class="fas fa-parking"></i>
                </div>
                <div>
                    <p class="text-white-dark">Parkir Aktif</p>
                    <h5 class="text-xl font-bold dark:text-white-light">
                        {{ $parkir_aktif }}
                    </h5>
                </div>
            </div>
        </div>

        <div class="panel">
            <div class="flex items-center">
                <div class="mr-3 text-primary text-3xl">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div>
                    <p class="text-white-dark">Pendapatan Hari Ini</p>
                    <h5 class="text-xl font-bold dark:text-white-light">
                        Rp{{ number_format($pendapatan_hari_ini, 0, ',', '.') }}
                    </h5>
                </div>
            </div>
        </div>

    </div>
<!-- QUICK ACTION -->
    <div class="mb-4">
        
    </div>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">

        <a href="{{ route('admin.total_user.create') }}" class="panel hover:bg-primary hover:text-white transition duration-300">
            <div class="flex items-center">
                <i class="fas fa-user-plus text-3xl mr-4"></i>
                <div>
                    <h5 class="font-semibold">Tambah User</h5>
                    <p class="text-sm">Buat user baru</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.tarif.create') }}" class="panel hover:bg-danger hover:text-white transition duration-300">
            <div class="flex items-center">
                <i class="fas fa-tags text-3xl mr-4"></i>
                <div>
                    <h5 class="font-semibold">Tambah Tarif</h5>
                    <p class="text-sm">Atur tarif parkir</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.area_parkir.create') }}" class="panel hover:bg-success hover:text-white transition duration-300">
            <div class="flex items-center">
                <i class="fas fa-map-marker-alt text-3xl mr-4"></i>
                <div>
                    <h5 class="font-semibold">Tambah Area</h5>
                    <p class="text-sm">Area parkir baru</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.kendaraan.create') }}" class="panel hover:bg-warning hover:text-white transition duration-300">
            <div class="flex items-center">
                <i class="fas fa-car text-3xl mr-4"></i>
                <div>
                    <h5 class="font-semibold">Tambah Kendaraan</h5>
                    <p class="text-sm">Daftarkan kendaraan</p>
                </div>
            </div>
        </a>

    </div>

</div>
@endsection
