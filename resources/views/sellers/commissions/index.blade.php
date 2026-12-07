<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="'Comisiones · ' . $seller->name" subtitle="Cálculo por rango de entrega e historial de liquidaciones.">
            <x-slot name="actions">
                <a href="{{ route('sellers.show', $seller) }}" class="kimy-btn-secondary">Volver al vendedor</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <x-alert type="success">{{ session('status') }}</x-alert>
            @endif

            @can('calculateCommission', $seller)
                <section class="kimy-card p-5 sm:p-6">
                    <div class="mb-5">
                        <h2 class="text-base font-bold text-kimy-ink">Calcular comisión</h2>
                        <p class="mt-1 text-sm text-kimy-muted">El rango usa la fecha de entrega en Hora de Bolivia.</p>
                    </div>
                    <form method="GET" action="{{ route('sellers.commissions.calculate', $seller) }}" class="grid grid-cols-1 gap-4 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                        <div>
                            <x-input-label for="date_from" value="Desde" />
                            <x-text-input id="date_from" name="date_from" type="date" class="mt-1.5" :value="$dateFrom" required />
                            <x-input-error :messages="$errors->get('date_from')" />
                        </div>
                        <div>
                            <x-input-label for="date_to" value="Hasta" />
                            <x-text-input id="date_to" name="date_to" type="date" class="mt-1.5" :value="$dateTo" required />
                            <x-input-error :messages="$errors->get('date_to')" />
                        </div>
                        <button type="submit" class="kimy-btn-primary">Calcular</button>
                    </form>
                </section>
            @endcan

            @if ($calculation !== null)
                <section class="kimy-card space-y-5 p-5 sm:p-6">
                    <div>
                        <h2 class="text-base font-bold text-kimy-ink">Resultado del {{ \Carbon\CarbonImmutable::parse($calculation['dateFrom'])->format('d/m/Y') }} al {{ \Carbon\CarbonImmutable::parse($calculation['dateTo'])->format('d/m/Y') }}</h2>
                        <p class="mt-1 text-xs text-kimy-muted">Los entregados usan delivered_at; los registrados y pendientes usan received_at para el contexto operativo.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <div class="rounded-xl border border-kimy-border bg-kimy-surface-muted p-4"><p class="text-xs font-semibold uppercase tracking-wide text-kimy-muted">Total registrados</p><p class="mt-1 text-2xl font-extrabold text-kimy-ink">{{ $calculation['totalPackages'] }}</p></div>
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50/70 p-4"><p class="text-xs font-semibold uppercase tracking-wide text-emerald-800">Entregados</p><p class="mt-1 text-2xl font-extrabold text-emerald-900">{{ $calculation['deliveredPackages'] }}</p></div>
                        <div class="rounded-xl border border-sky-200 bg-sky-50/70 p-4"><p class="text-xs font-semibold uppercase tracking-wide text-sky-800">Entregados no pagados</p><p class="mt-1 text-2xl font-extrabold text-sky-900">{{ $calculation['unpaidDeliveredPackages'] }}</p></div>
                        <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-4"><p class="text-xs font-semibold uppercase tracking-wide text-amber-800">Pendientes/no entregados</p><p class="mt-1 text-2xl font-extrabold text-amber-900">{{ $calculation['pendingPackages'] }}</p></div>
                    </div>

                    @if ($calculation['missingRatePackages'] > 0)
                        <x-alert type="warning">
                            {{ $calculation['missingRatePackages'] }} paquete(s) entregado(s) no tienen una tarifa de comisión configurada y no se incluirán en este pago.
                            @can('viewAny', \App\Models\PackageCategory::class)
                                <a href="{{ route('package-categories.index') }}" class="font-semibold underline">Configurar categorías</a>
                            @endcan
                        </x-alert>
                    @endif

                    <div class="kimy-table-wrap">
                        <table class="kimy-table">
                            <thead>
                                <tr>
                                    @foreach (['Categoría', 'Cantidad', 'Tarifa', 'Subtotal'] as $heading)
                                        <th class="kimy-th">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kimy-border bg-kimy-surface">
                                @forelse ($calculation['breakdown'] as $row)
                                    <tr>
                                        <td class="kimy-td font-semibold">{{ $row['categoryName'] }}</td>
                                        <td class="kimy-td">{{ $row['quantity'] }}</td>
                                        <td class="kimy-td whitespace-nowrap">Bs {{ $row['rate'] }}</td>
                                        <td class="kimy-td whitespace-nowrap font-bold">Bs {{ $row['subtotal'] }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="px-5 py-8 text-center text-sm text-kimy-muted">No hay paquetes pagables en este rango.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-kimy-surface-muted">
                                <tr>
                                    <th colspan="3" class="px-4 py-4 text-right text-sm font-bold text-kimy-ink">TOTAL</th>
                                    <td class="px-4 py-4 text-lg font-extrabold text-kimy-primary">Bs {{ $calculation['commissionTotal'] }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if ($calculation['payablePackages']->isNotEmpty())
                        <form method="POST" action="{{ route('sellers.commission-settlements.store', $seller) }}" x-data="{ submitting: false }" @submit="submitting = true" class="space-y-4 border-t border-kimy-border pt-5">
                            @csrf
                            <input type="hidden" name="date_from" value="{{ $calculation['dateFrom'] }}">
                            <input type="hidden" name="date_to" value="{{ $calculation['dateTo'] }}">
                            <div>
                                <x-input-label for="notes" value="Notas (opcional)" />
                                <x-textarea-input id="notes" name="notes" rows="3" maxlength="1000" class="mt-1.5">{{ old('notes') }}</x-textarea-input>
                                <x-input-error :messages="$errors->get('notes')" />
                            </div>
                            <button type="submit" :disabled="submitting" class="kimy-btn-primary w-full sm:w-auto">
                                <span x-show="!submitting">Confirmar pago de comisión</span>
                                <span x-cloak x-show="submitting">Confirmando…</span>
                            </button>
                        </form>
                    @endif
                </section>
            @endif

            <section class="kimy-card overflow-hidden">
                <div class="border-b border-kimy-border bg-kimy-surface-muted/60 px-5 py-4">
                    <h2 class="text-base font-bold text-kimy-ink">Historial de liquidaciones pagadas</h2>
                </div>
                @if ($settlements->isEmpty())
                    <div class="p-6">
                        <x-empty-state title="Todavía no hay pagos de comisión registrados." description="Calcula un rango de fechas para generar una liquidación." />
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="kimy-table">
                            <thead>
                                <tr>
                                    @foreach (['Liquidación', 'Desde', 'Hasta', 'Paquetes', 'Total', 'Fecha de pago', 'Pagado por', 'Detalle'] as $heading)
                                        <th class="kimy-th whitespace-nowrap">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kimy-border bg-kimy-surface">
                                @foreach ($settlements as $settlement)
                                    <tr class="transition hover:bg-kimy-surface-muted/50">
                                        <td class="kimy-td whitespace-nowrap font-mono text-xs font-semibold text-kimy-muted">{{ $settlement->ulid }}</td>
                                        <td class="kimy-td whitespace-nowrap">{{ $settlement->date_from->format('d/m/Y') }}</td>
                                        <td class="kimy-td whitespace-nowrap">{{ $settlement->date_to->format('d/m/Y') }}</td>
                                        <td class="kimy-td font-semibold">{{ $settlement->delivered_packages_count }}</td>
                                        <td class="kimy-td whitespace-nowrap font-bold">Bs {{ number_format((float) $settlement->commission_total, 2) }}</td>
                                        <td class="kimy-td whitespace-nowrap text-kimy-muted">{{ $settlement->paid_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                        <td class="kimy-td">{{ $settlement->paidBy?->name ?? 'Usuario eliminado' }}</td>
                                        <td class="kimy-td"><a href="{{ route('sellers.commission-settlements.show', [$seller, $settlement]) }}" class="font-semibold text-kimy-primary hover:text-kimy-secondary">Abrir</a></td>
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
