@props(['post'])

<article class="group h-full bg-dark-surface-container-lowest border border-dark-outline-variant rounded-md overflow-hidden hover:border-gold-accent transition-colors duration-150">
    <a href="{{ route('news.show', $post['slug']) }}" class="flex h-full flex-col">
        <div class="overflow-hidden bg-dark-surface-container-low">
            <img src="{{ asset($post['image']) }}" alt="{{ $post['image_alt'] }}" loading="lazy" class="w-full h-48 object-cover transition-transform duration-300 group-hover:scale-[1.02]">
        </div>
        <div class="p-lg flex flex-1 flex-col gap-sm">
            <div class="flex items-center justify-between gap-sm">
                <x-badge :variant="$post['badge_variant'] ?? 'status'">{{ $post['category'] }}</x-badge>
                <span class="font-body text-body-sm text-dark-on-surface-variant tabular-nums whitespace-nowrap">{{ $post['date_short'] }}</span>
            </div>
            <h3 class="font-title text-title-lg text-dark-on-surface group-hover:text-gold-accent transition-colors duration-150 text-balance">{{ $post['title'] }}</h3>
            <p class="font-body text-body-md text-dark-on-surface-variant text-pretty">{{ $post['excerpt'] }}</p>
        </div>
    </a>
</article>
