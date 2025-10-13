<!-- ✅ NAVBAR DI LUAR SECTION -->
<nav id="navbar" class="fixed top-0 left-0 z-[9999] w-full py-4 text-white transition-all duration-500 bg-transparent">
  <div class="max-w-7xl mx-auto px-4 w-full">
    <div id="nav-content" class="flex items-center justify-between w-full">
      <!-- Logo -->
      <h1 class="text-2xl lg:text-3xl font-bold">TASTY FOOD</h1>

      <!-- Desktop Menu -->
      <ul id="nav-menu" class="hidden lg:flex space-x-4 text-sm font-semibold">
        <li class="relative group">
          <a href="{{ route('home') }}" class="hover:text-white">HOME</a>
          <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-white transition-all duration-300 group-hover:w-full"></span>
        </li>
        <li class="relative group">
          <a href="{{ route('tentang-kami') }}" class="hover:text-white">TENTANG</a>
          <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-white transition-all duration-300 group-hover:w-full"></span>
        </li>
        <li class="relative group">
          <a href="{{ route('berita') }}" class="hover:text-white">BERITA</a>
          <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-white transition-all duration-300 group-hover:w-full"></span>
        </li>
        <li class="relative group">
          <a href="{{ route('gallery') }}" class="hover:text-white">GALERI</a>
          <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-white transition-all duration-300 group-hover:w-full"></span>
        </li>
        <li class="relative group">
          <a href="{{ route('kontak-kami') }}" class="hover:text-white">KONTAK</a>
          <span class="absolute left-0 -bottom-1 w-0 h-[2px] bg-white transition-all duration-300 group-hover:w-full"></span>
        </li>
      </ul>

      <!-- Mobile Menu Toggle -->
      <div class="lg:hidden">
        <button id="menu-btn" class="text-white focus:outline-none">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile Menu Dropdown -->
  <div id="mobile-menu" class="absolute top-full left-0 w-full hidden lg:hidden bg-black/90 backdrop-blur-md z-[9998] px-4 py-4 space-y-2 text-sm font-semibold">
    <a href="{{ route('home') }}" class="block text-white">HOME</a>
    <a href="{{ route('tentang-kami') }}" class="block text-white">TENTANG</a>
    <a href="{{ route('berita') }}" class="block text-white">BERITA</a>
    <a href="{{ route('gallery') }}" class="block text-white">GALERI</a>
    <a href="{{ route('kontak-kami') }}" class="block text-white">KONTAK</a>
  </div>
</nav>

<script>
  const menuBtn = document.getElementById('menu-btn');
  const mobileMenu = document.getElementById('mobile-menu');
  const navbar = document.getElementById('navbar');

  menuBtn.addEventListener('click', () => {
    mobileMenu.classList.toggle('hidden');
  });

  window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
      navbar.classList.add('bg-black/70', 'backdrop-blur-lg', 'shadow-md');
      navbar.classList.remove('bg-transparent');
    } else {
      navbar.classList.remove('bg-black/70', 'backdrop-blur-lg', 'shadow-md');
      navbar.classList.add('bg-transparent');
    }
  });
</script>
