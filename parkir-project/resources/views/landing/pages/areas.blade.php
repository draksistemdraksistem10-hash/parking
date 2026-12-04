@extends('landing.layouts.app') {{-- Sesuaikan dengan master layout Anda --}}

@section('content')
<section style="background-color: #ffffff; padding: 70px 16px; min-height: 80vh;">
    <div style="max-width: 1140px; margin: 0 auto;">
        
        <!-- Header Halaman Rata Tengah -->
        <div style="text-align: center; margin-bottom: 48px;">
            <!-- Navigasi Breadcrumb (Di Tengah Atas Judul) -->
            <div style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 12px; font-size: 14px; color: #64748b;">
                <a href="{{ route('landing.index') }}" style="color: #64748b; text-decoration: none; display: flex; align-items: center; gap: 4px;">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Beranda
                </a>
                <span>/</span>
                <span style="color: #ff2a55; font-weight: 700;">Area Parkir</span>
            </div>

            <h2 style="color: #111827; font-size: 32px; font-weight: 900; margin: 0 0 12px 0;">Semua Zona Area Parkir</h2>
            <p style="color: #6b7280; font-size: 16px; max-width: 600px; margin: 0 auto; line-height: 1.5;">
                Daftar lengkap seluruh zona area parkir beserta status ketersediaan slot secara real-time.
            </p>
        </div>

        <!-- Grid Kartu Area Parkir (Di Tengah) -->
        <div style="display: flex; gap: 24px; flex-wrap: wrap; justify-content: center;">
            @forelse($areas ?? [] as $area)
                @php
                    $sisaSlot = $area->kapasitas - $area->terisi;
                    $persentase = $area->kapasitas > 0 ? ($sisaSlot / $area->kapasitas) * 100 : 0;
                    $statusWarna = $persentase > 20 ? '#10b981' : ($persentase > 0 ? '#f59e0b' : '#ef4444');
                    $statusBg = $persentase > 20 ? '#e6f4ea' : ($persentase > 0 ? '#fef3c7' : '#fee2e2');
                    $statusTeks = $persentase > 20 ? 'Tersedia' : ($persentase > 0 ? 'Terbatas' : 'Penuh');
                @endphp

                <div style="flex: 1 1 270px; max-width: 290px; background-color: #ffffff; border-radius: 28px; padding: 24px; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04); box-sizing: border-box; position: relative; overflow: hidden; border: 1.5px solid #f1f5f9; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);"
                     onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(225, 6, 0, 0.12)'; this.style.borderColor='#ffe8ed';" 
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 20px rgba(0, 0, 0, 0.04)'; this.style.borderColor='#f1f5f9';">
                    
                    <!-- Aksen Garis Merah Diagonal -->
                    <div style="position: absolute; top: 12px; left: -18px; width: 60px; height: 5px; background-color: #ff2a55; transform: rotate(-45deg);"></div>
                    <div style="position: absolute; top: 20px; left: -18px; width: 60px; height: 3px; background-color: #e10600; transform: rotate(-45deg);"></div>

                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
                            <div style="width: 58px; height: 58px; border-radius: 18px; background: linear-gradient(135deg, #e10600 0%, #ff2a55 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 18px rgba(225, 6, 0, 0.3);">
                                <svg style="width: 30px; height: 30px; color: #ffffff;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <div style="display: flex; align-items: center; gap: 6px; background-color: {{ $statusBg }}; border: 1px solid {{ $statusWarna }}40; padding: 5px 12px; border-radius: 20px;">
                                <span style="width: 7px; height: 7px; border-radius: 50%; background-color: {{ $statusWarna }};"></span>
                                <span style="color: {{ $statusWarna }}; font-size: 12px; font-weight: 700;">{{ $statusTeks }}</span>
                            </div>
                        </div>

                        <h3 style="color: #111827; font-size: 20px; font-weight: 800; margin: 0 0 6px 0;">{{ $area->nama_area }}</h3>
                        <p style="color: #6b7280; font-size: 13px; margin: 0 0 20px 0;">Kapasitas Keseluruhan</p>

                        <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 14px 12px; margin-bottom: 12px; display: flex; align-items: center;">
                            <div style="flex: 1; text-align: center;">
                                <span style="display: block; font-size: 12px; color: #ff2a55; font-weight: 600; margin-bottom: 4px;">Terisi</span>
                                <span style="font-size: 26px; font-weight: 900; color: #111827;">{{ $area->terisi }}</span>
                            </div>
                            <div style="width: 1px; height: 36px; background-color: #cbd5e1;"></div>
                            <div style="flex: 1; text-align: center;">
                                <span style="display: block; font-size: 12px; color: #64748b; font-weight: 600; margin-bottom: 4px;">Total</span>
                                <span style="font-size: 26px; font-weight: 900; color: #111827;">{{ $area->kapasitas }}</span>
                            </div>
                        </div>

                        <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 12px 16px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between;">
                            <span style="font-size: 13px; font-weight: 600; color: #475569;">Slot Kosong</span>
                            <span style="font-size: 22px; font-weight: 900; color: #111827;">{{ $sisaSlot }}</span>
                        </div>
                    </div>

                    <a href="{{ route('landing.area.detail', $area->id) }}" 
                       style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; background-color: transparent; color: #ff2a55; border: 1.5px solid #ff2a55; font-weight: 800; font-size: 14px; padding: 12px; border-radius: 30px; text-decoration: none; transition: all 0.3s ease;"
                       onmouseover="this.style.backgroundColor='#ff2a55'; this.style.color='#ffffff'; this.style.boxShadow='0 6px 18px rgba(255, 42, 85, 0.3)';" 
                       onmouseout="this.style.backgroundColor='transparent'; this.style.color='#ff2a55'; this.style.boxShadow='none';">
                        Lihat Denah &rarr;
                    </a>
                </div>
            @empty
                <p style="color: #6b7280; text-align: center; width: 100%;">Belum ada data area parkir.</p>
            @endforelse
        </div>

    </div>
</section>
@endsection