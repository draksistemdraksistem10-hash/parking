@extends('layouts.app-admin')
@section('title', 'Kelola User')
@section('content')
    <div class="container mt-6">
        {{-- Alert Berhasil --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Alert Gagal --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        {{-- Tabel Data Member --}}
        <div class="animate__animated p-6" :class="[$store.app.animation]">
            <!-- start main content section -->
            <div x-data="sorting">

                <div class="panel mt-6">

                    <div class="flex items-center justify-between border-b pb-4 mb-4">
                        <h2 class="text-xl font-bold dark:text-white-light">
                            <i class="fas fa-users mr-2 text-primary"></i>
                            Data User
                        </h2>
                        {{-- Tombol tambah data member --}}
                        <a href="{{ route('admin.total_user.create') }}" class="btn btn-primary shadow-md">
                            <i class="fas fa-plus mr-1"></i>
                            Tambah User
                        </a>
                    </div>

                </div>
                <table id="myTable" class="table-hover whitespace-nowrap">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $index => $user)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $user->nama_lengkap ?? '-' }}</td>
                                <td>{{ $user->username }}</td>
                                <td>
                                    @if ($user->role == 'admin')
                                        <span class="badge bg-primary">Admin</span>
                                    @elseif($user->role == 'petugas')
                                        <span class="badge bg-success">Petugas</span>
                                    @else
                                        <span class="badge bg-info">Owner</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($user->status_active == 1)
                                        <span class="badge bg-success">active</span>
                                    @else
                                        <span class="badge bg-danger">inactive</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.total_user.edit', $user->id) }}"
                                            class="btn btn-outline-primary btn-sm">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.total_user.destroy', $user->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                        </tr> @empty <tr>
                                <td colspan="4" class="text-center text-muted">Belum ada data member.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div> <!-- end main content section -->
    </div>

    </div>
@endsection
