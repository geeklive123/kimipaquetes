@props(['variant' => 'full', 'compact' => false, 'dark' => false])

@php
    $resolvedVariant = $compact ? 'icon' : $variant;
    $fullLogoPath = file_exists(public_path('images/kimy-logo-web.png'))
        ? 'images/kimy-logo-web.png'
        : (file_exists(public_path('images/kimy-logo.png')) ? 'images/kimy-logo.png' : null);
    $iconLogoPath = file_exists(public_path('images/kimy-logo-icon.png'))
        ? 'images/kimy-logo-icon.png'
        : $fullLogoPath;
    $altText = config('kimy.company.name', 'Paquetería KIMY');
@endphp

@if ($resolvedVariant === 'icon')
    @if ($iconLogoPath)
        <span {{ $attributes->class(['inline-flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-kimy-border bg-white p-1 shadow-kimy-sm']) }}>
            <img
                src="{{ asset($iconLogoPath) }}"
                alt="{{ $altText }}"
                width="256"
                height="256"
                class="h-full w-full object-contain"
                decoding="async"
            >
        </span>
    @else
        <span {{ $attributes->class(['inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-sm font-black tracking-tight shadow-kimy-sm', 'bg-white text-kimy-primary' => $dark, 'bg-kimy-primary text-white' => ! $dark]) }} aria-hidden="true">KM</span>
    @endif
@elseif ($resolvedVariant === 'sidebar')
    @if ($fullLogoPath)
        <div {{ $attributes->class(['flex w-full items-center justify-center rounded-2xl bg-white px-3 py-2 shadow-kimy-sm']) }}>
            <img
                src="{{ asset($fullLogoPath) }}"
                alt="{{ $altText }}"
                width="560"
                height="360"
                class="h-14 w-auto max-w-full object-contain"
                decoding="async"
            >
        </div>
    @else
        <div {{ $attributes->class(['inline-flex items-center gap-3']) }}>
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white text-sm font-black tracking-tight text-kimy-primary shadow-kimy-sm" aria-hidden="true">KM</span>
            <span class="min-w-0">
                <span class="block truncate text-base font-extrabold tracking-tight text-white">{{ config('kimy.system_name') }}</span>
                <span class="block truncate text-[11px] font-medium text-white/75">Gestión logística</span>
            </span>
        </div>
    @endif
@else
    @if ($fullLogoPath)
        <div {{ $attributes->class(['inline-flex items-center justify-center rounded-2xl border border-kimy-border bg-white px-5 py-3 shadow-kimy-sm']) }}>
            <img
                src="{{ asset($fullLogoPath) }}"
                alt="{{ $altText }}"
                width="560"
                height="360"
                class="h-24 w-auto max-w-full object-contain sm:h-28"
                decoding="async"
            >
        </div>
    @else
        <div {{ $attributes->class(['inline-flex items-center gap-3']) }}>
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-kimy-primary text-sm font-black tracking-tight text-white shadow-kimy-sm" aria-hidden="true">KM</span>
            <span class="min-w-0">
                <span class="block truncate text-base font-extrabold tracking-tight text-kimy-ink">{{ config('kimy.system_name') }}</span>
                <span class="block truncate text-[11px] font-medium text-kimy-muted">Gestión logística</span>
            </span>
        </div>
    @endif
@endif
