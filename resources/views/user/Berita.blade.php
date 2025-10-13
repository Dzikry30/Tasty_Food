<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Berita - Tasty Food</title>
  <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>
<body class="text-gray-800">

    <section class="relative h-[60vh] lg:h-[75vh] bg-cover bg-center text-white"
        style="background-image: url('{{ asset('img/Group 70@2x.png') }}');">

        @include('tamplate.nav')

        <div class="max-w-7xl mx-auto w-full px-4 h-full flex items-center">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-wide">
                Berita Kami
            </h1>
        </div>
    </section>

    <!-- Artikel Utama -->
    <section class="px-6 sm:px-8 py-20 bg-white">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">

        <!-- Gambar -->
        <div class="flex justify-center">
        <img
            src="{{ asset('storage/' . $beritaUtama->gambar) }}"
            alt="gambar berita"
            class="w-full max-w-md md:max-w-full h-auto rounded-xl shadow-lg object-cover"
        >
        </div>

        <!-- Konten -->
        <div>
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-6 text-gray-800 leading-tight">
            {{ $beritaUtama->judul }}
        </h2>
        <p class="mb-4 text-sm sm:text-base leading-relaxed text-gray-700 text-justify">
            {{ Str::limit(strip_tags($beritaUtama->isi), 200) }}
        </p>
        <a href="{{ route('beritus.show', $beritaUtama->id) }}"
            class="inline-block px-6 py-3 rounded-md bg-black text-white text-sm sm:text-base font-semibold hover:bg-gray-800 transition duration-300">
            Baca Selengkapnya
        </a>
        </div>

    </div>
    </section>

    <!-- Daftar Berita -->
    <section class="px-4 sm:px-6 md:px-8 py-16 bg-[#f2f2f2]">
        <div class="max-w-7xl mx-auto">
            <h3 class="text-xl md:text-2xl font-bold mb-8" >BERITA LAINNYA</h3>

            <div id="beritaContainer" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @include('user.berita-item')
            </div>

            @if(count($beritas) >= $limit)
            <div class="text-center mt-10">
                <button id="loadMoreBtn" data-limit="{{ $limit }}"
                    class="bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-600 transition">
                    Tampilkan Lebih Banyak
                </button>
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
        document.addEventListener('DOMContentLoaded', function () {
        const loadBtn = document.getElementById('loadMoreBtn');
        const beritaContainer = document.getElementById('beritaContainer');

        if (loadBtn) {
            loadBtn.addEventListener('click', function () {
                let currentLimit = parseInt(loadBtn.dataset.limit);
                let newLimit = currentLimit + 4;

                fetch(`?limit=${newLimit}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.text())
                .then(data => {
                    beritaContainer.innerHTML = data;
                    loadBtn.dataset.limit = newLimit;
                });
            });
        }
    });
    </script>

</body>
</html>
