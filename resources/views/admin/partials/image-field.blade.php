@php
    $name = $name ?? 'image';
    $label = $label ?? 'Gambar';
    $current = $current ?? null;
    $hint = $hint ?? 'Format JPG, PNG, atau WebP. Maksimal 2 MB.';
@endphp

<div class="flex flex-col gap-sm">
    <label for="{{ $name }}" class="font-label text-label-md text-dark-on-surface">{{ $label }}</label>

    @if ($current)
        <div class="flex items-center gap-md">
            <img src="{{ $current }}" alt="Pratinjau {{ strtolower($label) }}" class="h-20 w-28 rounded border border-dark-outline-variant object-cover bg-dark-surface-container-low">
            <span class="font-body text-body-sm text-dark-on-surface-variant">Gambar saat ini</span>
        </div>
    @endif

    <input
        id="{{ $name }}"
        type="file"
        name="{{ $name }}"
        accept="image/*"
        @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror
        class="w-full rounded border border-dark-outline-variant bg-dark-surface-container-lowest px-md py-sm font-body text-body-sm text-dark-on-surface file:mr-md file:rounded file:border-0 file:bg-gold-accent file:px-md file:py-xs file:font-label file:text-label-md file:text-on-gold-accent hover:file:opacity-90"
    >
    <p class="font-body text-body-sm text-dark-on-surface-variant">{{ $hint }}</p>

    @error($name)
        <p id="{{ $name }}-error" class="font-body text-body-sm text-light-error">{{ $message }}</p>
    @enderror
</div>
