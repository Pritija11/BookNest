
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'BookNest')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-[#FFFCF3] text-[#49372C]">

    <!-- Shared Navbar -->
    @include('partials.navbar')

    <!-- Page Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Shared Footer -->
    @include('partials.footer')

</body>

</html>
