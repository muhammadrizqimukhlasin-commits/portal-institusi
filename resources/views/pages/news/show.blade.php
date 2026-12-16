@extends('layouts.public')

@section('title', $post['title'].' — Berita Poliban')
@section('meta_description', $post['excerpt'])

@section('content')
    <section class="bg-light-primary text-light-on-primary py-lg border-b border-light-primary-container">
        <div class="max-w-7xl mx-auto px-md sm:px-lg">
            <nav aria-label="Breadcrumb" class="font-body text-body-sm text-light-on-primary-container flex items-center flex-wrap gap-xs">
                <a href="{{ route('home') }}" class="hover:text-gold-accent transition-colors duration-150">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('news.index') }}" class="hover:text-gold-accent transition-colors duration-150">Berita</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page" class="text-gold-accent truncate max-w-full">{{ $post['title'] }}</span>
            </nav>
        </div>
    </section>

    <section class="py-xl bg-dark-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-lg grid grid-cols-1 lg:grid-cols-12 gap-xl items-start">
            {{-- Artikel Utama --}}
            <article class="lg:col-span-8 bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden">
                <img src="{{ asset($post['image']) }}" alt="{{ $post['image_alt'] }}" class="w-full h-56 sm:h-80 lg:h-96 object-cover">

                <div class="p-lg sm:p-xl flex flex-col gap-lg">
                    <div class="flex flex-wrap items-center justify-between gap-md">
                        <x-badge :variant="$post['badge_variant'] ?? 'status'">{{ $post['category'] }}</x-badge>
                        <div class="flex items-center flex-wrap gap-md font-body text-body-sm text-dark-on-surface-variant">
                            <span class="flex items-center gap-xs">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_today</span>
                                <span class="tabular-nums">{{ $post['date_formatted'] }}</span>
                            </span>
                            <span class="flex items-center gap-xs">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
                                <span>{{ $post['author'] }}</span>
                            </span>
                        </div>
                    </div>

                    <h1 class="font-headline text-headline-md sm:text-display-md-mobile text-dark-on-surface text-balance">
                        {{ $post['title'] }}
                    </h1>

                    <p class="font-body text-body-lg text-dark-on-surface-variant text-pretty border-l-4 border-gold-accent pl-md">
                        {{ $post['excerpt'] }}
                    </p>

                    <div class="flex flex-col gap-md">
                        @foreach ($post['content'] as $block)
                            @if ($block['type'] === 'quote')
                                <blockquote class="bg-dark-surface-container-low border-l-4 border-gold-accent rounded-r-md px-lg py-md font-body text-body-lg text-dark-on-surface italic text-pretty">
                                    &ldquo;{{ $block['text'] }}&rdquo;
                                </blockquote>
                            @else
                                <p class="font-body text-body-lg text-dark-on-surface-variant text-pretty">{{ $block['text'] }}</p>
                            @endif
                        @endforeach
                    </div>

                    <div class="pt-md border-t border-dark-outline-variant">
                        <a href="{{ route('news.index') }}" class="inline-flex items-center gap-sm font-label text-label-lg text-dark-on-primary-container hover:text-gold-accent transition-colors duration-150">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Daftar Berita</span>
                        </a>
                    </div>
                </div>
            </article>

            {{-- Berita Lainnya --}}
            <aside class="lg:col-span-4 flex flex-col gap-md">
                <h2 class="font-title text-title-lg text-dark-on-primary-container">Berita Lainnya</h2>

                <div class="flex flex-col gap-md">
                    @foreach ($relatedPosts as $related)
                        <a href="{{ route('news.show', $related['slug']) }}" class="group bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden hover:border-gold-accent transition-colors duration-150 flex flex-col">
                            <img src="{{ asset($related['image']) }}" alt="{{ $related['image_alt'] }}" loading="lazy" class="w-full h-36 object-cover">
                            <div class="p-md flex flex-col gap-sm">
                                <div class="flex items-center justify-between gap-sm">
                                    <x-badge :variant="$related['badge_variant'] ?? 'status'">{{ $related['category'] }}</x-badge>
                                    <span class="font-body text-body-sm text-dark-on-surface-variant tabular-nums whitespace-nowrap">{{ $related['date_short'] }}</span>
                                </div>
                                <h3 class="font-title text-title-md text-dark-on-surface group-hover:text-gold-accent transition-colors duration-150 text-pretty">{{ $related['title'] }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </aside>
        </div>
    </section>
@endsection
