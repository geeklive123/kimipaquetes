<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Resultado de búsqueda" subtitle="Consulta manual por código de seguimiento." />
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <section class="kimy-card p-5 sm:p-7">
                @if ($package)
                    <div class="flex flex-col gap-3 border-b border-kimy-border pb-5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="font-mono text-2xl font-extrabold text-kimy-primary">{{ $package->tracking_code }}</p>
                        <div class="flex flex-wrap items-center gap-2 sm:flex-col sm:items-end">
                            <x-package-status-badge :status="$package->status" />
                            <x-package-payment-status-badge :status="$package->payment_status" />
                        </div>
                    </div>

                    <dl class="grid grid-cols-1 gap-5 py-6 sm:grid-cols-2">
                        <div class="rounded-2xl border border-kimy-primary-border bg-kimy-primary-soft p-4 sm:col-span-2">
                            <dt class="text-xs font-bold uppercase tracking-widest text-kimy-primary">Ubicación</dt>
                            <dd class="mt-1 font-mono text-2xl font-black text-kimy-ink">{{ $package->storage_code ?? 'Sin registrar' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-kimy-muted">Categoría / tamaño</dt>
                            <dd class="mt-1 font-semibold text-kimy-ink">{{ $package->category?->name ?? 'Sin categoría' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-kimy-muted">Destinatario</dt>
                            <dd class="mt-1 font-semibold text-kimy-ink">{{ $package->recipient_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-kimy-muted">Celular</dt>
                            <dd class="mt-1 font-mono text-sm font-semibold text-kimy-ink">{{ $package->recipient_phone }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-kimy-muted">Remitente</dt>
                            <dd class="mt-1 font-semibold text-kimy-ink">{{ $package->sender_name }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-medium text-kimy-muted">Descripción</dt>
                            <dd class="mt-1 text-sm text-kimy-ink">{{ $package->description ?: 'Sin descripción' }}</dd>
                        </div>
                    </dl>

                    <x-package-pickup-payment-summary :package="$package" :storage-amount="$storageAmount" />

                    @if ($package->status === \App\Enums\PackageStatus::ReadyForPickup && $package->payment_status !== \App\Enums\PackagePaymentStatus::Pending)
                        @can('deliver', $package)
                            <form method="POST" action="{{ route('packages.deliver', $package) }}">
                                @csrf
                                <button type="submit" class="kimy-btn-primary min-h-[3.25rem] w-full text-base">CONFIRMAR ENTREGA</button>
                            </form>
                        @endcan
                    @endif
                @else
                    <x-empty-state title="Paquete no encontrado" description="Revisa el código de seguimiento e inténtalo nuevamente." />
                @endif

                <a href="{{ route('pickup.scanner') }}" class="kimy-btn-secondary mt-6 min-h-[2.875rem] w-full">Volver al escáner</a>
            </section>
        </div>
    </div>
</x-app-layout>
