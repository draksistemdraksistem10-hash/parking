@extends('layouts.app-admin')

@section('title', 'Edit User')

@section('content')
<div class="mt-6 ml-3">
    <div class="panel w-full max-w-md">

        <!-- Tombol Kembali -->
        <div class="mb-6">
            <a href="{{ route('admin.total_user.index') }}" class="text-primary hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <!-- Error -->
        @if($errors->any())
            <div class="alert alert-danger mb-5">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.total_user.update', $users->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nama Lengkap -->
            <div class="mb-5">
                <label class="block mb-2 font-semibold dark:text-white">
                    Nama Lengkap
                </label>
                <input type="text"
                       name="nama_lengkap"
                       value="{{ old('nama_lengkap', $users->nama_lengkap) }}"
                       class="form-input w-full"
                       required>
            </div>

            <!-- Username -->
            <div class="mb-5">
                <label class="block mb-2 font-semibold dark:text-white">
                    Username
                </label>
                <input type="text"
                       name="username"
                       value="{{ old('username', $users->username) }}"
                       class="form-input w-full"
                       required>
            </div>

            <!-- Password -->
            <div class="mb-5">
                <label class="block mb-2 font-semibold dark:text-white">
                    Password Baru (Kosongkan jika tidak ingin mengubah)
                </label>
                <input type="password"
                       name="password"
                       class="form-input w-full">
            </div>

            <!-- Role -->
            <div class="mb-5">
                <label class="block mb-2 font-semibold dark:text-white">
                    Role
                </label>
                <select name="role"
                        class="form-select w-full"
                        required>
                    <option value="admin" {{ old('role', $users->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="petugas" {{ old('role', $users->role) == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    <option value="owner" {{ old('role', $users->role) == 'owner' ? 'selected' : '' }}>Owner</option>
                </select>
            </div>

            <!-- Button -->
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.total_user.index') }}"
                   class="btn btn-outline-secondary">
                    Batal
                </a>

                <button type="submit"
                        class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Update
                </button>
            </div>

        </form>
    </div>
</div>
@endsection