@extends('layouts.admin')

@section('title', 'Pesan Kontak')

@section('content')
@include('tamplate.Admin_nav')

<div class="max-w-6xl mx-auto mt-6 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4 text-gray-800">📩 Pesan Masuk</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
    <table class="min-w-full border text-sm text-left">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2">Nama</th>
                <th class="px-4 py-2">Email</th>
                <th class="px-4 py-2">Subjek</th>
                <th class="px-4 py-2">Pesan</th>
                <th class="px-4 py-2">Tanggal</th>
                <th class="px-4 py-2">Aksi</th> {{-- Kolom baru --}}
            </tr>
        </thead>
        <tbody>
            @forelse($kontaks as $kontak)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $kontak->name }}</td>
                    <td class="px-4 py-2">{{ $kontak->email }}</td>
                    <td class="px-4 py-2">{{ $kontak->subject }}</td>
                    <td class="px-4 py-2">{{ $kontak->message }}</td>
                    <td class="px-4 py-2">{{ $kontak->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}</td>
                    <td class="px-4 py-2">
                        <form action="{{ route('kontak.destroy', $kontak->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center px-4 py-4 text-gray-500">Belum ada pesan masuk</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
