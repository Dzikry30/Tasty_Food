@extends('layouts.admin')

@section('title', 'Data Berita')

@section('content')
@include('tamplate.Admin_nav')

<div class="mb-6 bg-white p-4 rounded-lg shadow flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800 mb-1">📰 Data Berita</h1>
        <p class="text-sm text-gray-600">
            Berikut adalah daftar berita yang telah ditambahkan. Anda dapat melihat, mengedit, atau menghapus berita yang ada.
        </p>
    </div>

    <a href="{{ route('berita.create') }}"
       class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2 rounded shadow inline-flex items-center gap-2">
        <i class="fas fa-plus"></i> Tambah Berita
    </a>
</div>


{{-- Alert --}}
@if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif

<div class="overflow-x-auto bg-white rounded-lg shadow-md p-4">
    <table class="min-w-full text-sm text-left text-gray-700">
        <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-2">No</th>
                <th class="px-4 py-2">Foto</th>
                <th class="px-4 py-2">Judul</th>
                <th class="px-4 py-2">Tanggal</th>
                <th class="px-4 py-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($beritas as $index => $berita)
                <tr class="border-t hover:bg-gray-50 transition">
                    <td class="px-4 py-2">{{ $index + 1 }}</td>
                    <td class="px-4 py-2">
                        @if($berita->gambar)
                            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Foto Berita"
                                 class="w-24 h-16 object-cover rounded shadow border border-gray-200">
                        @else
                            <span class="text-gray-400 italic">Tidak ada gambar</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 font-medium text-gray-900">{{ $berita->judul }}</td>
                    <td class="px-4 py-2">{{ $berita->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-2 flex flex-wrap gap-2">
                        <a href="{{ route('berita.show', $berita->id) }}"
                           class="text-green-600 hover:underline text-sm" title="Lihat Detail">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                        <a href="{{ route('berita.edit', $berita->id) }}"
                           class="text-blue-600 hover:underline text-sm" title="Edit Berita">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('berita.destroy', $berita->id) }}" method="POST" class="inline-block"
                              onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-sm" title="Hapus Berita">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-4 text-center text-gray-500">Belum ada berita</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
