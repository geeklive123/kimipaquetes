<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Reportes · Comisiones pagadas" :subtitle="'Liquidaciones pagadas entre ' . $range['start']->format('d/m/Y') . ' y ' . $range['end']->format('d/m/Y') . '.'" />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @include('reports.partials.tabs')

            <section class="kimy-card space-y-4 p-4 sm:p-5">
                @include('reports.partials.period-links', ['routeName' => 'reports.commissions.index'])
                <form method="GET" action="{{ route('reports.commissions.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                    <input type="hidden" name="period" value="custom">
                    <div><x-input-label for="date_from" value="Fecha desde" /><x-text-input id="date_from" name="date_from" type="date" class="mt-1.5" :value="$range['dateFrom']" required /></div>
                    <div><x-input-label for="date_to" value="Fecha hasta" /><x-text-input id="date_to" name="date_to" type="date" class="mt-1.5" :value="$range['dateTo']" required /></div>
                    <button type="submit" class="kimy-btn-primary">Aplicar rango</button>
                </form>
                <x-input-error :messages="$errors->all()" />
            </section>

            <x-alert type="info">
                Este reporte muestra exclusivamente comisiones pagadas; no suma ni mezcla montos de almacenaje.
            </x-alert>

            <section class="kimy-card overflow-hidden">
                @if ($settlements->isEmpty())
                    <div class="p-6"><x-empty-state title="No hay comisiones pagadas en el rango." description="Prueba seleccionando otro período." /></div>
                @else
                    <div class="overflow-x-auto">
                        <table class="kimy-table">
                            <thead>
                                <tr>
                                    @foreach (['Vendedor', 'Paquetes', 'Total comisión', 'Fecha de pago', 'Pagado por', 'Detalle'] as $heading)
                                        <th class="kimy-th whitespace-nowrap">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kimy-border bg-kimy-surface">
                                @foreach ($settlements as $settlement)
                                    <tr class="transition hover:bg-kimy-surface-muted/50">
                                        <td class="kimy-td font-semibold">{{ $settlement->seller->name }}</td>
                                        <td class="kimy-td">{{ $settlement->delivered_packages_count }}</td>
                                        <td class="kimy-td whitespace-nowrap font-bold">Bs {{ number_format((float) $settlement->commission_total, 2) }}</td>
                                        <td class="kimy-td whitespace-nowrap text-kimy-muted">{{ $settlement->paid_at?->format('d/m/Y H:i') }}</td>
                                        <td class="kimy-td">{{ $settlement->paidBy?->name ?? 'Usuario eliminado' }}</td>
                                        <td class="kimy-td"><a href="{{ route('sellers.commission-settlements.show', [$settlement->seller, $settlement]) }}" class="font-semibold text-kimy-primary hover:text-kimy-secondary">Abrir</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border-t border-kimy-border px-5 py-4">{{ $settlements->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
