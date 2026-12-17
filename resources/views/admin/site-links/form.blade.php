@extends('layouts.admin')

@section('title', ($siteLink->exists ? 'Edit Tautan' : 'Tambah Tautan').' — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-3xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Tautan',
            'title' => $siteLink->exists ? 'Edit Tautan' : 'Tambah Tautan',
            'description' => 'Tautan aktif akan tampil pada footer portal publik.',
        ])

        <form
            method="POST"
            action="{{ $siteLink->exists ? route('admin.site-links.update', $siteLink) : route('admin.site-links.store') }}"
            class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg sm:p-xl flex flex-col gap-lg"
        >
            @csrf
            @if ($siteLink->exists)
                @method('PUT')
            @endif

            @include('admin.partials.form-errors')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <div class="flex flex-col gap-xs">
                    <label for="label" class="font-label text-label-md text-dark-on-surface">Label <span class="text-light-error">*</span></label>
                    <input id="label" type="text" name="label" value="{{ old('label', $siteLink->label) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('label') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="section" class="font-label text-label-md text-dark-on-surface">Seksi <span class="text-light-error">*</span></label>
                    <input id="section" type="text" name="section" value="{{ old('section', $siteLink->section) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('section') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="url" class="font-label text-label-md text-dark-on-surface">URL <span class="text-light-error">*</span></label>
                    <input id="url" type="text" name="url" value="{{ old('url', $siteLink->url) }}" required placeholder="https://contoh.ac.id"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('url') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="sort_order" class="font-label text-label-md text-dark-on-surface">Urutan <span class="text-light-error">*</span></label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $siteLink->sort_order ?? 0) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('sort_order') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-end pb-sm">
                    <label class="flex items-center gap-sm">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $siteLink->is_active))
                            class="w-4 h-4 rounded border-dark-outline-variant bg-dark-surface-container-lowest text-gold-accent focus:ring-gold-accent">
                        <span class="font-body text-body-md text-dark-on-surface">Aktifkan tautan</span>
                    </label>
                </div>
            </div>

            @include('admin.partials.form-actions', [
                'cancel' => route('admin.site-links.index'),
                'submitLabel' => $siteLink->exists ? 'Simpan Perubahan' : 'Simpan Tautan',
            ])
        </form>
    </div>
@endsection
