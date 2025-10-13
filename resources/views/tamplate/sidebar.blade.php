<!-- Sidebar -->
<aside class="w-64 bg-white h-screen shadow-md fixed hidden md:block">
    <div class="p-6 border-b border-gray-200">
        <h1 class="text-2xl font-bold text-gray-800">TastyFood</h1>
        <p class="text-sm text-gray-500">Admin Panel</p>
    </div>

    <nav class="p-4 space-y-2 text-gray-700">
        <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-2 rounded hover:bg-gray-200">
            <i class="fas fa-home w-5 mr-2"></i> Dashboard
        </a>
        <a href="{{ route('about.index')}}" class="flex items-center px-4 py-2 rounded hover:bg-gray-200">
            <i class="fas fa-info-circle w-5 mr-2"></i> About
        </a>
        <a href="{{ route('berita.index')}}" class="flex items-center px-4 py-2 rounded hover:bg-gray-200">
            <i class="fas fa-newspaper w-5 mr-2"></i> Berita
        </a>
        <a href="{{ route('galeri.index')}}" class="flex items-center px-4 py-2 rounded hover:bg-gray-200">
            <i class="fas fa-images w-5 mr-2"></i> Galeri
        </a>
        <a href="{{ route('kontak.index')}}" class="flex items-center px-4 py-2 rounded hover:bg-gray-200">
            <i class="fas fa-envelope w-5 mr-2"></i> Kontak
        </a>
        <a href="{{ route('trash.index') }}" class="flex items-center px-4 py-2 rounded hover:bg-gray-200">
            <i class="fas fa-trash-alt w-5 mr-2"></i> Sampah
        </a>

        <form action="{{ route('logout') }}" method="GET">
            <button type="submit" class="w-full text-left flex items-center px-4 py-2 rounded hover:bg-red-100 text-red-600">
                <i class="fas fa-door-open w-5 mr-2"></i> Logout
            </button>
        </form>
    </nav>
</aside>
