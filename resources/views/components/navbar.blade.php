@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'url' => route('profile'), 'active' => request()->routeIs('profile')],
        ['label' => 'Program Studi', 'url' => route('study-programs'), 'active' => request()->routeIs('study-programs')],
        ['label' => 'Berita', 'url' => route('news.index'), 'active' => request()->routeIs('news.*')],
        ['label' => 'Fasilitas', 'url' => route('facilities'), 'active' => request()->routeIs('facilities')],
        ['label' => 'Prestasi', 'url' => route('home').'#prestasi', 'active' => false],
    ];
@endphp

<div x-data="{ open: false }">
    <div class="bg-light-primary text-light-on-primary border-b border-light-primary-container">
        <div class="max-w-7xl mx-auto px-md sm:px-lg py-xs flex items-center justify-between gap-md text-body-sm">
            <div class="flex items-center gap-md sm:gap-lg min-w-0">
                <span class="flex items-center gap-xs whitespace-nowrap">
                    <span class="material-symbols-outlined text-body-md text-gold-accent" aria-hidden="true">call</span>
                    <span class="font-body text-body-sm tabular-nums">(0511) 3305052</span>
                </span>
                <span class="hidden sm:flex items-center gap-xs min-w-0">
                    <span class="material-symbols-outlined text-body-md text-gold-accent" aria-hidden="true">mail</span>
                    <span class="font-body text-body-sm truncate">humas@poliban.ac.id</span>
                </span>
            </div>
            <div class="flex items-center gap-md shrink-0">
                <a href="{{ route('home') }}#sistem-informasi" class="hidden sm:inline font-label text-label-sm hover:text-gold-accent transition-colors duration-150">
                    Sistem Informasi
                </a>
                <span class="hidden sm:inline text-light-on-primary-container" aria-hidden="true">|</span>
                <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}" class="flex items-center gap-xs font-label text-label-sm text-gold-accent hover:text-dark-on-primary-container transition-colors duration-150">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">admin_panel_settings</span>
                    <span>{{ auth()->check() ? 'Dashboard Admin' : 'Portal Admin' }}</span>
                </a>
            </div>
        </div>
    </div>

    <header class="sticky top-0 z-40 bg-dark-surface-container-lowest border-b border-dark-outline-variant">
        <div class="max-w-7xl mx-auto px-md sm:px-lg py-md flex items-center justify-between gap-md">
            <a href="{{ route('home') }}" class="flex items-center gap-sm sm:gap-md min-w-0" aria-label="Politeknik Negeri Banjarmasin — Beranda">
                <span class="w-10 h-10 sm:w-11 sm:h-11 shrink-0 rounded bg-light-primary flex items-center justify-center border-2 border-gold-accent">
                    <span class="material-symbols-outlined text-headline-md text-gold-accent" aria-hidden="true">school</span>
                </span>
                <span class="flex flex-col min-w-0">
                    <span class="font-title text-title-md text-dark-on-primary-container leading-tight">Politeknik Negeri Banjarmasin</span>
                    <span class="hidden sm:block font-body text-body-sm text-dark-on-surface-variant">Vokasi Unggul, Inovatif, dan Berdaya Saing</span>
                </span>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden xl:flex items-center gap-md 2xl:gap-lg">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['url'] }}"
                        @if ($item['active']) aria-current="page" @endif
                        class="font-label text-label-lg pb-xs border-b-2 whitespace-nowrap transition-colors duration-150 {{ $item['active'] ? 'text-dark-on-primary-container border-gold-accent' : 'text-dark-on-surface-variant border-transparent hover:text-gold-accent' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach

                <a href="{{ route('study-programs') }}" class="inline-flex items-center justify-center gap-sm px-lg py-sm rounded bg-gold-accent text-on-gold-accent font-label text-label-lg whitespace-nowrap transition-colors duration-150 hover:opacity-90">
                    Pendaftaran SPMB
                </a>
            </nav>

            <button
                type="button"
                class="xl:hidden inline-flex items-center justify-center w-10 h-10 shrink-0 rounded border border-dark-outline-variant text-dark-on-surface hover:text-gold-accent hover:border-gold-accent transition-colors duration-150"
                x-on:click="open = ! open"
                x-bind:aria-expanded="open.toString()"
                aria-controls="mobile-menu"
                aria-label="Buka menu navigasi"
            >
                <span class="material-symbols-outlined text-headline-md" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
            </button>
        </div>

        <div id="mobile-menu" x-show="open" x-transition.origin.top x-cloak class="xl:hidden border-t border-dark-outline-variant bg-dark-surface-container-lowest">
            <nav aria-label="Navigasi Mobile" class="max-w-7xl mx-auto px-md sm:px-lg py-md flex flex-col gap-xs">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['url'] }}"
                        x-on:click="open = false"
                        @if ($item['active']) aria-current="page" @endif
                        class="flex items-center justify-between px-md py-sm rounded font-label text-label-lg transition-colors duration-150 {{ $item['active'] ? 'bg-gold-accent text-on-gold-accent' : 'text-dark-on-surface-variant hover:bg-dark-surface-container-low hover:text-gold-accent' }}"
                    >
                        <span>{{ $item['label'] }}</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                    </a>
                @endforeach

                <a href="{{ route('study-programs') }}" x-on:click="open = false" class="mt-sm inline-flex items-center justify-center gap-sm px-lg py-sm rounded bg-gold-accent text-on-gold-accent font-label text-label-lg transition-colors duration-150 hover:opacity-90">
                    Pendaftaran SPMB
                </a>
            </nav>
        </div>
    </header>
</div>
