<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Editar categoría" :subtitle="$category->name">
            <x-slot name="actions">
                <a href="{{ route('package-categories.index') }}" class="kimy-btn-secondary">Volver a categorías</a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <x-alert type="success">{{ session('status') }}</x-alert>
            @endif
            <form method="POST" action="{{ route('package-categories.update', $category) }}" class="kimy-card p-5 sm:p-7">
                @include('package-categories._form')
            </form>
        </div>
    </div>
</x-app-layout>
