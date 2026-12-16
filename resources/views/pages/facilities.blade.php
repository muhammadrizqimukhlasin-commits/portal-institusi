@extends('layouts.public')

@section('title', 'Fasilitas Kampus — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Fasilitas kampus Politeknik Negeri Banjarmasin: laboratorium terpadu, perpustakaan digital, auditorium, dan pusat layanan mahasiswa.')

@section('content')
    <section class="bg-light-primary text-light-on-primary py-2xl relative overflow-hidden">
        <div class="absolute inset-0 tech-grid opacity-50" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-md sm:px-lg">
            <nav aria-label="Breadcrumb" class="font-body text-body-sm text-light-on-primary-container flex items-center gap-xs">
                <a href="{{ route('home') }}" class="hover:text-gold-accent transition-colors duration-150">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page" class="text-gold-accent">Fasilitas</span>
            </nav>
            <h1 class="mt-sm font-headline text-display-md-mobile sm:text-display-md text-light-on-primary text-balance">
                Fasilitas Kampus
            </h1>
            <p class="mt-md font-body text-body-lg text-light-on-primary-container max-w-3xl text-pretty">
                Sarana dan prasarana yang mendukung pembelajaran praktik, riset terapan, pelayanan akademik, dan kegiatan kemahasiswaan.
            </p>
        </div>
    </section>

    <section class="py-section bg-dark-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-lg">
            <div class="rounded-lg overflow-hidden border border-dark-outline-variant mb-xl">
                <img src="{{ asset('images/fasilitas_lab.jpg') }}" alt="Laboratorium Terpadu Politeknik Negeri Banjarmasin" class="w-full max-h-96 object-cover">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                @foreach ($facilities as $facility)
                    <article class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg flex flex-col gap-sm hover:border-gold-accent transition-colors duration-150">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded bg-light-primary border border-gold-accent/60">
                            <span class="material-symbols-outlined text-headline-md text-gold-accent" aria-hidden="true">{{ $facility['icon'] }}</span>
                        </span>
                        <p class="font-body text-body-sm text-gold-accent">{{ $facility['location'] }}</p>
                        <h2 class="font-title text-title-lg text-dark-on-surface">{{ $facility['name'] }}</h2>
                        <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">{{ $facility['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
