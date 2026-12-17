@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Pengguna',
            'title' => 'Manajemen Pengguna',
            'description' => 'Kelola akun admin dan editor yang memiliki akses ke panel pengelola portal.',
            'actionRoute' => route('admin.users.create'),
            'actionLabel' => 'Tambah Pengguna',
        ])

        @include('admin.partials.search-bar', [
            'action' => route('admin.users.index'),
            'value' => $search,
            'placeholder' => 'Cari nama, email, atau role...',
        ])

        <section class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden" aria-labelledby="daftar-pengguna-heading">
            <div class="px-lg py-md border-b border-dark-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-sm">
                <h2 id="daftar-pengguna-heading" class="font-title text-title-lg text-dark-on-surface">Daftar Pengguna</h2>
                <span class="font-body text-body-sm text-dark-on-surface-variant tabular-nums">Total {{ $users->total() }} pengguna</span>
            </div>

            @if ($users->isEmpty())
                <div class="p-2xl text-center flex flex-col items-center gap-sm">
                    <span class="material-symbols-outlined text-4xl text-gold-accent" aria-hidden="true">group_off</span>
                    <p class="font-body text-body-md text-dark-on-surface-variant">
                        {{ $search !== '' ? 'Tidak ada pengguna yang cocok dengan pencarian.' : 'Belum ada pengguna terdaftar.' }}
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead class="bg-dark-surface-container-low border-b border-dark-outline-variant">
                            <tr>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Nama</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Email</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Role</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Terdaftar</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase text-right">Aksi</th>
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
                                    <td class="px-lg py-md">
                                        <div class="flex items-center justify-end gap-xs">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center gap-xs px-sm py-xs rounded border border-dark-outline-variant font-label text-label-sm text-dark-on-primary-container hover:border-gold-accent hover:text-gold-accent transition-colors duration-150">
                                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit</span>
                                                <span>Edit</span>
                                            </a>
                                            @if (! $user->is(auth()->user()))
                                                @include('admin.partials.delete-button', [
                                                    'action' => route('admin.users.destroy', $user),
                                                    'message' => 'Hapus pengguna "'.$user->name.'"?',
                                                ])
                                            @endif
                                        </div>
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
