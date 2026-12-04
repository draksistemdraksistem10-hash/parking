<!DOCTYPE html>
<html lang="id">

@include('landing.layouts.head')

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->
    @include('landing.partials.topbar')
    <!-- Topbar End -->

    <!-- Navbar Start -->
    @include('landing.partials.navbar')
    <!-- Navbar End -->

    <!-- Konten Utama (Berubah-ubah tiap halaman) -->
    <main>
        @yield('content')
    </main>

    <!-- Footer Partials -->
    @include('landing.partials.footer') 

    <!-- Script JS Libraries & Penutup Body/HTML -->
    @include('landing.layouts.footer')

    @stack('scripts')
</body>
</html>