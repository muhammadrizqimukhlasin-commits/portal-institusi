@php
    $message = $message ?? 'Yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.';
@endphp

<form method="POST" action="{{ $action }}" class="inline" onsubmit="return confirm(@js($message))">
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex items-center gap-xs px-sm py-xs rounded border border-light-error/50 font-label text-label-sm text-light-error hover:bg-light-error/10 transition-colors duration-150">
        <span class="material-symbols-outlined text-body-md" aria-hidden="true">delete</span>
        <span>Hapus</span>
    </button>
</form>
