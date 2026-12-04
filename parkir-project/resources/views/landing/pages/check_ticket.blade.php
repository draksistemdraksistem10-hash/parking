@extends('landing.layouts.app')

@section('content')
<section style="background-color: #ffffff; padding: 70px 16px; min-height: 80vh;">
    <div style="max-width: 900px; margin: 0 auto;">
        
        <!-- Header Halaman -->
        <div style="text-align: center; margin-bottom: 40px;">
            <div style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 12px; font-size: 14px; color: #64748b;">
                <a href="{{ route('landing.index') }}" style="color: #64748b; text-decoration: none; display: flex; align-items: center; gap: 4px;">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Beranda
                </a>
                <span>/</span>
                <span style="color: #ff2a55; font-weight: 700;">Cek Tiket</span>
            </div>

            <h1 style="color: #111827 !important; font-size: 36px; font-weight: 900; margin: 0 0 12px 0;">Cek Status Tiket Parkir</h1>
            <p style="color: #6b7280 !important; font-size: 16px; max-width: 600px; margin: 0 auto; line-height: 1.5;">
                Masukkan nomor plat kendaraan Anda untuk melihat rincian status dan durasi parkir secara real-time.
            </p>
        </div>

        <!-- KARTU PENCARIAN -->
        <div style="background-color: #ffffff; border-radius: 28px; padding: 36px 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1.5px solid #f1f5f9; position: relative; overflow: hidden; margin-bottom: 30px;">
            
            <div style="position: absolute; top: 12px; left: -18px; width: 60px; height: 5px; background-color: #ff2a55; transform: rotate(-45deg);"></div>
            <div style="position: absolute; top: 20px; left: -18px; width: 60px; height: 3px; background-color: #e10600; transform: rotate(-45deg);"></div>

            <form action="{{ route('landing.cek_tiket') }}" method="GET" style="display: flex; flex-direction: column; gap: 20px;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 8px;">Nomor Plat Kendaraan</label>
                    <div style="display: flex; gap: 12px;">
                        <input type="text" name="keyword" value="{{ $keyword ?? '' }}" placeholder="Contoh: B 1234 XYZ" required
                               style="flex: 1; padding: 14px 18px; border-radius: 16px; border: 1.5px solid #cbd5e1; font-size: 14px; background-color: #f8fafc; color: #111827; font-weight: 600; outline: none; box-sizing: border-box;">
                        
                        <button type="submit" 
                                style="background: linear-gradient(90deg, #e10600 0%, #ff2a55 100%); color: #ffffff; border: none; font-weight: 800; font-size: 14px; padding: 0 28px; border-radius: 16px; cursor: pointer; box-shadow: 0 6px 18px rgba(225, 6, 0, 0.25);">
                            Cari Tiket
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- HASIL PENCARIAN DARI TABEL tb_transaksi -->
        @if(isset($keyword))
            @if($transaksi)
                <div style="background-color: #ffffff; border-radius: 28px; padding: 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1.5px solid #e2e8f0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px;">
                        <div>
                            <span style="background-color: #e6f4ea; color: #10b981; font-size: 12px; font-weight: 700; padding: 4px 12px; border-radius: 20px;">Parkir Aktif</span>
                            <h3 style="color: #111827; font-size: 22px; font-weight: 900; margin: 8px 0 0 0;">{{ $transaksi->kendaraan->plat_nomor ?? '-' }}</h3>
                        </div>
                        <span style="color: #64748b; font-size: 13px; font-weight: 600;">ID Transaksi: #{{ $transaksi->id }}</span>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-bottom: 24px;">
                        <div style="background-color: #f8fafc; padding: 16px; border-radius: 16px; border: 1px solid #e2e8f0;">
                            <span style="font-size: 12px; color: #64748b; font-weight: 600; display: block; margin-bottom: 4px;">Zona Area Parkir</span>
                            <span style="font-size: 16px; font-weight: 800; color: #111827;">{{ $transaksi->area->nama_area ?? '-' }}</span>
                        </div>
                        <div style="background-color: #f8fafc; padding: 16px; border-radius: 16px; border: 1px solid #e2e8f0;">
                            <span style="font-size: 12px; color: #64748b; font-weight: 600; display: block; margin-bottom: 4px;">Waktu Masuk</span>
                            <span style="font-size: 16px; font-weight: 800; color: #111827;">{{ $transaksi->waktu_masuk }}</span>
                        </div>
                    </div>

                    <div style="background: linear-gradient(135deg, #fff1f3 0%, #ffffff 100%); border: 1.5px solid #ffccd5; border-radius: 18px; padding: 20px; text-align: center;">
                        <span style="font-size: 13px; color: #64748b; font-weight: 600; display: block; margin-bottom: 4px;">Tarif per Jam</span>
                        <span style="font-size: 24px; font-weight: 900; color: #ff2a55;">Rp {{ number_format($transaksi->tarif->tarif_per_jam ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
            @else
                <div style="background-color: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 24px; padding: 40px; text-align: center;">
                    <h4 style="color: #111827; font-size: 18px; font-weight: 800; margin: 0 0 6px 0;">Kendaraan Tidak Ditemukan</h4>
                    <p style="color: #64748b; font-size: 14px; margin: 0;">Nomor plat "{{ $keyword }}" tidak ditemukan atau kendaraan sudah keluar area parkir.</p>
                </div>
            @endif
        @endif

    </div>
</section>
@endsection