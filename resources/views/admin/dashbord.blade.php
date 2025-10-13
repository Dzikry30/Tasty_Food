@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@include('tamplate.Admin_nav')

<div class="px-4 sm:px-6 lg:px-8">

    {{-- Judul --}}
    <h1 class="text-2xl sm:text-3xl font-bold mb-6 text-gray-800">Dashboard Admin</h1>

    {{-- Tombol Tambah --}}
    <div class="flex flex-col sm:flex-row gap-3 sm:justify-end mb-6">
        <a href="{{ route('berita.create') }}"
           class="flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold px-4 py-2 rounded-md shadow transition w-full sm:w-auto">
            <i class="fas fa-plus-circle"></i> Tambah Berita
        </a>
        <a href="{{ route('galeri.create') }}"
           class="flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-md shadow transition w-full sm:w-auto">
            <i class="fas fa-image"></i> Tambah Galeri
        </a>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-3 gap-4 mb-10 overflow-x-auto px-1 sm:px-0">
        {{-- Berita --}}
        <a href="{{ route('berita.index') }}" class="block bg-white p-4 sm:p-6 rounded-xl shadow hover:shadow-lg text-center min-w-[100px] transition transform hover:-translate-y-1">
            <div class="text-orange-500 mb-1 text-2xl sm:text-3xl">
                <i class="fas fa-newspaper"></i>
            </div>
            <h3 class="text-gray-500 text-xs sm:text-sm">Total Berita</h3>
            <p class="text-xl sm:text-3xl font-bold text-gray-800">{{ $totalBerita }}</p>
        </a>

        {{-- Galeri --}}
        <a href="{{ route('galeri.index') }}" class="block bg-white p-4 sm:p-6 rounded-xl shadow hover:shadow-lg text-center min-w-[100px] transition transform hover:-translate-y-1">
            <div class="text-green-500 mb-1 text-2xl sm:text-3xl">
                <i class="fas fa-image"></i>
            </div>
            <h3 class="text-gray-500 text-xs sm:text-sm">Total Galeri</h3>
            <p class="text-xl sm:text-3xl font-bold text-gray-800">{{ $totalGaleri }}</p>
        </a>

        {{-- Kontak --}}
        <a href="{{ route('kontak.index') }}" class="block bg-white p-4 sm:p-6 rounded-xl shadow hover:shadow-lg text-center min-w-[100px] transition transform hover:-translate-y-1">
            <div class="text-blue-500 mb-1 text-2xl sm:text-3xl">
                <i class="fas fa-envelope"></i>
            </div>
            <h3 class="text-gray-500 text-xs sm:text-sm">Pesan Masuk</h3>
            <p class="text-xl sm:text-3xl font-bold text-gray-800">{{ $totalKontak }}</p>
        </a>
    </div>



    {{-- Grafik Berita --}}
    <div class="bg-white p-6 rounded-lg shadow-md mb-10">
        <h2 class="text-lg sm:text-xl font-semibold mb-4 text-gray-700">📊 Statistik Berita per Bulan</h2>
        <canvas id="beritaChart" height="100"></canvas>
    </div>

    {{-- Grafik Kontak --}}
    <div class="bg-white p-6 rounded-lg shadow-md mb-10">
        <h2 class="text-lg sm:text-xl font-semibold mb-4 text-gray-700">📈 Pesan Masuk per Bulan</h2>
        <canvas id="kontakChart" height="100"></canvas>
    </div>

</div>

{{-- Script ChartJS --}}
<script>
    const ctx = document.getElementById('beritaChart').getContext('2d');
    const beritaChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($labels) !!},
            datasets: [{
                label: 'Jumlah Berita',
                data: {!! json_encode($data) !!},
                backgroundColor: '#f97316',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });

    const kontakCtx = document.getElementById('kontakChart').getContext('2d');
    const kontakChart = new Chart(kontakCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($labelsKontak) !!},
            datasets: [{
                label: 'Pesan Masuk',
                data: {!! json_encode($dataKontak) !!},
                fill: true,
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderColor: '#3b82f6',
                tension: 0.4,
                pointBackgroundColor: '#3b82f6',
                pointRadius: 5,
                pointHoverRadius: 7,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>
@endsection
