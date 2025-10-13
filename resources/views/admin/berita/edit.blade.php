@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('content')
@include('tamplate.Admin_nav')

<div class="max-w-3xl mx-auto mt-6 bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">✏️ Edit Berita</h2>
    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-gray-700">Judul</label>
            <input type="text" name="judul" value="{{ old('judul', $berita->judul) }}" required
                class="w-full mt-1 px-4 py-2 border rounded-md focus:ring-2 focus:ring-orange-400">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Isi Berita</label>
            <textarea name="isi" rows="6" required
                class="w-full mt-1 px-4 py-2 border rounded-md focus:ring-2 focus:ring-orange-400">{{ old('isi', $berita->isi) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Gambar Saat Ini</label><br>
            @if($berita->gambar)
                <img src="{{ asset('storage/' . $berita->gambar) }}" alt="gambar" class="w-32 rounded mb-3">
            @endif
            <input type="file" name="gambar" accept="image/*"
                class="block w-full text-sm text-gray-600 file:bg-gray-100 file:border file:rounded file:py-1 file:px-3 file:text-sm file:cursor-pointer">
        </div>

        <div class="text-end">
            <button type="submit"
                class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md font-semibold transition">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
