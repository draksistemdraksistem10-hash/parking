@extends('layouts.app')
@section('title', 'Register')

@section('content')
<div x-data="auth">

    <!-- Background -->
    <div class="absolute inset-0">
        <img src="{{ asset('assets/images/auth/bg-gradient.png') }}" 
             class="h-full w-full object-cover">
    </div>

    <div class="relative flex min-h-screen items-center justify-center px-5 py-6 dark:bg-[#060818] sm:px-16">

        <div class="relative flex w-full max-w-xl flex-col overflow-hidden rounded-md bg-white/60 backdrop-blur-lg dark:bg-black/50 lg:flex-row">

            
            <!-- RIGHT SIDE FORM -->
            <div class="flex w-full flex-col items-center justify-center px-6 py-10 lg:max-w-[600px]">

                <div class="w-full max-w-[440px]">

                    <div class="mb-8">
                        <h1 class="text-3xl font-extrabold text-primary md:text-4xl">
                            REGISTER
                        </h1>
                        <p class="text-base text-white-dark">
                            Masukkan data untuk membuat akun
                        </p>
                    </div>

                    <form method="POST" action="{{ Route('register.store') }}">
                        @csrf

                        <!-- Nama Lengkap -->
                        <div class="mb-4">
                            <label class="block mb-2 font-semibold dark:text-white">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" id="nama_lengkap"
                                class="form-input w-full"
                                required>
                        </div>

                        <!-- Username -->
                        <div class="mb-4">
                            <label class="block mb-2 font-semibold dark:text-white">Username</label>
                            <input type="text" name="username" id="username"
                                class="form-input w-full"
                                required>
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label class="block mb-2 font-semibold dark:text-white">Password</label>
                            <div class="relative">
                                <input type="password" name="password" id="password"
                                    class="form-input w-full pr-10"
                                    required>

                                <span onclick="togglePassword()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer">
                                    👁
                                </span>
                            </div>
                        </div>

                        <!-- Role -->
                        <div class="mb-6">
                            <label class="block mb-2 font-semibold dark:text-white">Role</label>
                            <select name="role" class="form-select w-full">
                                <option value="admin">Admin</option>
                                <option value="petugas">Petugas</option>
                                <option value="owner">Owner</option>
                            </select>
                        </div>

                        <input type="hidden" name="setatus_active" value="1">

                        <!-- Button -->
                        <button type="submit"
                            class="btn btn-primary w-full">
                            Register
                        </button>
                    </form>

                    <div class="mt-6 text-center dark:text-white">
                        Sudah punya akun?
                        <a href="{{ route('login') }}"
                            class="text-primary font-bold hover:underline">
                            Login disini
                        </a>
                    </div>

                </div>

                <p class="mt-10 text-center text-sm dark:text-white">
                    © {{ date('Y') }} Parkir
                </p>

            </div>

        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
@endsection
