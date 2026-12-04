@extends('landing.layouts.app')

@section('content')
<section style="background-color: #f8fafc; padding: 50px 16px; min-height: 85vh;">
    <div style="max-width: 1100px; margin: 0 auto;">
        
        <!-- Navigasi Breadcrumb / Kembali -->
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 24px; font-size: 14px; color: #64748b;">
            <a href="{{ route('landing.index') }}" style="color: #64748b; text-decoration: none; display: flex; align-items: center; gap: 4px;">
                <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Beranda
            </a>
            <span>/</span>
            <a href="{{ route('landing.areas') }}" style="color: #64748b; text-decoration: none;">Area Parkir</a>
            <span>/</span>
            <span style="color: #ff2a55; font-weight: 700;">{{ $area->nama_area }}</span>
        </div>

        @php
            $sisaSlot = $area->kapasitas - $area->terisi;
        @endphp

        <!-- SATU KARTU RINGKASAN UTAMA (MEMANJANG PENUH KE KANAN) -->
        <div style="background-color: #ffffff; border-radius: 24px; padding: 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); border: 1px solid #f1f5f9; margin-bottom: 28px;">
            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; margin-bottom: 28px;">
                <div style="display: flex; align-items: center; gap: 20px;">
                    <!-- Ikon Gedung Parkir -->
                    <div style="width: 70px; height: 70px; border-radius: 20px; background: linear-gradient(135deg, #111827 0%, #2b030b 50%, #e10600 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 20px rgba(225, 6, 0, 0.3);">
                        <svg style="width: 36px; height: 36px; color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 6px;">
                            <h1 style="color: #111827; font-size: 24px; font-weight: 900; margin: 0;">{{ $area->nama_area }}</h1>

                        </div>
                        <p style="color: #64748b; font-size: 14px; margin: 0;">Monitoring kapasitas zona secara real-time</p>
                    </div>
                </div>
            </div>

            <!-- Statistik 3 Kolom di Dalam Satu Kartu -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; background-color: #f8fafc; border-radius: 18px; padding: 20px; border: 1px solid #e2e8f0;">
                <div style="text-align: center;">
                    <div style="display: flex; align-items: center; justify-content: center; gap: 6px; color: #64748b; font-size: 12px; font-weight: 600; margin-bottom: 6px;">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        Kapasitas
                    </div>
                    <span style="font-size: 26px; font-weight: 900; color: #111827; display: block;">{{ $area->kapasitas }}</span>
                    <span style="font-size: 11px; color: #94a3b8;">Slot Keseluruhan</span>
                </div>
                <div style="text-align: center; border-left: 1px solid #cbd5e1; border-right: 1px solid #cbd5e1;">
                    <div style="display: flex; align-items: center; justify-content: center; gap: 6px; color: #ff2a55; font-size: 12px; font-weight: 600; margin-bottom: 6px;">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8m-8 4h8m-8 4h4m-6 4h12a2 2 0 002-2V5a2 2 0 00-2-2H6a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        Terisi
                    </div>
                    <span style="font-size: 26px; font-weight: 900; color: #111827; display: block;">{{ $area->terisi }}</span>
                    <span style="font-size: 11px; color: #94a3b8;">Kendaraan Parkir</span>
                </div>
                <div style="text-align: center;">
                    <div style="display: flex; align-items: center; justify-content: center; gap: 6px; color: #10b981; font-size: 12px; font-weight: 600; margin-bottom: 6px;">
                        <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Tersedia
                    </div>
                    <span style="font-size: 26px; font-weight: 900; color: #111827; display: block;">{{ $sisaSlot }}</span>
                    <span style="font-size: 11px; color: #94a3b8;">Slot Kosong</span>
                </div>
            </div>
        </div>

        <!-- PANEL DENAH INTERAKTIF DI BAWAHNYA -->
        <div style="background-color: #ffffff; border-radius: 24px; padding: 28px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); border: 1px solid #f1f5f9;">
            
            <!-- Navigasi Atas Panel Denah -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
                <!-- Tab Menu -->
                <div style="display: flex; background-color: #f1f5f9; padding: 4px; border-radius: 30px;">
                    <button style="background: linear-gradient(90deg, #e10600 0%, #ff2a55 100%); color: #ffffff; border: none; padding: 10px 24px; border-radius: 20px; font-weight: 700; font-size: 13px; cursor: pointer; box-shadow: 0 4px 12px rgba(255,42,85,0.2);">Denah Area</button>
                    <button style="background: transparent; color: #64748b; border: none; padding: 10px 24px; border-radius: 20px; font-weight: 700; font-size: 13px; cursor: pointer;">Info Area</button>
                </div>

               
            </div>

            <!-- Visual Kotak Peta Denah -->
            <div style="background-color: #111827; border-radius: 20px; padding: 40px; position: relative; overflow: hidden; min-height: 420px; display: flex; align-items: center; justify-content: center; box-shadow: inset 0 4px 20px rgba(0,0,0,0.5);">
                
                <!-- Indikator Status di dalam Peta -->
                <div style="position: absolute; top: 20px; right: 20px; background: rgba(17, 24, 39, 0.85); backdrop-filter: blur(8px); border: 1px solid #374151; padding: 12px 18px; border-radius: 14px; display: flex; flex-direction: column; gap: 8px; z-index: 5;">
                    <div style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: #ffffff; font-weight: 600;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #10b981;"></span> Tersedia
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; font-size: 12px; color: #ffffff; font-weight: 600;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #ff2a55;"></span> Terisi
                    </div>
                </div>

                <!-- Ilustrasi Denah Slot Grid -->
                <div style="width: 100%; border: 2px dashed #374151; border-radius: 16px; padding: 60px 20px; text-align: center;">
                    <div style="display: inline-block; background-color: rgba(255,42,85,0.1); color: #ff2a55; padding: 8px 20px; border-radius: 20px; font-size: 13px; font-weight: 800; margin-bottom: 16px;">
                        ZONA PARKIR AKTIF: {{ strtoupper($area->nama_area) }}
                    </div>
                    <p style="color: #9ca3af; font-size: 15px; max-width: 400px; margin: 0 auto; line-height: 1.6;">
                        Layout denah interaktif slot parkir untuk lantai 1 menampilkan status slot secara <em>real-time</em>.
                    </p>
                </div>

            </div>

        </div>

    </div>
</section>
@endsection