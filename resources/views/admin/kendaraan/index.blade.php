@extends('layouts.app-admin')
@section('title', 'Kelola Kendaraan')
@section('content')
    <div class="container mt-6">

        {{-- Tabel Data Kendaraan --}}
        <div class="animate__animated p-6" :class="[$store.app.animation]">
            <!-- start main content section -->
            <div x-data="sorting">

                <div class="panel mt-6">

                    <div class="flex items-center justify-between border-b pb-4 mb-4">
                        <h2 class="text-xl font-bold dark:text-white-light">
                            <i class="fas fa-car mr-2 text-primary"></i>
                            Data Kendaraan
                        </h2>
                        {{-- Tombol tambah data kendaraan --}}
                        <a href="{{ route('admin.kendaraan.create') }}" class="btn btn-primary shadow-md">
                            <i class="fas fa-plus mr-1"></i>
                            Tambah Kendaraan
                        </a>
                    </div>
                    {{-- Alert jika ada pesan --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                </div>
                <table id="myTable" class="table-hover whitespace-nowrap">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Plat Nomor</th>
                            <th>Jenis Kendaraan</th>
                            <th>Warna</th>
                            <th>Pemilik</th>
                            <th>User</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kendaraan as $index => $kendaraan)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ $kendaraan->plat_nomor ?? '-' }}</td>
                                <td class="text-center">{{ $kendaraan->jenis_kendaraan ?? '-' }}</td>
                                <td class="text-center">{{ $kendaraan->warna ?? '-' }}</td>
                                <td class="text-center">{{ $kendaraan->pemilik ?? '-' }}</td>
                                <td class="text-center">{{ $kendaraan->user->nama_lengkap ?? '-' }}</td>
                                <td class="text-center">
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.kendaraan.edit', $kendaraan->id) }}"
                                            class="btn btn-outline-primary btn-sm">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.kendaraan.destroy', $kendaraan->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada data kendaraan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div> <!-- end main content section -->
    </div>

    </div>
@endsection
