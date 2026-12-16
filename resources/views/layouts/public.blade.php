<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Beranda — Portal Resmi Politeknik Negeri Banjarmasin')</title>
    <meta name="description" content="@yield('meta_description', 'Portal resmi Politeknik Negeri Banjarmasin — informasi profil, program studi, fasilitas, berita, pengumuman, dan prestasi mahasiswa.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-dark-surface text-dark-on-surface font-body antialiased min-h-screen flex flex-col">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:left-md focus:top-md focus:z-50 focus:rounded focus:bg-gold-accent focus:px-md focus:py-sm focus:font-label focus:text-label-lg focus:text-on-gold-accent">
        Lewati ke konten utama
    </a>

    @include('components.navbar')

    <main id="konten" class="flex-1">
        @yield('content')
    </main>

    @include('components.footer')
</body>
</html>
