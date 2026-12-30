@props(['title', 'description' => null, 'back' => null])

<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div>
        @if ($back)
            <a href="{{ $back }}" class="mb-2 inline-flex min-h-8 items-center gap-1 text-sm text-muted hover:text-ink">
                <span aria-hidden="true">&larr;</span> Kembali
            </a>
        @endif

        <h2 class="text-xl font-semibold wrap-anywhere tracking-tight">{{ $title }}</h2>
        @if ($description)
            <p class="mt-1 max-w-prose text-sm text-muted">{{ $description }}</p>
        @endif
    </div>

    @isset($action)
        <div class="max-w-full shrink-0">{{ $action }}</div>
    @endisset
</div>
