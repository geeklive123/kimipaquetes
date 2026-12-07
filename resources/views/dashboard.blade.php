<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Inicio" :subtitle="'Resumen operativo · ' . Auth::user()->company->name">
            <x-slot name="actions">
                <a href="{{ route('pickup.scanner') }}" class="kimy-btn-secondary">Escanear QR</a>
                @can('create', \App\Models\Package::class)
                    <a href="{{ route('packages.create') }}" class="kimy-btn-primary">Registrar paquete</a>
                @endcan
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Métricas de paquetes">
                @php
                    $cards = [
                        ['label' => 'Recibidos hoy', 'value' => $metrics['received_today'], 'badge' => 'bg-kimy-primary-soft text-kimy-primary', 'dot' => 'bg-kimy-primary', 'bar' => 'bg-kimy-primary'],
                        ['label' => 'Pendientes', 'value' => $metrics['pending'], 'badge' => 'bg-sky-50 text-sky-800', 'dot' => 'bg-sky-600', 'bar' => 'bg-sky-500'],
                        ['label' => 'Listos para recoger', 'value' => $metrics['ready_for_pickup'], 'badge' => 'bg-amber-50 text-amber-800', 'dot' => 'bg-amber-500', 'bar' => 'bg-amber-500'],
                        ['label' => 'Entregados hoy', 'value' => $metrics['delivered_today'], 'badge' => 'bg-emerald-50 text-emerald-800', 'dot' => 'bg-emerald-600', 'bar' => 'bg-emerald-500'],
                    ];
                @endphp
                @foreach ($cards as $card)
                    <article class="kimy-card relative overflow-hidden p-5">
                        <div class="absolute inset-y-0 left-0 w-1 {{ $card['bar'] }}"></div>
                        <div class="flex items-center justify-between gap-4">
                            <p class="text-sm font-medium text-kimy-muted">{{ $card['label'] }}</p>
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl {{ $card['badge'] }}">
                                <span class="h-2.5 w-2.5 rounded-full {{ $card['dot'] }}"></span>
                            </span>
                        </div>
                        <p class="mt-4 text-3xl font-extrabold tracking-tight text-kimy-ink">{{ $card['value'] }}</p>
                    </article>
                @endforeach
            </section>

            <section aria-label="Accesos rápidos" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @can('create', \App\Models\Package::class)
                    <a href="{{ route('packages.create') }}" class="kimy-card group flex items-center gap-3.5 p-4 transition hover:border-kimy-secondary/50 hover:shadow-kimy-md">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-kimy-primary-soft text-kimy-primary transition group-hover:bg-kimy-primary group-hover:text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-bold text-kimy-ink">Nuevo paquete</span>
                            <span class="block truncate text-xs text-kimy-muted">Recepción rápida</span>
                        </span>
                    </a>
                @endcan
                <a href="{{ route('pickup.scanner') }}" class="kimy-card group flex items-center gap-3.5 p-4 transition hover:border-kimy-secondary/50 hover:shadow-kimy-md">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-kimy-secondary-soft text-kimy-secondary transition group-hover:bg-kimy-secondary group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7V4h3m10 0h3v3m0 10v3h-3M7 20H4v-3" /></svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-bold text-kimy-ink">Escanear QR</span>
                        <span class="block truncate text-xs text-kimy-muted">Consultar y entregar</span>
                    </span>
                </a>
                <a href="{{ route('packages.index') }}" class="kimy-card group flex items-center gap-3.5 p-4 transition hover:border-kimy-secondary/50 hover:shadow-kimy-md">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-kimy-accent-soft text-kimy-primary transition group-hover:bg-kimy-primary group-hover:text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="m3 7.5 9-4.5 9 4.5M3 7.5l9 4.5m-9-4.5V18l9 4m0-10 9-4.5M12 12v10m9-14.5V18l-9 4" /></svg>
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-bold text-kimy-ink">Listado de paquetes</span>
                        <span class="block truncate text-xs text-kimy-muted">Buscar y filtrar</span>
                    </span>
                </a>
                @can('viewReports')
                    <a href="{{ route('reports.index') }}" class="kimy-card group flex items-center gap-3.5 p-4 transition hover:border-kimy-secondary/50 hover:shadow-kimy-md">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-kimy-surface-muted text-kimy-ink transition group-hover:bg-kimy-primary group-hover:text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 19V9m5 10V5m5 14v-7m5 7V3M2 21h20" /></svg>
                        </span>
                        <span class="min-w-0">
                            <span class="block text-sm font-bold text-kimy-ink">Reportes</span>
                            <span class="block truncate text-xs text-kimy-muted">Paquetes y comisiones</span>
                        </span>
                    </a>
                @endcan
            </section>

            <section class="kimy-card overflow-hidden">
                <div class="flex flex-col gap-3 border-b border-kimy-border bg-kimy-surface-muted/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h2 class="text-base font-bold text-kimy-ink">Últimos paquetes registrados</h2>
                        <p class="mt-0.5 text-xs text-kimy-muted">Los cinco ingresos más recientes en tu empresa.</p>
                    </div>
                    <a href="{{ route('packages.index') }}" class="text-sm font-semibold text-kimy-primary transition hover:text-kimy-secondary">Ver todos</a>
                </div>
                @if ($latestPackages->isEmpty())
                    <div class="p-6">
                        <x-empty-state title="Todavía no hay paquetes registrados." description="Registra el primer ingreso para comenzar la custodia digital.">
                            <x-slot name="action">
                                @can('create', \App\Models\Package::class)
                                    <a href="{{ route('packages.create') }}" class="kimy-btn-primary">Registrar el primero</a>
                                @endcan
                            </x-slot>
                        </x-empty-state>
                    </div>
                @else
                    <div class="divide-y divide-kimy-border">
                        @foreach ($latestPackages as $package)
                            <a href="{{ route('packages.show', $package) }}" class="flex flex-col gap-3 px-5 py-4 transition hover:bg-kimy-surface-muted/50 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                                <div class="min-w-0">
                                    <p class="font-mono text-sm font-bold text-kimy-primary">{{ $package->tracking_code }}</p>
                                    <p class="mt-0.5 truncate text-sm font-medium text-kimy-ink">{{ $package->recipient_name }}</p>
                                </div>
                                <div class="flex items-center justify-between gap-4 sm:justify-end">
                                    <x-package-status-badge :status="$package->status" />
                                    <time class="whitespace-nowrap text-xs text-kimy-muted">{{ $package->received_at?->format('d/m/Y H:i') }}</time>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
