<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Reportes · Paquetes" subtitle="Consulta operativa paginada por fecha de recepción." />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @include('reports.partials.tabs')

            <section class="kimy-card space-y-4 p-4 sm:p-5">
                @include('reports.partials.period-links', ['routeName' => 'reports.packages.index'])
                <form method="GET" action="{{ route('reports.packages.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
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
                        <x-input-label for="payment_status" value="Estado de pago" />
                        <x-select-input id="payment_status" name="payment_status" class="mt-1.5">
                            <option value="">Todos</option>
                            @foreach ($paymentStatuses as $paymentStatus)<option value="{{ $paymentStatus->value }}" @selected(($filters['payment_status'] ?? '') === $paymentStatus->value)>{{ $paymentStatus->label() }}</option>@endforeach
                        </x-select-input>
                    </div>
                    <div>
                        <x-input-label for="seller_id" value="Vendedor" />
                        <x-select-input id="seller_id" name="seller_id" class="mt-1.5">
                            <option value="">Todos</option>
                            @foreach ($sellers as $seller)<option value="{{ $seller->id }}" @selected((int) ($filters['seller_id'] ?? 0) === $seller->id)>{{ $seller->business_name ?: $seller->name }}</option>@endforeach
                        </x-select-input>
                    </div>
                    <div>
                        <x-input-label for="category_id" value="Categoría" />
                        <x-select-input id="category_id" name="category_id" class="mt-1.5">
                            <option value="">Todas</option>
                            @foreach ($categories as $category)<option value="{{ $category->id }}" @selected((int) ($filters['category_id'] ?? 0) === $category->id)>{{ $category->name }}</option>@endforeach
                        </x-select-input>
                    </div>
                    <div>
                        <x-input-label for="branch_id" value="Sucursal" />
                        <x-select-input id="branch_id" name="branch_id" class="mt-1.5">
                            <option value="">Todas</option>
                            @foreach ($branches as $branch)<option value="{{ $branch->id }}" @selected((int) ($filters['branch_id'] ?? 0) === $branch->id)>{{ $branch->name }}</option>@endforeach
                        </x-select-input>
                    </div>
                    <div><x-input-label for="tracking_code" value="Código" /><x-text-input id="tracking_code" name="tracking_code" class="mt-1.5" :value="$filters['tracking_code'] ?? ''" placeholder="Código de seguimiento" /></div>
                    <div><x-input-label for="recipient" value="Destinatario" /><x-text-input id="recipient" name="recipient" class="mt-1.5" :value="$filters['recipient'] ?? ''" placeholder="Nombre del destinatario" /></div>
                    <div class="flex gap-3 sm:col-span-2 xl:col-span-4">
                        <button type="submit" class="kimy-btn-primary">Filtrar</button>
                        <a href="{{ route('reports.packages.index') }}" class="kimy-btn-secondary">Limpiar</a>
                    </div>
                </form>
                <x-input-error :messages="$errors->all()" />
            </section>

            <section class="kimy-card overflow-hidden">
                @if ($packages->isEmpty())
                    <div class="p-6"><x-empty-state title="No se encontraron paquetes." description="Ajusta el rango de fechas o los filtros aplicados." /></div>
                @else
                    <div class="overflow-x-auto">
                        <table class="kimy-table text-xs">
                            <thead>
                                <tr>
                                    @foreach (['Código', 'Vendedor', 'Destinatario', 'Ubicación', 'Categoría', 'Estado', 'Pago', 'Monto', 'Pagado el', 'Recepción', 'Entrega'] as $heading)
                                        <th class="kimy-th whitespace-nowrap px-2 py-2.5">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kimy-border bg-kimy-surface">
                                @foreach ($packages as $package)
                                    @php $sellerLabel = $package->seller?->business_name ?: ($package->seller?->name ?? $package->sender_name); @endphp
                                    <tr class="transition hover:bg-kimy-surface-muted/50">
                                        <td class="kimy-td whitespace-nowrap px-2 py-2.5 font-mono font-bold text-kimy-primary"><a href="{{ route('packages.show', $package) }}" class="hover:underline">{{ $package->tracking_code }}</a></td>
                                        <td class="kimy-td max-w-[7rem] truncate px-2 py-2.5" title="{{ $sellerLabel }}">{{ $sellerLabel }}</td>
                                        <td class="kimy-td max-w-[7rem] truncate px-2 py-2.5" title="{{ $package->recipient_name }}">{{ $package->recipient_name }}</td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-2.5 font-mono font-semibold">{{ $package->storage_code }}</td>
                                        <td class="kimy-td max-w-[6.5rem] truncate px-2 py-2.5 text-kimy-muted" title="{{ $package->category?->name ?? 'Sin categoría' }}">{{ $package->category?->name ?? 'Sin categoría' }}</td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-2.5"><x-package-status-badge :status="$package->status" /></td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-2.5"><x-package-payment-status-badge :status="$package->payment_status" /></td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-2.5 font-semibold">
                                            @if ($package->payment_status === \App\Enums\PackagePaymentStatus::Paid) Bs {{ $package->paid_amount }}
                                            @elseif ($package->payment_status === \App\Enums\PackagePaymentStatus::Pending) Bs {{ $package->storage_amount_breakdown['totalAmount'] }}
                                            @else — @endif
                                        </td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-2.5 text-[11px] leading-tight text-kimy-muted">
                                            @if ($package->paid_at)
                                                <span class="block font-medium text-kimy-ink">{{ $package->paid_at->format('d/m/Y') }}</span>
                                                <span class="block">{{ $package->paid_at->format('H:i') }}</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-2.5 text-[11px] leading-tight text-kimy-muted">
                                            @if ($package->received_at)
                                                <span class="block font-medium text-kimy-ink">{{ $package->received_at->format('d/m/Y') }}</span>
                                                <span class="block">{{ $package->received_at->format('H:i') }}</span>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-2.5 text-[11px] leading-tight text-kimy-muted">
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
