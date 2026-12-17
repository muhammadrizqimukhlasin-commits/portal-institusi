@extends('layouts.admin')

@section('title', ($studyProgram->exists ? 'Edit Program Studi' : 'Tambah Program Studi').' — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-4xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Program Studi',
            'title' => $studyProgram->exists ? 'Edit Program Studi' : 'Tambah Program Studi',
            'description' => 'Informasi program studi akan tampil pada beranda dan halaman program studi.',
        ])

        <form
            method="POST"
            action="{{ $studyProgram->exists ? route('admin.study-programs.update', $studyProgram) : route('admin.study-programs.store') }}"
            class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg sm:p-xl flex flex-col gap-lg"
        >
            @csrf
            @if ($studyProgram->exists)
                @method('PUT')
            @endif

            @include('admin.partials.form-errors')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="name" class="font-label text-label-md text-dark-on-surface">Nama Program Studi <span class="text-light-error">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $studyProgram->name) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="slug" class="font-label text-label-md text-dark-on-surface">Slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $studyProgram->slug) }}" placeholder="otomatis dari nama"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('slug') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="department" class="font-label text-label-md text-dark-on-surface">Jurusan <span class="text-light-error">*</span></label>
                    <input id="department" type="text" name="department" value="{{ old('department', $studyProgram->department) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('department') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="level" class="font-label text-label-md text-dark-on-surface">Jenjang <span class="text-light-error">*</span></label>
                    <select id="level" name="level" required class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                        @foreach (['D3', 'D4'] as $level)
                            <option value="{{ $level }}" @selected(old('level', $studyProgram->level) === $level)>{{ $level }}</option>
                        @endforeach
                    </select>
                    @error('level') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="degree" class="font-label text-label-md text-dark-on-surface">Gelar <span class="text-light-error">*</span></label>
                    <input id="degree" type="text" name="degree" value="{{ old('degree', $studyProgram->degree) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('degree') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="duration" class="font-label text-label-md text-dark-on-surface">Durasi <span class="text-light-error">*</span></label>
                    <input id="duration" type="text" name="duration" value="{{ old('duration', $studyProgram->duration) }}" required placeholder="Contoh: 6 Semester"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('duration') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="accreditation" class="font-label text-label-md text-dark-on-surface">Akreditasi <span class="text-light-error">*</span></label>
                    <input id="accreditation" type="text" name="accreditation" value="{{ old('accreditation', $studyProgram->accreditation) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('accreditation') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="icon" class="font-label text-label-md text-dark-on-surface">Ikon Material</label>
                    <input id="icon" type="text" name="icon" value="{{ old('icon', $studyProgram->icon) }}" placeholder="Contoh: terminal"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    <p class="font-body text-body-sm text-dark-on-surface-variant">Nama ikon Material Symbols.</p>
                    @error('icon') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="description" class="font-label text-label-md text-dark-on-surface">Deskripsi <span class="text-light-error">*</span></label>
                    <textarea id="description" name="description" rows="5" required
                        class="rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md py-sm font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">{{ old('description', $studyProgram->description) }}</textarea>
                    @error('description') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 flex items-center gap-sm">
                    <input type="hidden" name="is_active" value="0">
                    <input id="is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $studyProgram->is_active))
                        class="w-4 h-4 rounded border-dark-outline-variant bg-dark-surface-container-lowest text-gold-accent focus:ring-gold-accent">
                    <label for="is_active" class="font-body text-body-md text-dark-on-surface">Tampilkan program studi di portal publik</label>
                </div>
            </div>

            @include('admin.partials.form-actions', [
                'cancel' => route('admin.study-programs.index'),
                'submitLabel' => $studyProgram->exists ? 'Simpan Perubahan' : 'Simpan Program Studi',
            ])
        </form>
    </div>
@endsection
