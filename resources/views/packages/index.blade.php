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
            <form method="GET" action="{{ route('packages.index') }}" data-package-search-form class="kimy-card relative z-20 grid grid-cols-1 gap-4 p-4 sm:grid-cols-[minmax(0,1fr)_14rem_auto] sm:items-end sm:p-5">
                <div data-package-search-field class="relative">
                    <x-input-label for="search" value="Buscar paquetes" />
                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-kimy-muted" aria-hidden="true">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35M17 11a6 6 0 1 1-12 0 6 6 0 0 1 12 0Z" />
                            </svg>
                        </span>
                        <input
                            id="search"
                            name="search"
                            type="search"
                            autocomplete="off"
                            role="combobox"
                            aria-autocomplete="list"
                            aria-expanded="false"
                            aria-controls="package-search-dropdown"
                            value="{{ $search }}"
                            placeholder="Escribe celular (desde el 1.er dígito), código KIM o destinatario..."
                            class="kimy-input pl-10 pr-16"
                        />
                        <div class="absolute inset-y-0 right-2.5 flex items-center gap-1.5">
                            <span data-package-search-spinner class="hidden text-[#43216D]" aria-hidden="true">
                                <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4Z"></path>
                                </svg>
                            </span>
                            <button
                                type="button"
                                data-package-search-clear
                                class="{{ trim((string) $search) === '' ? 'hidden ' : '' }}flex h-7 w-7 items-center justify-center rounded-full text-kimy-muted transition hover:bg-[#F2ECF8] hover:text-[#43216D] focus:outline-none focus:ring-2 focus:ring-[#8251A1]"
                                aria-label="Limpiar búsqueda"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    {{-- Panel desplegable de autocompletado inmediatamente debajo del campo de búsqueda --}}
                    <div
                        id="package-search-dropdown"
                        data-package-dropdown
                        role="listbox"
                        aria-label="Coincidencias de paquetes"
                        class="absolute left-0 right-0 top-full z-30 mt-2 hidden max-h-[24rem] overflow-y-auto rounded-2xl border border-[#D8C6EA] bg-white shadow-kimy-lg ring-1 ring-[#43216D]/5"
                    ></div>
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

            <div data-package-results aria-live="polite" aria-busy="false" class="space-y-4">
                @if (trim((string) $search) !== '')
                    <div data-package-dropdown-source class="hidden" aria-hidden="true">
                        @if ($packages->isEmpty())
                            <div class="flex flex-col items-center gap-1.5 px-4 py-5 text-center">
                                <p class="text-sm font-bold text-kimy-ink">No se encontraron coincidencias</p>
                                <p class="text-xs text-kimy-muted">No hay paquetes que coincidan con «{{ $search }}».</p>
                            </div>
                        @else
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-kimy-border bg-[#F4EEFA] px-4 py-2">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-[#43216D]">
                                    {{ $packages->total() }} {{ $packages->total() === 1 ? 'coincidencia' : 'coincidencias' }}
                                </p>
                                <p class="hidden text-[11px] font-medium text-kimy-muted sm:block">↑ ↓ y Enter para abrir · Esc para cerrar</p>
                            </div>
                            <ul class="divide-y divide-kimy-border">
                                @foreach ($packages->take(8) as $suggestion)
                                    <li>
                                        <a
                                            href="{{ route('packages.show', $suggestion) }}"
                                            data-package-suggestion-item
                                            role="option"
                                            aria-selected="false"
                                            class="group flex items-center justify-between gap-3 px-4 py-3 transition hover:bg-[#F9F5FC] focus:bg-[#F2ECF8] focus:outline-none"
                                        >
                                            <div class="min-w-0 flex-1">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="truncate text-sm font-bold text-kimy-ink" data-highlight-target data-raw-text="{{ $suggestion->recipient_name }}">{{ $suggestion->recipient_name }}</span>
                                                    <x-package-status-badge :status="$suggestion->status" />
                                                </div>
                                                <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs">
                                                    <span class="inline-flex items-center gap-1 font-mono font-semibold text-kimy-ink">
                                                        <svg class="h-3.5 w-3.5 shrink-0 text-[#8251A1]" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                                        </svg>
                                                        <span data-highlight-target data-raw-text="{{ $suggestion->recipient_phone }}">{{ $suggestion->recipient_phone }}</span>
                                                    </span>
                                                    <span class="font-mono font-bold text-[#43216D]" data-highlight-target data-raw-text="{{ $suggestion->tracking_code }}">{{ $suggestion->tracking_code }}</span>
                                                    @if ($suggestion->received_at)
                                                        <time class="text-kimy-muted">{{ $suggestion->received_at->format('d/m/Y H:i') }}</time>
                                                    @endif
                                                </div>
                                            </div>
                                            <span class="inline-flex shrink-0 items-center gap-1 rounded-xl bg-[#F2ECF8] px-2.5 py-1.5 text-xs font-bold text-[#43216D] transition group-hover:bg-[#43216D] group-hover:text-white">
                                                <span class="hidden sm:inline">Ver detalle</span>
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                                </svg>
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif

            <section class="kimy-card overflow-hidden">
                @if ($packages->isEmpty())
                    <div class="p-6">
                        <x-empty-state title="No se encontraron paquetes." description="Prueba con otro número de celular, código KIM o limpia los filtros.">
                            <x-slot name="action">
                                <div class="flex flex-wrap items-center justify-center gap-2.5">
                                    @if (trim((string) $search) !== '' || $selectedStatus !== null)
                                        <a href="{{ route('packages.index') }}" data-package-search-reset class="kimy-btn-secondary">Limpiar búsqueda</a>
                                    @endif
                                    @can('create', \App\Models\Package::class)
                                        <a href="{{ route('packages.create') }}" class="kimy-btn-primary">Nuevo paquete</a>
                                    @endcan
                                </div>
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
                                        <td class="kimy-td max-w-[9.5rem] px-2 py-3">
                                            <p class="truncate font-medium text-kimy-ink" title="{{ $package->recipient_name }}">{{ $package->recipient_name }}</p>
                                            <p class="font-mono text-xs text-kimy-muted">{{ $package->recipient_phone }}</p>
                                        </td>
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
    </div>
</x-app-layout>
