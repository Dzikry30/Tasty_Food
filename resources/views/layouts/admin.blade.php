<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin - Tasty Food')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
      <link rel="icon" href="{{ asset('img/img-4.png') }}" type="image/png">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans flex">

    {{-- Include Sidebar --}}
    @include('tamplate.sidebar')

    <!-- Main Content -->
    <div class="flex-1 md:ml-64 p-6">
        @yield('content')
    </div>

</body>
</html>
