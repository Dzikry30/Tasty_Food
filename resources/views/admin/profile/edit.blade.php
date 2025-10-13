@extends('layouts.admin')

@section('title', 'Edit Profil')

@section('content')
@include('tamplate.Admin_nav')

<div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg mt-6 space-y-10">

    {{-- ================== PROFIL ================== --}}
    <div>
        <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Edit Profil Admin</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4 text-center text-sm">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Foto Profil --}}
            <div class="text-center">
                @if($user->photo)
                    <img src="{{ asset('storage/' . $user->photo) }}" alt="Profil"
                         class="w-24 h-24 mx-auto rounded-full object-cover border border-gray-300 shadow mb-2">
                @else
                    <div class="w-24 h-24 mx-auto bg-gray-200 rounded-full flex items-center justify-center text-gray-500 text-3xl shadow mb-2">
                        <i class="fas fa-user-circle"></i>
                    </div>
                @endif
                <input type="file" name="photo" accept="image/*"
                       class="mt-2 block mx-auto text-sm text-gray-600 file:bg-gray-100 file:border file:rounded file:py-1 file:px-3 file:text-sm file:cursor-pointer">
            </div>

            {{-- Nama --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-gray-400 transition">
            </div>

            {{-- Email --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-gray-400 transition">
            </div>

            <div class="text-end">
                <button type="submit"
                        class="bg-gray-800 text-white px-6 py-2 rounded-md font-semibold hover:bg-gray-700 transition duration-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- ================== PASSWORD ================== --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-t pt-6">Ganti Password</h2>

        @if (session('password_success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4 text-sm">
                {{ session('password_success') }}
            </div>
        @endif

        @if (session('password_error'))
            <div class="bg-red-100 text-red-600 px-4 py-2 rounded mb-4 text-sm">
                {{ session('password_error') }}
            </div>
        @endif

        <form action="{{ route('profile.updatePassword') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Password Sekarang --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Sekarang</label>
                <input type="password" name="current_password" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-gray-400 transition">
            </div>

            {{-- Password Baru --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                <input type="password" name="new_password" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-gray-400 transition">
            </div>

            {{-- Konfirmasi Password Baru --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ulangi Password Baru</label>
                <input type="password" name="new_password_confirmation" required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-gray-400 transition">
            </div>

            <div class="text-end">
                <button type="submit"
                        class="bg-orange-500 text-white px-6 py-2 rounded-md font-semibold hover:bg-orange-600 transition duration-200">
                    Simpan Password
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
