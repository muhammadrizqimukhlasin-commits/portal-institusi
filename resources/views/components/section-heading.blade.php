@props(['label' => null, 'title', 'align' => 'left'])

<div class="{{ $align === 'center' ? 'text-center max-w-2xl mx-auto' : '' }}">
    @if ($label)
        <span class="block font-label text-label-md text-gold-accent uppercase">{{ $label }}</span>
    @endif
    <h2 class="mt-xs font-headline text-headline-md sm:text-headline-lg text-dark-on-primary-container text-balance">{{ $title }}</h2>
</div>
