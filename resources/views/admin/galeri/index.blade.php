@extends('layouts.admin')

@section('title', 'Galeri')

@section('content')
@include('tamplate.Admin_nav')

<div class="max-w-6xl mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4 text-gray-800">📷 Galeri Foto</h2>
    <a href="{{ route('galeri.create') }}"
        class="inline-block mb-4 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2 rounded shadow">
        <i class="fas fa-plus-circle"></i> Tambah Foto
    </a>


    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
        @forelse($galeris as $index => $foto)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden flex flex-col">
                <img src="{{ asset('storage/' . $foto->gambar) }}" alt="Foto Galeri"
                    class="w-full h-40 object-cover">

                <div class="p-3 flex justify-between items-center border-t mt-auto">
                    <span class="text-sm text-gray-500 italic">No.{{ $index + 1 }}</span>
                    <form action="{{ route('galeri.destroy', $foto->id) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-sm text-red-600 hover:underline">
                            <i class="fas fa-trash-alt"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-gray-500 col-span-full text-center">Belum ada foto di galeri.</p>
        @endforelse
    </div>
</div>
@endsection
