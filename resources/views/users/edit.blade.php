<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Editar usuario" :subtitle="'Actualiza el acceso de ' . $managedUser->name . '.'">
            <x-slot name="actions">
                <a href="{{ route('users.index') }}" class="kimy-btn-secondary">Volver al listado</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <x-alert type="success">{{ session('status') }}</x-alert>
            @endif
            <form method="POST" action="{{ route('users.update', $managedUser) }}" class="kimy-card space-y-6 border-t-4 border-t-kimy-primary p-5 sm:p-6">
                @csrf
                @method('PUT')
                @include('users._form')
                <div class="flex justify-end border-t border-kimy-border pt-6">
                    <x-primary-button class="w-full sm:w-auto">Guardar cambios</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
