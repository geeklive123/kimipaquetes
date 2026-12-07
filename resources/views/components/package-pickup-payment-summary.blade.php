@props(['package', 'storageAmount'])

@php
    $isPaid = $package->payment_status === \App\Enums\PackagePaymentStatus::Paid;
    $isPending = $package->payment_status === \App\Enums\PackagePaymentStatus::Pending;
    $containerClasses = $isPaid
        ? 'border-emerald-200 bg-emerald-50/70'
        : ($isPending ? 'border-rose-200 bg-rose-50/70' : 'border-kimy-border bg-kimy-surface-muted');
@endphp

<section class="mb-6 rounded-2xl border p-5 {{ $containerClasses }}">
    <dl class="mb-4 grid gap-3 sm:grid-cols-2">
        <div>
            <dt class="text-xs font-semibold uppercase tracking-wide text-kimy-muted">FECHA DE REGISTRO</dt>
            <dd class="mt-0.5 font-bold text-kimy-ink">{{ $package->received_at?->format('d/m/Y H:i') ?? 'Sin registrar' }}</dd>
        </div>
        @if ($package->delivered_at)
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wide text-kimy-muted">FECHA DE RECOJO / ENTREGA</dt>
                <dd class="mt-0.5 font-bold text-kimy-ink">{{ $package->delivered_at->format('d/m/Y H:i') }}</dd>
            </div>
        @endif
    </dl>

    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm font-semibold text-kimy-muted">Tiempo almacenado</p>
        <p class="text-xl font-black text-kimy-ink">{{ $storageAmount['daysStored'] }} {{ $storageAmount['daysStored'] === 1 ? 'día' : 'días' }}</p>
    </div>

    @if ($isPending)
        <div class="mt-4 border-t border-rose-200 pt-4">
            <p class="text-xs font-bold uppercase tracking-wider text-rose-800">POR PAGAR</p>
            <dl class="mt-3 grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-rose-700">Precio base</dt>
                    <dd class="font-bold text-rose-950">Bs {{ $storageAmount['baseAmount'] }}</dd>
                </div>
                <div>
                    <dt class="text-rose-700">Recargo de almacenaje</dt>
                    <dd class="font-bold text-rose-950">Bs {{ $storageAmount['surchargeAmount'] }}</dd>
                </div>
            </dl>
            <div class="mt-4 rounded-xl border border-rose-200 bg-white/85 p-4">
                <p class="text-xs font-bold uppercase tracking-wider text-rose-700">TOTAL A COBRAR</p>
                <p class="mt-1 text-3xl font-black text-rose-900">Bs {{ $storageAmount['totalAmount'] }}</p>
            </div>
            <p class="mt-3 text-sm text-rose-800">Este paquete tiene almacenaje pendiente de pago.</p>
            @can('markPaid', $package)
                <form method="POST" action="{{ route('packages.payment.store', $package) }}" class="mt-4">
                    @csrf
                    <button type="submit" class="kimy-btn min-h-[2.875rem] w-full bg-emerald-700 text-white shadow-kimy-sm hover:bg-emerald-800 focus:ring-emerald-600 sm:w-auto">
                        MARCAR COMO PAGADO
                    </button>
                </form>
            @endcan
        </div>
    @elseif ($isPaid)
        <div class="mt-4 border-t border-emerald-200 pt-4">
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-800">PAGADO</p>
            <dl class="mt-3 grid grid-cols-1 gap-3 text-sm sm:grid-cols-3">
                <div>
                    <dt class="text-emerald-700">Pagado</dt>
                    <dd class="font-black text-emerald-950">Bs {{ $package->paid_amount }}</dd>
                </div>
                <div>
                    <dt class="text-emerald-700">Fecha</dt>
                    <dd class="font-semibold text-emerald-950">{{ $package->paid_at?->format('d/m/Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-emerald-700">Registrado por</dt>
                    <dd class="font-semibold text-emerald-950">{{ $package->paidBy?->name ?? 'Usuario no disponible' }}</dd>
                </div>
            </dl>
        </div>
    @else
        <div class="mt-4 border-t border-kimy-border pt-4">
            <p class="text-xs font-bold uppercase tracking-wider text-kimy-muted">SIN SEGUIMIENTO HISTÓRICO</p>
            <p class="mt-1 text-sm text-kimy-muted">Este registro no genera deuda ni se incluye como pago.</p>
        </div>
    @endif
</section>
