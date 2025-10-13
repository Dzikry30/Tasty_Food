<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tasty Food</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link rel="icon" href="{{ asset('img/img-4.png') }}" type="image/png">
  <style>
    body {
      margin: 0;
    }

    #nav-content {
      display: flex;
      justify-content: flex-start;
      gap: 2.5rem;
      transition: all 0.8s ease;
    }

    #navbar.scrolled #nav-content {
      justify-content: space-between;
    }


    #navbar {
      backdrop-filter: blur(1px);
    }

    #navbar.scrolled {
      background-color: white;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    ul li {
      transition: all 0.8s ease;
    }
    #navbar.scrolled #nav-menu {
        margin-left: auto;
        transition: all 0.8s ease;
    }

  </style>
</head>
<body class="overflow-x-hidden font-[Inter]">

    <section class="relative h-screen overflow-hidden bg-gray-200">
    <div id="hero-img" class="absolute top-[-190px] right-0 h-[115%] hidden lg:block z-0">
        <img src="{{ asset('img/img.png') }}" alt="Food" class="h-full w-full object-cover object-[top_right] shadow-1xl" data-aos="fade-left">
    </div>

    <!-- ✅ Navbar -->
    <nav id="navbar" class="fixed top-0 left-0 z-50 w-full py-4 text-black transition-all duration-500 bg-transparent">
        <div class="max-w-7xl mx-auto px-4 w-full">
        <div id="nav-content" class="flex items-center justify-between w-full">
            <h1 class="text-2xl lg:text-3xl font-bold">TASTY FOOD</h1>

            <ul id="nav-menu" class="hidden lg:flex space-x-4 text-sm font-semibold">
            <li class="relative group">
                <a href="{{ route('home') }}" class="hover:text-black">HOME</a>
                <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-black transition-all duration-300 group-hover:w-full"></span>
            </li>
            <li class="relative group">
                <a href="{{ route('tentang-kami') }}" class="hover:text-black">TENTANG</a>
                <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-black transition-all duration-300 group-hover:w-full"></span>
            </li>
            <li class="relative group">
                <a href="{{ route('berita') }}" class="hover:text-black">BERITA</a>
                <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-black transition-all duration-300 group-hover:w-full"></span>
            </li>
            <li class="relative group">
                <a href="{{ route('gallery') }}" class="hover:text-black">GALERI</a>
                <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-black transition-all duration-300 group-hover:w-full"></span>
            </li>
            <li class="relative group">
                <a href="{{ route('kontak-kami') }}" class="hover:text-black">KONTAK</a>
                <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-black transition-all duration-300 group-hover:w-full"></span>
            </li>
            </ul>

            <div class="lg:hidden ml-auto">
            <button id="menu-btn" class="text-black focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            </div>
        </div>

        <div id="mobile-menu" class="lg:hidden hidden mt-2 space-y-2 text-sm font-semibold">
            <a href="{{ route('home') }}" class="block">HOME</a>
            <a href="{{ route('tentang-kami') }}" class="block">TENTANG</a>
            <a href="{{ route('berita') }}" class="block">BERITA</a>
            <a href="{{ route('gallery') }}" class="block">GALERI</a>
            <a href="{{ route('kontak-kami') }}" class="block">KONTAK</a>
        </div>
        </div>
    </nav>

    <!-- ✅ Hero Content -->
    <div class="relative z-10 h-full flex items-center">
        <div class="max-w-7xl mx-auto px-4 w-full">
        <div class="w-full lg:w-[45%] space-y-4 text-left" data-aos="fade-right">
            <div class="border-t-[2px] w-[70px] mb-4"></div>
            <div class="border-t-4 border-black w-[60px] mb-4"></div>
            <h2 class="text-4xl font-light tracking-wide text-black">HEALTHY</h2>
            <h1 class="text-6xl font-extrabold text-black">TASTY FOOD</h1>
            <p class="text-gray-600 max-w-md text-sm leading-relaxed">
                {{ $footer['footer_desc']->isi ?? 'Deskripsi belum diatur.' }}
            </p>
            <a href="{{ route('tentang-kami') }}" class="bg-black text-white px-6 py-3 inline-block mt-4 text-sm hover:bg-gray-800 transition">TENTANG KAMI</a>
        </div>
        </div>
    </div>
    </section>


    <section class="bg-white py-16 sm:py-20 text-center">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-bold mb-4 text-gray-900">TENTANG KAMI</h2>
        <p class="text-gray-600 text-sm sm:text-base leading-relaxed">
            {{ $footer['footer_desc']->isi ?? 'Deskripsi belum diatur.' }}
        </p>
        <div class="mt-6 w-12 h-[2px] bg-gray-800 mx-auto"></div>
    </div>
    </section>

    <section id="tentang" class="py-20 text-white text-center" style="background: url('{{ asset('img/Group 70@2x.png') }}') no-repeat center center; background-size: cover;">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Grid 2 kolom di mobile, 4 kolom di desktop -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 sm:gap-8">
        @foreach ([1,2,3,4] as $i)
        <div class="relative text-center">
            <!-- Gambar Profil -->
            <img
            src="{{ asset('/img/img-' . $i . '.png') }}"
            class="rounded-full shadow-lg w-[100px] sm:w-[130px] h-[100px] sm:h-[130px] object-cover mx-auto -mb-[50px] sm:-mb-[65px] relative z-20 bg-white p-1"
            alt="Gambar {{ $i }}"
            >

            <!-- Konten -->
            <div class="bg-white text-black shadow-md pt-[60px] sm:pt-[70px] pb-6 px-3 sm:px-6 rounded-xl relative z-10">
            <h5 class="font-bold uppercase text-[14px] sm:text-lg tracking-wide">LOREM IPSUM</h5>
            <p class="text-sm text-gray-600 mt-2 leading-relaxed">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.
            </p>
            </div>
        </div>
        @endforeach
        </div>
    </div>
    </section>

    <section id="berita" class="py-20 bg-gray-100 font-sans">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-10">BERITA KAMI</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 auto-rows-[1fr]">

        <!-- Berita Utama (khusus layar besar) -->
        @if ($beritas->count())
        <div class="hidden lg:flex flex-col bg-white rounded-xl shadow-md overflow-hidden lg:row-span-2">
            <img src="{{ asset('storage/' . $beritas[0]->gambar) }}" alt="Berita Besar" class="w-full h-[260px] object-cover">
            <div class="p-6 flex flex-col justify-between flex-grow">
            <h3 class="text-2xl font-bold mb-4 leading-snug">
                {{ $beritas[0]->judul }}
            </h3>
            <p class="text-base text-gray-600 mb-6 leading-relaxed">
                {{ Str::limit($beritas[0]->isi, 120) }}
            </p>
            <div class="flex justify-between items-center text-sm text-yellow-500 font-medium">
                <a href="{{ route('beritus.show', $beritas[0]->id) }}" class="text-yellow-500 text-sm font-semibold">Baca selengkapnya</a>
                <span class="text-gray-400 text-xl">...</span>
            </div>
            </div>
        </div>
        @endif

        <!-- Berita lainnya -->
        @foreach ($beritas->skip(1) as $berita)
        <div class="bg-white rounded-xl shadow-md overflow-hidden flex flex-col">
            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Berita" class="w-full h-40 object-cover">
            <div class="p-4 flex flex-col justify-between flex-grow">
            <h5 class="font-semibold text-lg mb-2">{{ $berita->judul }}</h5>
            <p class="text-sm text-gray-600 mb-4 leading-relaxed">
                {{ Str::limit($berita->isi, 100) }}
            </p>
            <div class="flex justify-between items-center text-sm text-yellow-500 font-medium">
                <a href="{{ route('beritus.show', $berita->id) }}" class="hover:underline text-yellow-500 font-semibold">Baca selengkapnya</a>
                <span class="text-gray-400 text-xl">...</span>
            </div>
            </div>
        </div>
        @endforeach

        </div>
    </div>
    </section>


    <section class="py-20 bg-white text-center">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold mb-10">GALERI KAMI</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($galeris as $galeri)
        <div class="overflow-hidden rounded-lg shadow hover:shadow-lg transition duration-300 aspect-square">
            <img src="{{ asset('storage/' . $galeri->gambar) }}" alt="Galeri" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
        </div>
        @empty
        <p class="text-gray-500 col-span-3">Belum ada galeri.</p>
        @endforelse
        </div>

        <a href="{{ route('gallery') }}" class="mt-10 inline-block bg-black text-white px-6 py-3 text-sm rounded hover:bg-gray-800 transition duration-300">
        LIHAT LEBIH BANYAK
        </a>
    </div>
    </section>



  @include('tamplate.footer')

  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 700,
      once: true,
    });

    const menuBtn = document.getElementById('menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    menuBtn.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
    });

    window.addEventListener('scroll', () => {
      const navbar = document.getElementById('navbar');
      const heroImg = document.getElementById('hero-img');
      if (window.scrollY > 80) {
        navbar.classList.add('scrolled');
        heroImg?.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
        heroImg?.classList.remove('scrolled');
      }
    });
  </script>
</body>
</html>
