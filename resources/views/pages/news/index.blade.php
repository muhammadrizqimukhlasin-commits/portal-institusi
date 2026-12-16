@extends('layouts.public')

@section('title', $query !== '' ? 'Pencarian: '.$query.' — Berita Poliban' : 'Berita — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Daftar berita, pengumuman, dan informasi terbaru Politeknik Negeri Banjarmasin.')

@section('content')
    <section class="bg-light-primary text-light-on-primary py-2xl relative overflow-hidden">
        <div class="absolute inset-0 tech-grid opacity-50" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-md sm:px-lg">
            <nav aria-label="Breadcrumb" class="font-body text-body-sm text-light-on-primary-container flex items-center gap-xs">
                <a href="{{ route('home') }}" class="hover:text-gold-accent transition-colors duration-150">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page" class="text-gold-accent">Berita</span>
            </nav>

            <div class="mt-sm flex flex-col lg:flex-row lg:items-end lg:justify-between gap-lg">
                <div>
                    <h1 class="font-headline text-display-md-mobile sm:text-display-md text-light-on-primary text-balance">
                        Berita &amp; Pengumuman
                    </h1>
                    <p class="mt-sm font-body text-body-lg text-light-on-primary-container max-w-2xl text-pretty">
                        Informasi akademik, prestasi mahasiswa, kerja sama industri, dan kegiatan kampus terbaru.
                    </p>
                </div>

                <form method="GET" action="{{ route('news.index') }}" role="search" class="w-full lg:max-w-md">
                    <label for="news-search" class="sr-only">Cari judul berita</label>
                    <div class="flex items-stretch gap-sm">
                        <div class="relative flex-1 min-w-0">
                            <span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-dark-on-surface-variant text-headline-sm" aria-hidden="true">search</span>
                            <input
                                id="news-search"
                                type="search"
                                name="q"
                                value="{{ $query }}"
                                placeholder="Cari judul berita..."
                                class="w-full h-11 bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md pl-10 pr-md font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-variant/70 focus:border-gold-accent focus:outline-none"
                            >
                        </div>
                        <button type="submit" class="h-11 px-lg rounded-md bg-gold-accent text-on-gold-accent font-label text-label-lg whitespace-nowrap hover:opacity-90 transition-opacity duration-150">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <section class="py-section bg-dark-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-lg">
            @if ($query !== '')
                <div class="mb-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-sm">
                    <p class="font-body text-body-md text-dark-on-surface-variant">
                        Menampilkan {{ $posts->total() }} hasil untuk
                        <span class="font-semibold text-dark-on-primary-container">&ldquo;{{ $query }}&rdquo;</span>
                    </p>
                    <a href="{{ route('news.index') }}" class="font-label text-label-lg text-gold-accent hover:underline self-start">Hapus pencarian</a>
                </div>
            @endif

            @if ($posts->isEmpty())
                <div class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-2xl text-center flex flex-col items-center gap-md">
                    <span class="material-symbols-outlined text-4xl text-gold-accent" aria-hidden="true">search_off</span>
                    <h2 class="font-headline text-headline-sm text-dark-on-surface">Berita tidak ditemukan</h2>
                    <p class="font-body text-body-md text-dark-on-surface-variant max-w-md text-pretty">
                        Belum ada berita yang sesuai dengan kata kunci tersebut. Coba gunakan kata kunci lain atau lihat seluruh berita.
                    </p>
                    <a href="{{ route('news.index') }}" class="inline-flex items-center gap-sm px-lg py-sm rounded bg-gold-accent text-on-gold-accent font-label text-label-lg hover:opacity-90 transition-opacity duration-150">
                        <span>Lihat Semua Berita</span>
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-lg">
                    @foreach ($posts as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>

                <div class="mt-xl">
                    {{ $posts->links('components.pagination') }}
                </div>
            @endif
        </div>
    </section>
@endsection
