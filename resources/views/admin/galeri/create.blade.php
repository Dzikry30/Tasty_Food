@extends('layouts.admin')

@section('title', 'Tambah Galeri')

@section('content')
@include('tamplate.Admin_nav')

<div class="max-w-xl mx-auto mt-6 bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4 text-gray-700">🖼️ Tambah Foto Galeri</h2>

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

    <form action="{{ route('galeri.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Upload Gambar</label>
            <input type="file" name="gambar" required accept="image/*"
                   class="mt-1 block w-full file:py-2 file:px-4 file:bg-gray-100 file:border file:rounded file:text-sm">
        </div>
        <div class="text-end">
            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>
@endsection
