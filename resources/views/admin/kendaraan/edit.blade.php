@extends('layouts.app-admin')

@section('title', 'Edit Kendaraan')

@section('content')
    <div class="mt-6 ml-3">
        <div class="panel w-full max-w-md">


            <!-- Tombol Kembali -->
            <div class="mb-6">
                <a href="{{ route('admin.kendaraan.index') }}" class="text-primary hover:underline">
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

            <form action="{{ route('admin.kendaraan.update', $kendaraan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Plat Nomor -->
                <div class="mb-5">
                    <label class="block mb-2 font-semibold dark:text-white">Plat Nomor</label>
                    <input type="text" name="plat_nomor" value="{{ old('plat_nomor', $kendaraan->plat_nomor) }}" class="form-input w-full"
                        placeholder="Contoh: B 1234 XYZ" required>
                </div>

                <!-- Jenis Kendaraan -->
                <div class="mb-5">
                    <label class="block mb-2 font-semibold dark:text-white">Jenis Kendaraan</label>
                    <input type="text" name="jenis_kendaraan" value="{{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan) }}" class="form-input w-full"
                        placeholder="Contoh: Mobil, Motor, Truk" required>
                </div>

                <!-- Warna -->
                <div class="mb-5">
                    <label class="block mb-2 font-semibold dark:text-white">Warna</label>
                    <input type="text" name="warna" value="{{ old('warna', $kendaraan->warna) }}" class="form-input w-full"
                        placeholder="Contoh: Merah, Hitam, Putih" required>
                </div>

                <!-- Pemilik -->
                <div class="mb-5">
                    <label class="block mb-2 font-semibold dark:text-white">Pemilik</label>
                    <input type="text" name="pemilik" value="{{ old('pemilik', $kendaraan->pemilik) }}" class="form-input w-full"
                        placeholder="Nama Pemilik Kendaraan" required>
                </div>

                <!-- Button -->
                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.kendaraan.index') }}" class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i> Update
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection
