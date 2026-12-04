@extends('landing.layouts.app')

@section('title', 'MandiriParking.id')

@section('content')
<!-- Hero / Slider Section -->
<section id="product-slider">
    <div class="main-slider swiper-container">
        <div class="swiper-wrapper">
            
            <!-- Slide 1: Area Parkir Cerdas -->
            <div class="swiper-slide relative">
                <img src="{{ asset('temlanding/assets/images/Neon Magenta Parking Garage.png') }}" alt="Mandiri Parking Garage">
                
                <!-- Paksa posisi menggeser ke atas secara mutlak menggunakan style transform translateY -->
                <div class="swiper-slide-content text-left" style="transform: translateY(-90px);">
                    
                    <!-- Teks Brand MANDIRI PARKING Ekstra Tebal -->
                    <div class="flex items-center mb-2 tracking-wider uppercase text-4xl sm:text-6xl md:text-7xl lg:text-8xl leading-none" 
                         style="font-weight: 900; -webkit-text-stroke: 1.8px rgba(255,255,255,0.25);">
                        <span class="text-white" style="text-shadow: 2px 2px 6px rgba(0,0,0,0.9), 0 0 12px rgba(255,255,255,0.4);">MANDIRI</span>
                        <span class="text-primary ml-3 md:ml-4" style="text-shadow: 2px 2px 6px rgba(0,0,0,0.9), 0 0 12px rgba(230,0,0,0.6);">PARKING</span>
                    </div>

                    <h2 class="text-2xl md:text-5xl font-black text-white mb-3 md:mb-4 leading-tight drop-shadow-lg">
                        Solusi Parkir Cerdas & Aman
                    </h2>
                    
                    <!-- Teks Deskripsi Putih Jelas -->
                    <p class="mb-6 !text-white text-sm md:text-xl max-w-2xl leading-relaxed font-semibold opacity-100 drop-shadow-md" 
                       style="color: #ffffff !important; text-shadow: 1px 1px 3px rgba(0,0,0,0.9);">
                        Pantau ketersediaan slot kendaraan secara real-time dengan sistem pencatatan digital yang akurat, aman, dan efisien.
                    </p>
                    
                    <div class="flex flex-wrap gap-3">
                        <!-- Tombol Cek Slot Kosong -> Menuju Halaman Area Parkir -->
                        <a href="{{ route('landing.areas') }}"
                            class="bg-primary hover:bg-transparent text-white hover:text-white border border-primary hover:border-white font-semibold px-6 py-3 rounded-full inline-block transition duration-300 shadow-lg">
                            Cek Slot Kosong
                        </a>
                        
                        <!-- Tombol Panduan Parkir -> Menuju Section Bantuan / Kontak (#contact-us) -->
                        <a href="{{ route('landing.cek_tiket') }}"
    class="bg-transparent hover:bg-white hover:text-black text-white border border-white font-semibold px-6 py-3 rounded-full inline-block transition duration-300">
    Cek Tiket Anda
</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Section Latar Belakang (Background Putih Bersih) -->
<section style="background-color: #ffffff; padding: 80px 16px; color: #111827;">
    <div style="max-width: 1140px; margin: 0 auto; display: flex; flex-wrap: wrap; align-items: center; gap: 48px;">
        
        <!-- Kolom Gambar / Ilustrasi Tanpa Kotak -->
        <div style="flex: 1 1 450px; text-align: center;">
            <img src="{{ asset('temlanding/assets/images/sedan.png') }}" alt="Ilustrasi Parkir" style="max-width: 100%; height: auto; display: inline-block;">
        </div>

        <!-- Kolom Teks & Poin-poin Latar Belakang -->
        <div style="flex: 1 1 500px;">
            <h2 style="font-size: 32px; font-weight: 900; margin: 0 0 20px 0; color: #1f2937;">Latar Belakang</h2>
            <p style="color: #4b5563; font-size: 16px; line-height: 1.6; margin-bottom: 24px;">
                Beragam upaya dan cara pengelolaan parkir yang dilaksanakan selama ini dirasakan masih belum optimal dan maksimal. Beragam tantangan bagi pemerintah daerah dalam pengelolaan parkir, meliputi:
            </p>

            <!-- Daftar Poin -->
            <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 16px;">
                <li style="display: flex; align-items: flex-start; gap: 12px; color: #374151; font-size: 15px; line-height: 1.5;">
                    <span style="color: #374151; font-weight: bold; font-size: 16px; margin-top: -1px;">✔</span>
                    <span>Bagaimana mencegah kebocoran pendapatan dari retribusi parkir?</span>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px; color: #374151; font-size: 15px; line-height: 1.5;">
                    <span style="color: #374151; font-weight: bold; font-size: 16px; margin-top: -1px;">✔</span>
                    <span>Bagaimana meningkatkan pendapatan pemda dari retribusi parkir?</span>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px; color: #374151; font-size: 15px; line-height: 1.5;">
                    <span style="color: #374151; font-weight: bold; font-size: 16px; margin-top: -1px;">✔</span>
                    <span>Bagaimana mengendalikan kinerja Juru Parkir dengan mudah, cepat dan akurat?</span>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px; color: #374151; font-size: 15px; line-height: 1.5;">
                    <span style="color: #374151; font-weight: bold; font-size: 16px; margin-top: -1px;">✔</span>
                    <span>Bagaimana memonitor setiap transaksi pembayaran parkir di semua lokasi parkir?</span>
                </li>
                <li style="display: flex; align-items: flex-start; gap: 12px; color: #374151; font-size: 15px; line-height: 1.5;">
                    <span style="color: #374151; font-weight: bold; font-size: 16px; margin-top: -1px;">✔</span>
                    <span>Bagaimana mendorong partisipasi aktif masyarakat untuk mengawasi layanan parkir?</span>
                </li>
            </ul>
        </div>

    </div>
</section>

<!-- SECTION KEUNGGULAN MANDIRI PARKING -->
<section style="background-color: #ffffff; padding: 80px 16px; border-top: 1px solid #f1f5f9;">
    <div style="max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 60px; flex-wrap: wrap;">
        
        <!-- Sisi Kiri: Teks & Keunggulan -->
        <div style="flex: 1; min-width: 300px;">
            <h2 style="color: #111827; font-size: 32px; font-weight: 900; margin: 0 0 16px 0; line-height: 1.2;">
                Keunggulan Mandiri Parking?
            </h2>
            <p style="color: #64748b; font-size: 15px; line-height: 1.6; margin-bottom: 28px;">
                Pemantauan langsung ketersediaan slot kapasitas di setiap zona area parkir utama secara real-time. Layanan Mandiri Parking hadir sebagai inovasi solusi terbaru untuk menyelesaikan permasalahan dan tantangan pengelolaan parkir.
            </p>

            <div style="display: flex; flex-direction: column; gap: 16px;">
                <!-- Poin 1 -->
                <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <div style="background-color: #fee2e2; color: #e10600; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; flex-shrink: 0; margin-top: 2px;">✓</div>
                    <p style="color: #334155; font-size: 14px; margin: 0; line-height: 1.5; font-weight: 500;">
                        Membantu pengelolaan parkir dan retribusinya di lingkungan lebih terkendali, transparan, cepat, mudah, dan akuntabel.
                    </p>
                </div>

                <!-- Poin 2 -->
                <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <div style="background-color: #fee2e2; color: #e10600; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; flex-shrink: 0; margin-top: 2px;">✓</div>
                    <p style="color: #334155; font-size: 14px; margin: 0; line-height: 1.5; font-weight: 500;">
                        Melibatkan partisipasi aktif masyarakat pengguna parkir untuk membantu pengendalian dan pengawasan pengelolaan parkir.
                    </p>
                </div>

                <!-- Poin 3 -->
                <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <div style="background-color: #fee2e2; color: #e10600; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; flex-shrink: 0; margin-top: 2px;">✓</div>
                    <p style="color: #334155; font-size: 14px; margin: 0; line-height: 1.5; font-weight: 500;">
                        Meningkatkan pendapatan daerah atau pengelola dari retribusi parkir lebih terkendali dan maksimal secara digital.
                    </p>
                </div>

                <!-- Poin 4 -->
                <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <div style="background-color: #fee2e2; color: #e10600; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px; flex-shrink: 0; margin-top: 2px;">✓</div>
                    <p style="color: #334155; font-size: 14px; margin: 0; line-height: 1.5; font-weight: 500;">
                        Meningkatkan efisiensi layanan juru parkir dengan pencatatan yang terintegrasi langsung ke dalam sistem database.
                    </p>
                </div>
            </div>
        </div>

        <!-- Sisi Kanan: Gambar Laptop Tanpa Kotak -->
        <div style="flex: 1; min-width: 300px; display: flex; justify-content: center;">
            <img src="{{ asset('temlanding/assets/images/leptop.jpg') }}" alt="Ilustrasi Mandiri Parking" style="width: 100%; max-width: 480px; height: auto;">
        </div>

    </div>
</section>
   <!-- Area Parkir Section (Background Putih, Kartu Mengambang & Tombol Interaktif) -->
<section id="area-parkir" style="background-color: #ffffff; padding: 70px 16px;">
    <div style="max-width: 1140px; margin: 0 auto;">
        
        <!-- Header Section -->
        <div style="text-align: center; margin-bottom: 48px;">
            <h2 style="color: #111827 !important; font-size: 32px; font-weight: 900; margin: 0 0 12px 0;">Area & Kapasitas Parkir</h2>
            <p style="color: #6b7280 !important; font-size: 16px; max-width: 600px; margin: 0 auto; line-height: 1.5;">
                Pemantauan langsung ketersediaan slot kapasitas di setiap zona area parkir utama secara real-time.
            </p>
        </div>

        <!-- GRID 4 KARTU AREA PARKIR -->
        <div style="display: flex; gap: 24px; flex-wrap: wrap; justify-content: center; margin-bottom: 40px;">
            @forelse($areas ?? [] as $area)
                @php
                    $sisaSlot = $area->kapasitas - $area->terisi;
                    $persentase = $area->kapasitas > 0 ? ($sisaSlot / $area->kapasitas) * 100 : 0;
                    $statusWarna = $persentase > 20 ? '#10b981' : ($persentase > 0 ? '#f59e0b' : '#ef4444');
                    $statusBg = $persentase > 20 ? '#e6f4ea' : ($persentase > 0 ? '#fef3c7' : '#fee2e2');
                    $statusTeks = $persentase > 20 ? 'Tersedia' : ($persentase > 0 ? 'Terbatas' : 'Penuh');
                @endphp

                <!-- KARTU AREA PARKIR (PRESISI REFERENSI + EFEK MENGAMBANG) -->
                <div style="flex: 1 1 270px; max-width: 290px; background-color: #ffffff; border-radius: 28px; padding: 24px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04); box-sizing: border-box; position: relative; overflow: hidden; border: 1.5px solid #f1f5f9; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;"
                     onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 35px rgba(225, 6, 0, 0.12)'; this.style.borderColor='#ffe8ed';" 
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 20px rgba(0, 0, 0, 0.04)'; this.style.borderColor='#f1f5f9';">
                    
                    <!-- Aksen Garis Merah Diagonal Pojok Kiri Atas -->
                    <div style="position: absolute; top: 12px; left: -18px; width: 60px; height: 5px; background-color: #ff2a55; transform: rotate(-45deg);"></div>
                    <div style="position: absolute; top: 20px; left: -18px; width: 60px; height: 3px; background-color: #e10600; transform: rotate(-45deg);"></div>

                    <div>
                        <!-- Header: Ikon Utama & Badge Status -->
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
                            <!-- Ikon Gedung Merah/Pink -->
                            <div style="width: 58px; height: 58px; border-radius: 18px; background: linear-gradient(135deg, #e10600 0%, #ff2a55 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 18px rgba(225, 6, 0, 0.3);">
                                <svg style="width: 30px; height: 30px; color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                            </div>

                            <!-- Badge Status -->
                            <div style="display: flex; align-items: center; gap: 6px; background-color: {{ $statusBg }}; border: 1px solid {{ $statusWarna }}40; padding: 5px 12px; border-radius: 20px;">
                                <span style="width: 7px; height: 7px; border-radius: 50%; background-color: {{ $statusWarna }};"></span>
                                <span style="color: {{ $statusWarna }}; font-size: 12px; font-weight: 700;">{{ $statusTeks }}</span>
                            </div>
                        </div>

                        <!-- Nama Area Parkir & Subtitle -->
                        <h3 style="color: #111827 !important; font-size: 20px; font-weight: 800; margin: 0 0 6px 0; line-height: 1.2;">
                            {{ $area->nama_area }}
                        </h3>
                        <div style="display: flex; align-items: center; gap: 6px; color: #6b7280; margin-bottom: 20px;">
                            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8m-8 4h8m-8 4h4m-6 4h12a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            <span style="font-size: 13px; font-weight: 500;">Kapasitas Keseluruhan</span>
                        </div>

                        <!-- Kotak 2 Kolom (Terisi & Total) -->
                        <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 14px 12px; margin-bottom: 12px; display: flex; align-items: center;">
                            <!-- Kolom Terisi -->
                            <div style="flex: 1; text-align: center;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 6px; color: #ff2a55; font-size: 12px; font-weight: 600; margin-bottom: 4px;">
                                    <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8m-8 4h8m-8 4h4m-6 4h12a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                    Terisi
                                </div>
                                <span style="font-size: 26px; font-weight: 900; color: #111827; display: block; line-height: 1;">{{ $area->terisi }}</span>
                            </div>

                            <!-- Pembatas Garis Tengah -->
                            <div style="width: 1px; height: 36px; background-color: #cbd5e1;"></div>

                            <!-- Kolom Total -->
                            <div style="flex: 1; text-align: center;">
                                <div style="display: flex; align-items: center; justify-content: center; gap: 6px; color: #64748b; font-size: 12px; font-weight: 600; margin-bottom: 4px;">
                                    <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                    Total
                                </div>
                                <span style="font-size: 26px; font-weight: 900; color: #111827; display: block; line-height: 1;">{{ $area->kapasitas }}</span>
                            </div>
                        </div>

                        <!-- Baris Slot Kosong (Dengan Aksen Garis Merah Pojok Kanan) -->
                        <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 12px 16px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; position: relative; overflow: hidden;">
                            <!-- Aksen Garis Merah Diagonal Kanan Bawah Baris -->
                            <div style="position: absolute; bottom: 8px; right: -15px; width: 50px; height: 4px; background-color: #ff2a55; transform: rotate(-45deg);"></div>
                            <div style="position: absolute; bottom: 14px; right: -15px; width: 50px; height: 3px; background-color: #e10600; transform: rotate(-45deg);"></div>

                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="width: 26px; height: 26px; border-radius: 8px; border: 1.5px solid #ff2a55; color: #ff2a55; font-weight: 900; font-size: 12px; display: flex; align-items: center; justify-content: center;">P</div>
                                <span style="font-size: 13px; font-weight: 600; color: #475569;">Slot Kosong</span>
                            </div>
                            <span style="font-size: 22px; font-weight: 900; color: #111827;">{{ $sisaSlot }}</span>
                        </div>
                    </div>

                    <!-- Tombol "Lihat Denah" (Terhubung ke detail ID area) -->
                    <a href="{{ route('landing.area.detail', $area->id) }}" 
                       style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; background-color: transparent; color: #ff2a55; border: 1.5px solid #ff2a55; font-weight: 800; font-size: 14px; padding: 12px; border-radius: 30px; text-decoration: none; transition: all 0.3s ease; box-sizing: border-box;"
                       onmouseover="this.style.backgroundColor='#ff2a55'; this.style.color='#ffffff'; this.style.boxShadow='0 6px 18px rgba(255, 42, 85, 0.3)';" 
                       onmouseout="this.style.backgroundColor='transparent'; this.style.color='#ff2a55'; this.style.boxShadow='none';">
                        Lihat Denah &rarr;
                    </a>

                </div>
            @empty
                <p style="color: #6b7280; text-align: center; width: 100%;">Belum ada data area parkir yang ditambahkan dari admin panel.</p>
            @endforelse
        </div>

        <!-- Tombol Lihat Semua Area Parkir Bawah (Terhubung ke halaman daftar semua area) -->
        @if(isset($areas) && count($areas) > 0)
            <div style="text-align: center; margin-top: 30px;">
                <a href="{{ route('landing.areas') }}" 
                   style="display: inline-block; background: linear-gradient(90deg, #e10600 0%, #ff2a55 100%); color: #ffffff; font-weight: 800; font-size: 15px; padding: 14px 40px; border-radius: 30px; text-decoration: none; box-shadow: 0 8px 20px rgba(225, 6, 0, 0.25); transition: all 0.3s ease;" 
                   onmouseover="this.style.opacity='0.9'; this.style.transform='translateY(-2px)';" 
                   onmouseout="this.style.opacity='1'; this.style.transform='translateY(0)';">
                    Lihat Semua Area Parkir &rarr;
                </a>
            </div>
        @endif

    </div>
</section>
   
@endsection