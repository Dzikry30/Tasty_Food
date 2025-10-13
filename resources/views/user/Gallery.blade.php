<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Galeri - Tasty Food</title>
  <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('img/img-4.png') }}" type="image/png">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>
<body class="text-gray-800">

    <section class="relative h-[60vh] lg:h-[75vh] bg-cover bg-center text-white"
        style="background-image: url('{{ asset('img/Group 70@2x.png') }}');">

        @include('tamplate.nav')

        <div class="max-w-7xl mx-auto w-full px-4 h-full flex items-center">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-wide">
                Galeri Kami
            </h1>
        </div>
    </section>

    <!-- Carousel Section -->
    <section class="bg-gray-50 py-16 px-8">
        <div class="max-w-5xl mx-auto relative overflow-hidden" >
            <!-- Gambar Galeri -->
            <div id="carousel-track" class="flex transition-transform duration-500 ease-in-out" style="scroll-behavior: smooth;">
                @foreach ($carouselGaleri as $index => $galeri)
                    <img src="{{ asset('storage/' . $galeri->gambar) }}"
                        class="rounded-xl min-w-full h-[300px] md:h-[400px] object-cover flex-shrink-0"
                        alt="Galeri">
                @endforeach
            </div>

            <!-- Panah -->
            <button id="prev-btn" class="absolute left-[-20px] top-1/2 transform -translate-y-1/2 bg-white rounded-full shadow w-8 h-8 flex items-center justify-center z-10">
                <span class="text-xl">&#8592;</span>
            </button>
            <button id="next-btn" class="absolute right-[-20px] top-1/2 transform -translate-y-1/2 bg-white rounded-full shadow w-8 h-8 flex items-center justify-center z-10">
                <span class="text-xl">&#8594;</span>
            </button>

            <!-- Titik Navigasi -->
            <div id="carousel-dots" class="flex justify-center mt-4 space-x-2">
                @foreach ($carouselGaleri as $index => $galeri)
                    <button class="w-3 h-3 rounded-full bg-gray-300" data-index="{{ $index }}"></button>
                @endforeach
            </div>
        </div>
    </section>

    <section class="px-6 sm:px-10 lg:px-20 pb-20">
        <div class="max-w-7xl mx-auto">

            <div id="galeri-wrapper" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @include('user.galeri-items')
            </div>

            <div class="flex justify-center mt-6">
                <button id="load-more" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded shadow">
                    Tampilkan Lebih Banyak
                </button>
            </div>
        </div>
    </section>

    @include('tamplate.footer')
         <!-- Scripts -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
    AOS.init({
        duration: 800,
        once: false
    });
    const track = document.getElementById('carousel-track');
    const dots = document.querySelectorAll('#carousel-dots button');
    const next = document.getElementById('next-btn');
    const prev = document.getElementById('prev-btn');

    let currentIndex = 0;
    const slideCount = track.children.length;

    function updateCarousel() {
        const width = track.children[0].offsetWidth;
        track.style.transform = `translateX(-${currentIndex * width}px)`;

        dots.forEach(dot => dot.classList.remove('bg-gray-800'));
        if (dots[currentIndex]) {
            dots[currentIndex].classList.add('bg-gray-800');
        }
    }

    next.addEventListener('click', () => {
        if (currentIndex < slideCount - 1) {
            currentIndex++;
            updateCarousel();
        }
    });

    prev.addEventListener('click', () => {
        if (currentIndex > 0) {
            currentIndex--;
            updateCarousel();
        }
    });

    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            currentIndex = parseInt(dot.getAttribute('data-index'));
            updateCarousel();
        });
    });

    window.addEventListener('resize', updateCarousel);
    updateCarousel();

    // Load more functionality
    let limit = {{ count($galeris) }};

    document.getElementById('load-more').addEventListener('click', function() {
        limit += 4;

        fetch(`{{ route('gallery') }}?limit=${limit}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            document.getElementById('galeri-wrapper').innerHTML = html;

            // Optional: matikan tombol jika semua data sudah habis
            if (html.trim().split('img').length - 1 < limit) {
                document.getElementById('load-more').style.display = 'none';
            }
        });
    });
    </script>
</body>
</html>
