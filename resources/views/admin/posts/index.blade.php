@extends('layouts.admin')

@section('title', 'Berita & Pengumuman — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Berita & Pengumuman',
            'title' => 'Berita & Pengumuman',
            'description' => 'Kelola berita, pengumuman, dan informasi resmi portal Politeknik Negeri Banjarmasin.',
            'actionRoute' => route('admin.posts.create'),
            'actionLabel' => 'Tambah Berita',
            'actionIcon' => 'add',
        ])

        @include('admin.partials.search-bar', [
            'action' => route('admin.posts.index'),
            'value' => $search,
            'placeholder' => 'Cari judul, slug, kategori, atau ringkasan...',
        ])

        <section class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden" aria-label="Daftar berita">
            @if ($posts->isEmpty())
                <div class="p-2xl text-center flex flex-col items-center gap-sm">
                    <span class="material-symbols-outlined text-4xl text-gold-accent" aria-hidden="true">newspaper</span>
                    <p class="font-body text-body-md text-dark-on-surface-variant">
                        {{ $search !== '' ? 'Tidak ada berita yang cocok dengan pencarian.' : 'Belum ada berita. Tambahkan berita pertama.' }}
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[860px] text-left">
                        <thead class="bg-dark-surface-container-low border-b border-dark-outline-variant">
                            <tr>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Judul</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Kategori</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Status</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Terbit</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-dark-outline-variant">
                            @foreach ($posts as $post)
                                <tr class="hover:bg-dark-surface-container-low/60 transition-colors duration-150">
                                    <td class="px-lg py-md">
                                        <div class="flex items-center gap-sm min-w-0">
                                            @if ($post->image_url)
                                                <img src="{{ $post->image_url }}" alt="" class="w-12 h-12 rounded object-cover border border-dark-outline-variant shrink-0">
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-title text-title-md text-dark-on-surface truncate max-w-md">{{ $post->title }}</p>
                                                <p class="font-body text-body-sm text-dark-on-surface-variant truncate max-w-md">{{ $post->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-lg py-md">
                                        <div class="flex flex-col gap-xs">
                                            <span class="font-body text-body-sm text-dark-on-surface">{{ $post->category }}</span>
                                            <span class="font-body text-body-sm text-dark-on-surface-variant">{{ ucfirst($post->type) }}</span>
                                        </div>
                                    </td>
                                    <td class="px-lg py-md">
                                        <x-badge :variant="$post->status === 'terbit' ? 'success' : ($post->status === 'draf' ? 'warning' : 'muted')">
                                            {{ ucfirst($post->status) }}
                                        </x-badge>
                                    </td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface-variant tabular-nums whitespace-nowrap">
                                        {{ $post->published_at?->translatedFormat('d M Y') ?? '—' }}
                                    </td>
                                    <td class="px-lg py-md">
                                        <div class="flex items-center justify-end gap-xs">
                                            <a href="{{ route('admin.posts.edit', $post) }}" class="inline-flex items-center gap-xs px-sm py-xs rounded border border-dark-outline-variant font-label text-label-sm text-dark-on-primary-container hover:border-gold-accent hover:text-gold-accent transition-colors duration-150">
                                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit</span>
                                                <span>Edit</span>
                                            </a>
                                            @include('admin.partials.delete-button', [
                                                'action' => route('admin.posts.destroy', $post),
                                                'message' => 'Hapus berita "'.$post->title.'"?',
                                            ])
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-lg py-md border-t border-dark-outline-variant">
                    {{ $posts->links('components.pagination') }}
                </div>
            @endif
        </section>
    </div>
@endsection
