@extends('layouts.admin')

@section('title', 'Dashboard Admin — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col gap-lg">
        <div class="flex flex-col gap-sm">
            <nav aria-label="Breadcrumb" class="font-body text-body-sm text-dark-on-surface-variant flex items-center gap-xs">
                <span class="text-gold-accent">Admin</span>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Dashboard</span>
            </nav>
            <h1 class="font-headline text-headline-md sm:text-headline-lg text-dark-on-primary-container">
                Selamat datang, {{ auth()->user()->name }}
            </h1>
            <p class="font-body text-body-md text-dark-on-surface-variant max-w-3xl text-pretty">
                Ringkasan konten dan aktivitas pengelolaan portal Politeknik Negeri Banjarmasin.
            </p>
        </div>

        @if (auth()->user()->isAdmin())
            <div class="bg-dark-surface-container-lowest border border-gold-accent/40 rounded-md p-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-md">
                <div class="flex items-start gap-sm">
                    <span class="material-symbols-outlined text-gold-accent" aria-hidden="true">verified_user</span>
                    <div>
                        <p class="font-title text-title-md text-dark-on-surface">Akses Administrator</p>
                        <p class="font-body text-body-sm text-dark-on-surface-variant">Anda dapat mengelola seluruh konten dan pengguna portal.</p>
                    </div>
                </div>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center gap-sm px-lg py-sm rounded bg-gold-accent text-on-gold-accent font-label text-label-lg whitespace-nowrap hover:opacity-90 transition-opacity duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">group</span>
                    <span>Kelola Pengguna</span>
                </a>
            </div>
        @else
            <div class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg flex items-start gap-sm">
                <span class="material-symbols-outlined text-gold-accent" aria-hidden="true">edit_note</span>
                <div>
                    <p class="font-title text-title-md text-dark-on-surface">Akses Editor</p>
                    <p class="font-body text-body-sm text-dark-on-surface-variant">
                        Anda dapat mengelola berita dan pengumuman. Manajemen pengguna hanya tersedia untuk administrator.
                    </p>
                </div>
            </div>
        @endif

        <section aria-labelledby="statistik-heading" class="flex flex-col gap-md">
            <h2 id="statistik-heading" class="font-title text-title-lg text-dark-on-surface">Ringkasan Data</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-md">
                <article class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg flex flex-col gap-xs">
                    <span class="material-symbols-outlined text-headline-md text-gold-accent" aria-hidden="true">newspaper</span>
                    <p class="font-body text-body-sm text-dark-on-surface-variant">Berita &amp; Pengumuman</p>
                    <p class="font-headline text-headline-md text-dark-on-surface tabular-nums">{{ number_format($stats['posts'], 0, ',', '.') }}</p>
                </article>

                <article class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg flex flex-col gap-xs">
                    <span class="material-symbols-outlined text-headline-md text-gold-accent" aria-hidden="true">emoji_events</span>
                    <p class="font-body text-body-sm text-dark-on-surface-variant">Prestasi Mahasiswa</p>
                    <p class="font-headline text-headline-md text-dark-on-surface tabular-nums">{{ number_format($stats['achievements'], 0, ',', '.') }}</p>
                </article>

                <article class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg flex flex-col gap-xs">
                    <span class="material-symbols-outlined text-headline-md text-gold-accent" aria-hidden="true">menu_book</span>
                    <p class="font-body text-body-sm text-dark-on-surface-variant">Program Studi</p>
                    <p class="font-headline text-headline-md text-dark-on-surface tabular-nums">{{ number_format($stats['studyPrograms'], 0, ',', '.') }}</p>
                </article>

                <article class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg flex flex-col gap-xs">
                    <span class="material-symbols-outlined text-headline-md text-gold-accent" aria-hidden="true">group</span>
                    <p class="font-body text-body-sm text-dark-on-surface-variant">Pengguna Portal</p>
                    <p class="font-headline text-headline-md text-dark-on-surface tabular-nums">{{ number_format($stats['users'], 0, ',', '.') }}</p>
                </article>
            </div>
        </section>

        <div class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-md">
            <div>
                <p class="font-title text-title-md text-dark-on-surface">Portal publik</p>
                <p class="font-body text-body-sm text-dark-on-surface-variant">Lihat tampilan portal yang diakses pengunjung.</p>
            </div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-sm font-label text-label-lg text-dark-on-primary-container hover:text-gold-accent transition-colors duration-150 self-start sm:self-auto">
                <span>Buka Portal Publik</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>
@endsection
