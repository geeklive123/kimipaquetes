<x-guest-layout>
    <div class="mb-5 text-sm leading-6 text-kimy-muted">
        Esta es un área segura de la aplicación. Confirma tu contraseña antes de continuar.
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="password" value="Contraseña" />
            <x-text-input id="password" class="mt-1.5" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex justify-end">
            <x-primary-button class="w-full sm:w-auto">
                Confirmar
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
