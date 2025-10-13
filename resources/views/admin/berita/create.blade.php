@extends('layouts.admin')

@section('title', 'Tambah Berita')

@section('content')
@include('tamplate.Admin_nav')

<div class="max-w-3xl mx-auto mt-6 bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800 text-center">📝 Tambah Berita</h2>
    <div class="mb-4 text-gray-600 text-sm">
        <p>Isi form di bawah ini untuk menambahkan berita baru. Pastikan semua field
        terisi dengan benar.</p>
    </div>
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

    <form action="{{ route('berita.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700">Judul</label>
            <input type="text" name="judul" required
                class="w-full mt-1 px-4 py-2 border rounded-md focus:ring-2 focus:ring-orange-400">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Isi Berita</label>
            <textarea name="isi" rows="6" required
                class="w-full mt-1 px-4 py-2 border rounded-md focus:ring-2 focus:ring-orange-400"></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Gambar</label>
            <input type="file" name="gambar" accept="image/*"
                class="mt-1 block w-full text-sm text-gray-600 file:bg-gray-100 file:border file:rounded file:py-1 file:px-3 file:text-sm file:cursor-pointer">
        </div>

        <div class="text-end">
            <button type="submit"
                class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-2 rounded-md font-semibold transition">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection
