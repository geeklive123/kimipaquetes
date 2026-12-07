@php
    $preservedParameters = request()->except(['period', 'date_from', 'date_to', 'page']);
    $requiredParameters = $routeParameters ?? [];
@endphp
<div class="flex flex-wrap gap-2" aria-label="Períodos rápidos">
    @foreach ([\App\Enums\ReportPeriod::Today, \App\Enums\ReportPeriod::ThisWeek, \App\Enums\ReportPeriod::ThisMonth] as $periodOption)
        <a href="{{ route($routeName, [...$requiredParameters, ...$preservedParameters, 'period' => $periodOption->value]) }}" @class([
            'rounded-xl px-3.5 py-2 text-sm font-semibold transition',
            'bg-kimy-secondary text-white shadow-kimy-sm' => $range['period'] === $periodOption,
            'border border-kimy-border bg-kimy-surface text-kimy-muted hover:bg-kimy-surface-muted hover:text-kimy-ink' => $range['period'] !== $periodOption,
        ])>{{ $periodOption->label() }}</a>
    @endforeach
</div>
