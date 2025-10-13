<footer class="bg-gray-900 text-white py-12 px-6 lg:px-16">
    <div class="max-w-7xl mx-auto grid grid-cols-2 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-8">

        <!-- Kolom 1: Brand -->
        <div>
            <h2 class="text-xl font-bold mb-4">Tasty Food</h2>
            <p class="text-sm text-gray-400 leading-relaxed mb-6">
                {{ $footer['footer_desc']->isi ?? 'Deskripsi belum diatur.' }}
            </p>
            <div class="flex gap-4">
                <a href="#">
                    <img src="{{ asset('img/001-facebook.png') }}" alt="Facebook" class="w-8 h-8">
                </a>
                <a href="#">
                    <img src="{{ asset('img/002-twitter.png') }}" alt="Twitter" class="w-8 h-8">
                </a>
            </div>
        </div>

        <!-- Kolom 2: Useful links -->
        <div>
            <h3 class="font-semibold text-lg mb-4">Useful links</h3>
            <ul class="space-y-2 text-sm text-gray-300">
                <li><a href="#" class="hover:text-white">Blog</a></li>
                <li><a href="#" class="hover:text-white">Hewan</a></li>
                <li><a href="#" class="hover:text-white">Galeri</a></li>
                <li><a href="#" class="hover:text-white">Testimonial</a></li>
            </ul>
        </div>

        <!-- Kolom 3: Privacy -->
        <div>
            <h3 class="font-semibold text-lg mb-4">Privacy</h3>
            <ul class="space-y-2 text-sm text-gray-300">
                <li><a href="#" class="hover:text-white">Karir</a></li>
                <li><a href="{{ route('tentang-kami') }}" class="hover:text-white">Tentang Kami</a></li>
                <li><a href="{{ route('kontak-kami') }}" class="hover:text-white">Kontak Kami</a></li>
                <li><a href="#" class="hover:text-white">Servis</a></li>
            </ul>
        </div>

        <!-- Kolom 4: Contact Info -->
        <div>
            <h3 class="font-semibold text-lg mb-4">Contact Info</h3>
            <ul class="space-y-4 text-sm text-gray-300">
                <li class="flex items-start gap-3">
                    <img src="{{ asset('img/ic_markunread_24px.png') }}" alt="Email" class="w-5 h-4 mt-1">
                    {{ $footer['email']->isi ?? '-' }}
                </li>
                <li class="flex items-start gap-3">
                    <img src="{{ asset('img/ic_call_24px.png') }}" alt="Phone" class="w-4 h-4 mt-1">
                    {{ $footer['phone']->isi ?? '-' }}
                </li>
                <li class="flex items-start gap-3">
                    <img src="{{ asset('img/ic_place_24px.png') }}" alt="Location" class="w-4 h-4 mt-1">
                    {{ $footer['location']->isi ?? '-' }}
                </li>
            </ul>
        </div>
    </div>

    <div class="text-center text-gray-500 text-sm mt-12">
        Copyright ©2025 All rights reserved
    </div>
</footer>
