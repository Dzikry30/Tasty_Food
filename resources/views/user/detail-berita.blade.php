<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Detail Berita - Tasty Food</title>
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
                Detail Berita
            </h1>
        </div>
    </section>

    <div class="max-w-4xl mx-auto p-6 bg-white shadow mt-10 rounded">
        <h1 class="text-2xl font-bold mb-4">{{ $berita->judul }}</h1>
        <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Gambar Berita" class="w-full h-64 object-cover mb-4 rounded">
        <p class="text-gray-700 leading-loose">{{ $berita->isi }}</p>
        <p class="text-sm text-gray-500 mt-6">Diposting pada {{ $berita->created_at->format('d M Y H:i') }}</p>
    </div>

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
