@extends('layouts.admin')
@section('title', 'Kelola Tentang Kami')
@section('content')
@include('tamplate.Admin_nav')

<div class="max-w-6xl mx-auto mt-6 space-y-10">
    <h1 class="text-2xl font-bold mb-6">Kelola Tentang Kami</h1>
    @if(session('success'))
        <div class="p-4 bg-green-100 text-green-800 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">



    <!-- DESKRIPSI -->
    <div class="bg-white shadow rounded p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Deskripsi</h2>
            @if ($deskripsi)
                <a href="{{ route('about.edit', $deskripsi->id) }}" class="text-sm text-blue-600 hover:underline">Edit</a>
            @else
                <a href="{{ route('about.create', ['type' => 'deskripsi']) }}" class="text-green-600 hover:underline">Tambah</a>
            @endif
        </div>
        <p class="text-gray-700">{{ $deskripsi->isi ?? 'Belum ada deskripsi.' }}</p>
    </div>

    <!-- VISI -->
    <div class="bg-white shadow rounded p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Visi</h2>
            @if ($visi)
                <a href="{{ route('about.edit', $visi->id) }}" class="text-sm text-blue-600 hover:underline">Edit</a>
            @else
                <a href="{{ route('about.create', ['type' => 'visi']) }}" class="text-green-600 hover:underline">Tambah</a>
            @endif
        </div>
        <p class="text-gray-700">{{ $visi->isi ?? 'Belum ada visi.' }}</p>
    </div>

    <!-- MISI -->
    <div class="bg-white shadow rounded p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Misi</h2>
            @if ($misi)
                <a href="{{ route('about.edit', $misi->id) }}" class="text-sm text-blue-600 hover:underline">Edit</a>
            @else
                <a href="{{ route('about.create', ['type' => 'misi']) }}" class="text-green-600 hover:underline">Tambah</a>
            @endif
        </div>
        <p class="text-gray-700 whitespace-pre-line">{{ $misi->isi ?? 'Belum ada misi.' }}</p>
    </div>
    <!-- KONTAK -->
    <div class="bg-white shadow rounded p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Kontak</h2>
            <a href="{{ route('about.kontak.index') }}" class="text-blue-600 hover:underline text-sm">Kelola Kontak</a>
        </div>
        <ul class="text-gray-700 text-sm space-y-1">
            <li><strong>Email:</strong> {{ $kontak['email']->isi ?? 'Belum diatur' }}</li>
            <li><strong>Phone:</strong> {{ $kontak['phone']->isi ?? 'Belum diatur' }}</li>
            <li><strong>Location:</strong> {{ $kontak['location']->isi ?? 'Belum diatur' }}</li>
            <li><strong>Lihat di Maps:</strong>
                @if(!empty($kontak['location']->isi))
                    <a href="https://www.google.com/maps/search/{{ urlencode($kontak['location']->isi) }}" target="_blank" class="text-blue-600 underline">Buka Maps</a>
                @else
                    Belum diatur
                @endif
            </li>
        </ul>
    </div>
    <!-- FOOTER DESC -->
    <div class="bg-white shadow rounded p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Deskripsi Footer</h2>
            @if ($footer_desc)
                <a href="{{ route('about.edit', $footer_desc->id) }}" class="text-sm text-blue-600 hover:underline">Edit</a>
            @else
                <a href="{{ route('about.create', ['type' => 'footer', 'judul' => 'footer_desc']) }}" class="text-green-600 hover:underline">Tambah</a>
            @endif
        </div>
        <p class="text-gray-700">{{ $footer_desc->isi ?? 'Belum ada deskripsi footer.' }}</p>
    </div>



</div>
@endsection
