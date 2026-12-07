<x-app-layout>
    <div class="py-10 sm:py-14">
        <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
            <section class="kimy-card border-rose-200 p-6 text-center sm:p-8">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-rose-50 text-2xl font-bold text-rose-700 ring-1 ring-rose-200" aria-hidden="true">!</span>
                <h1 class="mt-4 text-2xl font-bold text-kimy-ink">No se puede usar este QR</h1>
                <p class="mt-3 text-base text-kimy-muted">{{ $message }}</p>
                <a href="{{ route('pickup.scanner') }}" class="kimy-btn-primary mt-6 min-h-[2.875rem] w-full">Volver a escanear</a>
            </section>
        </div>
    </div>
</x-app-layout>
