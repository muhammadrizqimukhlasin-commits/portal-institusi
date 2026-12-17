@extends('layouts.admin')

@section('title', ($achievement->exists ? 'Edit Prestasi' : 'Tambah Prestasi').' — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-3xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Prestasi',
            'title' => $achievement->exists ? 'Edit Prestasi' : 'Tambah Prestasi',
            'description' => 'Data prestasi tampil pada beranda portal publik.',
        ])

        <form
            method="POST"
            action="{{ $achievement->exists ? route('admin.achievements.update', $achievement) : route('admin.achievements.store') }}"
            enctype="multipart/form-data"
            class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg sm:p-xl flex flex-col gap-lg"
        >
            @csrf
            @if ($achievement->exists)
                @method('PUT')
            @endif

            @include('admin.partials.form-errors')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <div class="flex flex-col gap-xs">
                    <label for="student_name" class="font-label text-label-md text-dark-on-surface">Nama Mahasiswa <span class="text-light-error">*</span></label>
                    <input id="student_name" type="text" name="student_name" value="{{ old('student_name', $achievement->student_name) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('student_name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="study_program_id" class="font-label text-label-md text-dark-on-surface">Program Studi</label>
                    <select id="study_program_id" name="study_program_id" class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                        <option value="">— Pilih program studi —</option>
                        @foreach ($studyPrograms as $id => $name)
                            <option value="{{ $id }}" @selected((string) old('study_program_id', $achievement->study_program_id) === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('study_program_id') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 flex flex-col gap-xs">
                    <label for="competition_name" class="font-label text-label-md text-dark-on-surface">Nama Kompetisi <span class="text-light-error">*</span></label>
                    <input id="competition_name" type="text" name="competition_name" value="{{ old('competition_name', $achievement->competition_name) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('competition_name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="level" class="font-label text-label-md text-dark-on-surface">Tingkat <span class="text-light-error">*</span></label>
                    <select id="level" name="level" required class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                        @foreach (['Internasional', 'Nasional', 'Regional', 'Provinsi'] as $level)
                            <option value="{{ $level }}" @selected(old('level', $achievement->level) === $level)>{{ $level }}</option>
                        @endforeach
                    </select>
                    @error('level') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="award" class="font-label text-label-md text-dark-on-surface">Penghargaan <span class="text-light-error">*</span></label>
                    <input id="award" type="text" name="award" value="{{ old('award', $achievement->award) }}" required placeholder="Contoh: Juara 1"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('award') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="year" class="font-label text-label-md text-dark-on-surface">Tahun <span class="text-light-error">*</span></label>
                    <input id="year" type="number" name="year" min="2000" max="2100" value="{{ old('year', $achievement->year) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('year') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 flex flex-col gap-sm">
                    <label for="certificate" class="font-label text-label-md text-dark-on-surface">Sertifikat</label>
                    @if ($achievement->certificate_path)
                        <a href="{{ \App\Support\ImageStorage::url($achievement->certificate_path) }}" target="_blank" rel="noopener" class="font-body text-body-sm text-gold-accent hover:underline">Lihat sertifikat saat ini</a>
                    @endif
                    <input id="certificate" type="file" name="certificate" accept=".jpg,.jpeg,.png,.pdf"
                        class="w-full rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md py-sm font-body text-body-sm text-dark-on-surface file:mr-md file:rounded file:border-0 file:bg-gold-accent file:px-md file:py-xs file:font-label file:text-label-md file:text-on-gold-accent">
                    <p class="font-body text-body-sm text-dark-on-surface-variant">Format JPG, PNG, atau PDF. Maksimal 4 MB.</p>
                    @error('certificate') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>
            </div>

            @include('admin.partials.form-actions', [
                'cancel' => route('admin.achievements.index'),
                'submitLabel' => $achievement->exists ? 'Simpan Perubahan' : 'Simpan Prestasi',
            ])
        </form>
    </div>
@endsection
