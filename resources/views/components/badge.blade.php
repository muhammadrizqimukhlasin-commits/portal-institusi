@props(['variant' => 'status'])

@php
    $variants = [
        'status' => 'bg-light-secondary-container text-light-on-secondary-container',
        'gold' => 'bg-gold-accent text-on-gold-accent',
        'success' => 'bg-success-container text-on-success-container',
        'warning' => 'bg-warning-container text-on-warning-container',
        'neutral' => 'bg-light-primary/10 text-dark-on-primary-container border border-light-primary/20',
        'muted' => 'bg-dark-surface-container-high text-dark-on-surface-variant border border-dark-outline-variant',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-sm py-xs rounded-full font-label text-label-sm whitespace-nowrap '.($variants[$variant] ?? $variants['status'])]) }}>
    {{ $slot }}
</span>
