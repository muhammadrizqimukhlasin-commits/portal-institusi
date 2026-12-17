@php
    $currentUser = auth()->user();
    $adminNav = [
        ['label' => 'Dashboard', 'url' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'dashboard', 'roles' => ['admin', 'editor']],
        ['label' => 'Berita & Pengumuman', 'url' => route('admin.posts.index'), 'active' => request()->routeIs('admin.posts.*'), 'icon' => 'newspaper', 'roles' => ['admin', 'editor']],
        ['label' => 'Halaman', 'url' => route('admin.pages.index'), 'active' => request()->routeIs('admin.pages.*'), 'icon' => 'description', 'roles' => ['admin']],
        ['label' => 'Program Studi', 'url' => route('admin.study-programs.index'), 'active' => request()->routeIs('admin.study-programs.*'), 'icon' => 'menu_book', 'roles' => ['admin']],
        ['label' => 'Fasilitas', 'url' => route('admin.facilities.index'), 'active' => request()->routeIs('admin.facilities.*'), 'icon' => 'apartment', 'roles' => ['admin']],
        ['label' => 'Hero Slider', 'url' => route('admin.hero-slides.index'), 'active' => request()->routeIs('admin.hero-slides.*'), 'icon' => 'slideshow', 'roles' => ['admin']],
        ['label' => 'Testimoni', 'url' => route('admin.testimonials.index'), 'active' => request()->routeIs('admin.testimonials.*'), 'icon' => 'format_quote', 'roles' => ['admin']],
        ['label' => 'Tautan', 'url' => route('admin.site-links.index'), 'active' => request()->routeIs('admin.site-links.*'), 'icon' => 'link', 'roles' => ['admin']],
        ['label' => 'Prestasi', 'url' => route('admin.achievements.index'), 'active' => request()->routeIs('admin.achievements.*'), 'icon' => 'emoji_events', 'roles' => ['admin']],
        ['label' => 'Pengguna', 'url' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*'), 'icon' => 'group', 'roles' => ['admin']],
    ];
    $visibleNav = array_filter($adminNav, fn (array $item): bool => in_array($currentUser->role, $item['roles'], true));
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin — Politeknik Negeri Banjarmasin')</title>
    <meta name="robots" content="noindex, nofollow">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@500;600;700&family=Instrument+Sans:wght@400;500;600;700&family=Red+Hat+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-dark-surface text-dark-on-surface font-body antialiased lg:flex" x-data="{ sidebarOpen: false }">
    <div class="fixed inset-0 z-40 bg-black/60 lg:hidden" x-show="sidebarOpen" x-cloak x-on:click="sidebarOpen = false" aria-hidden="true"></div>

    <aside
        class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full lg:sticky lg:top-0 lg:bottom-auto lg:left-auto lg:z-30 lg:translate-x-0 lg:h-screen overflow-y-auto transition-transform duration-200 bg-dark-surface-container-lowest border-r border-dark-outline-variant flex flex-col"
        x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        aria-label="Navigasi panel admin"
    >
        <div class="px-lg py-lg border-b border-dark-outline-variant flex items-center justify-between gap-sm">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-sm min-w-0">
                <span class="w-10 h-10 shrink-0 rounded bg-light-primary flex items-center justify-center border-2 border-gold-accent">
                    <span class="material-symbols-outlined text-headline-sm text-gold-accent" aria-hidden="true">school</span>
                </span>
                <span class="flex flex-col min-w-0">
                    <span class="font-title text-title-md text-dark-on-primary-container leading-tight">Admin Poliban</span>
                    <span class="font-body text-body-sm text-dark-on-surface-variant">Panel Pengelola</span>
                </span>
            </a>
            <button type="button" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-dark-outline-variant text-dark-on-surface-variant hover:text-gold-accent" x-on:click="sidebarOpen = false" aria-label="Tutup menu">
                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">close</span>
            </button>
        </div>

        <div class="px-lg py-md border-b border-dark-outline-variant">
            <p class="font-body text-body-sm text-dark-on-surface-variant">Masuk sebagai</p>
            <p class="font-title text-title-md text-dark-on-surface truncate">{{ $currentUser->name }}</p>
            <span class="mt-xs inline-flex items-center gap-xs font-label text-label-sm text-gold-accent">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $currentUser->isAdmin() ? 'verified_user' : 'edit_note' }}</span>
                <span>{{ $currentUser->isAdmin() ? 'Administrator' : 'Editor' }}</span>
            </span>
        </div>

        <nav class="flex-1 px-md py-md flex flex-col gap-xs" aria-label="Menu admin">
            @foreach ($visibleNav as $item)
                <a
                    href="{{ $item['url'] }}"
                    @if ($item['active']) aria-current="page" @endif
                    class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg transition-colors duration-150 {{ $item['active'] ? 'bg-gold-accent text-on-gold-accent' : 'text-dark-on-surface-variant hover:bg-dark-surface-container-low hover:text-gold-accent' }}"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $item['icon'] }}</span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            <a href="{{ route('home') }}" class="flex items-center gap-sm px-md py-sm rounded font-label text-label-lg text-dark-on-surface-variant hover:bg-dark-surface-container-low hover:text-gold-accent transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                <span>Lihat Portal Publik</span>
            </a>
        </nav>

        <div class="px-md py-md border-t border-dark-outline-variant">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-sm px-md py-sm rounded font-label text-label-lg text-dark-on-surface-variant hover:bg-dark-surface-container-low hover:text-light-error transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 min-w-0 min-h-screen flex flex-col">
        <header class="sticky top-0 z-30 bg-dark-surface-container-lowest border-b border-dark-outline-variant px-md sm:px-lg py-md flex items-center justify-between gap-md">
            <div class="flex items-center gap-sm min-w-0">
                <button type="button" class="lg:hidden inline-flex items-center justify-center w-10 h-10 shrink-0 rounded border border-dark-outline-variant text-dark-on-surface hover:text-gold-accent hover:border-gold-accent transition-colors duration-150" x-on:click="sidebarOpen = true" aria-label="Buka menu navigasi" aria-controls="admin-sidebar">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">menu</span>
                </button>
                <span class="font-label text-label-lg text-dark-on-surface-variant truncate">Panel Pengelola Portal</span>
            </div>

            <div class="flex items-center gap-sm shrink-0">
                <x-badge variant="gold">{{ $currentUser->isAdmin() ? 'Admin' : 'Editor' }}</x-badge>
                <span class="hidden sm:inline font-body text-body-sm text-dark-on-surface-variant truncate max-w-48">{{ $currentUser->email }}</span>
            </div>
        </header>

        <main class="flex-1 px-md sm:px-lg py-lg sm:py-xl">
            @if (session('status'))
                <div role="status" class="max-w-7xl mx-auto mb-lg rounded border border-success-container/40 bg-success-container/10 px-md py-sm font-body text-body-sm text-success-container">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="max-w-7xl mx-auto mb-lg rounded border border-light-error/40 bg-light-error/10 px-md py-sm font-body text-body-sm text-light-error">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
