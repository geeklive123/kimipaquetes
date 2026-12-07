<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="$seller->name" subtitle="Ficha del vendedor, métricas y paquetes asociados.">
            <x-slot name="actions">
                @can('viewCommissions', $seller)
                    <a href="{{ route('sellers.commissions.index', $seller) }}" class="kimy-btn-primary">Comisiones</a>
                @endcan
                @can('update', $seller)
                    <a href="{{ route('sellers.edit', $seller) }}" class="kimy-btn-secondary">Editar</a>
                @endcan
                <a href="{{ route('sellers.index') }}" class="kimy-btn-secondary">Volver</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <x-alert type="success">{{ session('status') }}</x-alert>
            @endif

            <section class="kimy-card p-5 sm:p-6">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                    <dl class="grid flex-1 grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        <div><dt class="text-xs font-medium text-kimy-muted">Nombre</dt><dd class="mt-1 font-semibold text-kimy-ink">{{ $seller->name }}</dd></div>
                        <div><dt class="text-xs font-medium text-kimy-muted">Negocio</dt><dd class="mt-1 font-semibold text-kimy-ink">{{ $seller->business_name ?: 'Sin registrar' }}</dd></div>
                        <div><dt class="text-xs font-medium text-kimy-muted">Celular</dt><dd class="mt-1 font-mono text-sm font-semibold text-kimy-ink">{{ $seller->phone }}</dd></div>
                        <div><dt class="text-xs font-medium text-kimy-muted">Documento</dt><dd class="mt-1 font-semibold text-kimy-ink">{{ $seller->document_type?->label() }} {{ $seller->document_number ?: 'Sin registrar' }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-xs font-medium text-kimy-muted">Dirección</dt><dd class="mt-1 font-semibold text-kimy-ink">{{ $seller->address ?: 'Sin registrar' }}</dd></div>
                    </dl>
                    <div class="flex flex-col items-start gap-3 sm:items-end">
                        <span @class(['rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset', 'bg-emerald-50 text-emerald-800 ring-emerald-200' => $seller->active, 'bg-slate-100 text-slate-700 ring-slate-200' => ! $seller->active])>
                            {{ $seller->active ? 'Activo' : 'Inactivo' }}
                        </span>
                        @can('toggleStatus', $seller)
                            <form method="POST" action="{{ route('sellers.status.update', $seller) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="kimy-btn-secondary min-h-[2.25rem] px-3 py-1.5 text-xs">
                                    {{ $seller->active ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </section>

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
                <div class="kimy-card p-5"><p class="text-xs font-semibold uppercase tracking-wide text-kimy-muted">Total paquetes</p><p class="mt-2 text-3xl font-extrabold text-kimy-ink">{{ (int) $metrics->total_packages }}</p></div>
                <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-5 shadow-kimy-sm"><p class="text-xs font-semibold uppercase tracking-wide text-amber-800">Pendientes</p><p class="mt-2 text-3xl font-extrabold text-amber-900">{{ (int) $metrics->pending_packages }}</p></div>
                <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5 shadow-kimy-sm"><p class="text-xs font-semibold uppercase tracking-wide text-emerald-800">Entregados</p><p class="mt-2 text-3xl font-extrabold text-emerald-900">{{ (int) $metrics->delivered_packages }}</p></div>
                <div class="rounded-2xl border border-rose-200 bg-rose-50/70 p-5 shadow-kimy-sm"><p class="text-xs font-semibold uppercase tracking-wide text-rose-800">Anulados</p><p class="mt-2 text-3xl font-extrabold text-rose-900">{{ (int) $metrics->cancelled_packages }}</p></div>
                <div class="rounded-2xl border border-sky-200 bg-sky-50/70 p-5 shadow-kimy-sm sm:col-span-2 xl:col-span-1">
                    <p class="text-xs font-semibold uppercase tracking-wide text-sky-800">Monto total asociado a paquetes</p>
                    <p class="mt-2 text-2xl font-extrabold text-sky-900">Bs {{ number_format((float) $metrics->storage_amount, 2) }}</p>
                    <p class="mt-1 text-xs text-sky-700">No representa una comisión calculada.</p>
                </div>
            </section>

            <form method="GET" action="{{ route('sellers.show', $seller) }}" class="kimy-card grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 sm:p-5 lg:grid-cols-[minmax(0,1fr)_12rem_10rem_10rem_auto] lg:items-end">
                <div>
                    <x-input-label for="search" value="Buscar" />
                    <x-text-input id="search" name="search" type="search" class="mt-1.5" :value="$search" placeholder="Código o destinatario" />
                </div>
                <div>
                    <x-input-label for="status" value="Estado" />
                    <x-select-input id="status" name="status" class="mt-1.5">
                        <option value="">Todos</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($selectedStatus === $status)>{{ $status->label() }}</option>
                        @endforeach
                    </x-select-input>
                </div>
                <div>
                    <x-input-label for="date_from" value="Fecha desde" />
                    <x-text-input id="date_from" name="date_from" type="date" class="mt-1.5" :value="$dateFrom" />
                </div>
                <div>
                    <x-input-label for="date_to" value="Fecha hasta" />
                    <x-text-input id="date_to" name="date_to" type="date" class="mt-1.5" :value="$dateTo" />
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="kimy-btn-primary flex-1">Filtrar</button>
                    <a href="{{ route('sellers.show', $seller) }}" class="kimy-btn-secondary">Limpiar</a>
                </div>
            </form>

            <section class="kimy-card overflow-hidden">
                <div class="border-b border-kimy-border bg-kimy-surface-muted/60 px-5 py-4">
                    <h2 class="text-base font-bold text-kimy-ink">Todos los paquetes</h2>
                </div>
                @if ($packages->isEmpty())
                    <div class="p-6">
                        <x-empty-state title="No hay paquetes que coincidan con la consulta." description="Ajusta los filtros de fecha o estado para ver resultados." />
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="kimy-table">
                            <thead>
                                <tr>
                                    @foreach (['Código', 'Destinatario', 'Ubicación', 'Categoría', 'Monto asociado', 'Estado', 'Recibido', 'Entregado'] as $heading)
                                        <th class="kimy-th whitespace-nowrap">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kimy-border bg-kimy-surface">
                                @foreach ($packages as $package)
                                    <tr class="transition hover:bg-kimy-surface-muted/50">
                                        <td class="kimy-td whitespace-nowrap"><a href="{{ route('packages.show', $package) }}" class="font-mono font-bold text-kimy-primary hover:underline">{{ $package->tracking_code }}</a></td>
                                        <td class="kimy-td">{{ $package->recipient_name }}</td>
                                        <td class="kimy-td whitespace-nowrap font-mono text-kimy-muted">{{ $package->storage_code ?: '—' }}</td>
                                        <td class="kimy-td">{{ $package->category?->name ?? 'Sin categoría' }}</td>
                                        <td class="kimy-td whitespace-nowrap font-semibold">{{ $package->storage_price === null ? '—' : 'Bs '.number_format((float) $package->storage_price, 2) }}</td>
                                        <td class="kimy-td whitespace-nowrap"><x-package-status-badge :status="$package->status" /></td>
                                        <td class="kimy-td whitespace-nowrap text-kimy-muted">{{ $package->received_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                        <td class="kimy-td whitespace-nowrap text-kimy-muted">{{ $package->delivered_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border-t border-kimy-border px-5 py-4">{{ $packages->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
