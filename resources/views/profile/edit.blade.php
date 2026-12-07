<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Mi perfil" subtitle="Administra tu información personal y contraseña de acceso." />
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            <x-card padding="p-5 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </x-card>

            <x-card padding="p-5 sm:p-8">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>
