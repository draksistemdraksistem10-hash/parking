@extends('layouts.app-admin')
@section('title', 'Profile Admin')

@section('content')
<div class="animate__animated p-6">

    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-semibold dark:text-white-light">
                <i class="fas fa-user-cog mr-2 text-primary"></i> Profile Admin
            </h2>
            <p class="text-white-dark">Kelola informasi akun dan keamanan</p>
        </div>

        <!-- Avatar -->
        <div class="h-14 w-14 flex items-center justify-center rounded-full bg-primary text-white text-xl font-bold shadow">
            {{ strtoupper(substr($user->nama_lengkap, 0, 1)) }}
        </div>
    </div>

    @if(session('success'))
        <div class="panel mb-6 border-l-4 border-success">
            <i class="fas fa-check-circle text-success mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="panel mb-6 border-l-4 border-danger">
            <i class="fas fa-exclamation-circle text-danger mr-2"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <div class="grid gap-6 xl:grid-cols-3">

        <!-- FORM -->
        <div class="panel xl:col-span-2">
            <h5 class="text-lg font-semibold mb-4 dark:text-white-light">
                <i class="fas fa-user mr-2 text-primary"></i> Informasi Profil
            </h5>

            <form action="{{ route('admin.profile.update') }}" method="POST" id="profileForm">
                @csrf
                @method('PUT')

                <!-- Nama -->
                <div class="mb-4">
                    <label class="block mb-2 font-semibold dark:text-white">
                        Nama Lengkap
                    </label>
                    <input type="text"
                        name="name_lengkap"
                        class="form-input w-full"
                        value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
                        required>
                </div>

                <!-- username -->
                <div class="mb-6">
                    <label class="block mb-2 font-semibold dark:text-white">
                        Username
                    </label>
                    <input type="text"
                        name="username"
                        class="form-input w-full"
                        value="{{ old('username', $user->username) }}"
                        required>
                </div>

                <hr class="my-6 border-dark-light">

                <!-- Password -->
                <h6 class="font-semibold mb-3 dark:text-white-light">
                    <i class="fas fa-key mr-2 text-warning"></i> Ganti Password (Opsional)
                </h6>

                <div class="mb-4">
                    <label class="block mb-2 font-semibold dark:text-white">
                        Password Baru
                    </label>
                    <input type="password"
                        name="password"
                        id="newPassword"
                        class="form-input w-full"
                        placeholder="Minimal 6 karakter">
                    <div id="password-strength" class="mt-2 text-sm"></div>
                </div>

                <div class="mb-6">
                    <label class="block mb-2 font-semibold dark:text-white">
                        Konfirmasi Password
                    </label>
                    <input type="password"
                        name="password_confirmation"
                        id="confirmPassword"
                        class="form-input w-full"
                        placeholder="Ulangi password">
                    <div id="password-match" class="mt-2 text-sm"></div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button"
                        onclick="resetForm()"
                        class="btn btn-outline-secondary">
                        <i class="fas fa-redo mr-2"></i> Reset
                    </button>

                    <button type="submit"
                        id="submitBtn"
                        class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i> Simpan
                    </button>
                </div>

            </form>
        </div>

        <!-- INFO PANEL -->
        <div class="panel">
            <h5 class="text-lg font-semibold mb-4 dark:text-white-light">
                <i class="fas fa-shield-alt mr-2 text-success"></i> Informasi Akun
            </h5>

            <div class="mb-4">
                <div class="bg-success-light text-success p-3 rounded">
                    <i class="fas fa-check-circle mr-2"></i> Akun Aktif
                </div>
            </div>fas fa-check-circle mr-2

            <ul class="space-y-2 text-white-dark">
                <li><i class="fas fa-check-circle text-success mr-2"></i>Gunakan password kuat</li>
                <li><i class="fas fa-check-circle text-success mr-2"></i>Jangan bagikan password</li>
                <li><i class="fas fa-check-circle text-success mr-2"></i>Update berkala</li>
                <li><i class="fas fa-check-circle text-success mr-2"></i>Gunakan email aktif</li>
            </ul>
        </div>

    </div>
</div>
@endsection
