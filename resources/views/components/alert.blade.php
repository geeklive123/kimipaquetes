@props(['type' => 'success'])

@php
    $styles = match ($type) {
        'error', 'danger' => 'border-rose-200 bg-rose-50 text-rose-800',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800',
        'info' => 'border-sky-200 bg-sky-50 text-sky-800',
        default => 'border-emerald-200 bg-emerald-50 text-emerald-800',
    };
@endphp

<div {{ $attributes->merge(['class' => "rounded-2xl border px-4 py-3 text-sm font-medium {$styles}"]) }} role="{{ in_array($type, ['error', 'danger'], true) ? 'alert' : 'status' }}">
    {{ $slot }}
</div>
