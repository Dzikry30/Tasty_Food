<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Tasty Food</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
      <link rel="icon" href="{{ asset('img/img-4.png') }}" type="image/png">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">

    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2x1 overflow-hidden flex flex-col md:flex-row"
         data-aos="zoom-in" data-aos-duration="900">

        <!-- Left Side: Gambar -->
        <div class="md:w-1/2 hidden md:block" data-aos="fade-right" data-aos-delay="200">
            <img src="{{ asset('img/sanket-shah-SVA7TyHxojY-unsplash.jpg') }}" alt="Login Image"
                 class="w-full h-full object-cover">
        </div>

        <!-- Right Side: Form -->
        <div class="w-full md:w-1/2 p-10 flex flex-col justify-center" data-aos="fade-left" data-aos-delay="300">
            <h2 class="text-2xl font-bold text-gray-800 text-center mb-6">Login Admin - Tasty Food</h2>

            @if (session('error'))
                <div class="bg-red-100 text-red-600 px-4 py-2 rounded mb-4 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('authenticate') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" id="email" name="email" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 mt-1
                               focus:ring-2 focus:ring-gray-400 focus:outline-none
                               transition duration-200 hover:border-gray-500 hover:shadow-md">
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="password" name="password" required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 mt-1
                               focus:ring-2 focus:ring-gray-400 focus:outline-none
                               transition duration-200 hover:border-gray-500 hover:shadow-md">
                </div>

                <!-- Button -->
                <button type="submit"
                    class="w-full bg-gray-800 text-white py-2 rounded-md font-semibold
                           hover:bg-gray-700 transition duration-300">
                    Masuk
                </button>

                <!-- Back to Home -->
                <div class="text-end text-sm mt-2">
                    <a href="{{ url('/') }}"
                    class="inline-block text-red-500 hover:text-red-800 transition duration-200">
                        <i class="fas fa-door-open mr-1"></i> Kembali ke Beranda
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- AOS Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>
