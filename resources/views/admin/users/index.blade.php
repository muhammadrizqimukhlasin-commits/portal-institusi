@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col gap-lg">
        <div class="flex flex-col gap-sm">
            <nav aria-label="Breadcrumb" class="font-body text-body-sm text-dark-on-surface-variant flex items-center gap-xs">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-accent transition-colors duration-150">Admin</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">Pengguna</span>
            </nav>
            <h1 class="font-headline text-headline-md sm:text-headline-lg text-dark-on-primary-container">
                Manajemen Pengguna
            </h1>
            <p class="font-body text-body-md text-dark-on-surface-variant max-w-3xl text-pretty">
                Daftar akun yang memiliki akses ke panel pengelola portal.
            </p>
        </div>

        <section class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden" aria-labelledby="daftar-pengguna-heading">
            <div class="px-lg py-md border-b border-dark-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-sm">
                <h2 id="daftar-pengguna-heading" class="font-title text-title-lg text-dark-on-surface">Daftar Pengguna</h2>
                <span class="font-body text-body-sm text-dark-on-surface-variant tabular-nums">Total {{ $users->total() }} pengguna</span>
            </div>

            @if ($users->isEmpty())
                <div class="p-2xl text-center flex flex-col items-center gap-sm">
                    <span class="material-symbols-outlined text-4xl text-gold-accent" aria-hidden="true">group_off</span>
                    <p class="font-body text-body-md text-dark-on-surface-variant">Belum ada pengguna terdaftar.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] text-left">
                        <thead class="bg-dark-surface-container-low border-b border-dark-outline-variant">
                            <tr>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Nama</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Email</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Role</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-dark-outline-variant">
                            @foreach ($users as $user)
                                <tr class="hover:bg-dark-surface-container-low/60 transition-colors duration-150">
                                    <td class="px-lg py-md">
                                        <div class="flex items-center gap-sm min-w-0">
                                            <span class="inline-flex items-center justify-center w-9 h-9 shrink-0 rounded-full bg-light-primary border border-gold-accent/50 font-label text-label-lg text-gold-accent">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="font-title text-title-md text-dark-on-surface truncate">{{ $user->name }}</p>
                                                @if ($user->is(auth()->user()))
                                                    <span class="font-body text-body-sm text-gold-accent">Anda</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-lg py-md font-body text-body-md text-dark-on-surface-variant">{{ $user->email }}</td>
                                    <td class="px-lg py-md">
                                        <x-badge :variant="$user->isAdmin() ? 'gold' : 'muted'">
                                            {{ $user->isAdmin() ? 'Admin' : 'Editor' }}
                                        </x-badge>
                                    </td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface-variant tabular-nums whitespace-nowrap">
                                        {{ $user->created_at?->translatedFormat('d M Y') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-lg py-md border-t border-dark-outline-variant">
                    {{ $users->links('components.pagination') }}
                </div>
            @endif
        </section>
    </div>
@endsection
