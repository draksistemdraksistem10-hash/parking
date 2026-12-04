@extends('layouts.app-admin')
@section('title', 'Kelola Area Parkir')
@section('content')
    <div class="container mt-6">
        {{-- Alert jika ada pesan --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        {{-- Tabel Data Area Parkir --}}
        <div class="animate__animated p-6" :class="[$store.app.animation]">
            <!-- start main content section -->
            <div x-data="sorting">

                <div class="panel mt-6">

                    <div class="flex items-center justify-between border-b pb-4 mb-4">
                        <h2 class="text-xl font-bold dark:text-white-light">
                            <i class="fas fa-map-marked-alt mr-2 text-primary"></i>
                            Data Area Parkir
                        </h2>
                        {{-- Tombol tambah data area --}}
                        <a href="{{ route('admin.area_parkir.create') }}" class="btn btn-primary shadow-md">
                            <i class="fas fa-plus mr-1"></i>
                            Tambah Area
                        </a>
                    </div>

                </div>
                <table id="myTable" class="table-hover whitespace-nowrap">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Area</th>
                            <th>Kapasitas</th>
                            <th>Terisi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($area_parkir as $index => $area)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ $area->nama_area ?? '-' }}</td>
                                <td class="text-center">{{ $area->kapasitas ?? '-' }} kendaraan</td>
                                <td class="text-center">{{ $area->terisi ?? 0 }} kendaraan</td>
                                <td class="text-center">
                                    @if($area->terisi < $area->kapasitas)
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Penuh</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.area_parkir.edit', $area->id) }}"
                                            class="btn btn-outline-primary btn-sm">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.area_parkir.destroy', $area->id) }}" method="POST"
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
                                <td colspan="6" class="text-center text-muted">Belum ada data area parkir.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div> <!-- end main content section -->
    </div>

    </div>
@endsection
