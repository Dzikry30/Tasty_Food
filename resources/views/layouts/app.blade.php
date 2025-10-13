<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Berita - Tasty Food</title>
  <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('img/img-4.png') }}" type="image/png">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>
<body class="text-gray-800">

    @include('tamplate.nav')

    <!-- Main Content -->
    <div class="flex-1 md:ml-64 p-6">
        @yield('content')
    </div>

</body>
</html>
