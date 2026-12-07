<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Registrar vendedor" subtitle="Registra los datos de la persona o negocio que dejará paquetes en KIMY.">
            <x-slot name="actions">
                <a href="{{ ($returnTo ?? null) === 'packages.create' ? route('packages.create') : route('sellers.index') }}" class="kimy-btn-secondary">Volver</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('sellers.store') }}" class="kimy-card p-5 sm:p-7">
                @include('sellers._form', ['seller' => new \App\Models\Seller])
            </form>
        </div>
    </div>
</x-app-layout>
