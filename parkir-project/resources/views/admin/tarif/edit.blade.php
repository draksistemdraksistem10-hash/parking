@extends('layouts.app-admin')

@section('title', 'Edit Tarif Parkir')

@section('content')
<div class="mt-6 ml-3">
    <div class="panel w-full max-w-md">

        <!-- Tombol Kembali -->
        <div class="mb-6">
            <a href="{{ route('admin.tarif.index') }}" class="text-primary hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> Kembali
            </a>
        </div>

        <!-- Error -->
        @if($errors->any())
            <div class="alert alert-danger mb-5">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.tarif.update', $tarif->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Jenis Kendaraan -->
            <div class="mb-5">
                <label class="block mb-2 font-semibold dark:text-white">
                    Jenis Kendaraan
                </label>
                <input type="text"
                       name="jenis_kendaraan"
                       value="{{ old('jenis_kendaraan', $tarif->jenis_kendaraan) }}"
                       class="form-input w-full"
                       placeholder="Contoh: Motor, Mobil, Truk"
                       required>
            </div>

            <!-- Tarif per Jam -->
            <div class="mb-5">
                <label class="block mb-2 font-semibold dark:text-white">
                    Tarif per Jam (Rp)
                </label>
                <input type="number"
                       name="tarif_per_jam"
                       value="{{ old('tarif_per_jam', $tarif->tarif_per_jam) }}"
                       class="form-input w-full"
                       placeholder="Contoh: 3000"
                       min="0"
                       required>
            </div>

            <!-- Button -->
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.tarif.index') }}"
                   class="btn btn-outline-secondary">
                    Batal
                </a>

                <button type="submit"
                        class="btn btn-primary">
                    <i class="fas fa-save mr-2"></i> Update
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
