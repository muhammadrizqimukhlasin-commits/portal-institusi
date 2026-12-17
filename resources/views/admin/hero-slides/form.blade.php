@extends('layouts.admin')

@section('title', ($heroSlide->exists ? 'Edit Hero Slide' : 'Tambah Hero Slide').' — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-4xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Hero Slider',
            'title' => $heroSlide->exists ? 'Edit Hero Slide' : 'Tambah Hero Slide',
            'description' => 'Slide aktif akan tampil bergantian pada beranda.',
        ])

        <form
            method="POST"
            action="{{ $heroSlide->exists ? route('admin.hero-slides.update', $heroSlide) : route('admin.hero-slides.store') }}"
            enctype="multipart/form-data"
            class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg sm:p-xl flex flex-col gap-lg"
        >
            @csrf
            @if ($heroSlide->exists)
                @method('PUT')
            @endif

            @include('admin.partials.form-errors')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="title" class="font-label text-label-md text-dark-on-surface">Judul <span class="text-light-error">*</span></label>
                    <input id="title" type="text" name="title" value="{{ old('title', $heroSlide->title) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('title') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="badge" class="font-label text-label-md text-dark-on-surface">Badge</label>
                    <input id="badge" type="text" name="badge" value="{{ old('badge', $heroSlide->badge) }}"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('badge') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="sort_order" class="font-label text-label-md text-dark-on-surface">Urutan <span class="text-light-error">*</span></label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $heroSlide->sort_order ?? 0) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('sort_order') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="description" class="font-label text-label-md text-dark-on-surface">Deskripsi <span class="text-light-error">*</span></label>
                    <textarea id="description" name="description" rows="4" required
                        class="rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md py-sm font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">{{ old('description', $heroSlide->description) }}</textarea>
                    @error('description') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="primary_label" class="font-label text-label-md text-dark-on-surface">Label Tombol Utama</label>
                    <input id="primary_label" type="text" name="primary_label" value="{{ old('primary_label', $heroSlide->primary_label) }}"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('primary_label') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="primary_url" class="font-label text-label-md text-dark-on-surface">URL Tombol Utama</label>
                    <input id="primary_url" type="text" name="primary_url" value="{{ old('primary_url', $heroSlide->primary_url) }}" placeholder="/program-studi"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('primary_url') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="secondary_label" class="font-label text-label-md text-dark-on-surface">Label Tombol Kedua</label>
                    <input id="secondary_label" type="text" name="secondary_label" value="{{ old('secondary_label', $heroSlide->secondary_label) }}"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('secondary_label') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="secondary_url" class="font-label text-label-md text-dark-on-surface">URL Tombol Kedua</label>
                    <input id="secondary_url" type="text" name="secondary_url" value="{{ old('secondary_url', $heroSlide->secondary_url) }}" placeholder="/berita"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('secondary_url') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                @include('admin.partials.image-field', [
                    'name' => 'image',
                    'label' => 'Gambar Slide',
                    'current' => $heroSlide->image_url,
                ])

                <div class="sm:col-span-2 flex items-center gap-sm">
                    <input type="hidden" name="is_active" value="0">
                    <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $heroSlide->is_active))
                        class="w-4 h-4 rounded border-dark-outline-variant bg-dark-surface-container-lowest text-gold-accent focus:ring-gold-accent">
                    <label for="is_active" class="font-body text-body-md text-dark-on-surface">Aktifkan slide ini</label>
                </div>
            </div>

            @include('admin.partials.form-actions', [
                'cancel' => route('admin.hero-slides.index'),
                'submitLabel' => $heroSlide->exists ? 'Simpan Perubahan' : 'Simpan Slide',
            ])
        </form>
    </div>
@endsection
