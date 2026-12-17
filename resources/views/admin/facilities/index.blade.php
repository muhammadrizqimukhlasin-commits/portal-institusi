@extends('layouts.admin')

@section('title', 'Fasilitas — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Fasilitas',
            'title' => 'Fasilitas Kampus',
            'description' => 'Kelola sarana dan prasarana yang ditampilkan pada portal publik.',
            'actionRoute' => route('admin.facilities.create'),
            'actionLabel' => 'Tambah Fasilitas',
        ])

        @include('admin.partials.search-bar', [
            'action' => route('admin.facilities.index'),
            'value' => $search,
            'placeholder' => 'Cari nama, lokasi, atau deskripsi...',
        ])

        <section class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden" aria-label="Daftar fasilitas">
            @if ($facilities->isEmpty())
                <div class="p-2xl text-center flex flex-col items-center gap-sm">
                    <span class="material-symbols-outlined text-4xl text-gold-accent" aria-hidden="true">apartment</span>
                    <p class="font-body text-body-md text-dark-on-surface-variant">Belum ada fasilitas.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left">
                        <thead class="bg-dark-surface-container-low border-b border-dark-outline-variant">
                            <tr>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Nama</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Lokasi</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Status</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-dark-outline-variant">
                            @foreach ($facilities as $facility)
                                <tr class="hover:bg-dark-surface-container-low/60 transition-colors duration-150">
                                    <td class="px-lg py-md">
                                        <div class="flex items-center gap-sm">
                                            @if ($facility->image_url)
                                                <img src="{{ $facility->image_url }}" alt="" class="w-12 h-12 rounded object-cover border border-dark-outline-variant shrink-0">
                                            @endif
                                            <div>
                                                <p class="font-title text-title-md text-dark-on-surface">{{ $facility->name }}</p>
                                                <p class="font-body text-body-sm text-dark-on-surface-variant line-clamp-1 max-w-md">{{ $facility->description }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface-variant">{{ $facility->location ?? '—' }}</td>
                                    <td class="px-lg py-md">
                                        <x-badge :variant="$facility->is_active ? 'success' : 'muted'">
                                            {{ $facility->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </x-badge>
                                    </td>
                                    <td class="px-lg py-md">
                                        <div class="flex items-center justify-end gap-xs">
                                            <a href="{{ route('admin.facilities.edit', $facility) }}" class="inline-flex items-center gap-xs px-sm py-xs rounded border border-dark-outline-variant font-label text-label-sm text-dark-on-primary-container hover:border-gold-accent hover:text-gold-accent transition-colors duration-150">
                                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit</span>
                                                <span>Edit</span>
                                            </a>
                                            @include('admin.partials.delete-button', [
                                                'action' => route('admin.facilities.destroy', $facility),
                                                'message' => 'Hapus fasilitas "'.$facility->name.'"?',
                                            ])
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-lg py-md border-t border-dark-outline-variant">
                    {{ $facilities->links('components.pagination') }}
                </div>
            @endif
        </section>
    </div>
@endsection
