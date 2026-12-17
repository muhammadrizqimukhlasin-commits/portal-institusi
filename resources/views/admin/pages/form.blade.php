@extends('layouts.admin')

@section('title', ($page->exists ? 'Edit Halaman' : 'Tambah Halaman').' — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-4xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Halaman',
            'title' => $page->exists ? 'Edit Halaman' : 'Tambah Halaman',
            'description' => 'Halaman statis digunakan untuk profil, visi, misi, dan sambutan pimpinan.',
        ])

        <form
            method="POST"
            action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}"
            enctype="multipart/form-data"
            class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg sm:p-xl flex flex-col gap-lg"
        >
            @csrf
            @if ($page->exists)
                @method('PUT')
            @endif

            @include('admin.partials.form-errors')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="title" class="font-label text-label-md text-dark-on-surface">Judul <span class="text-light-error">*</span></label>
                    <input id="title" type="text" name="title" value="{{ old('title', $page->title) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('title') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="slug" class="font-label text-label-md text-dark-on-surface">Slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $page->slug) }}" placeholder="otomatis dari judul"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('slug') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="subtitle" class="font-label text-label-md text-dark-on-surface">Subjudul</label>
                    <input id="subtitle" type="text" name="subtitle" value="{{ old('subtitle', $page->subtitle) }}"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('subtitle') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="excerpt" class="font-label text-label-md text-dark-on-surface">Ringkasan</label>
                    <textarea id="excerpt" name="excerpt" rows="3"
                        class="rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md py-sm font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">{{ old('excerpt', $page->excerpt) }}</textarea>
                    @error('excerpt') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="body" class="font-label text-label-md text-dark-on-surface">Isi Halaman <span class="text-light-error">*</span></label>
                    <textarea id="body" name="body" rows="12" required
                        class="rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md py-sm font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">{{ old('body', $page->body) }}</textarea>
                    <p class="font-body text-body-sm text-dark-on-surface-variant">Untuk halaman misi, tulis setiap poin pada baris baru.</p>
                    @error('body') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="person_name" class="font-label text-label-md text-dark-on-surface">Nama Pimpinan</label>
                    <input id="person_name" type="text" name="person_name" value="{{ old('person_name', $page->person_name) }}"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('person_name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="person_position" class="font-label text-label-md text-dark-on-surface">Jabatan Pimpinan</label>
                    <input id="person_position" type="text" name="person_position" value="{{ old('person_position', $page->person_position) }}"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('person_position') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                @include('admin.partials.image-field', [
                    'name' => 'image',
                    'label' => 'Gambar Halaman',
                    'current' => $page->image_url,
                ])

                <div class="sm:col-span-2 flex items-center gap-sm">
                    <input type="hidden" name="is_published" value="0">
                    <input id="is_published" type="checkbox" name="is_published" value="1" @checked(old('is_published', $page->is_published))
                        class="w-4 h-4 rounded border-dark-outline-variant bg-dark-surface-container-lowest text-gold-accent focus:ring-gold-accent">
                    <label for="is_published" class="font-body text-body-md text-dark-on-surface">Terbitkan halaman ini</label>
                </div>
            </div>

            @include('admin.partials.form-actions', [
                'cancel' => route('admin.pages.index'),
                'submitLabel' => $page->exists ? 'Simpan Perubahan' : 'Simpan Halaman',
            ])
        </form>
    </div>
@endsection
