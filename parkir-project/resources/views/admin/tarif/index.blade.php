@extends('layouts.app-admin')
@section('title', 'Kelola Tarif Parkir')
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
                            <i class="fas fa-tags mr-2 text-primary"></i>
                            Data Tarif Parkir
                        </h2>
                        {{-- Tombol tambah data tarif --}}
                        <a href="{{ route('admin.tarif.create') }}" class="btn btn-primary shadow-md">
                            <i class="fas fa-plus mr-1"></i>
                            Tambah Tarif
                        </a>
                    </div>

                </div>
                <table id="myTable" class="table-hover whitespace-nowrap">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Jenis Kendaraan</th>
                            <th>Tarif per Jam</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($tarif as $index => $tarif)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ $tarif->jenis_kendaraan ?? '-' }}</td>
                                <td class="text-center">Rp {{ number_format($tarif->tarif_per_jam, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.tarif.edit', $tarif->id) }}"
                                            class="btn btn-outline-primary btn-sm">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.tarif.destroy', $tarif->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                        @empty <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada data tarif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div> <!-- end main content section -->
    </div>

    </div>
@endsection
