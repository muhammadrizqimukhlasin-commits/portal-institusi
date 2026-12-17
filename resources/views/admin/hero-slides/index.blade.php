@extends('layouts.admin')

@section('title', 'Hero Slider — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Hero Slider',
            'title' => 'Hero Slider',
            'description' => 'Kelola slide utama yang tampil pada bagian atas beranda.',
            'actionRoute' => route('admin.hero-slides.create'),
            'actionLabel' => 'Tambah Slide',
        ])

        @include('admin.partials.search-bar', [
            'action' => route('admin.hero-slides.index'),
            'value' => $search,
            'placeholder' => 'Cari judul, badge, atau deskripsi...',
        ])

        <section class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden" aria-label="Daftar hero slide">
            @if ($heroSlides->isEmpty())
                <div class="p-2xl text-center flex flex-col items-center gap-sm">
                    <span class="material-symbols-outlined text-4xl text-gold-accent" aria-hidden="true">slideshow</span>
                    <p class="font-body text-body-md text-dark-on-surface-variant">Belum ada hero slide.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead class="bg-dark-surface-container-low border-b border-dark-outline-variant">
                            <tr>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Judul</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Badge</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Urutan</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Status</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-dark-outline-variant">
                            @foreach ($heroSlides as $heroSlide)
                                <tr class="hover:bg-dark-surface-container-low/60 transition-colors duration-150">
                                    <td class="px-lg py-md">
                                        <div class="flex items-center gap-sm">
                                            @if ($heroSlide->image_url)
                                                <img src="{{ $heroSlide->image_url }}" alt="" class="w-16 h-10 rounded object-cover border border-dark-outline-variant shrink-0">
                                            @endif
                                            <p class="font-title text-title-md text-dark-on-surface max-w-md line-clamp-2">{{ $heroSlide->title }}</p>
                                        </div>
                                    </td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface-variant">{{ $heroSlide->badge ?? '—' }}</td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface tabular-nums">{{ $heroSlide->sort_order }}</td>
                                    <td class="px-lg py-md">
                                        <x-badge :variant="$heroSlide->is_active ? 'success' : 'muted'">
                                            {{ $heroSlide->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </x-badge>
                                    </td>
                                    <td class="px-lg py-md">
                                        <div class="flex items-center justify-end gap-xs">
                                            <a href="{{ route('admin.hero-slides.edit', $heroSlide) }}" class="inline-flex items-center gap-xs px-sm py-xs rounded border border-dark-outline-variant font-label text-label-sm text-dark-on-primary-container hover:border-gold-accent hover:text-gold-accent transition-colors duration-150">
                                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit</span>
                                                <span>Edit</span>
                                            </a>
                                            @include('admin.partials.delete-button', [
                                                'action' => route('admin.hero-slides.destroy', $heroSlide),
                                                'message' => 'Hapus hero slide "'.$heroSlide->title.'"?',
                                            ])
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-lg py-md border-t border-dark-outline-variant">
                    {{ $heroSlides->links('components.pagination') }}
                </div>
            @endif
        </section>
    </div>
@endsection
