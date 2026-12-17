@extends('layouts.admin')

@section('title', 'Prestasi Mahasiswa — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Prestasi',
            'title' => 'Prestasi Mahasiswa',
            'description' => 'Kelola capaian mahasiswa pada kompetisi regional, nasional, dan internasional.',
            'actionRoute' => route('admin.achievements.create'),
            'actionLabel' => 'Tambah Prestasi',
        ])

        @include('admin.partials.search-bar', [
            'action' => route('admin.achievements.index'),
            'value' => $search,
            'placeholder' => 'Cari mahasiswa, lomba, tingkat, atau penghargaan...',
        ])

        <section class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden" aria-label="Daftar prestasi">
            @if ($achievements->isEmpty())
                <div class="p-2xl text-center flex flex-col items-center gap-sm">
                    <span class="material-symbols-outlined text-4xl text-gold-accent" aria-hidden="true">emoji_events</span>
                    <p class="font-body text-body-md text-dark-on-surface-variant">Belum ada data prestasi.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left">
                        <thead class="bg-dark-surface-container-low border-b border-dark-outline-variant">
                            <tr>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Mahasiswa</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Kompetisi</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Tingkat</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Tahun</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Program Studi</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-dark-outline-variant">
                            @foreach ($achievements as $achievement)
                                <tr class="hover:bg-dark-surface-container-low/60 transition-colors duration-150">
                                    <td class="px-lg py-md">
                                        <p class="font-title text-title-md text-dark-on-surface">{{ $achievement->student_name }}</p>
                                        <p class="font-body text-body-sm text-gold-accent">{{ $achievement->award }}</p>
                                    </td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface-variant max-w-sm">{{ $achievement->competition_name }}</td>
                                    <td class="px-lg py-md">
                                        <x-badge :variant="$achievement->badge_variant">{{ $achievement->level }}</x-badge>
                                    </td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface tabular-nums">{{ $achievement->year }}</td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface-variant">{{ $achievement->studyProgram?->name ?? '—' }}</td>
                                    <td class="px-lg py-md">
                                        <div class="flex items-center justify-end gap-xs">
                                            <a href="{{ route('admin.achievements.edit', $achievement) }}" class="inline-flex items-center gap-xs px-sm py-xs rounded border border-dark-outline-variant font-label text-label-sm text-dark-on-primary-container hover:border-gold-accent hover:text-gold-accent transition-colors duration-150">
                                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit</span>
                                                <span>Edit</span>
                                            </a>
                                            @include('admin.partials.delete-button', [
                                                'action' => route('admin.achievements.destroy', $achievement),
                                                'message' => 'Hapus prestasi "'.$achievement->competition_name.'"?',
                                            ])
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-lg py-md border-t border-dark-outline-variant">
                    {{ $achievements->links('components.pagination') }}
                </div>
            @endif
        </section>
    </div>
@endsection
