<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Reportes · Vendedores" subtitle="Actividad y monto de almacenaje asociado por vendedor." />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @include('reports.partials.tabs')

            <section class="kimy-card space-y-4 p-4 sm:p-5">
                @include('reports.partials.period-links', ['routeName' => 'reports.sellers.index'])
                <form method="GET" action="{{ route('reports.sellers.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5 lg:items-end">
                    <input type="hidden" name="period" value="custom">
                    <div><x-input-label for="date_from" value="Fecha desde" /><x-text-input id="date_from" name="date_from" type="date" class="mt-1.5" :value="$range['dateFrom']" required /></div>
                    <div><x-input-label for="date_to" value="Fecha hasta" /><x-text-input id="date_to" name="date_to" type="date" class="mt-1.5" :value="$range['dateTo']" required /></div>
                    <div>
                        <x-input-label for="sort" value="Ordenar por" />
                        <x-select-input id="sort" name="sort" class="mt-1.5">
                            <option value="name" @selected(($filters['sort'] ?? 'name') === 'name')>Nombre</option>
                            <option value="packages" @selected(($filters['sort'] ?? '') === 'packages')>Cantidad de paquetes</option>
                            <option value="amount" @selected(($filters['sort'] ?? '') === 'amount')>Monto asociado</option>
                        </x-select-input>
                    </div>
                    <div>
                        <x-input-label for="direction" value="Dirección" />
                        <x-select-input id="direction" name="direction" class="mt-1.5">
                            <option value="asc" @selected(($filters['direction'] ?? 'asc') === 'asc')>Ascendente</option>
                            <option value="desc" @selected(($filters['direction'] ?? '') === 'desc')>Descendente</option>
                        </x-select-input>
                    </div>
                    <button type="submit" class="kimy-btn-primary">Aplicar</button>
                </form>
                <x-input-error :messages="$errors->all()" />
            </section>

            <x-alert type="warning">
                Los montos corresponden al almacenaje asociado a los paquetes no anulados: base histórica, recargo vigente o final y total. No representan dinero cobrado ni una comisión calculada.
            </x-alert>

            <section class="kimy-card overflow-hidden">
                @if ($sellers->isEmpty())
                    <div class="p-6"><x-empty-state title="No hay vendedores con actividad en el período." description="Prueba ampliando el rango de fechas." /></div>
                @else
                    <div class="overflow-x-auto">
                        <table class="kimy-table">
                            <thead>
                                <tr>
                                    @foreach (['Nombre', 'Negocio', 'Paquetes', 'Pendientes', 'Entregados', 'Anulados', 'Precio base', 'Recargo', 'Total almacenaje', 'Detalle'] as $heading)
                                        <th class="kimy-th whitespace-nowrap">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kimy-border bg-kimy-surface">
                                @foreach ($sellers as $seller)
                                    @php $detailParameters = ['seller' => $seller, 'period' => $range['period']->value, 'date_from' => $range['period'] === \App\Enums\ReportPeriod::Custom ? $range['dateFrom'] : null, 'date_to' => $range['period'] === \App\Enums\ReportPeriod::Custom ? $range['dateTo'] : null]; @endphp
                                    <tr class="transition hover:bg-kimy-surface-muted/50">
                                        <td class="kimy-td font-semibold">{{ $seller->name }}</td>
                                        <td class="kimy-td text-kimy-muted">{{ $seller->business_name ?: '—' }}</td>
                                        <td class="kimy-td font-semibold">{{ $seller->total_packages }}</td>
                                        <td class="kimy-td">{{ $seller->pending_packages }}</td>
                                        <td class="kimy-td">{{ $seller->delivered_packages }}</td>
                                        <td class="kimy-td">{{ $seller->cancelled_packages }}</td>
                                        <td class="kimy-td whitespace-nowrap">Bs {{ number_format((float) $seller->storage_base_amount, 2) }}</td>
                                        <td class="kimy-td whitespace-nowrap">Bs {{ number_format((float) $seller->storage_surcharge_amount, 2) }}</td>
                                        <td class="kimy-td whitespace-nowrap font-semibold">Bs {{ number_format((float) $seller->storage_amount, 2) }}</td>
                                        <td class="kimy-td whitespace-nowrap"><a href="{{ route('reports.sellers.show', array_filter($detailParameters, fn ($value) => $value !== null)) }}" class="font-semibold text-kimy-primary hover:text-kimy-secondary">Ver paquetes</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
            {{ $sellers->links() }}
        </div>
    </div>
</x-app-layout>
