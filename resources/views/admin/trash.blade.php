@extends('layouts.admin')

@section('title', 'Sampah Data')

@section('content')
<div class="p-6">
    <h1 class="text-2xl font-bold mb-6">🗑️ Data yang Dihapus (Trash)</h1>

    {{-- Alert --}}
    @if (session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded">
            {{ session('success') }}
        </div>
    @endif

    {{-- Galeri --}}
    @if($galeris->count())
    <div class="mb-10">
        <h2 class="text-xl font-semibold mb-3">📷 Galeri</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($galeris as $galeri)
                <div class="bg-white shadow rounded p-4">
                    <img src="{{ asset('storage/' . $galeri->gambar) }}" alt="Galeri" class="w-full h-48 object-cover rounded mb-2">
                    <div class="flex justify-between gap-2">
                        <form action="{{ route('trash.restore', ['type' => 'galeri', 'id' => $galeri->id]) }}" method="POST">
                            @csrf
                            <button class="bg-blue-500 text-white px-3 py-1 rounded">Restore</button>
                        </form>
                        <form action="{{ route('trash.forceDelete', ['type' => 'galeri', 'id' => $galeri->id]) }}" method="POST" onsubmit="return confirm('Hapus permanen?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Berita --}}
    @if($beritas->count())
    <div class="mb-10">
        <h2 class="text-xl font-semibold mb-3">📰 Berita</h2>
        <div class="space-y-4">
            @foreach($beritas as $berita)
                <div class="bg-white shadow rounded p-4">
                    <h3 class="font-bold text-lg">{{ $berita->judul }}</h3>
                    <p class="text-sm text-gray-600 mb-2">{{ Str::limit($berita->isi, 100) }}</p>
                    <div class="flex gap-2">
                        <form action="{{ route('trash.restore', ['type' => 'berita', 'id' => $berita->id]) }}" method="POST">
                            @csrf
                            <button class="bg-blue-500 text-white px-3 py-1 rounded">Restore</button>
                        </form>
                        <form action="{{ route('trash.forceDelete', ['type' => 'berita', 'id' => $berita->id]) }}" method="POST" onsubmit="return confirm('Hapus permanen?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Pesan --}}
    @if($pesans->count())
    <div class="mb-10">
        <h2 class="text-xl font-semibold mb-3">✉️ Pesan</h2>
        <div class="space-y-4">
            @foreach($pesans as $pesan)
                <div class="bg-white shadow rounded p-4">
                    <p><strong>Nama:</strong> {{ $pesan->name }}</p>
                    <p><strong>Email:</strong> {{ $pesan->email }}</p>
                    <p class="mb-2"><strong>Pesan:</strong> {{ \Illuminate\Support\Str::limit($pesan->message, 100) }}</p>
                    <div class="flex gap-2">
                        <form action="{{ route('trash.restore', ['type' => 'pesan', 'id' => $pesan->id]) }}" method="POST">
                            @csrf
                            <button class="bg-blue-500 text-white px-3 py-1 rounded">Restore</button>
                        </form>
                        <form action="{{ route('trash.forceDelete', ['type' => 'pesan', 'id' => $pesan->id]) }}" method="POST" onsubmit="return confirm('Hapus permanen?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 text-white px-3 py-1 rounded">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Jika tidak ada data --}}
    @if($galeris->isEmpty() && $beritas->isEmpty() && $pesans->isEmpty())
        <div class="text-center text-gray-600 py-10">
            <p>Tidak ada data yang terhapus.</p>
        </div>
    @endif
</div>
@endsection
