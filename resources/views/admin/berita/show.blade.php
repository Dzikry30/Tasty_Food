@extends('layouts.admin')

@section('title', 'Detail Berita')

@section('content')
@include('tamplate.Admin_nav')

<div class="max-w-3xl mx-auto mt-6 bg-white p-6 rounded-lg shadow">
    <h2 class="text-2xl font-bold text-gray-800 mb-4">📰 {{ $berita->judul }}</h2>

    <p class="text-sm text-gray-500 mb-4">Tanggal: {{ $berita->created_at->format('d M Y') }}</p>

    @if($berita->gambar)
        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Gambar Berita"
             class="w-full max-h-[400px] object-cover rounded mb-6 shadow">
    @endif

    <div class="text-gray-700 leading-relaxed">
        {!! nl2br(e($berita->isi)) !!}
    </div>

    <div class="mt-6 text-end">
        <a href="{{ route('berita.index') }}"
           class="inline-block bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm">
            ⬅️ Kembali
        </a>
    </div>
</div>
@endsection
