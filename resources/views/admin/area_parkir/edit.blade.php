@extends('layouts.app-admin')

@section('title', 'Edit Area Parkir')

@section('content')
<div class="mt-6 ml-3">
    <div class="panel w-full max-w-md">

        <!-- Tombol Kembali -->
        <div class="mb-6">
            <a href="{{ route('admin.area_parkir.index') }}" class="text-primary hover:underline">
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

        <form action="{{ route('admin.area_parkir.update', $area_parkir->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nama Area -->
            <div class="mb-5">
                <label class="block mb-2 font-semibold dark:text-white">
                    Nama Area
                </label>
                <input type="text"
                       name="nama_area"
                       value="{{ old('nama_area', $area_parkir->nama_area) }}"
                       class="form-input w-full"
                       placeholder="Contoh: Area A, Lantai 1, Outdoor"
                       required>
            </div>

            <!-- Kapasitas -->
            <div class="mb-5">
                <label class="block mb-2 font-semibold dark:text-white">
                    Kapasitas (Jumlah Kendaraan)
                </label>
                <input type="number"
                       name="kapasitas"
                       value="{{ old('kapasitas', $area_parkir->kapasitas) }}"
                       class="form-input w-full"
                       placeholder="Contoh: 50"
                       min="1"
                       required>
            </div>

            <!-- Button -->
            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.area_parkir.index') }}"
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
