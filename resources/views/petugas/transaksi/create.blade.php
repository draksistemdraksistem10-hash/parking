@extends('layouts.app-petugas')

@section('title', 'Check-in Kendaraan')

@section('content')
    <div class="mt-6 ml-3">
        <div class="panel w-full max-w-md">

            <!-- Tombol Kembali -->
            <div class="mb-6">
                <a href="{{ route('petugas.dashboard') }}" class="text-primary hover:underline">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali
                </a>
            </div>

            <!-- Error -->
            @if ($errors->any())
                <div class="alert alert-danger mb-5">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('petugas.transaksi.store') }}" method="POST">
                @csrf

                <!-- Kendaraan -->
                <div class="mb-5">
                    <label class="block mb-2 font-semibold dark:text-white">Kendaraan</label>
                    <select name="id_kendaraan" class="form-select w-full" required>
                        <option value="">-- Pilih Kendaraan --</option>
                        @foreach ($kendaraan as $k)
                            <option value="{{ $k->id }}" {{ old('id_kendaraan') == $k->id ? 'selected' : '' }}>
                                {{ $k->plat_nomor }} - {{ $k->jenis_kendaraan }} ({{ $k->pemilik }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Area Parkir -->
                <div class="mb-5">
                    <label class="block mb-2 font-semibold dark:text-white">Area Parkir</label>
                    <select name="id_area" class="form-select w-full" required>
                        <option value="">-- Pilih Area --</option>
                        @foreach ($area_parkir as $a)
                            <option value="{{ $a->id }}" {{ old('id_area') == $a->id ? 'selected' : '' }}>
                                {{ $a->nama_area }} (Terisi {{ $a->terisi }}/{{ $a->kapasitas }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Tarif -->
                <div class="mb-5">
                    <label class="block mb-2 font-semibold dark:text-white">Tarif</label>
                    <select name="id_tarif" class="form-select w-full" required>
                        <option value="">-- Pilih Tarif --</option>
                        @foreach ($tarif as $t)
                            <option value="{{ $t->id }}" {{ old('id_tarif') == $t->id ? 'selected' : '' }}>
                                {{ $t->jenis_kendaraan }} - Rp{{ number_format($t->tarif_per_jam, 0, ',', '.') }}/jam
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Button -->
                <div class="flex justify-end gap-3">
                    <a href="{{ route('petugas.dashboard') }}" class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i> Catat Masuk
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection
