@php
    $value = $value ?? '';
    $placeholder = $placeholder ?? 'Cari data...';
    $action = $action ?? url()->current();
@endphp

<form method="GET" action="{{ $action }}" role="search" class="flex flex-col sm:flex-row sm:items-center gap-sm">
    <div class="relative flex-1 sm:max-w-md">
        <span class="material-symbols-outlined absolute left-sm top-1/2 -translate-y-1/2 text-dark-on-surface-variant text-title-md" aria-hidden="true">search</span>
        <input
            type="search"
            name="q"
            value="{{ $value }}"
            placeholder="{{ $placeholder }}"
            aria-label="{{ $placeholder }}"
            class="w-full h-11 bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md pl-10 pr-md font-body text-body-md text-dark-on-surface placeholder:text-dark-on-surface-variant/70 focus:border-gold-accent focus:outline-none"
        >
    </div>
    <div class="flex items-center gap-sm">
        <button type="submit" class="h-11 px-lg rounded-md bg-gold-accent text-on-gold-accent font-label text-label-lg whitespace-nowrap hover:opacity-90 transition-opacity duration-150">Cari</button>
        @if ($value !== '')
            <a href="{{ $action }}" class="h-11 inline-flex items-center px-md rounded-md border border-dark-outline-variant font-label text-label-lg text-dark-on-surface-variant hover:border-gold-accent hover:text-gold-accent transition-colors duration-150 whitespace-nowrap">Reset</a>
        @endif
    </div>
</form>
