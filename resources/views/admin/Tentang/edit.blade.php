@extends('layouts.admin')

@section('title', 'Edit ' . ucfirst($section->type))

@section('content')
@include('tamplate.Admin_nav')

<div class="max-w-3xl mx-auto mt-6 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Edit {{ ucfirst($section->type) }}</h2>

    <form action="{{ route('about.update', $section->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Type (readonly via hidden input) -->
        <input type="hidden" name="type" value="{{ $section->type }}">

        <!-- Judul -->
        <div class="mb-4">
            <label class="block mb-1 font-medium">Judul</label>
            <input type="text" name="judul" value="{{ old('judul', $section->judul) }}" class="w-full border rounded px-3 py-2" required>
            @error('judul')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Isi -->
        <div class="mb-4">
            <label class="block mb-1 font-medium">Isi</label>
            <textarea name="isi" rows="6" class="w-full border rounded px-3 py-2" required>{{ old('isi', $section->isi) }}</textarea>
            @error('isi')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Gambar 1 -->
        <div class="mb-4">
            <label class="block mb-1 font-medium">Gambar 1</label>
            @if ($section->gambar_1)
                <img src="{{ asset('storage/' . $section->gambar_1) }}" class="mb-2 w-40 rounded shadow">
            @endif
            <input type="file" name="gambar_1" class="w-full border rounded px-3 py-2">
            @error('gambar_1')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Gambar 2 -->
        <div class="mb-4">
            <label class="block mb-1 font-medium">Gambar 2</label>
            @if ($section->gambar_2)
                <img src="{{ asset('storage/' . $section->gambar_2) }}" class="mb-2 w-40 rounded shadow">
            @endif
            <input type="file" name="gambar_2" class="w-full border rounded px-3 py-2">
            @error('gambar_2')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol -->
        <div class="flex justify-end">
            <a href="{{ route('about.index') }}" class="px-4 py-2 text-gray-600 hover:underline">Batal</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded ml-2">Perbarui</button>
        </div>
    </form>
</div>
@endsection
