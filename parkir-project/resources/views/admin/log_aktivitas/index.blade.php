@extends('layouts.app-admin')
@section('title', 'Log Aktivitas')
@section('content')
    <div class="container mt-6">
        {{-- Alert jika ada pesan --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        {{-- Tabel Data Tarif --}}
        <div class="animate__animated p-6" :class="[$store.app.animation]">
            <!-- start main content section -->
            <div x-data="sorting">

                <div class="panel mt-6">

                    <div class="flex items-center justify-between border-b pb-4 mb-4">
                        <h2 class="text-xl font-bold dark:text-white-light">
                            <i class="fas fa-history mr-2 text-primary"></i>
                            Log Aktivitas
                        </h2>

                    </div>
                    <table id="myTable" class="table-hover whitespace-nowrap">
                        <thead class="table-dark text-center">
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap </th>
                                <th>Role</th>
                                <th>Aktivitas</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($log_aktivitas as $index => $log)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center">{{ $log->user->nama_lengkap}}</td>
                                    <td class="text-center">{{ $log->user->role }}</td>
                                    <td class="text-center">{{ $log->aktivitas }}</td>
                                    <td class="text-center">{{ \Carbon\Carbon::parse($log->waktu_aktivitas)->format('d-m-Y H:i:s') }}</td>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada Aktivitas</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div> <!-- end main content section -->
        </div>

    </div>
@endsection
