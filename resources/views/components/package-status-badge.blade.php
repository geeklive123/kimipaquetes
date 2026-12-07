@props(['status'])

<span {{ $attributes->class([
    'inline-flex w-fit items-center rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset',
    'bg-sky-50 text-sky-800 ring-sky-200' => $status === \App\Enums\PackageStatus::Received,
    'bg-amber-50 text-amber-800 ring-amber-200' => $status === \App\Enums\PackageStatus::ReadyForPickup,
    'bg-emerald-50 text-emerald-800 ring-emerald-200' => $status === \App\Enums\PackageStatus::Delivered,
    'bg-slate-100 text-slate-700 ring-slate-200' => $status === \App\Enums\PackageStatus::Cancelled,
]) }}>{{ $status->label() }}</span>
