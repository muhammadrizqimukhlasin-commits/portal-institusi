@extends('layouts.public')

@section('title', 'Beranda — Portal Resmi Politeknik Negeri Banjarmasin')

@section('content')
    {{-- Hero Slider --}}
    <section
        class="relative bg-light-primary text-light-on-primary overflow-hidden"
        aria-label="Sorotan utama"
        x-data="{
            active: 0,
            total: {{ count($heroSlides) }},
            timer: null,
            next() { this.active = (this.active + 1) % this.total },
            prev() { this.active = (this.active - 1 + this.total) % this.total },
            start() { this.stop(); this.timer = setInterval(() => this.next(), 8000) },
            stop() { if (this.timer) { clearInterval(this.timer); this.timer = null } }
        }"
        x-init="start()"
        x-on:mouseenter="stop()"
        x-on:mouseleave="start()"
    >
        <div class="absolute inset-0 tech-grid opacity-60" aria-hidden="true"></div>

        <div class="relative max-w-7xl mx-auto px-md sm:px-lg">
            @foreach ($heroSlides as $slide)
                <div
                    x-show="active === {{ $loop->index }}"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-300 absolute inset-0"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    @if ($loop->first) x-cloak @endif
                    class="w-full grid grid-cols-1 lg:grid-cols-12 items-center gap-xl py-2xl lg:py-3xl"
                >
                    <div class="lg:col-span-7 flex flex-col gap-lg z-10">
                        <x-badge variant="gold" class="self-start">{{ $slide['badge'] }}</x-badge>
                        <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-light-on-primary text-balance">
                            {{ $slide['title'] }}
                        </h1>
                        <p class="font-body text-body-lg text-light-on-primary-container max-w-prose text-pretty">
                            {{ $slide['description'] }}
                        </p>
                        <div class="flex flex-col sm:flex-row gap-md pt-xs">
                            <a href="{{ $slide['primary_url'] }}" class="inline-flex items-center justify-center gap-sm px-lg py-md rounded bg-gold-accent text-on-gold-accent font-label text-label-lg transition-colors duration-150 hover:opacity-90">
                                <span>{{ $slide['primary_label'] }}</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                            @if ($slide['secondary_label'])
                                <a href="{{ $slide['secondary_url'] }}" class="inline-flex items-center justify-center gap-sm px-lg py-md rounded border border-light-on-primary-container/60 text-light-on-primary font-label text-label-lg transition-colors duration-150 hover:border-gold-accent hover:text-gold-accent">
                                    <span>{{ $slide['secondary_label'] }}</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="rounded-lg overflow-hidden border-2 border-gold-accent/70 shadow-2xl">
                            <img
                                src="{{ asset($slide['image']) }}"
                                alt="{{ $slide['image_alt'] }}"
                                class="w-full aspect-[4/3] object-cover"
                                @if (! $loop->first) loading="lazy" @endif
                            >
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Hero Controls --}}
        <div class="relative max-w-7xl mx-auto px-md sm:px-lg pb-lg flex items-center justify-between gap-md">
            <div class="flex items-center gap-sm" role="tablist" aria-label="Pilih slide">
                @foreach ($heroSlides as $slide)
                    <button
                        type="button"
                        role="tab"
                        x-on:click="active = {{ $loop->index }}"
                        x-bind:aria-selected="(active === {{ $loop->index }}).toString()"
                        aria-label="Slide {{ $loop->iteration }}: {{ $slide['badge'] }}"
                        class="h-2 rounded-full transition-all duration-300"
                        x-bind:class="active === {{ $loop->index }} ? 'w-10 bg-gold-accent' : 'w-4 bg-light-on-primary-container hover:bg-gold-accent/60'"
                    ></button>
                @endforeach
            </div>

            <div class="flex items-center gap-sm">
                <button type="button" x-on:click="prev()" aria-label="Slide sebelumnya" class="w-10 h-10 rounded-full border border-gold-accent/70 text-gold-accent inline-flex items-center justify-center hover:bg-gold-accent hover:text-on-gold-accent transition-colors duration-150">
                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">chevron_left</span>
                </button>
                <button type="button" x-on:click="next()" aria-label="Slide berikutnya" class="w-10 h-10 rounded-full border border-gold-accent/70 text-gold-accent inline-flex items-center justify-center hover:bg-gold-accent hover:text-on-gold-accent transition-colors duration-150">
                    <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">chevron_right</span>
                </button>
            </div>
        </div>
    </section>

    {{-- Sambutan Direktur --}}
    <section class="py-section bg-dark-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-lg grid grid-cols-1 lg:grid-cols-12 gap-xl lg:gap-2xl items-center">
            <div class="lg:col-span-5">
                <div class="relative">
                    <div class="absolute -inset-3 border border-gold-accent/40 rounded-lg translate-x-3 translate-y-3" aria-hidden="true"></div>
                    <img src="{{ asset($leader['image']) }}" alt="{{ $leader['image_alt'] }}" loading="lazy" class="relative w-full aspect-[4/5] object-cover rounded-lg border border-dark-outline-variant">
                </div>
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
                        <div class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-md">
                            <dt class="font-body text-body-sm text-dark-on-surface-variant">{{ $stat['label'] }}</dt>
                            <dd class="font-headline text-headline-md text-gold-accent tabular-nums">{{ $stat['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </section>

    {{-- Berita dan Pengumuman --}}
    <section id="berita" class="py-section bg-dark-surface-container-lowest border-y border-dark-outline-variant">
        <div class="max-w-7xl mx-auto px-md sm:px-lg">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-md">
                <x-section-heading label="Informasi Terkini" title="Berita &amp; Pengumuman Kampus" />
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-xs font-label text-label-lg text-dark-on-primary-container hover:text-gold-accent transition-colors duration-150 whitespace-nowrap">
                    <span>Lihat Semua Berita</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="mt-xl grid grid-cols-1 lg:grid-cols-12 gap-xl">
                <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-lg">
                    @foreach ($latestNews as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>

                <aside class="lg:col-span-4 bg-dark-surface-container-low border border-dark-outline-variant rounded-md p-lg flex flex-col gap-md">
                    <h3 class="font-title text-title-lg text-dark-on-primary-container flex items-center gap-sm">
                        <span class="material-symbols-outlined text-gold-accent" aria-hidden="true">campaign</span>
                        <span>Pengumuman</span>
                    </h3>

                    <ul class="flex flex-col divide-y divide-dark-outline-variant">
                        @foreach ($announcements as $announcement)
                            <li class="py-md first:pt-0 last:pb-0">
                                <a href="{{ route('news.show', $announcement['slug']) }}" class="group flex flex-col gap-xs">
                                    <div class="flex items-center gap-sm">
                                        <x-badge :variant="$announcement['badge_variant'] ?? 'status'">{{ $announcement['category'] }}</x-badge>
                                        <span class="font-body text-body-sm text-dark-on-surface-variant tabular-nums">{{ $announcement['date_short'] }}</span>
                                    </div>
                                    <span class="font-title text-title-md text-dark-on-surface group-hover:text-gold-accent transition-colors duration-150 text-pretty">{{ $announcement['title'] }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section class="py-section bg-dark-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-lg">
            <x-section-heading label="Pilihan Studi" title="Program Studi Unggulan" align="center" />
            <p class="mt-sm font-body text-body-md text-dark-on-surface-variant text-center max-w-2xl mx-auto text-pretty">
                Kurikulum vokasi berbasis praktik industri untuk menyiapkan lulusan siap kerja dan berdaya saing global.
            </p>

            <div class="mt-xl grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                @foreach ($studyPrograms as $program)
                    <x-study-program-card :program="$program" />
                @endforeach
            </div>

            <div class="mt-xl text-center">
                <a href="{{ route('study-programs') }}" class="inline-flex items-center justify-center gap-sm px-lg py-md rounded border border-gold-accent text-gold-accent font-label text-label-lg hover:bg-gold-accent hover:text-on-gold-accent transition-colors duration-150">
                    <span>Jelajahi Semua Program Studi</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Fasilitas & Prestasi Mahasiswa --}}
    <section class="py-section bg-dark-surface-container-lowest border-y border-dark-outline-variant">
        <div class="max-w-7xl mx-auto px-md sm:px-lg grid grid-cols-1 lg:grid-cols-12 gap-xl lg:gap-2xl">
            {{-- Fasilitas --}}
            <div class="lg:col-span-6 flex flex-col gap-md">
                <x-section-heading label="Sarana Prasarana" title="Fasilitas Kampus" />
                <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                    Lingkungan belajar yang lengkap untuk mendukung praktik, riset terapan, dan pengembangan kompetensi mahasiswa.
                </p>

                <div class="rounded-md overflow-hidden border border-dark-outline-variant">
                    <img src="{{ asset('images/fasilitas_lab.jpg') }}" alt="Laboratorium Terpadu Politeknik Negeri Banjarmasin" loading="lazy" class="w-full h-52 object-cover">
                </div>

                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                    @foreach ($facilities as $facility)
                        <li class="flex items-start gap-sm bg-dark-surface-container-low border border-dark-outline-variant rounded p-md">
                            <span class="material-symbols-outlined text-gold-accent mt-1" aria-hidden="true">{{ $facility['icon'] }}</span>
                            <div class="min-w-0">
                                <p class="font-title text-title-md text-dark-on-surface">{{ $facility['name'] }}</p>
                                <p class="font-body text-body-sm text-dark-on-surface-variant">{{ $facility['location'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ route('facilities') }}" class="inline-flex items-center gap-xs font-label text-label-lg text-dark-on-primary-container hover:text-gold-accent transition-colors duration-150 self-start">
                    <span>Lihat Semua Fasilitas</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            {{-- Prestasi Mahasiswa --}}
            <div id="prestasi" class="scroll-mt-24 lg:col-span-6 flex flex-col gap-md">
                <x-section-heading label="Kebanggaan Kampus" title="Prestasi Mahasiswa" />
                <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                    Capaian mahasiswa Politeknik Negeri Banjarmasin di berbagai kompetisi regional, nasional, dan internasional.
                </p>

                <div class="rounded-md overflow-hidden border border-dark-outline-variant">
                    <img src="{{ asset('images/prestasi_mahasiswa.jpg') }}" alt="Mahasiswa berprestasi Politeknik Negeri Banjarmasin" loading="lazy" class="w-full h-52 object-cover">
                </div>

                <ul class="flex flex-col gap-md">
                    @foreach ($achievements as $achievement)
                        <li class="bg-dark-surface-container-low border border-dark-outline-variant rounded-md p-lg flex flex-col gap-sm hover:border-gold-accent transition-colors duration-150">
                            <div class="flex items-center justify-between gap-sm flex-wrap">
                                <x-badge variant="gold">{{ $achievement['rank'] }} &bull; {{ $achievement['year'] }}</x-badge>
                                <x-badge :variant="$achievement['badge_variant'] ?? 'status'">Tingkat {{ $achievement['level'] }}</x-badge>
                            </div>
                            <h3 class="font-title text-title-lg text-dark-on-surface">{{ $achievement['title'] }}</h3>
                            <p class="font-body text-body-md text-dark-on-surface-variant">
                                {{ $achievement['student'] }} &mdash; {{ $achievement['program'] }}
                            </p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="py-section bg-dark-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-lg">
            <x-section-heading label="Testimoni" title="Apa Kata Alumni &amp; Mitra Industri" align="center" />

            <div class="mt-xl grid grid-cols-1 md:grid-cols-3 gap-lg">
                @foreach ($testimonials as $testimonial)
                    <figure class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg flex flex-col gap-md h-full">
                        <span class="material-symbols-outlined text-3xl text-gold-accent" aria-hidden="true">format_quote</span>
                        <blockquote class="font-body text-body-md text-dark-on-surface-variant text-pretty flex-1">
                            &ldquo;{{ $testimonial['quote'] }}&rdquo;
                        </blockquote>
                        <figcaption class="pt-md border-t border-dark-outline-variant">
                            <p class="font-title text-title-md text-dark-on-surface">{{ $testimonial['name'] }}</p>
                            <p class="font-body text-body-sm text-gold-accent">{{ $testimonial['role'] }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
@endsection
