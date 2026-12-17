@if ($errors->any())
    <div role="alert" class="rounded border border-light-error/40 bg-light-error/10 px-md py-sm flex flex-col gap-xs">
        <p class="font-label text-label-md text-light-error">Periksa kembali data berikut:</p>
        <ul class="list-disc list-inside font-body text-body-sm text-light-error">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
