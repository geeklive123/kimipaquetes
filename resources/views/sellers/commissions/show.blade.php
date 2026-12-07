<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="$settlement->ulid" subtitle="Detalle de liquidación de comisión.">
            <x-slot name="actions">
                <a href="{{ route('sellers.commissions.index', $seller) }}" class="kimy-btn-secondary">Volver a comisiones</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <x-alert type="success">{{ session('status') }}</x-alert>
            @endif

            <section class="kimy-card grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 sm:p-6 lg:grid-cols-4">
                <div><p class="text-xs font-medium text-kimy-muted">Vendedor</p><p class="mt-1 font-bold text-kimy-ink">{{ $seller->name }}</p></div>
                <div><p class="text-xs font-medium text-kimy-muted">Período</p><p class="mt-1 font-bold text-kimy-ink">{{ $settlement->date_from->format('d/m/Y') }} – {{ $settlement->date_to->format('d/m/Y') }}</p></div>
                <div><p class="text-xs font-medium text-kimy-muted">Pagado</p><p class="mt-1 font-bold text-kimy-ink">{{ $settlement->paid_at?->format('d/m/Y H:i') }} por {{ $settlement->paidBy?->name ?? 'Usuario eliminado' }}</p></div>
                <div><p class="text-xs font-medium text-kimy-muted">Total</p><p class="mt-1 text-2xl font-extrabold text-kimy-primary">Bs {{ number_format((float) $settlement->commission_total, 2) }}</p></div>
                @if ($settlement->notes)
                    <div class="sm:col-span-2 lg:col-span-4 border-t border-kimy-border pt-4">
                        <p class="text-xs font-medium text-kimy-muted">Notas</p>
                        <p class="mt-1 whitespace-pre-line text-sm text-kimy-ink">{{ $settlement->notes }}</p>
                    </div>
                @endif
            </section>

            <section class="kimy-card overflow-hidden">
                <div class="border-b border-kimy-border bg-kimy-surface-muted/60 px-5 py-4">
                    <h2 class="text-base font-bold text-kimy-ink">Paquetes pagados ({{ $settlement->delivered_packages_count }})</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="kimy-table">
                        <thead>
                            <tr>
                                @foreach (['Tracking', 'Destinatario', 'Entregado', 'Categoría (snapshot)', 'Tarifa', 'Comisión'] as $heading)
                                    <th class="kimy-th whitespace-nowrap">{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-kimy-border bg-kimy-surface">
                            @foreach ($settlement->items as $item)
                                <tr class="transition hover:bg-kimy-surface-muted/50">
                                    <td class="kimy-td whitespace-nowrap"><a href="{{ route('packages.show', $item->package) }}" class="font-mono font-bold text-kimy-primary hover:underline">{{ $item->package->tracking_code }}</a></td>
                                    <td class="kimy-td">{{ $item->package->recipient_name }}</td>
                                    <td class="kimy-td whitespace-nowrap text-kimy-muted">{{ $item->package->delivered_at?->format('d/m/Y H:i') }}</td>
                                    <td class="kimy-td font-semibold">{{ $item->category_name_snapshot }}</td>
                                    <td class="kimy-td whitespace-nowrap">Bs {{ number_format((float) $item->commission_rate, 2) }}</td>
                                    <td class="kimy-td whitespace-nowrap font-bold">Bs {{ number_format((float) $item->commission_amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
