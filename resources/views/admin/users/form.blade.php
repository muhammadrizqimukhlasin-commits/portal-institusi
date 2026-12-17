@extends('layouts.admin')

@section('title', ($user->exists ? 'Edit Pengguna' : 'Tambah Pengguna').' — Politeknik Negeri Banjarmasin')

@section('content')
    <div class="max-w-3xl mx-auto flex flex-col gap-lg">
        @include('admin.partials.page-header', [
            'section' => 'Pengguna',
            'title' => $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna',
            'description' => 'Akun admin dapat mengelola seluruh modul, sedangkan editor hanya berita dan pengumuman.',
        ])

        <form
            method="POST"
            action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
            class="bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg sm:p-xl flex flex-col gap-lg"
        >
            @csrf
            @if ($user->exists)
                @method('PUT')
            @endif

            @include('admin.partials.form-errors')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <div class="flex flex-col gap-xs">
                    <label for="name" class="font-label text-label-md text-dark-on-surface">Nama <span class="text-light-error">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('name') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="email" class="font-label text-label-md text-dark-on-surface">Email <span class="text-light-error">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @error('email') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="role" class="font-label text-label-md text-dark-on-surface">Role <span class="text-light-error">*</span></label>
                    <select id="role" name="role" required class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                        @foreach (['editor' => 'Editor', 'admin' => 'Admin'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('role', $user->role) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="password" class="font-label text-label-md text-dark-on-surface">
                        Kata Sandi @if (! $user->exists)<span class="text-light-error">*</span>@endif
                    </label>
                    <input id="password" type="password" name="password" autocomplete="new-password" @if (! $user->exists) required @endif
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                    @if ($user->exists)
                        <p class="font-body text-body-sm text-dark-on-surface-variant">Kosongkan jika tidak ingin mengubah kata sandi.</p>
                    @endif
                    @error('password') <p class="font-body text-body-sm text-light-error">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="password_confirmation" class="font-label text-label-md text-dark-on-surface">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"
                        class="h-11 rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md font-body text-body-md text-dark-on-surface focus:border-gold-accent focus:outline-none">
                </div>
            </div>

            @include('admin.partials.form-actions', [
                'cancel' => route('admin.users.index'),
                'submitLabel' => $user->exists ? 'Simpan Perubahan' : 'Simpan Pengguna',
            ])
        </form>
    </div>
@endsection
