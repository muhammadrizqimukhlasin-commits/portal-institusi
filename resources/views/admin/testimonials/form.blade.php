@extends('layouts.admin')

@section('title', ($testimonial->exists ? 'Edit Testimoni' : 'Tambah Testimoni').' — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-3xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Testimoni',
            'title' => $testimonial->exists ? 'Edit Testimoni' : 'Tambah Testimoni',
            'description' => 'Testimoni aktif akan tampil pada beranda portal.',
        ])

        <form
            method="POST"
            action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
            class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg sm:p-xl flex flex-col gap-lg"
        >
            @csrf
            @if ($testimonial->exists)
                @method('PUT')
            @endif

            @include('admin.partials.form-errors')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="quote" class="font-label text-label-md text-dark-on-surface">Isi Testimoni <span class="text-light-error">*</span></label>
                    <textarea id="quote" name="quote" rows="5" required
                        class="rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md py-sm font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">{{ old('quote', $testimonial->quote) }}</textarea>
                    @error('quote') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="name" class="font-label text-label-md text-dark-on-surface">Nama <span class="text-light-error">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $testimonial->name) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="role" class="font-label text-label-md text-dark-on-surface">Peran / Asal <span class="text-light-error">*</span></label>
                    <input id="role" type="text" name="role" value="{{ old('role', $testimonial->role) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('role') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="sort_order" class="font-label text-label-md text-dark-on-surface">Urutan <span class="text-light-error">*</span></label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('sort_order') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-end pb-sm">
                    <label class="flex items-center gap-sm">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active))
                            class="w-4 h-4 rounded border-dark-outline-variant bg-dark-surface-container-lowest text-gold-accent focus:ring-gold-accent">
                        <span class="font-body text-body-md text-dark-on-surface">Aktifkan testimoni</span>
                    </label>
                </div>
            </div>

            @include('admin.partials.form-actions', [
                'cancel' => route('admin.testimonials.index'),
                'submitLabel' => $testimonial->exists ? 'Simpan Perubahan' : 'Simpan Testimoni',
            ])
        </form>
    </div>
@endsection
