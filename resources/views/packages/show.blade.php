<x-app-layout>
    <x-slot name="header">
        <x-page-header :title="$package->tracking_code" subtitle="Detalle operativo, estado de pago, QR y acciones del paquete.">
            <x-slot name="actions">
                @can('update', $package)
                    <a href="{{ route('packages.edit', $package) }}" class="kimy-btn-secondary">Editar paquete</a>
                @endcan
                <a href="{{ route('packages.index') }}" class="kimy-btn-secondary">Volver al listado</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <x-alert type="success">{{ session('status') }}</x-alert>
            @endif
            <x-input-error :messages="$errors->get('package')" />
            <x-input-error :messages="$errors->get('pickup_qr')" />
            <x-input-error :messages="$errors->get('reason')" />
            <x-input-error :messages="$errors->get('payment')" />

            <section class="kimy-card border-l-4 border-l-kimy-primary p-5 sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-kimy-muted">Código de seguimiento</p>
                        <p class="mt-1.5 font-mono text-2xl font-extrabold text-kimy-primary sm:text-3xl">{{ $package->tracking_code }}</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 sm:flex-col sm:items-end">
                        <x-package-status-badge :status="$package->status" />
                        <x-package-payment-status-badge :status="$package->payment_status" />
                    </div>
                </div>

                <dl class="mt-6 grid grid-cols-1 gap-5 border-t border-kimy-border pt-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-kimy-muted">Registrado</dt>
                        <dd class="mt-1 text-sm font-semibold text-kimy-ink">{{ $package->received_at?->format('d/m/Y H:i') ?? 'Sin registrar' }}</dd>
                    </div>
                    @if ($package->ready_at)
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-kimy-muted">Listo para recoger</dt>
                            <dd class="mt-1 text-sm font-semibold text-kimy-ink">{{ $package->ready_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    @endif
                    @if ($package->delivered_at)
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-kimy-muted">Entregado / Recogido</dt>
                            <dd class="mt-1 text-sm font-semibold text-kimy-ink">{{ $package->delivered_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    @endif
                    @if ($package->cancelled_at)
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-kimy-muted">Anulado</dt>
                            <dd class="mt-1 text-sm font-semibold text-kimy-ink">{{ $package->cancelled_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-kimy-muted">Recibido por</dt>
                        <dd class="mt-1 text-sm font-semibold text-kimy-ink">{{ $package->receivedBy?->name ?? 'Sin registrar' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-kimy-muted">Sucursal</dt>
                        <dd class="mt-1 text-sm font-semibold text-kimy-ink">{{ $package->branch?->name ?? 'Sin registrar' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-kimy-muted">Categoría de bolsa</dt>
                        <dd class="mt-1 flex items-center gap-2 text-sm font-semibold text-kimy-ink">
                            <x-package-bag-illustration :visual-key="$package->category?->visual_key" size="xs" class="shrink-0" />
                            <span>{{ $package->category?->name ?? 'Sin categoría' }}</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wide text-kimy-muted">Código / ubicación</dt>
                        <dd class="mt-1 font-mono text-sm font-bold text-kimy-ink">{{ $package->storage_code ?? 'Sin registrar' }}</dd>
                    </div>
                </dl>

                @php
                    $isPaid = $package->payment_status === \App\Enums\PackagePaymentStatus::Paid;
                    $isPending = $package->payment_status === \App\Enums\PackagePaymentStatus::Pending;
                    $paymentBoxClasses = $isPaid
                        ? 'border-emerald-200 bg-emerald-50/70'
                        : ($isPending ? 'border-rose-200 bg-rose-50/70' : 'border-kimy-border bg-kimy-surface-muted');
                @endphp
                <div class="mt-6 rounded-2xl border p-5 {{ $paymentBoxClasses }}">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-kimy-muted">Estado de pago</p>
                            <div class="mt-2"><x-package-payment-status-badge :status="$package->payment_status" /></div>
                        </div>
                        @if ($isPending)
                            <div class="sm:text-right">
                                <p class="text-xs font-semibold uppercase tracking-wide text-rose-700">Total pendiente actual</p>
                                <p class="text-2xl font-black text-rose-900">Bs {{ $storageAmount['totalAmount'] }}</p>
                            </div>
                        @elseif ($isPaid)
                            <div class="sm:text-right">
                                <p class="text-xs font-semibold uppercase tracking-wide text-emerald-700">Monto pagado</p>
                                <p class="text-2xl font-black text-emerald-900">Bs {{ $package->paid_amount }}</p>
                                <p class="mt-0.5 text-xs text-emerald-800">{{ $package->paid_at?->format('d/m/Y H:i') }} · {{ $package->paidBy?->name ?? 'Usuario no disponible' }}</p>
                            </div>
                        @else
                            <p class="max-w-md text-sm text-kimy-muted">Este registro histórico no genera deuda ni se incluye como pago.</p>
                        @endif
                    </div>
                    @if ($isPending)
                        @can('markPaid', $package)
                            <form method="POST" action="{{ route('packages.payment.store', $package) }}" class="mt-4">
                                @csrf
                                <button type="submit" class="kimy-btn min-h-[2.875rem] w-full bg-emerald-700 text-white shadow-kimy-sm hover:bg-emerald-800 focus:ring-emerald-600 sm:w-auto">
                                    MARCAR COMO PAGADO
                                </button>
                            </form>
                        @endcan
                    @endif
                </div>

                @if ($package->status === \App\Enums\PackageStatus::Cancelled)
                    <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
                        <p class="font-bold">Paquete anulado</p>
                        <p class="mt-1"><span class="font-semibold">Motivo:</span> {{ $package->cancellation_reason ?: 'Sin motivo registrado' }}</p>
                        <p class="mt-1 text-xs text-rose-700">{{ $package->cancelled_at?->format('d/m/Y H:i') }} · {{ $package->cancelledBy?->name ?? 'Usuario no disponible' }}</p>
                    </div>
                @endif

                @if ($package->status === \App\Enums\PackageStatus::ReadyForPickup)
                    @if ($isPending)
                        <div class="mt-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-900">
                            Este paquete tiene almacenaje pendiente de pago.
                        </div>
                    @else
                        @can('deliver', $package)
                            <form method="POST" action="{{ route('packages.deliver', $package) }}" class="mt-6 border-t border-kimy-border pt-5">
                                @csrf
                                <button type="submit" class="kimy-btn-primary min-h-[2.875rem] w-full sm:w-auto">CONFIRMAR ENTREGA</button>
                            </form>
                        @endcan
                    @endif
                @endif

                @if (! in_array($package->status, [\App\Enums\PackageStatus::Delivered, \App\Enums\PackageStatus::Cancelled], true))
                    @can('generatePickupToken', $package)
                        <form method="POST" action="{{ route('packages.regenerate-qr', $package) }}" class="mt-6 border-t border-kimy-border pt-5">
                            @csrf
                            <button type="submit" class="kimy-btn-primary w-full sm:w-auto">Regenerar QR</button>
                            <p class="mt-2 text-xs text-kimy-muted">El código anterior dejará de funcionar inmediatamente.</p>
                        </form>
                    @endcan
                @endif

                <div class="mt-6 flex flex-col gap-3 border-t border-kimy-border pt-5 sm:flex-row sm:flex-wrap">
                    @can('update', $package)
                        <a href="{{ route('packages.edit', $package) }}" class="kimy-btn-secondary">Editar paquete</a>
                    @endcan
                    @if ($package->status !== \App\Enums\PackageStatus::Cancelled && $hasShareablePickupQr && $package->status !== \App\Enums\PackageStatus::Delivered)
                        @can('sharePickupQr', $package)
                            <a href="{{ route('packages.pickup-qr.download', $package) }}" class="kimy-btn-secondary">Descargar QR</a>
                            <button
                                type="button"
                                data-share-pickup-qr
                                data-company-name="{{ config('kimy.company.name') }}"
                                data-download-url="{{ route('packages.pickup-qr.download', $package) }}"
                                data-filename="qr-{{ $package->tracking_code }}.png"
                                data-whatsapp-url="{{ $whatsAppPickupShareUrl }}"
                                class="kimy-btn bg-emerald-600 text-white shadow-kimy-sm hover:bg-emerald-700 focus:ring-emerald-500 disabled:cursor-wait disabled:opacity-60"
                            >Compartir por WhatsApp</button>
                        @endcan
                    @endif
                </div>

                @if ($hasShareablePickupQr)
                    @can('sharePickupQr', $package)
                        <p class="mt-2 text-xs text-kimy-muted">En dispositivos compatibles se compartirá el archivo PNG. Si WhatsApp se abre como respaldo, adjunta manualmente la imagen descargada.</p>
                        <div data-pickup-qr-share-status class="mt-3 hidden rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-900" role="status" aria-live="polite"></div>
                    @endcan
                @endif

                @can('cancel', $package)
                    <details class="mt-6 rounded-2xl border border-rose-200 bg-rose-50/70 p-4">
                        <summary class="cursor-pointer text-sm font-bold text-rose-800">Anular paquete</summary>
                        <div class="mt-3 text-sm text-rose-800">Esta acción impide la entrega, invalida el QR activo y conserva el paquete para auditoría.</div>
                        <form method="POST" action="{{ route('packages.cancel', $package) }}" class="mt-4 space-y-3" onsubmit="return confirm('¿Confirmas que deseas anular este paquete? Esta acción no se puede deshacer.');">
                            @csrf
                            <div>
                                <x-input-label for="reason" value="Motivo de anulación" />
                                <x-textarea-input id="reason" name="reason" rows="3" maxlength="1000" class="mt-1.5 border-rose-300 focus:border-rose-500 focus:ring-rose-500/25" required>{{ old('reason') }}</x-textarea-input>
                            </div>
                            <button type="submit" class="kimy-btn-danger w-full sm:w-auto">Confirmar anulación</button>
                        </form>
                    </details>
                @endcan
            </section>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <section class="kimy-card p-5 sm:p-6">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-kimy-primary">Remitente</h2>
                    <dl class="mt-4 space-y-4">
                        <div>
                            <dt class="text-xs font-medium text-kimy-muted">Nombre</dt>
                            <dd class="mt-1 font-semibold text-kimy-ink">{{ $package->sender_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-kimy-muted">Celular</dt>
                            <dd class="mt-1 font-mono text-sm text-kimy-ink">{{ $package->sender_phone }}</dd>
                        </div>
                        @if ($package->seller)
                            <div>
                                <dt class="text-xs font-medium text-kimy-muted">Vendedor registrado</dt>
                                <dd class="mt-1">
                                    <a href="{{ route('sellers.show', $package->seller) }}" class="text-sm font-semibold text-kimy-primary hover:text-kimy-secondary">Ver ficha de {{ $package->seller->name }}</a>
                                </dd>
                            </div>
                        @endif
                    </dl>
                </section>

                <section class="kimy-card p-5 sm:p-6">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-kimy-secondary">Destinatario</h2>
                    <dl class="mt-4 space-y-4">
                        <div>
                            <dt class="text-xs font-medium text-kimy-muted">Nombre</dt>
                            <dd class="mt-1 font-semibold text-kimy-ink">{{ $package->recipient_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-kimy-muted">Celular</dt>
                            <dd class="mt-1 font-mono text-sm text-kimy-ink">{{ $package->recipient_phone }}</dd>
                        </div>
                    </dl>
                </section>
            </div>

            <section class="kimy-card grid grid-cols-1 gap-6 p-5 sm:p-6 lg:grid-cols-2">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-kimy-muted">Descripción</h2>
                    <p class="mt-2.5 whitespace-pre-line text-sm leading-6 text-kimy-ink">{{ $package->description ?: 'Sin descripción' }}</p>
                </div>
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-kimy-muted">Observaciones</h2>
                    <p class="mt-2.5 whitespace-pre-line text-sm leading-6 text-kimy-ink">{{ $package->notes ?: 'Sin observaciones' }}</p>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
