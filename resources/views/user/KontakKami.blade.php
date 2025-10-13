<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kontak - Tasty Food</title>
  <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('img/img-4.png') }}" type="image/png">
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>
<body class="text-gray-800">

    <!-- Hero Section -->
    <section class="relative h-[60vh] lg:h-[75vh] bg-cover bg-center text-white"
        style="background-image: url('{{ asset('img/Group 70@2x.png') }}');">

        @include('tamplate.nav')

        <div class="max-w-7xl mx-auto w-full px-4 h-full flex items-center">
            <h1 class="text-4xl md:text-6xl font-extrabold tracking-wide">
                Kontak Kami
            </h1>
        </div>
    </section>

    <!-- Form Kontak -->
    <section class="py-16 px-6 lg:px-20 bg-white">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-2xl md:text-3xl font-bold mb-10 text-center md:text-left" >KONTAK KAMI</h2>

            <!-- Success Message -->
            @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-800 rounded shadow">
                {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('kontak.store') }}" method="POST" class="grid grid-cols-1 gap-6 md:grid-cols-2">
                @csrf

                <input name="name" type="text" placeholder="Name"
                    class="border border-black p-4 rounded w-full focus:outline-none focus:ring-2 focus:ring-black" required>

                <input name="email" type="email" placeholder="Email"
                    class="border border-black p-4 rounded w-full focus:outline-none focus:ring-2 focus:ring-black" required>

                <input name="subject" type="text" placeholder="Subject"
                    class="border border-black p-4 rounded w-full focus:outline-none focus:ring-2 focus:ring-black col-span-1 md:col-span-2" required>

                <textarea name="message" placeholder="Message" rows="5"
                    class="border border-black p-4 rounded w-full focus:outline-none focus:ring-2 focus:ring-black col-span-1 md:col-span-2" required></textarea>

                <button type="submit"
                    class="col-span-1 md:col-span-2 bg-black text-white py-3 px-6 rounded hover:bg-white hover:text-black hover:border hover:border-black transition duration-300">
                    KIRIM
                </button>
            </form>
        </div>
    </section>

    <!-- Contact Info -->
    <section class="py-12 px-4 bg-white">
        <div class="grid grid-cols-3 gap-2 text-center max-w-6xl mx-auto items-start">
            <!-- Email -->
            <div class="px-2">
                <div class="flex justify-center mb-2">
                    <img src="{{ asset('img/Group 66@2x.png') }}" class="w-10 h-10 md:w-14 md:h-14" alt="Email Icon">
                </div>
                <h3 class="font-bold text-xs md:text-lg mb-1">EMAIL</h3>
                <p class="text-gray-700 text-xs md:text-base break-words">
                    {{ $kontak['email']->isi ?? 'Belum diatur' }}
                </p>
            </div>

            <!-- Phone -->
            <div class="px-2">
                <div class="flex justify-center mb-2">
                    <img src="{{ asset('img/Group 67@2x.png')}}" class="w-10 h-10 md:w-14 md:h-14 object-contain" alt="Phone Icon" />
                </div>
                <h3 class="font-bold text-xs md:text-lg mb-1">PHONE</h3>
                <p class="text-gray-700 text-xs md:text-base break-words">
                    {{ $kontak['phone']->isi ?? 'Belum diatur' }}
                </p>
            </div>

            <!-- Location -->
            <div class="px-2">
                <div class="flex justify-center mb-2">
                    <img src="{{ asset('img/Group 68@2x.png')}}" class="w-10 h-10 md:w-14 md:h-14 object-contain" alt="Location Icon" />
                </div>
                <h3 class="font-bold text-xs md:text-lg mb-1">LOCATION</h3>
                <p class="text-gray-700 text-xs md:text-base break-words">
                    {{ $kontak['location']->isi ?? 'Belum diatur' }}
                </p>
            </div>
        </div>
    </section>

    <!-- Maps -->
    <section class="bg-gray-100 px-6 lg:px-20 py-16">
        <div class="w-full max-w-7xl mx-auto overflow-hidden rounded-2xl shadow-lg border border-gray-200">
            @if (!empty($kontak['location']->isi))
                <iframe
                    class="w-full h-[400px]"
                    style="border:0"
                    loading="lazy"
                    allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps/embed/v1/place?key={{ config('services.google_maps.key') }}&q={{ urlencode($kontak['location']->isi) }}">
                </iframe>
            @else
                <div class="flex items-center justify-center h-[400px] text-gray-500">
                    Maps belum tersedia.
                </div>
            @endif
        </div>
    </section>


@include('tamplate.footer')

<!-- AOS Script -->
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: false
    });
</script>
</body>
</html>
