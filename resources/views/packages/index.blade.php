<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Paquetes" subtitle="Consulta, filtra y gestiona los paquetes en custodia.">
            <x-slot name="actions">
                @can('create', \App\Models\Package::class)
                    <a href="{{ route('packages.create') }}" class="kimy-btn-primary">
                        <span aria-hidden="true">+</span> Nuevo paquete
                    </a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('packages.index') }}" class="kimy-card grid grid-cols-1 gap-4 p-4 sm:grid-cols-[minmax(0,1fr)_14rem_auto] sm:items-end sm:p-5">
                <div>
                    <x-input-label for="search" value="Buscar paquetes" />
                    <x-text-input id="search" name="search" type="search" class="mt-1.5" :value="$search" placeholder="Código, remitente, destinatario o teléfono" />
                </div>
                <div>
                    <x-input-label for="status" value="Estado" />
                    <x-select-input id="status" name="status" class="mt-1.5">
                        <option value="">Todos los estados</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($selectedStatus === $status)>{{ $status->label() }}</option>
                        @endforeach
                    </x-select-input>
                </div>
                <button type="submit" class="kimy-btn-primary sm:min-w-[7rem]">Buscar</button>
            </form>

            <section class="kimy-card overflow-hidden">
                @if ($packages->isEmpty())
                    <div class="p-6">
                        <x-empty-state title="No se encontraron paquetes." description="Prueba con otros criterios de búsqueda o registra un paquete nuevo.">
                            <x-slot name="action">
                                @can('create', \App\Models\Package::class)
                                    <a href="{{ route('packages.create') }}" class="kimy-btn-primary">Nuevo paquete</a>
                                @endcan
                            </x-slot>
                        </x-empty-state>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 lg:hidden">
                        @foreach ($packages as $package)
                            <article class="flex flex-col justify-between space-y-4 rounded-2xl border border-kimy-border bg-kimy-surface p-4 shadow-kimy-sm">
                                <div class="space-y-3">
                                    <div class="flex items-start justify-between gap-3">
                                        <a href="{{ route('packages.show', $package) }}" class="font-mono text-sm font-bold text-kimy-primary hover:text-kimy-secondary">{{ $package->tracking_code }}</a>
                                        <div class="flex flex-col items-end gap-1.5">
                                            <x-package-status-badge :status="$package->status" />
                                            <x-package-payment-status-badge :status="$package->payment_status" />
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3 text-sm">
                                        <div>
                                            <p class="text-xs font-medium text-kimy-muted">Remitente</p>
                                            <p class="mt-0.5 truncate font-medium text-kimy-ink" title="{{ $package->sender_name }}">{{ $package->sender_name }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-medium text-kimy-muted">Destinatario</p>
                                            <p class="mt-0.5 truncate font-medium text-kimy-ink" title="{{ $package->recipient_name }}">{{ $package->recipient_name }}</p>
                                            <p class="text-xs text-kimy-muted">{{ $package->recipient_phone }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-medium text-kimy-muted">Categoría</p>
                                            <p class="mt-0.5 truncate font-medium text-kimy-ink">{{ $package->category?->name ?? 'Sin categoría' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-medium text-kimy-muted">Ubicación / costo</p>
                                            <p class="mt-0.5 font-mono font-bold text-kimy-ink">{{ $package->storage_code }}</p>
                                            <p class="text-xs text-kimy-muted">Bs {{ number_format((float) $package->storage_price, 2) }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between border-t border-kimy-border pt-3">
                                    <time class="text-xs text-kimy-muted">{{ $package->received_at?->format('d/m/Y H:i') }}</time>
                                    <a href="{{ route('packages.show', $package) }}" class="kimy-btn-secondary min-h-[2.25rem] px-3 py-1.5 text-xs">Ver detalle</a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="hidden overflow-x-auto lg:block">
                        <table class="kimy-table text-xs lg:text-sm">
                            <thead>
                                <tr>
                                    @foreach (['Código', 'Categoría', 'Ubicación', 'Costo', 'Remitente', 'Destinatario', 'Estado', 'Pago', 'Fecha', 'Acción'] as $heading)
                                        <th class="kimy-th whitespace-nowrap px-2 py-2.5">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kimy-border bg-kimy-surface">
                                @foreach ($packages as $package)
                                    <tr class="transition hover:bg-kimy-surface-muted/50">
                                        <td class="kimy-td whitespace-nowrap px-2 py-3 font-mono font-bold text-kimy-primary">
                                            <a href="{{ route('packages.show', $package) }}" class="hover:underline">{{ $package->tracking_code }}</a>
                                        </td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-3 font-medium">{{ $package->category?->name ?? 'Sin categoría' }}</td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-3 font-mono font-bold">{{ $package->storage_code }}</td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-3 text-kimy-muted">Bs {{ number_format((float) $package->storage_price, 2) }}</td>
                                        <td class="kimy-td max-w-[7.5rem] truncate px-2 py-3 font-medium" title="{{ $package->sender_name }}">{{ $package->sender_name }}</td>
                                        <td class="kimy-td max-w-[7.5rem] truncate px-2 py-3 font-medium" title="{{ $package->recipient_name }}">{{ $package->recipient_name }}</td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-3"><x-package-status-badge :status="$package->status" /></td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-3"><x-package-payment-status-badge :status="$package->payment_status" /></td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-3 text-xs text-kimy-muted">{{ $package->received_at?->format('d/m/Y H:i') }}</td>
                                        <td class="kimy-td whitespace-nowrap px-2 py-3">
                                            <a href="{{ route('packages.show', $package) }}" class="font-semibold text-kimy-primary hover:text-kimy-secondary">Ver</a>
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
