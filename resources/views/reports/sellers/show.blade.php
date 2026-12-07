<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="$seller->name" :subtitle="($seller->business_name ?: 'Sin negocio registrado') . ' · Paquetes recibidos en el rango seleccionado.'">
            <x-slot name="actions">
                <a href="{{ route('reports.sellers.index', ['period' => $range['period']->value, 'date_from' => $range['period'] === \App\Enums\ReportPeriod::Custom ? $range['dateFrom'] : null, 'date_to' => $range['period'] === \App\Enums\ReportPeriod::Custom ? $range['dateTo'] : null]) }}" class="kimy-btn-secondary">← Volver al reporte de vendedores</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @include('reports.partials.tabs')

            <section class="kimy-card space-y-4 p-4 sm:p-5">
                @include('reports.partials.period-links', ['routeName' => 'reports.sellers.show', 'routeParameters' => ['seller' => $seller]])
                <form method="GET" action="{{ route('reports.sellers.show', $seller) }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <input type="hidden" name="period" value="custom">
                    <div><x-input-label for="date_from" value="Fecha desde" /><x-text-input id="date_from" name="date_from" type="date" class="mt-1.5" :value="$range['dateFrom']" required /></div>
                    <div><x-input-label for="date_to" value="Fecha hasta" /><x-text-input id="date_to" name="date_to" type="date" class="mt-1.5" :value="$range['dateTo']" required /></div>
                    <div>
                        <x-input-label for="status" value="Estado" />
                        <x-select-input id="status" name="status" class="mt-1.5">
                            <option value="">Todos</option>
                            @foreach ($statuses as $status)<option value="{{ $status->value }}" @selected(($filters['status'] ?? '') === $status->value)>{{ $status->label() }}</option>@endforeach
                        </x-select-input>
                    </div>
                    <div>
                        <x-input-label for="category_id" value="Categoría" />
                        <x-select-input id="category_id" name="category_id" class="mt-1.5">
                            <option value="">Todas</option>
                            @foreach ($categories as $category)<option value="{{ $category->id }}" @selected((int) ($filters['category_id'] ?? 0) === $category->id)>{{ $category->name }}</option>@endforeach
                        </x-select-input>
                    </div>
                    <div><x-input-label for="tracking_code" value="Código" /><x-text-input id="tracking_code" name="tracking_code" class="mt-1.5" :value="$filters['tracking_code'] ?? ''" /></div>
                    <div><x-input-label for="recipient" value="Destinatario" /><x-text-input id="recipient" name="recipient" class="mt-1.5" :value="$filters['recipient'] ?? ''" /></div>
                    <div class="flex gap-3 sm:col-span-2 lg:col-span-3">
                        <button type="submit" class="kimy-btn-primary">Filtrar</button>
                    </div>
                </form>
                <x-input-error :messages="$errors->all()" />
            </section>

            <section class="kimy-card overflow-hidden">
                @if ($packages->isEmpty())
                    <div class="p-6"><x-empty-state title="No se encontraron paquetes." description="Ajusta el rango de fechas o los filtros aplicados." /></div>
                @else
                    <div class="overflow-x-auto">
                        <table class="kimy-table">
                            <thead>
                                <tr>
                                    @foreach (['Código', 'Destinatario', 'Ubicación', 'Categoría', 'Precio base', 'Recargo', 'Total', 'Estado', 'Recepción', 'Entrega'] as $heading)
                                        <th class="kimy-th whitespace-nowrap">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kimy-border bg-kimy-surface">
                                @foreach ($packages as $package)
                                    <tr class="transition hover:bg-kimy-surface-muted/50">
                                        <td class="kimy-td whitespace-nowrap font-mono font-bold text-kimy-primary"><a href="{{ route('packages.show', $package) }}" class="hover:underline">{{ $package->tracking_code }}</a></td>
                                        <td class="kimy-td">{{ $package->recipient_name }}</td>
                                        <td class="kimy-td whitespace-nowrap font-mono font-semibold">{{ $package->storage_code }}</td>
                                        <td class="kimy-td text-kimy-muted">{{ $package->category?->name ?? 'Sin categoría' }}</td>
                                        <td class="kimy-td whitespace-nowrap">Bs {{ $package->storage_amount_breakdown['baseAmount'] }}</td>
                                        <td class="kimy-td whitespace-nowrap">Bs {{ $package->storage_amount_breakdown['surchargeAmount'] }}</td>
                                        <td class="kimy-td whitespace-nowrap font-semibold">Bs {{ $package->storage_amount_breakdown['totalAmount'] }}</td>
                                        <td class="kimy-td whitespace-nowrap"><x-package-status-badge :status="$package->status" /></td>
                                        <td class="kimy-td whitespace-nowrap text-[11px] leading-tight text-kimy-muted">
                                            @if ($package->received_at)
                                                <span class="block font-medium text-kimy-ink">{{ $package->received_at->format('d/m/Y') }}</span>
                                                <span class="block">{{ $package->received_at->format('H:i') }}</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="kimy-td whitespace-nowrap text-[11px] leading-tight text-kimy-muted">
                                            @if ($package->delivered_at)
                                                <span class="block font-medium text-kimy-ink">{{ $package->delivered_at->format('d/m/Y') }}</span>
                                                <span class="block">{{ $package->delivered_at->format('H:i') }}</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
            {{ $packages->links() }}
        </div>
    </div>
</x-app-layout>
