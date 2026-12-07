<x-guest-layout>
    <div class="pb-6">
        <p class="text-xs font-bold uppercase tracking-wider text-kimy-secondary">Acceso al sistema</p>
        <h1 class="pt-1 text-2xl font-bold tracking-tight text-kimy-ink">Iniciar sesión</h1>
        <p class="pt-1.5 text-sm leading-6 text-kimy-muted">Ingresa tus credenciales para gestionar paquetes y entregas.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ submitting: false }" @submit="submitting = true" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="email" value="Correo electrónico" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="usuario@example.test" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div x-data="{ showPassword: false }">
            <div class="flex items-center justify-between gap-4">
                <x-input-label for="password" value="Contraseña" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-semibold text-kimy-secondary transition hover:text-kimy-primary" href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                @endif
            </div>
            <div class="relative mt-1.5">
                <x-text-input id="password" class="block w-full pr-11" ::type="showPassword ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" />
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    :aria-pressed="showPassword.toString()"
                    :aria-label="showPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                    class="absolute inset-y-0 right-0 flex items-center px-3 text-kimy-muted transition hover:text-kimy-primary focus:outline-none focus:ring-2 focus:ring-kimy-secondary rounded-r-xl"
                >
                    <svg x-show="!showPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <svg x-cloak x-show="showPassword" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 3l18 18M10.58 10.58a2 2 0 0 0 2.83 2.83M9.88 5.09A9.77 9.77 0 0 1 12 4.88c6 0 9.75 7.12 9.75 7.12a17.64 17.64 0 0 1-3.16 4.19M6.61 6.61A17.24 17.24 0 0 0 2.25 12s3.75 7.12 9.75 7.12a9.7 9.7 0 0 0 4.3-.98" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="flex w-fit cursor-pointer items-center gap-2.5 text-sm text-kimy-muted">
            <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-kimy-border text-kimy-primary shadow-sm focus:ring-kimy-secondary" name="remember">
            <span>Mantener sesión iniciada</span>
        </label>

        <x-primary-button class="w-full justify-center py-3" ::disabled="submitting">
            <span x-show="!submitting">Ingresar</span>
            <span x-cloak x-show="submitting">Ingresando...</span>
        </x-primary-button>
    </form>
</x-guest-layout>
