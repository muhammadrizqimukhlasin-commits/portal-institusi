@extends('layouts.admin')

@section('title', 'Program Studi — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-7xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Program Studi',
            'title' => 'Program Studi',
            'description' => 'Kelola daftar program studi yang tampil pada portal publik.',
            'actionRoute' => route('admin.study-programs.create'),
            'actionLabel' => 'Tambah Program Studi',
        ])

        @include('admin.partials.search-bar', [
            'action' => route('admin.study-programs.index'),
            'value' => $search,
            'placeholder' => 'Cari nama, jurusan, atau deskripsi...',
        ])

        <section class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden" aria-label="Daftar program studi">
            @if ($studyPrograms->isEmpty())
                <div class="p-2xl text-center flex flex-col items-center gap-sm">
                    <span class="material-symbols-outlined text-4xl text-gold-accent" aria-hidden="true">menu_book</span>
                    <p class="font-body text-body-md text-dark-on-surface-variant">Belum ada program studi.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[820px] text-left">
                        <thead class="bg-dark-surface-container-low border-b border-dark-outline-variant">
                            <tr>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Nama</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Jurusan</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Jenjang</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Akreditasi</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase">Status</th>
                                <th scope="col" class="px-lg py-sm font-label text-label-md text-dark-on-surface-variant uppercase text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-dark-outline-variant">
                            @foreach ($studyPrograms as $studyProgram)
                                <tr class="hover:bg-dark-surface-container-low/60 transition-colors duration-150">
                                    <td class="px-lg py-md">
                                        <p class="font-title text-title-md text-dark-on-surface">{{ $studyProgram->name }}</p>
                                        <p class="font-body text-body-sm text-dark-on-surface-variant">{{ $studyProgram->slug }}</p>
                                    </td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface-variant">{{ $studyProgram->department }}</td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface">{{ $studyProgram->level }}</td>
                                    <td class="px-lg py-md font-body text-body-sm text-dark-on-surface-variant">{{ $studyProgram->accreditation }}</td>
                                    <td class="px-lg py-md">
                                        <x-badge :variant="$studyProgram->is_active ? 'success' : 'muted'">
                                            {{ $studyProgram->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </x-badge>
                                    </td>
                                    <td class="px-lg py-md">
                                        <div class="flex items-center justify-end gap-xs">
                                            <a href="{{ route('admin.study-programs.edit', $studyProgram) }}" class="inline-flex items-center gap-xs px-sm py-xs rounded border border-dark-outline-variant font-label text-label-sm text-dark-on-primary-container hover:border-gold-accent hover:text-gold-accent transition-colors duration-150">
                                                <span class="material-symbols-outlined text-body-md" aria-hidden="true">edit</span>
                                                <span>Edit</span>
                                            </a>
                                            @include('admin.partials.delete-button', [
                                                'action' => route('admin.study-programs.destroy', $studyProgram),
                                                'message' => 'Hapus program studi "'.$studyProgram->name.'"?',
                                            ])
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-lg py-md border-t border-dark-outline-variant">
                    {{ $studyPrograms->links('components.pagination') }}
                </div>
            @endif
        </section>
    </div>
@endsection
