<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang - Tasty Food</title>
  <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('img/img-4.png') }}" type="image/png">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>
<body class="text-gray-800">

    <section class="relative h-[60vh] lg:h-[75vh] bg-cover bg-center text-white"
        style="background-image: url('{{ asset('img/Group 70@2x.png') }}');" data-aos="fade-in">

        @include('tamplate.nav')

        <div class="max-w-7xl mx-auto w-full px-4 h-full flex items-center">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-wide" data-aos="zoom-in">
                Tentang Kami
            </h1>
        </div>
    </section>

    <!-- Tentang Section -->
    <section class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            @if ($deskripsi)
                <!-- Text -->
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-black mb-4">{{ $deskripsi->judul }}</h2>
                    <p class="font-semibold text-gray-900 mb-4 text-sm sm:text-base leading-relaxed">
                        {{ $deskripsi->isi }}
                    </p>
                </div>

                <!-- Images -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-2xl overflow-hidden shadow-md h-48 sm:h-56">
                        <img src="{{ asset('storage/' . $deskripsi->gambar_1) }}" class="w-full h-full object-cover">
                    </div>
                    <div class="rounded-2xl overflow-hidden shadow-md h-48 sm:h-56">
                        <img src="{{ asset('storage/' . $deskripsi->gambar_2) }}" class="w-full h-full object-cover">
                    </div>
                </div>
            @else
                <div class="col-span-2 text-center text-red-500">
                    <p>Konten deskripsi belum tersedia.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- VISI -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            @if ($visi)
                <!-- Images -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-xl overflow-hidden shadow-md h-48 sm:h-56">
                        <img src="{{ asset('storage/' . $visi->gambar_1) }}" class="w-full h-full object-cover">
                    </div>
                    <div class="rounded-xl overflow-hidden shadow-md h-48 sm:h-56">
                        <img src="{{ asset('storage/' . $visi->gambar_2) }}" class="w-full h-full object-cover">
                    </div>
                </div>

                <!-- Text -->
                <div>
                    <h3 class="text-xl font-bold mb-4">{{ $visi->judul }}</h3>
                    <p class="text-gray-700 leading-relaxed text-sm sm:text-base">{{ $visi->isi }}</p>
                </div>
            @else
                <div class="col-span-2 text-center text-red-500">
                    <p>Konten visi belum tersedia.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- MISI -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
            @if ($misi)
                <!-- Text -->
                <div>
                    <h3 class="text-xl font-bold mb-4">{{ $misi->judul }}</h3>
                    <p class="text-gray-700 leading-relaxed text-sm sm:text-base">{{ $misi->isi }}</p>
                </div>

                <!-- Single Image -->
                <div class="w-full aspect-[16/9] rounded-xl overflow-hidden shadow-md">
                    <img src="{{ asset('storage/' . $misi->gambar_1) }}" class="w-full h-full object-cover">
                </div>
            @else
                <div class="col-span-2 text-center text-red-500">
                    <p>Konten misi belum tersedia.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Footer -->
    @include('tamplate.footer')

  <!-- Scripts -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
    AOS.init({
        duration: 800,
        once: false
    });
    </script>
</body>
</html>
