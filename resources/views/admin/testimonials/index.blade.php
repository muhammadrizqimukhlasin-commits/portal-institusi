@extends('layouts.admin')

@section('title', 'Testimoni — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Testimoni',
            'title' => 'Testimoni',
            'description' => 'Kelola testimoni alumni dan mitra industri yang tampil pada beranda.',
            'actionRoute' => route('admin.testimonials.create'),
            'actionLabel' => 'Tambah Testimoni',
        ])

        @include('admin.partials.search-bar', [
            'action' => route('admin.testimonials.index'),
            'value' => $search,
            'placeholder' => 'Cari nama, peran, atau isi testimoni...',
        ])

        <section class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden" aria-label="Daftar testimoni">
            @if ($testimonials->isEmpty())
                <div class="p-2xl text-center flex flex-col items-center gap-sm">
                    <span class="material-symbols-outlined text-4xl text-gold-accent" aria-hidden="true">format_quote</span>
                    <p class="font-body text-body-md text-dark-on-surface-variant">Belum ada testimoni.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead class="bg-dark-surface-container-low border-b border-dark-outline-variant">
                            <tr>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Nama</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Testimoni</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Urutan</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Status</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-dark-outline-variant">
                            @foreach ($testimonials as $testimonial)
                                <tr class="hover:bg-dark-surface-container-low/60 transition-colors duration-150">
                                    <td class="px-lg py-md">
                                        <p class="font-title text-title-md text-dark-on-surface">{{ $testimonial->name }}</p>
                                        <p class="font-body text-body-sm text-dark-on-surface-variant">{{ $testimonial->role }}</p>
                                    </td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface-variant max-w-md">
                                        <span class="line-clamp-2">{{ $testimonial->quote }}</span>
                                    </td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface tabular-nums">{{ $testimonial->sort_order }}</td>
                                    <td class="px-lg py-md">
                                        <x-badge :variant="$testimonial->is_active ? 'success' : 'muted'">
                                            {{ $testimonial->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </x-badge>
                                    </td>
                                    <td class="px-lg py-md">
                                        <div class="flex items-center justify-end gap-xs">
                                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="inline-flex items-center gap-xs px-sm py-xs rounded border border-dark-outline-variant font-label text-label-sm text-dark-on-primary-container hover:border-gold-accent hover:text-gold-accent transition-colors duration-150">
                                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit</span>
                                                <span>Edit</span>
                                            </a>
                                            @include('admin.partials.delete-button', [
                                                'action' => route('admin.testimonials.destroy', $testimonial),
                                                'message' => 'Hapus testimoni dari "'.$testimonial->name.'"?',
                                            ])
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-lg py-md border-t border-dark-outline-variant">
                    {{ $testimonials->links('components.pagination') }}
                </div>
            @endif
        </section>
    </div>
@endsection
