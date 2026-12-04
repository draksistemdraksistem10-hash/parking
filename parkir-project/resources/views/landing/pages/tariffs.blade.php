@extends('landing.layouts.app')

@section('content')
<section id="parking-tariffs" style="background-color: #ffffff; padding: 70px 16px; min-height: 80vh;">
    <div style="max-width: 1140px; margin: 0 auto;">
        
        <!-- Header Halaman -->
        <div style="text-align: center; margin-bottom: 40px;">
            <div style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 12px; font-size: 14px; color: #64748b;">
                <a href="{{ route('landing.index') }}" style="color: #64748b; text-decoration: none; display: flex; align-items: center; gap: 4px;">
                    <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Beranda
                </a>
                <span>/</span>
                <span style="color: #ff2a55; font-weight: 700;">Tarif Parkir</span>
            </div>

            <h1 style="color: #111827 !important; font-size: 36px; font-weight: 900; margin: 0 0 12px 0;">Tarif Resmi Layanan Parkir</h1>
            <p style="color: #6b7280 !important; font-size: 16px; max-width: 600px; margin: 0 auto; line-height: 1.5;">
                Rincian biaya parkir berdasarkan jenis kendaraan yang terintegrasi langsung dengan database sistem kami.
            </p>
        </div>

        <!-- 1. BAGIAN ATAS: GRID KARTU DAFTAR TARIF RESMI -->
        <div style="text-align: center; margin-bottom: 24px;">
            <h3 style="color: #111827; font-size: 22px; font-weight: 800; margin: 0;">Rincian Tarif Resmi Per Jam</h3>
        </div>

        <div style="display: flex; gap: 24px; flex-wrap: wrap; justify-content: center; margin-bottom: 60px;">
            @forelse($tarifs ?? [] as $tarif)
                <div style="flex: 1 1 270px; max-width: 290px; background-color: #ffffff; border-radius: 28px; padding: 32px 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1.5px solid #f1f5f9; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between; transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;"
                     onmouseover="this.style.transform='translateY(-8px)'; this.style.boxShadow='0 20px 40px rgba(225, 6, 0, 0.12)'; this.style.borderColor='#ffe8ed';" 
                     onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.05)'; this.style.borderColor='#f1f5f9';">
                    
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                            <h3 style="color: #111827 !important; font-size: 20px; font-weight: 800; margin: 0; text-transform: capitalize;">{{ $tarif->jenis_kendaraan }}</h3>
                            <span style="background-color: #e0f2fe; color: #0284c7; font-size: 12px; font-weight: 700; padding: 4px 12px; border-radius: 20px;">Kendaraan</span>
                        </div>

                        <div style="margin-bottom: 28px; padding-bottom: 20px; border-bottom: 1px solid #f1f5f9;">
                            <span style="font-size: 13px; color: #6b7280; display: block; font-weight: 600;">Tarif per Jam</span>
                            <div style="display: flex; align-items: baseline; gap: 4px; margin-top: 6px;">
                                <span style="font-size: 28px; font-weight: 900; color: #111827;">Rp {{ number_format($tarif->tarif_per_jam, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('landing.areas') }}" 
                       style="display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; background-color: transparent; color: #ff2a55; border: 1.5px solid #ff2a55; font-weight: 800; font-size: 14px; padding: 12px; border-radius: 30px; text-decoration: none; transition: all 0.3s ease; box-sizing: border-box;"
                       onmouseover="this.style.backgroundColor='#ff2a55'; this.style.color='#ffffff'; this.style.boxShadow='0 6px 18px rgba(255, 42, 85, 0.3)';" 
                       onmouseout="this.style.backgroundColor='transparent'; this.style.color='#ff2a55'; this.style.boxShadow='none';">
                        Cek Ketersediaan Slot &rarr;
                    </a>
                </div>
            @empty
                <p style="color: #6b7280; text-align: center; width: 100%;">Belum ada data tarif yang ditambahkan dari admin panel.</p>
            @endforelse
        </div>

        <!-- 2. BAGIAN BAWAH: FITUR KALKULATOR ESTIMASI BIAYA -->
        <div style="background-color: #ffffff; border-radius: 28px; padding: 36px 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1.5px solid #f1f5f9; max-width: 680px; margin: 0 auto; box-sizing: border-box;">
            
            <div style="text-align: center; margin-bottom: 28px;">
                <span style="background-color: #ffeef1; color: #ff2a55; font-size: 12px; font-weight: 800; padding: 5px 14px; border-radius: 20px; display: inline-block; margin-bottom: 8px;">Kalkulator Pengunjung</span>
                <h3 style="color: #111827; font-size: 22px; font-weight: 800; margin: 0 0 6px 0;">Hitung Estimasi Biaya Parkir Anda</h3>
                <p style="color: #64748b; font-size: 13px; margin: 0;">Pilih kendaraan dan waktu parkir untuk mengetahui estimasi total biaya.</p>
            </div>

            <div style="display: flex; flex-direction: column; gap: 20px;">
                
                <!-- Pilih Jenis Kendaraan -->
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 8px;">Jenis Kendaraan</label>
                    <select id="simulasi_tarif" style="width: 100%; padding: 14px 16px; border-radius: 16px; border: 1.5px solid #cbd5e1; font-size: 14px; background-color: #f8fafc; color: #111827; font-weight: 600; outline: none; box-sizing: border-box; cursor: pointer;">
                        @forelse($tarifs ?? [] as $tarif)
                            <option value="{{ $tarif->tarif_per_jam }}">
                                {{ ucfirst($tarif->jenis_kendaraan) }} — Rp {{ number_format($tarif->tarif_per_jam, 0, ',', '.') }} / jam
                            </option>
                        @empty
                            <option value="0">Data tarif belum tersedia</option>
                        @endforelse
                    </select>
                </div>

                <!-- Jam Masuk & Jam Keluar -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 8px;">Jam Masuk Parkir</label>
                        <input type="time" id="jam_masuk" value="09:00" style="width: 100%; padding: 12px 14px; border-radius: 14px; border: 1.5px solid #cbd5e1; font-size: 14px; background-color: #f8fafc; color: #111827; font-weight: 700; outline: none; box-sizing: border-box;">
                    </div>
                    <div>
                        <label style="display: block; font-size: 13px; font-weight: 700; color: #374151; margin-bottom: 8px;">Rencana Jam Keluar</label>
                        <input type="time" id="jam_keluar" value="12:00" style="width: 100%; padding: 12px 14px; border-radius: 14px; border: 1.5px solid #cbd5e1; font-size: 14px; background-color: #f8fafc; color: #111827; font-weight: 700; outline: none; box-sizing: border-box;">
                    </div>
                </div>

                <!-- Rincian & Total Estimasi -->
                <div style="background: linear-gradient(135deg, #fff1f3 0%, #ffffff 100%); border: 1.5px solid #ffccd5; border-radius: 20px; padding: 20px 24px; margin-top: 6px; box-shadow: 0 4px 15px rgba(255, 42, 85, 0.04);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; font-size: 13px; color: #64748b; font-weight: 600;">
                        <span>Durasi Terhitung:</span>
                        <span id="durasi_teks" style="color: #111827; font-weight: 800;">3 Jam</span>
                    </div>
                    <div style="width: 100%; height: 1px; background-color: #fecdd3; margin-bottom: 12px;"></div>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 14px; color: #111827; font-weight: 800;">Estimasi Total Biaya:</span>
                        <span id="hasil_total" style="font-size: 28px; font-weight: 900; color: #ff2a55;">Rp 0</span>
                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

<!-- Skrip Kalkulator Otomatis Berdasarkan Waktu -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const selectTarif = document.getElementById("simulasi_tarif");
        const inputMasuk = document.getElementById("jam_masuk");
        const inputKeluar = document.getElementById("jam_keluar");
        const textDurasi = document.getElementById("durasi_teks");
        const textTotal = document.getElementById("hasil_total");

        function hitungTarif() {
            if (!selectTarif || !inputMasuk || !inputKeluar || !textTotal) return;

            let tarifPerJam = parseFloat(selectTarif.value) || 0;
            
            let masuk = inputMasuk.value.split(":");
            let keluar = inputKeluar.value.split(":");

            let menitMasuk = parseInt(masuk[0]) * 60 + parseInt(masuk[1]);
            let menitKeluar = parseInt(keluar[0]) * 60 + parseInt(keluar[1]);

            let selisihMenit = menitKeluar - menitMasuk;

            if (selisihMenit <= 0) {
                selisihMenit += 24 * 60;
            }

            let durasiJam = Math.ceil(selisihMenit / 60);
            if (durasiJam < 1) durasiJam = 1;

            let total = tarifPerJam * durasiJam;

            textDurasi.innerText = durasiJam + " Jam (" + inputMasuk.value + " - " + inputKeluar.value + ")";
            textTotal.innerText = "Rp " + total.toLocaleString("id-ID");
        }

        if (selectTarif && inputMasuk && inputKeluar) {
            selectTarif.addEventListener("change", hitungTarif);
            inputMasuk.addEventListener("change", hitungTarif);
            inputKeluar.addEventListener("change", hitungTarif);
            hitungTarif();
        }
    });
</script>
@endsection