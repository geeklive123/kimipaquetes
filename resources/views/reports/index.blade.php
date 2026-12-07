<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Reportes" :subtitle="'Datos registrados entre ' . $range['start']->format('d/m/Y') . ' y ' . $range['end']->format('d/m/Y') . '.'" />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @include('reports.partials.tabs')

            <section class="kimy-card space-y-4 p-4 sm:p-5">
                @include('reports.partials.period-links', ['routeName' => 'reports.index'])
                <form method="GET" action="{{ route('reports.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                    <input type="hidden" name="period" value="custom">
                    <div>
                        <x-input-label for="date_from" value="Fecha desde" />
                        <x-text-input id="date_from" name="date_from" type="date" class="mt-1.5" :value="$range['dateFrom']" required />
                    </div>
                    <div>
                        <x-input-label for="date_to" value="Fecha hasta" />
                        <x-text-input id="date_to" name="date_to" type="date" class="mt-1.5" :value="$range['dateTo']" required />
                    </div>
                    <button type="submit" class="kimy-btn-primary">Aplicar rango</button>
                </form>
                <x-input-error :messages="$errors->all()" />
            </section>

            <section class="space-y-3" aria-label="Indicadores operativos del período">
                <h2 class="text-xs font-bold uppercase tracking-wider text-kimy-muted">Operación</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ([['Paquetes recibidos', $metrics['received']], ['Entregados', $metrics['delivered']], ['Anulados', $metrics['cancelled']], ['Vendedores con actividad', $metrics['activeSellers']]] as [$label, $value])
                        <article class="kimy-card relative overflow-hidden p-5">
                            <div class="absolute inset-y-0 left-0 w-1 bg-kimy-primary"></div>
                            <p class="text-sm font-medium text-kimy-muted">{{ $label }}</p>
                            <p class="mt-3 text-3xl font-extrabold tracking-tight text-kimy-ink">{{ $value }}</p>
                        </article>
                    @endforeach
                </div>
            </section>

            <section class="space-y-4" aria-label="Indicadores financieros">
                <h2 class="text-xs font-bold uppercase tracking-wider text-kimy-muted">Pagos</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <article class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5 shadow-kimy-sm">
                        <p class="text-sm font-medium text-emerald-800">Paquetes pagados en el período</p>
                        <p class="mt-3 text-3xl font-extrabold text-emerald-900">{{ $metrics['paid'] }}</p>
                    </article>
                    <article class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5 shadow-kimy-sm">
                        <p class="text-sm font-medium text-emerald-800">Monto pagado en el período</p>
                        <p class="mt-3 text-3xl font-extrabold text-emerald-900">Bs {{ number_format($metrics['paidAmount'], 2) }}</p>
                    </article>
                </div>

                <h2 class="pt-2 text-xs font-bold uppercase tracking-wider text-kimy-muted">Pendiente actual</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <article class="rounded-2xl border border-rose-200 bg-rose-50/70 p-5 shadow-kimy-sm">
                        <p class="text-sm font-medium text-rose-800">Paquetes por pagar</p>
                        <p class="mt-3 text-3xl font-extrabold text-rose-900">{{ $metrics['pending'] }}</p>
                    </article>
                    <article class="rounded-2xl border border-rose-200 bg-rose-50/70 p-5 shadow-kimy-sm">
                        <p class="text-sm font-medium text-rose-800">Monto pendiente con recargo vigente</p>
                        <p class="mt-3 text-3xl font-extrabold text-rose-900">Bs {{ number_format($metrics['pendingAmount'], 2) }}</p>
                    </article>
                </div>

                <h2 class="pt-2 text-xs font-bold uppercase tracking-wider text-kimy-muted">Histórico</h2>
                <article class="kimy-card-muted p-5">
                    <p class="text-sm font-medium text-kimy-ink">Paquetes sin seguimiento financiero</p>
                    <p class="mt-3 text-3xl font-extrabold text-kimy-ink">{{ $metrics['legacy'] }}</p>
                    <p class="mt-1.5 text-sm text-kimy-muted">No cuentan como deuda ni como pago.</p>
                </article>
            </section>
        </div>
    </div>
</x-app-layout>
