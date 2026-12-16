@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-md pt-lg border-t border-dark-outline-variant">
        <div>
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" class="inline-flex items-center gap-xs px-md py-sm rounded border border-dark-outline-variant text-dark-on-surface-variant/50 font-label text-label-lg cursor-not-allowed">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                    <span>Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center gap-xs px-md py-sm rounded border border-dark-outline-variant bg-dark-surface-container-lowest text-dark-on-primary-container font-label text-label-lg hover:border-gold-accent hover:text-gold-accent transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                    <span>Sebelumnya</span>
                </a>
            @endif
        </div>

        <div class="flex items-center gap-xs flex-wrap">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="inline-flex items-center justify-center min-w-9 h-9 px-sm text-dark-on-surface-variant font-body text-body-md">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="inline-flex items-center justify-center min-w-9 h-9 px-sm rounded bg-gold-accent text-on-gold-accent font-label text-label-lg tabular-nums">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="inline-flex items-center justify-center min-w-9 h-9 px-sm rounded border border-dark-outline-variant bg-dark-surface-container-lowest text-dark-on-primary-container font-label text-label-lg tabular-nums hover:border-gold-accent hover:text-gold-accent transition-colors duration-150">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        </div>

        <div>
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center gap-xs px-md py-sm rounded border border-dark-outline-variant bg-dark-surface-container-lowest text-dark-on-primary-container font-label text-label-lg hover:border-gold-accent hover:text-gold-accent transition-colors duration-150">
                    <span>Berikutnya</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </a>
            @else
                <span aria-disabled="true" class="inline-flex items-center gap-xs px-md py-sm rounded border border-dark-outline-variant text-dark-on-surface-variant/50 font-label text-label-lg cursor-not-allowed">
                    <span>Berikutnya</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </span>
            @endif
        </div>
    </nav>
@endif
