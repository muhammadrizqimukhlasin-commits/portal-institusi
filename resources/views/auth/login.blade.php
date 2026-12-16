@extends('layouts.auth')

@section('title', 'Login Administrator — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="w-full max-w-md bg-dark-surface-container-lowest border border-gold-accent/40 border-t-4 border-t-gold-accent rounded-lg p-lg sm:p-xl flex flex-col gap-lg shadow-xl">
        <div class="flex flex-col items-center text-center gap-sm">
            <span class="w-14 h-14 rounded-md bg-light-primary flex items-center justify-center border-2 border-gold-accent">
                <span class="material-symbols-outlined text-headline-lg text-gold-accent" aria-hidden="true">school</span>
            </span>
            <h1 class="font-headline text-headline-md text-dark-on-primary-container">Login Administrator Portal</h1>
            <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">
                Politeknik Negeri Banjarmasin &bull; Sistem Pengelolaan Berita &amp; Prestasi
            </p>
        </div>

        @if (session('status'))
            <div role="status" class="rounded border border-success-container/40 bg-success-container/10 px-md py-sm font-body text-body-sm text-success-container">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-md" novalidate>
            @csrf

            <div class="flex flex-col gap-xs">
                <label for="email" class="font-label text-label-md text-dark-on-surface">Email Institusi</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined text-title-md text-dark-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">mail</span>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@poliban.ac.id"
                        inputmode="email"
                        autocomplete="email"
                        required
                        autofocus
                        @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                        class="w-full h-11 pl-10 pr-md rounded border bg-dark-surface-container-lowest font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-variant focus:border-gold-accent focus:ring-2 focus:ring-gold-accent focus:outline-none {{ $errors->has('email') ? 'border-light-error' : 'border-dark-outline-variant' }}"
                    >
                </div>
                @error('email')
                    <p id="email-error" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-xs" x-data="{ showPassword: false }">
                <label for="password" class="font-label text-label-md text-dark-on-surface">Kata Sandi</label>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined text-title-md text-dark-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">lock</span>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                        x-bind:type="showPassword ? 'text' : 'password'"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="w-full h-11 pl-10 pr-12 rounded border bg-dark-surface-container-lowest font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-variant focus:border-gold-accent focus:ring-2 focus:ring-gold-accent focus:outline-none {{ $errors->has('password') ? 'border-light-error' : 'border-dark-outline-variant' }}"
                    >
                    <button
                        type="button"
                        x-on:click="showPassword = ! showPassword"
                        x-bind:aria-pressed="showPassword.toString()"
                        aria-label="Tampilkan atau sembunyikan kata sandi"
                        class="absolute right-3 inline-flex items-center justify-center text-dark-on-surface-variant hover:text-gold-accent transition-colors duration-150"
                    >
                        <span class="material-symbols-outlined text-title-md" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                    </button>
                </div>
                @error('password')
                    <p id="password-error" class="font-body text-body-sm text-light-error">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-sm cursor-pointer">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                    class="w-4 h-4 rounded border-dark-outline-variant bg-dark-surface-container-lowest text-gold-accent focus:ring-gold-accent focus:ring-offset-dark-surface"
                >
                <span class="font-body text-body-sm text-dark-on-surface-variant">Ingat sesi perangkat ini</span>
            </label>

            <button type="submit" class="w-full inline-flex items-center justify-center gap-sm px-lg py-md rounded bg-gold-accent text-on-gold-accent font-label text-label-lg transition-opacity duration-150 hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-accent focus-visible:ring-offset-2 focus-visible:ring-offset-dark-surface">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                <span>Masuk ke Dasbor</span>
            </button>
        </form>

        <div class="pt-md border-t border-dark-outline-variant flex items-center justify-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-xs font-label text-label-md text-dark-on-surface-variant hover:text-gold-accent transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Beranda Portal</span>
            </a>
        </div>
    </div>
@endsection
