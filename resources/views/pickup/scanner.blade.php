<x-app-layout>
    <x-slot name="header">
        <x-page-header title="ESCANEAR CÓDIGO QR" subtitle="Apunta la cámara al QR del cliente o consulta manualmente por código de seguimiento." />
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-8">
            <section data-qr-scanner class="kimy-card overflow-hidden">
                <div class="relative aspect-[4/3] w-full overflow-hidden bg-kimy-ink sm:aspect-video">
                    <video data-scanner-video class="h-full w-full object-cover" muted playsinline></video>
                    <div class="pointer-events-none absolute inset-0 flex items-center justify-center">
                        <div class="h-52 w-52 rounded-3xl border-4 border-white/90 shadow-[0_0_0_999px_rgba(36,27,48,0.42)] sm:h-64 sm:w-64"></div>
                    </div>
                </div>
                <div class="space-y-4 p-5 sm:p-6">
                    <div class="rounded-xl border border-kimy-border bg-kimy-surface-muted/70 px-4 py-2.5 text-center">
                        <p data-scanner-status aria-live="polite" class="text-sm font-medium text-kimy-ink">Preparando cámara…</p>
                    </div>
                    <button data-scanner-start type="button" class="kimy-btn-primary min-h-[3rem] w-full text-base">Iniciar / reintentar cámara</button>
                    <p class="text-center text-xs text-kimy-muted">Escanear un QR consulta el paquete y muestra sus datos; la entrega siempre requiere confirmación manual.</p>
                    <form data-scanner-form method="POST" action="{{ route('pickup.resolve') }}">
                        @csrf
                        <input data-scanner-code type="hidden" name="code">
                    </form>
                </div>
            </section>

            <section class="kimy-card p-5 sm:p-6">
                <h2 class="text-base font-bold text-kimy-ink">Ingresar código manualmente</h2>
                <p class="mt-1 text-sm text-kimy-muted">Consulta el paquete usando su código de seguimiento.</p>
                <form method="POST" action="{{ route('pickup.manual') }}" class="mt-4 flex flex-col gap-3 sm:flex-row">
                    @csrf
                    <label for="tracking_code" class="sr-only">Código de seguimiento</label>
                    <x-text-input id="tracking_code" name="tracking_code" type="text" :value="old('tracking_code')" placeholder="KIM-260904-0001" class="min-h-[3rem] flex-1 font-mono uppercase" required maxlength="15" />
                    <button type="submit" class="kimy-btn-secondary min-h-[3rem] sm:min-w-[10rem]">Buscar paquete</button>
                </form>
                <x-input-error :messages="$errors->get('tracking_code')" />
            </section>
        </div>
    </div>
</x-app-layout>
