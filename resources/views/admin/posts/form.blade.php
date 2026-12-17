@extends('layouts.admin')

@section('title', ($post->exists ? 'Edit Berita' : 'Tambah Berita').' — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-4xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Berita & Pengumuman',
            'title' => $post->exists ? 'Edit Berita' : 'Tambah Berita',
            'description' => $post->exists ? 'Perbarui konten berita atau pengumuman.' : 'Buat berita atau pengumuman baru untuk portal publik.',
        ])

        <form
            method="POST"
            action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
            enctype="multipart/form-data"
            class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg sm:p-xl flex flex-col gap-lg"
        >
            @csrf
            @if ($post->exists)
                @method('PUT')
            @endif

            @include('admin.partials.form-errors')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="title" class="font-label text-label-md text-dark-on-surface">Judul <span class="text-light-error">*</span></label>
                    <input id="title" type="text" name="title" value="{{ old('title', $post->title) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('title') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="slug" class="font-label text-label-md text-dark-on-surface">Slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="otomatis dari judul"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    <p class="font-body text-body-sm text-dark-on-surface-variant">Kosongkan untuk membuat slug otomatis.</p>
                    @error('slug') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="category" class="font-label text-label-md text-dark-on-surface">Kategori <span class="text-light-error">*</span></label>
                    <input id="category" type="text" name="category" value="{{ old('category', $post->category) }}" list="category-options" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    <datalist id="category-options">
                        @foreach (['Akademik', 'Prestasi', 'Kerja Sama', 'Kemahasiswaan', 'Beasiswa', 'Wisuda', 'Karir'] as $category)
                            <option value="{{ $category }}"></option>
                        @endforeach
                    </datalist>
                    @error('category') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="type" class="font-label text-label-md text-dark-on-surface">Tipe <span class="text-light-error">*</span></label>
                    <select id="type" name="type" required class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                        @foreach (['berita' => 'Berita', 'pengumuman' => 'Pengumuman'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('type', $post->type) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="status" class="font-label text-label-md text-dark-on-surface">Status <span class="text-light-error">*</span></label>
                    <select id="status" name="status" required class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                        @foreach (['draf' => 'Draf', 'terbit' => 'Terbit', 'arsip' => 'Arsip'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $post->status) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="published_at" class="font-label text-label-md text-dark-on-surface">Tanggal Terbit</label>
                    <input id="published_at" type="datetime-local" name="published_at"
                        value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    <p class="font-body text-body-sm text-dark-on-surface-variant">Diisi otomatis saat status diubah ke terbit.</p>
                    @error('published_at') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="excerpt" class="font-label text-label-md text-dark-on-surface">Ringkasan</label>
                    <textarea id="excerpt" name="excerpt" rows="3"
                        class="rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md py-sm font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">{{ old('excerpt', $post->excerpt) }}</textarea>
                    @error('excerpt') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="body" class="font-label text-label-md text-dark-on-surface">Isi Berita <span class="text-light-error">*</span></label>
                    <textarea id="body" name="body" rows="14" required
                        class="rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md py-sm font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">{{ old('body', $post->body) }}</textarea>
                    <p class="font-body text-body-sm text-dark-on-surface-variant">Pisahkan paragraf dengan baris kosong. Baris yang diapit tanda kutip akan tampil sebagai kutipan.</p>
                    @error('body') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                @include('admin.partials.image-field', [
                    'name' => 'image',
                    'label' => 'Gambar Utama',
                    'current' => $post->image_url,
                ])
            </div>

            @include('admin.partials.form-actions', [
                'cancel' => route('admin.posts.index'),
                'submitLabel' => $post->exists ? 'Simpan Perubahan' : 'Simpan Berita',
            ])
        </form>
    </div>
@endsection
