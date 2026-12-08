<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Crear nueva categoría" subtitle="Define el tipo de bolsa, sus tarifas iniciales y las condiciones de almacenaje.">
            <x-slot name="actions">
                <a href="{{ route('package-categories.index') }}" class="kimy-btn-secondary">Volver a categorías</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('package-categories.store') }}" class="kimy-card p-5 sm:p-7">
                @include('package-categories._form', ['category' => new \App\Models\PackageCategory])
            </form>
        </div>
    </div>
</x-app-layout>
