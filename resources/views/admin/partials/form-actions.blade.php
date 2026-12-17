@php
    $cancel = $cancel ?? url()->previous();
    $submitLabel = $submitLabel ?? 'Simpan';
@endphp

<div class="flex flex-col sm:flex-row sm:items-center gap-sm pt-md border-t border-dark-outline-variant">
    <button type="submit" class="inline-flex items-center justify-center gap-sm px-lg py-sm rounded bg-gold-accent text-on-gold-accent font-label text-label-lg hover:opacity-90 transition-opacity duration-150">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
        <span>{{ $submitLabel }}</span>
    </button>
    <a href="{{ $cancel }}" class="inline-flex items-center justify-center gap-sm px-lg py-sm rounded border border-dark-outline-variant font-label text-label-lg text-dark-on-surface-variant hover:border-gold-accent hover:text-gold-accent transition-colors duration-150">
        Batal
    </a>
</div>
