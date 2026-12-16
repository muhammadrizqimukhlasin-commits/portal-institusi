@props(['program', 'detailUrl' => null])

<article id="{{ $program['slug'] }}" class="scroll-mt-24 h-full bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md p-lg flex flex-col justify-between gap-md hover:border-gold-accent transition-colors duration-150">
    <div class="flex flex-col gap-sm">
        <div class="flex items-center justify-between gap-sm">
            <span class="material-symbols-outlined text-headline-md text-dark-on-primary-container" aria-hidden="true">{{ $program['icon'] }}</span>
            <x-badge :variant="$program['badge_variant']">{{ $program['accreditation'] }}</x-badge>
        </div>
        <h3 class="font-title text-title-lg text-dark-on-primary-container">{{ $program['name'] }}</h3>
        <p class="font-body text-body-sm text-gold-accent">{{ $program['department'] }}</p>
        <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">{{ $program['description'] }}</p>
    </div>
    <footer class="pt-sm border-t border-dark-outline-variant flex items-center justify-between gap-sm">
        <span class="font-body text-body-sm text-dark-on-surface-variant">{{ $program['duration'] }} &bull; {{ $program['degree'] }}</span>
        @if ($detailUrl)
            <a href="{{ $detailUrl }}" class="font-label text-label-lg text-dark-on-primary-container hover:text-gold-accent transition-colors duration-150 whitespace-nowrap">Detail Prodi</a>
        @endif
    </footer>
</article>
