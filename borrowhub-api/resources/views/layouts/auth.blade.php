
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Masuk - BorrowHub')</title>

    {{-- Font BorrowHub --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">

    {{-- Material Symbols --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Konfigurasi tema Tailwind --}}
    <script src="{{ asset('js/tailwind-config.js') }}"></script>

    {{-- CSS khusus autentikasi --}}
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    @stack('styles')
</head>

<body class="bg-background font-body-md text-on-surface antialiased min-h-screen flex items-center justify-center">

    @yield('content')

    {{-- JavaScript autentikasi --}}
    <script src="{{ asset('js/auth.js') }}"></script>

    @stack('scripts')
</body>
</html>
