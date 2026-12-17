@extends('layouts.admin')

@section('title', 'Tautan — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Tautan',
            'title' => 'Tautan Situs',
            'description' => 'Kelola tautan sistem informasi dan layanan pada footer portal.',
            'actionRoute' => route('admin.site-links.create'),
            'actionLabel' => 'Tambah Tautan',
        ])

        @include('admin.partials.search-bar', [
            'action' => route('admin.site-links.index'),
            'value' => $search,
            'placeholder' => 'Cari label, URL, atau seksi...',
        ])

        <section class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden" aria-label="Daftar tautan">
            @if ($siteLinks->isEmpty())
                <div class="p-2xl text-center flex flex-col items-center gap-sm">
                    <span class="material-symbols-outlined text-4xl text-gold-accent" aria-hidden="true">link</span>
                    <p class="font-body text-body-md text-dark-on-surface-variant">Belum ada tautan.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead class="bg-dark-surface-container-low border-b border-dark-outline-variant">
                            <tr>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Label</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">URL</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Seksi</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Urutan</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Status</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-dark-outline-variant">
                            @foreach ($siteLinks as $siteLink)
                                <tr class="hover:bg-dark-surface-container-low/60 transition-colors duration-150">
                                    <td class="px-lg py-md font-title text-title-md text-dark-on-surface">{{ $siteLink->label }}</td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface-variant max-w-xs truncate">{{ $siteLink->url }}</td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface-variant">{{ $siteLink->section }}</td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface tabular-nums">{{ $siteLink->sort_order }}</td>
                                    <td class="px-lg py-md">
                                        <x-badge :variant="$siteLink->is_active ? 'success' : 'muted'">
                                            {{ $siteLink->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </x-badge>
                                    </td>
                                    <td class="px-lg py-md">
                                        <div class="flex items-center justify-end gap-xs">
                                            <a href="{{ route('admin.site-links.edit', $siteLink) }}" class="inline-flex items-center gap-xs px-sm py-xs rounded border border-dark-outline-variant font-label text-label-sm text-dark-on-primary-container hover:border-gold-accent hover:text-gold-accent transition-colors duration-150">
                                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit</span>
                                                <span>Edit</span>
                                            </a>
                                            @include('admin.partials.delete-button', [
                                                'action' => route('admin.site-links.destroy', $siteLink),
                                                'message' => 'Hapus tautan "'.$siteLink->label.'"?',
                                            ])
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-lg py-md border-t border-dark-outline-variant">
                    {{ $siteLinks->links('components.pagination') }}
                </div>
            @endif
        </section>
    </div>
@endsection
