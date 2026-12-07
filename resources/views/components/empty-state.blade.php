@props(['title', 'description' => null])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-dashed border-kimy-border bg-kimy-surface px-6 py-10 text-center']) }}>
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-kimy-primary-soft text-kimy-primary">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 13V7a2 2 0 0 0-1-1.73l-6-3.46a2 2 0 0 0-2 0L5 5.27A2 2 0 0 0 4 7v10a2 2 0 0 0 1 1.73l6 3.46a2 2 0 0 0 2 0l6-3.46A2 2 0 0 0 20 17v-4Z" />
        </svg>
    </div>
    <p class="mt-3 text-sm font-semibold text-kimy-ink">{{ $title }}</p>
    @if ($description)
        <p class="mt-1 text-xs text-kimy-muted">{{ $description }}</p>
    @endif
    @isset($action)
        <div class="mt-4 flex justify-center">
            {{ $action }}
        </div>
    @endisset
</div>
