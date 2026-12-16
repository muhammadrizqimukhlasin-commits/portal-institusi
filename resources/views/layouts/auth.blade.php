<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login — Portal Politeknik Negeri Banjarmasin')</title>
    <meta name="robots" content="noindex, nofollow">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-dark-surface text-dark-on-surface font-body antialiased">
    <main class="flex-1 flex items-center justify-center px-md py-xl sm:p-xl">
        @yield('content')
    </main>

    <footer class="py-md px-md text-center font-body text-body-sm text-dark-on-surface-variant">
        &copy; 2026 Politeknik Negeri Banjarmasin &bull; Unit Pengelola Sistem Informasi
    </footer>
</body>
</html>
