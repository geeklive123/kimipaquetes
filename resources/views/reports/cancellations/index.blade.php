<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Reportes · Paquetes anulados" subtitle="Auditoría por fecha de anulación." />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @include('reports.partials.tabs')

            <section class="kimy-card space-y-4 p-4 sm:p-5">
                @include('reports.partials.period-links', ['routeName' => 'reports.cancellations.index'])
                <form method="GET" action="{{ route('reports.cancellations.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5 lg:items-end">
                    <input type="hidden" name="period" value="custom">
                    <div><x-input-label for="date_from" value="Fecha desde" /><x-text-input id="date_from" name="date_from" type="date" class="mt-1.5" :value="$range['dateFrom']" required /></div>
                    <div><x-input-label for="date_to" value="Fecha hasta" /><x-text-input id="date_to" name="date_to" type="date" class="mt-1.5" :value="$range['dateTo']" required /></div>
                    <div>
                        <x-input-label for="seller_id" value="Vendedor" />
                        <x-select-input id="seller_id" name="seller_id" class="mt-1.5">
                            <option value="">Todos</option>
                            @foreach ($sellers as $seller)<option value="{{ $seller->id }}" @selected((int) ($filters['seller_id'] ?? 0) === $seller->id)>{{ $seller->business_name ?: $seller->name }}</option>@endforeach
                        </x-select-input>
                    </div>
                    <div>
                        <x-input-label for="cancelled_by" value="Anulado por" />
                        <x-select-input id="cancelled_by" name="cancelled_by" class="mt-1.5">
                            <option value="">Todos</option>
                            @foreach ($users as $cancellingUser)<option value="{{ $cancellingUser->id }}" @selected((int) ($filters['cancelled_by'] ?? 0) === $cancellingUser->id)>{{ $cancellingUser->name }}</option>@endforeach
                        </x-select-input>
                    </div>
                    <button type="submit" class="kimy-btn-primary">Filtrar</button>
                </form>
                <x-input-error :messages="$errors->all()" />
            </section>

            <section class="kimy-card overflow-hidden">
                @if ($packages->isEmpty())
                    <div class="p-6"><x-empty-state title="No se encontraron anulaciones." description="No hay paquetes anulados en el rango consultado." /></div>
                @else
                    <div class="overflow-x-auto">
                        <table class="kimy-table">
                            <thead>
                                <tr>
                                    @foreach (['Código', 'Vendedor', 'Destinatario', 'Motivo', 'Anulado por', 'Fecha anulación', 'Recepción'] as $heading)
                                        <th class="kimy-th whitespace-nowrap">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kimy-border bg-kimy-surface">
                                @foreach ($packages as $package)
                                    <tr class="transition hover:bg-kimy-surface-muted/50">
                                        <td class="kimy-td whitespace-nowrap font-mono font-bold text-kimy-primary"><a href="{{ route('packages.show', $package) }}" class="hover:underline">{{ $package->tracking_code }}</a></td>
                                        <td class="kimy-td">{{ $package->seller?->business_name ?: ($package->seller?->name ?? $package->sender_name) }}</td>
                                        <td class="kimy-td">{{ $package->recipient_name }}</td>
                                        <td class="kimy-td min-w-64 text-kimy-muted">{{ $package->cancellation_reason ?: 'Sin motivo histórico registrado' }}</td>
                                        <td class="kimy-td whitespace-nowrap text-kimy-muted">{{ $package->cancelledBy?->name ?? 'Sin usuario histórico' }}</td>
                                        <td class="kimy-td whitespace-nowrap text-[11px] leading-tight text-kimy-muted">
                                            @if ($package->cancelled_at)
                                                <span class="block font-medium text-kimy-ink">{{ $package->cancelled_at->format('d/m/Y') }}</span>
                                                <span class="block">{{ $package->cancelled_at->format('H:i') }}</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="kimy-td whitespace-nowrap text-[11px] leading-tight text-kimy-muted">
                                            @if ($package->received_at)
                                                <span class="block font-medium text-kimy-ink">{{ $package->received_at->format('d/m/Y') }}</span>
                                                <span class="block">{{ $package->received_at->format('H:i') }}</span>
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
