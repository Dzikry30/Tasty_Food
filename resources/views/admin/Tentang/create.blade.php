@extends('layouts.admin')

@section('title', 'Tambah ' . ucfirst($type))

@section('content')
@include('tamplate.Admin_nav')

<div class="max-w-3xl mx-auto mt-6 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Tambah {{ ucfirst($type) }}</h2>

    <form action="{{ route('about.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Type (hidden) -->
        <input type="hidden" name="type" value="{{ $type }}">

        <!-- Judul -->
        <div class="mb-4">
            <label class="block mb-1 font-medium">Judul</label>
            <input type="text" name="judul" value="{{ old('judul') }}" class="w-full border rounded px-3 py-2" required>
            @error('judul')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Isi -->
        <div class="mb-4">
            <label class="block mb-1 font-medium">Isi</label>
            <textarea name="isi" rows="6" class="w-full border rounded px-3 py-2" required>{{ old('isi') }}</textarea>
            @error('isi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Gambar 1 -->
        <div class="mb-4">
            <label class="block mb-1 font-medium">Gambar 1 (Opsional)</label>
            <input type="file" name="gambar_1" class="w-full border rounded px-3 py-2">
            @error('gambar_1')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Gambar 2 -->
        <div class="mb-4">
            <label class="block mb-1 font-medium">Gambar 2 (Opsional)</label>
            <input type="file" name="gambar_2" class="w-full border rounded px-3 py-2">
            @error('gambar_2')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol -->
        <div class="flex justify-end">
            <a href="{{ route('about.index') }}" class="px-4 py-2 text-gray-600 hover:underline">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded ml-2">Simpan</button>
        </div>
    </form>
</div>
@endsection
