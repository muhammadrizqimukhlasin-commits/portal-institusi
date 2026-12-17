@php
    $description = $description ?? null;
    $actionRoute = $actionRoute ?? null;
    $actionLabel = $actionLabel ?? 'Tambah';
    $actionIcon = $actionIcon ?? 'add';
@endphp

<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-md">
    <div class="flex flex-col gap-sm">
        <nav aria-label="Breadcrumb" class="font-body text-body-sm text-dark-on-surface-variant flex items-center gap-xs">
            <a href="{{ route('admin.dashboard') }}" class="hover:text-gold-accent transition-colors duration-150">Admin</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $section }}</span>
        </nav>
        <h1 class="font-headline text-headline-md sm:text-headline-lg text-dark-on-primary-container">{{ $title }}</h1>
        @if ($description)
            <p class="font-body text-body-md text-dark-on-surface-variant max-w-3xl text-pretty">{{ $description }}</p>
        @endif
    </div>

    @if ($actionRoute)
        <a href="{{ $actionRoute }}" class="inline-flex items-center justify-center gap-sm px-lg py-sm rounded bg-gold-accent text-on-gold-accent font-label text-label-lg whitespace-nowrap hover:opacity-90 transition-opacity duration-150 self-start sm:self-auto">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $actionIcon }}</span>
            <span>{{ $actionLabel }}</span>
        </a>
    @endif
</div>
