@extends('layouts.admin')
@section('title', 'Edit Kontak')
@section('content')
@include('tamplate.Admin_nav')

<div class="max-w-4xl mx-auto mt-6 bg-white shadow rounded p-6 space-y-6">

    <h1 class="text-xl font-bold mb-4">Edit Informasi Kontak</h1>

    @if(session('success'))
        <div class="p-4 bg-green-100 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('about.kontak.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $kontak['email']->isi ?? '') }}"
                class="w-full border border-gray-300 rounded p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <div>
            <label class="block font-semibold mb-1">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $kontak['phone']->isi ?? '') }}"
                class="w-full border border-gray-300 rounded p-3 focus:outline-none focus:ring-2 focus:ring-blue-500" />
        </div>

        <div>
            <label class="block font-semibold mb-1">Lokasi</label>
            <input type="text" name="location" value="{{ old('location', $kontak['location']->isi ?? '') }}"
                class="w-full border border-gray-300 rounded p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Contoh: SMKN 2 Kota Sukabumi" />
        </div>

        <button type="submit"
            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition duration-200">
            Simpan
        </button>
    </form>
</div>
@endsection
