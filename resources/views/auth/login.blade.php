@extends('layouts.app')
@section('title', 'Login')

@section('content')
    <div x-data="auth">

        <!-- Background -->
        <div class="absolute inset-0">
            <img src="{{ asset('assets/images/auth/bg-gradient.png') }}" class="h-full w-full object-cover">
        </div>

        <div class="relative flex min-h-screen items-center justify-center px-5 py-6 dark:bg-[#060818] sm:px-16">

            <div
                class="relative flex w-full max-w-xl flex-col overflow-hidden rounded-md bg-white/60 backdrop-blur-lg dark:bg-black/50 lg:flex-row">


                <!-- RIGHT SIDE FORM -->
                <div class="flex w-full flex-col items-center justify-center px-6 py-10 lg:max-w-[600px]">

                    <div class="w-full max-w-[440px]">

                        <div class="mb-8">
                            <h1 class="text-3xl font-extrabold text-primary md:text-4xl">
                                LOGIN
                            </h1>
                            <p class="text-base text-white-dark">
                               Masukkan username dan kata sandi Anda untuk masuk.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('login.authenticate') }}" class="space-y-5 dark:text-white">
                            @csrf
                            <div>
                                <label for="username">Username</label>
                                <div class="relative text-white-dark">
                                    <input id="username" name="username" type="text" placeholder="Enter username"
                                        class="form-input ps-10 placeholder:text-white-dark" required>
                                </div>
                            </div>
                            <div>
                                <label for="Password">Password</label>
                                <div class="relative text-white-dark">
                                    <input id="Password" name="password" type="password" placeholder="Enter Password"
                                        class="form-input ps-10 placeholder:text-white-dark" required>
                                </div>
                            </div>
                            <button type="submit"
                                class="btn btn-gradient !mt-6 w-full border-0 uppercase shadow-[0_10px_20px_-10px_rgba(67,97,238,0.44)]">Sign
                                in</button>
                        </form>

                        <div class="mt-6 text-center dark:text-white">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="text-primary font-bold hover:underline">
                                DAFTAR 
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
