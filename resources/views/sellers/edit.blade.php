<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Editar vendedor" :subtitle="'Actualiza los datos comerciales y de contacto de ' . $seller->name . '.'">
            <x-slot name="actions">
                <a href="{{ route('sellers.index') }}" class="kimy-btn-secondary">Volver al listado</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <x-alert type="success">{{ session('status') }}</x-alert>
            @endif
            <form method="POST" action="{{ route('sellers.update', $seller) }}" class="kimy-card p-5 sm:p-7">
                @include('sellers._form', ['returnTo' => null])
            </form>
        </div>
    </div>
</x-app-layout>
