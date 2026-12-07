<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Nuevo usuario" :subtitle="'Crea una cuenta para el equipo de ' . config('kimy.company.name') . '.'">
            <x-slot name="actions">
                <a href="{{ route('users.index') }}" class="kimy-btn-secondary">Volver al listado</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('users.store') }}" class="kimy-card space-y-6 border-t-4 border-t-kimy-primary p-5 sm:p-6">
                @csrf
                @include('users._form', ['managedUser' => null])
                <div class="flex justify-end border-t border-kimy-border pt-6">
                    <x-primary-button class="w-full sm:w-auto">Crear usuario</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
