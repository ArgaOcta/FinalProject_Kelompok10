
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'BorrowHub')</title>

    {{-- Font utama BorrowHub --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Material+Symbols+Outlined:wght@100..700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Konfigurasi Tailwind BorrowHub --}}
    <script src="{{ asset('js/tailwind-config.js') }}"></script>

    {{-- CSS utama --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- CSS tambahan halaman --}}
    @stack('styles')
</head>

<body class="bg-surface text-on-surface min-h-screen flex flex-col antialiased">

    @include('partials.user-navbar')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('partials.user-footer')

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')

</body>
</html>
