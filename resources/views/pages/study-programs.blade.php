@extends('layouts.public')

@section('title', 'Program Studi — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Daftar program studi Diploma 3 dan Sarjana Terapan di Politeknik Negeri Banjarmasin.')

@section('content')
    <section class="bg-light-primary text-light-on-primary py-2xl relative overflow-hidden">
        <div class="absolute inset-0 tech-grid opacity-50" aria-hidden="true"></div>
        <div class="relative max-w-7xl mx-auto px-md sm:px-lg">
            <nav aria-label="Breadcrumb" class="font-body text-body-sm text-light-on-primary-container flex items-center gap-xs">
                <a href="{{ route('home') }}" class="hover:text-gold-accent transition-colors duration-150">Beranda</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page" class="text-gold-accent">Program Studi</span>
            </nav>
            <h1 class="mt-sm font-headline text-display-md-mobile sm:text-display-md text-light-on-primary text-balance">
                Program Studi
            </h1>
            <p class="mt-md font-body text-body-lg text-light-on-primary-container max-w-3xl text-pretty">
                Pilihan program pendidikan vokasi Diploma 3 dan Sarjana Terapan dengan kurikulum berbasis praktik industri dan sertifikasi kompetensi.
            </p>
        </div>
    </section>

    <section class="py-section bg-dark-surface">
        <div class="max-w-7xl mx-auto px-md sm:px-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-lg">
                @foreach ($studyPrograms as $program)
                    <x-study-program-card :program="$program" />
                @endforeach
            </div>

            <div class="mt-xl bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-md">
                <div>
                    <p class="font-title text-title-lg text-dark-on-primary-container">Informasi Penerimaan Mahasiswa Baru</p>
                    <p class="font-body text-body-md text-dark-on-surface-variant">Hubungi bagian akademik atau ikuti pengumuman resmi SPMB Poliban.</p>
                </div>
                <a href="{{ route('news.index', ['q' => 'SPMB']) }}" class="inline-flex items-center justify-center gap-sm px-lg py-sm rounded bg-gold-accent text-on-gold-accent font-label text-label-lg whitespace-nowrap hover:opacity-90 transition-opacity duration-150">
                    <span>Lihat Informasi Terkait</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </div>
    </section>
@endsection
