@extends('layouts.public')

@section('title', 'Profil Institusi — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Profil, visi, misi, dan sambutan pimpinan Politeknik Negeri Banjarmasin.')

@section('content')
    <section class="bg-light-primary text-light-on-primary py-2xl relative overflow-hidden">
        <div class="absolute inset-0 tech-grid opacity-50" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-md sm:px-lg">
            <nav aria-label="Breadcrumb" class="font-body text-body-sm text-light-on-primary-container flex items-center gap-xs">
                <a href="{{ route('home') }}" class="hover:text-gold-accent transition-colors duration-150">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page" class="text-gold-accent">Profil</span>
            </nav>
            <h1 class="mt-sm font-headline text-display-md-mobile sm:text-display-md text-light-on-primary text-balance">
                Profil Institusi
            </h1>
            <p class="mt-md font-body text-body-lg text-light-on-primary-container max-w-3xl text-pretty">
                Politeknik Negeri Banjarmasin (Poliban) adalah perguruan tinggi vokasi negeri di Kalimantan Selatan yang berfokus pada pendidikan terapan, praktik industri, dan pengembangan kompetensi kerja.
            </p>
        </div>
    </section>

    <section class="py-section bg-dark-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-lg grid grid-cols-1 lg:grid-cols-2 gap-xl">
            <article class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-xl flex flex-col gap-md">
                <span class="material-symbols-outlined text-3xl text-gold-accent" aria-hidden="true">flag</span>
                <x-section-heading label="Arah Institusi" title="Visi" />
                <p class="font-body text-body-lg text-dark-on-surface-variant text-pretty">{{ $vision }}</p>
            </article>

            <article class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-xl flex flex-col gap-md">
                <span class="material-symbols-outlined text-3xl text-gold-accent" aria-hidden="true">checklist</span>
                <x-section-heading label="Langkah Strategis" title="Misi" />
                <ol class="flex flex-col gap-sm">
                    @foreach ($missions as $mission)
                        <li class="flex items-start gap-sm font-body text-body-md text-dark-on-surface-variant">
                            <span class="mt-0.5 inline-flex items-center justify-center w-6 h-6 shrink-0 rounded-full bg-gold-accent text-on-gold-accent font-label text-label-sm tabular-nums">{{ $loop->iteration }}</span>
                            <span class="text-pretty">{{ $mission }}</span>
                        </li>
                    @endforeach
                </ol>
            </article>
        </div>
    </section>

    <section class="py-section bg-dark-surface-container-lowest border-y border-dark-outline-variant">
        <div class="max-w-7xl mx-auto px-md sm:px-lg grid grid-cols-1 lg:grid-cols-12 gap-xl items-center">
            <div class="lg:col-span-5">
                <img src="{{ asset($leader['image']) }}" alt="{{ $leader['image_alt'] }}" loading="lazy" class="w-full aspect-[4/5] object-cover rounded-lg border border-dark-outline-variant">
            </div>
            <div class="lg:col-span-7 flex flex-col gap-md">
                <x-section-heading :label="$leader['label']" :title="$leader['title']" />
                <p class="font-body text-body-lg text-dark-on-surface-variant text-pretty">
                    &ldquo;{{ $leader['quote'] }}&rdquo;
                </p>
                <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                    {{ $leader['message'] }}
                </p>
                <div class="pt-sm">
                    <p class="font-title text-title-lg text-dark-on-primary-container">{{ $leader['name'] }}</p>
                    <p class="font-body text-body-sm text-gold-accent">{{ $leader['position'] }}</p>
                </div>

                <dl class="mt-md grid grid-cols-2 gap-md max-w-md">
                    @foreach ($leader['stats'] as $stat)
                        <div class="bg-dark-surface-container-low border border-dark-outline-variant rounded-md p-md">
                            <dt class="font-body text-body-sm text-dark-on-surface-variant">{{ $stat['label'] }}</dt>
                            <dd class="font-headline text-headline-md text-gold-accent tabular-nums">{{ $stat['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>
@endsection
