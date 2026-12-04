<!-- Header / Navbar Start -->
<header class="bg-gray-dark sticky top-0 z-50">
    <div class="container mx-auto flex justify-between items-center py-4 px-4">
        <!-- Left section: Logo & Brand -->
        <a href="{{ url('/') }}" class="flex items-center space-x-3">
            <img src="{{ asset('temlanding/assets/images/pppp.png') }}" alt="Logo" class="h-10 w-10 object-contain">
            <div class="flex items-center">
                <span class="text-base sm:text-lg font-extrabold tracking-wide text-white">MANDIRI</span>
                <span class="text-base sm:text-lg font-extrabold tracking-wide text-white">PARKING</span>
            </div>
        </a>
        
            <!-- Hamburger menu (for mobile) -->
            <div class="flex lg:hidden">
                <button id="hamburger" class="text-white focus:outline-none">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>

            <!-- Center section: Menu -->
            <nav class="hidden lg:flex md:flex-grow justify-center">
              <ul class="flex justify-center space-x-4 text-white">
                  <li><a href="{{ url('/') }}" class="hover:text-secondary font-semibold">Home</a></li>

                  

                  <!-- Women Dropdown -->
                  <li class="relative group" x-data="{ open: false }">
                      
                     
                  </li>

                  <li><a href="{{ route('landing.areas') }}" class="hover:text-secondary font-semibold">Area Parkir</a></li>
                <li><a href="{{ route('landing.tariffs') }}" class="hover:text-secondary font-semibold">Tarif</a></li>
                <li><a href="{{ route('landing.cek_tiket') }}" class="hover:text-secondary font-semibold">Cek Tiket</a></li>
                <li><a href="#contact-us" class="hover:text-primary">Kontak</a></li>
              </ul>
            </nav>

            @auth
            @if(Auth::user()->role == 'admin')
                <!-- Tombol Dashboard Admin -->
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-medium text-sm rounded-full shadow-md hover:from-blue-700 hover:to-indigo-700 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                    </svg>
                    Dashboard Admin
                </a>
            @elseif(Auth::user()->role == 'owner')
                <!-- Tombol Dashboard Owner -->
                <a href="{{ route('owner.dashboard') }}" class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-medium text-sm rounded-full shadow-md hover:from-emerald-700 hover:to-teal-700 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Dashboard Owner
                </a>
            @else
                <!-- Tombol Dashboard Petugas -->
                <a href="{{ route('petugas.dashboard') }}" class="inline-flex items-center px-6 py-2.5 bg-gradient-to-r from-amber-600 to-orange-600 text-white font-medium text-sm rounded-full shadow-md hover:from-amber-700 hover:to-orange-700 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    Dashboard Petugas
                </a>
            @endif
        @else
            <!-- Tombol Login Petugas Standar -->
            <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-2.5 bg-red-500 text-white font-medium text-sm rounded-full shadow-md hover:bg-red-600 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-0.5">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                </svg>
                Login
            </a>
        @endauth
        </div>
    </header>

    
    <!-- Navbar End -->