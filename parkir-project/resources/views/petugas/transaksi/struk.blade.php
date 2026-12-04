<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Parkir #{{ $transaksi->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @media print {
            .no-print { display: none; }
            body { background: white; }
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center py-10">

    <div class="w-full max-w-sm">
        <div class="bg-white rounded-lg shadow-md p-6 font-mono text-sm">
            <div class="text-center mb-4 border-b border-dashed pb-4">
                <i class="fas fa-parking text-3xl text-green-700"></i>
                <h1 class="text-lg font-bold mt-2">STRUK PARKIR</h1>
                <p class="text-gray-500 text-xs">No. Transaksi: #{{ $transaksi->id }}</p>
            </div>

            <div class="space-y-1 mb-4">
                <div class="flex justify-between">
                    <span class="text-gray-500">Plat Nomor</span>
                    <span class="font-bold">{{ $transaksi->kendaraan->plat_nomor ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Jenis</span>
                    <span>{{ $transaksi->kendaraan->jenis_kendaraan ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Area</span>
                    <span>{{ $transaksi->area->nama_area ?? '-' }}</span>
                </div>
            </div>

            <div class="space-y-1 mb-4 border-t border-dashed pt-3">
                <div class="flex justify-between">
                    <span class="text-gray-500">Waktu Masuk</span>
                    <span>{{ \Carbon\Carbon::parse($transaksi->waktu_masuk)->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Waktu Keluar</span>
                    <span>{{ $transaksi->waktu_keluar ? \Carbon\Carbon::parse($transaksi->waktu_keluar)->format('d/m/Y H:i') : '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Durasi</span>
                    <span>{{ $transaksi->durasi_jam ?? '-' }} jam</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Tarif/jam</span>
                    <span>Rp{{ number_format($transaksi->tarif->tarif_per_jam ?? 0, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="border-t border-dashed pt-3 flex justify-between items-center">
                <span class="font-bold">TOTAL BIAYA</span>
                <span class="font-bold text-lg text-green-700">
                    Rp{{ number_format($transaksi->biaya_total ?? 0, 0, ',', '.') }}
                </span>
            </div>

            <p class="text-center text-xs text-gray-400 mt-4">Terima kasih telah parkir bersama kami</p>
        </div>

        <div class="no-print mt-4 flex gap-2">
            <a href="{{ route('petugas.dashboard') }}" class="flex-1 text-center px-4 py-2 rounded border bg-white hover:bg-gray-50">
                Kembali
            </a>
            <button onclick="window.print()" class="flex-1 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
                <i class="fas fa-print mr-1"></i> Cetak
            </button>
        </div>
    </div>

</body>
</html>
