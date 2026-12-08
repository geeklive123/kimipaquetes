<x-app-layout>
    <div class="py-8 sm:py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <section class="kimy-card overflow-hidden">
                <div class="border-b border-emerald-200 bg-emerald-50/70 px-5 py-7 text-center sm:px-8">
                    <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-600 text-white shadow-kimy-md">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7" /></svg>
                    </span>
                    <h1 class="mt-4 text-2xl font-bold tracking-tight text-kimy-ink">{{ session('status', 'Paquete registrado correctamente') }}</h1>
                    <p class="mt-1.5 text-sm text-kimy-muted">Comparte este QR con la persona que recogerá el paquete.</p>
                </div>

                <div class="grid gap-8 p-5 sm:p-8 md:grid-cols-[minmax(0,1fr)_18rem]">
                    <div>
                        <div class="border-b border-kimy-border pb-6">
                            <p class="text-xs font-semibold uppercase tracking-wider text-kimy-muted">Código de seguimiento</p>
                            <p class="mt-1.5 font-mono text-2xl font-extrabold text-kimy-primary sm:text-3xl">{{ $package->tracking_code }}</p>
                            <div class="mt-3"><x-package-status-badge :status="$package->status" /></div>
                        </div>

                        <dl class="grid grid-cols-1 gap-5 py-6 sm:grid-cols-2">
                            <div><dt class="text-xs font-medium text-kimy-muted">Remitente</dt><dd class="mt-1 font-semibold text-kimy-ink">{{ $package->sender_name }}</dd></div>
                            <div><dt class="text-xs font-medium text-kimy-muted">Destinatario</dt><dd class="mt-1 font-semibold text-kimy-ink">{{ $package->recipient_name }}</dd></div>
                            <div><dt class="text-xs font-medium text-kimy-muted">Fecha</dt><dd class="mt-1 font-semibold text-kimy-ink">{{ $package->received_at?->format('d/m/Y H:i') }}</dd></div>
                            <div><dt class="text-xs font-medium text-kimy-muted">Estado</dt><dd class="mt-1 font-semibold text-kimy-ink">{{ $package->status->label() }}</dd></div>
                            <div><dt class="text-xs font-medium text-kimy-muted">Categoría</dt><dd class="mt-1 font-semibold text-kimy-ink">{{ $package->category?->name ?? 'Sin categoría' }}</dd></div>
                            <div><dt class="text-xs font-medium text-kimy-muted">Ubicación</dt><dd class="mt-1 font-mono font-bold text-kimy-ink">{{ $package->storage_code }}</dd></div>
                            <div><dt class="text-xs font-medium text-kimy-muted">Total actual</dt><dd class="mt-1 font-extrabold text-kimy-primary">Bs {{ $storageAmount['totalAmount'] }}</dd></div>
                        </dl>
                    </div>

                    <div class="flex flex-col items-center justify-center rounded-2xl border border-kimy-primary-border bg-[#F9F5FC] p-4 text-center sm:p-5">
                        @if ($pickupQrDataUri)
                            <div class="w-full max-w-[17rem] overflow-hidden rounded-2xl border border-kimy-border bg-white p-3 shadow-kimy-sm">
                                <img src="{{ $pickupQrDataUri }}" alt="Código QR para recoger el paquete {{ $package->tracking_code }}" class="mx-auto h-auto w-full object-contain">
                            </div>
                            <p class="mt-3 text-xs leading-5 text-kimy-muted">El operador verificará los datos antes de confirmar la entrega.</p>
                        @else
                            <p class="text-sm font-semibold text-kimy-ink">El QR solo se muestra al generarlo.</p>
                            <p class="mt-2 text-xs leading-5 text-kimy-muted">Puedes generar uno nuevo desde el detalle del paquete.</p>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 border-t border-kimy-border p-5 sm:grid-cols-2 sm:p-8">
                    <a href="{{ route('packages.create', ['package_from' => $package->ulid]) }}" class="kimy-btn-primary py-3">Registrar otro paquete</a>
                    <a href="{{ route('packages.create', ['recipient_from' => $package->ulid]) }}" class="kimy-btn-secondary py-3">Registrar otro para el mismo cliente</a>
                    @if ($hasShareablePickupQr)
                        <button
                            type="button"
                            data-share-pickup-qr
                            data-company-name="{{ config('kimy.company.name') }}"
                            data-download-url="{{ route('packages.pickup-qr.download', $package) }}"
                            data-filename="qr-{{ $package->tracking_code }}.png"
                            data-whatsapp-url="{{ $whatsAppPickupShareUrl }}"
                            class="kimy-btn bg-emerald-600 py-3 text-white shadow-kimy-sm hover:bg-emerald-700 focus:ring-emerald-500 disabled:cursor-wait disabled:opacity-60"
                        >Compartir QR por WhatsApp</button>
                        <a href="{{ route('packages.pickup-qr.download', $package) }}" class="kimy-btn-secondary py-3">Descargar QR</a>
                    @endif
                    <a href="{{ route('packages.show', $package) }}" class="kimy-btn-secondary py-3">Ver paquete</a>
                </div>

                @if ($hasShareablePickupQr)
                    <div class="border-t border-kimy-border px-5 pb-5 pt-4 sm:px-8 sm:pb-8">
                        <p class="text-xs text-kimy-muted">Selecciona WhatsApp para compartir el PNG. Si no está disponible, adjunta la imagen descargada al chat.</p>
                        <div data-pickup-qr-share-status class="mt-3 hidden rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-900" role="status" aria-live="polite"></div>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
