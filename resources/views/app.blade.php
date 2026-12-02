
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'BorrowHub')</title>

    {{-- Font asli BorrowHub --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Material+Symbols+Outlined" rel="stylesheet">

    {{-- CSS utama yang digunakan bersama --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- CSS khusus setiap halaman --}}
    @stack('styles')
</head>
<body>

    @yield('content')

    {{-- JavaScript utama --}}
    <script src="{{ asset('js/app.js') }}"></script>

    {{-- JavaScript khusus setiap halaman --}}
    @stack('scripts')
</body>
</html>
