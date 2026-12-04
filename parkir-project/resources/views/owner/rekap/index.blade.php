@extends('layouts.app-owner')
@section('title', 'Rekap Transaksi')

@section('content')
<div class="animate__animated p-6">

    <div class="mb-6">
        <h2 class="text-2xl font-semibold dark:text-white-light">
            <i class="fas fa-chart-line mr-2"></i> Rekap Transaksi Parkir
        </h2>
    </div>

    <div class="panel mb-6">
        <form action="{{ route('owner.rekap.index') }}" method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block mb-2 font-semibold dark:text-white">Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $dari->format('Y-m-d') }}" class="form-input">
            </div>
            <div>
                <label class="block mb-2 font-semibold dark:text-white">Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai->format('Y-m-d') }}" class="form-input">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter mr-2"></i> Tampilkan
            </button>
        </form>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 mb-6">
        <div class="panel">
            <p class="text-white-dark">Total Transaksi ({{ $dari->format('d/m/Y') }} - {{ $sampai->format('d/m/Y') }})</p>
            <h5 class="text-xl font-bold dark:text-white-light">{{ $total_transaksi }}</h5>
        </div>
        <div class="panel">
            <p class="text-white-dark">Total Pendapatan</p>
            <h5 class="text-xl font-bold text-success">Rp{{ number_format($total_pendapatan, 0, ',', '.') }}</h5>
        </div>
    </div>

    <div class="panel">
        <div class="table-responsive">
            <table class="table-hover whitespace-nowrap">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Plat Nomor</th>
                        <th>Area</th>
                        <th>Petugas</th>
                        <th>Waktu Masuk</th>
                        <th>Waktu Keluar</th>
                        <th>Biaya</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $trx)
                    <tr>
                        <td>{{ $trx->id }}</td>
                        <td class="font-semibold">{{ $trx->kendaraan->plat_nomor ?? '-' }}</td>
                        <td>{{ $trx->area->nama_area ?? '-' }}</td>
                        <td>{{ $trx->user->nama_lengkap ?? '-' }}</td>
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
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-white-dark py-6">Tidak ada transaksi pada rentang tanggal ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
