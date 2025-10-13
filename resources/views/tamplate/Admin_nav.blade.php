<div class="flex items-center justify-between bg-white shadow p-4 rounded-md mb-6 relative">
    <!-- Tanggal Hari Ini -->
    <div>
        <h2 class="text-lg font-semibold text-gray-800">Selamat datang, Admin!</h2>
        <p class="text-sm text-gray-500" id="tanggalHariIni"></p>
    </div>


    <!-- Dropdown Profil -->
    <div class="relative inline-block text-left">
        <button id="dropdownButton"
            class="flex items-center space-x-2 text-sm font-medium text-gray-700 hover:text-gray-900 focus:outline-none">
            @if(Auth::user()->photo)
                <img src="{{ asset('storage/' . Auth::user()->photo) }}"
                    alt="Profil"
                    class="w-8 h-8 rounded-full object-cover border border-gray-300 shadow-sm">
            @else
                <i class="fas fa-user-circle text-2xl text-gray-500"></i>
            @endif

            <span>{{ Auth::user()->name }}</span>

            <svg class="w-4 h-4 ml-1" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                      d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 011.08 1.04l-4.25 4.25a.75.75 0 01-1.06 0L5.25 8.27a.75.75 0 01-.02-1.06z"
                      clip-rule="evenodd" />
            </svg>
        </button>

        <div id="dropdownMenu"
            class="hidden absolute right-0 mt-2 w-44 bg-white border border-gray-200 rounded-md shadow-md z-50">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                <i class="fas fa-home mr-2"></i> Dashboard
            </a>
            <a href="{{ route('berita.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                <i class="fas fa-newspaper mr-2"></i> Berita
            </a>
            <a href="{{ route('galeri.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                <i class="fas fa-image mr-2"></i> Galeri
            </a>
            <a href="{{ route('kontak.index')}}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                <i class="fas fa-envelope mr-2"></i> Kontak
            </a>
            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                <i class="fas fa-user mr-2"></i> Edit Profil
            </a>
            <a href="{{ route('trash.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                <i class="fas fa-trash-alt mr-2"></i> Sampah
            </a>
            <form action="{{ route('logout') }}" method="GET">
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    <i class="fas fa-sign-out-alt mr-2 text-red-500"></i> Logout
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // Tanggal hari ini
    const tanggal = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('tanggalHariIni').innerText = tanggal.toLocaleDateString('id-ID', options);

    // Dropdown profil
    const dropdownBtn = document.getElementById('dropdownButton');
    const dropdownMenu = document.getElementById('dropdownMenu');

    dropdownBtn.addEventListener('click', () => {
        dropdownMenu.classList.toggle('hidden');
    });

    // Klik di luar menu profil
    window.addEventListener('click', function (e) {
        if (!dropdownBtn.contains(e.target) && !dropdownMenu.contains(e.target)) {
            dropdownMenu.classList.add('hidden');
        }
    });

    // Toggle menu mobile
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    menuToggle.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });

    // Klik di luar mobile menu
    window.addEventListener('click', function (e) {
        if (!menuToggle.contains(e.target) && !mobileMenu.contains(e.target)) {
            mobileMenu.classList.add('hidden');
        }
    });
</script>
