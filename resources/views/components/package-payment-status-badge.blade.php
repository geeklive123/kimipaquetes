@props(['status'])

@php
    $classes = match ($status) {
        \App\Enums\PackagePaymentStatus::Paid => 'bg-emerald-50 text-emerald-800 ring-emerald-200',
        \App\Enums\PackagePaymentStatus::Pending => 'bg-rose-50 text-rose-800 ring-rose-200',
        \App\Enums\PackagePaymentStatus::Legacy => 'bg-slate-100 text-slate-700 ring-slate-200',
    };
@endphp

<span {{ $attributes->class(['inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset', $classes]) }}>
    {{ $status->label() }}
</span>
