@extends('layouts.admin')

@section('title', ($facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas').' — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-3xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Fasilitas',
            'title' => $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas',
            'description' => 'Lengkapi informasi fasilitas kampus.',
        ])

        <form
            method="POST"
            action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
            enctype="multipart/form-data"
            class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg sm:p-xl flex flex-col gap-lg"
        >
            @csrf
            @if ($facility->exists)
                @method('PUT')
            @endif

            @include('admin.partials.form-errors')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="name" class="font-label text-label-md text-dark-on-surface">Nama Fasilitas <span class="text-light-error">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $facility->name) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="location" class="font-label text-label-md text-dark-on-surface">Lokasi</label>
                    <input id="location" type="text" name="location" value="{{ old('location', $facility->location) }}"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('location') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="icon" class="font-label text-label-md text-dark-on-surface">Ikon Material</label>
                    <input id="icon" type="text" name="icon" value="{{ old('icon', $facility->icon) }}" placeholder="Contoh: science"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('icon') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="description" class="font-label text-label-md text-dark-on-surface">Deskripsi <span class="text-light-error">*</span></label>
                    <textarea id="description" name="description" rows="5" required
                        class="rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md py-sm font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">{{ old('description', $facility->description) }}</textarea>
                    @error('description') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                @include('admin.partials.image-field', [
                    'name' => 'image',
                    'label' => 'Foto Fasilitas',
                    'current' => $facility->image_url,
                ])

                <div class="sm:col-span-2 flex items-center gap-sm">
                    <input type="hidden" name="is_active" value="0">
                    <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $facility->is_active))
                        class="w-4 h-4 rounded border-dark-outline-variant bg-dark-surface-container-lowest text-gold-accent focus:ring-gold-accent">
                    <label for="is_active" class="font-body text-body-md text-dark-on-surface">Tampilkan fasilitas di portal publik</label>
                </div>
            </div>

            @include('admin.partials.form-actions', [
                'cancel' => route('admin.facilities.index'),
                'submitLabel' => $facility->exists ? 'Simpan Perubahan' : 'Simpan Fasilitas',
            ])
        </form>
    </div>
@endsection
