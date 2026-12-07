<x-guest-layout>
    <div class="mb-5 text-sm leading-6 text-kimy-muted">
        Antes de comenzar, verifica tu correo electrónico haciendo clic en el enlace que te enviamos. Si no lo recibiste, podemos enviarte otro.
    </div>

    @if (session('status') == 'verification-link-sent')
        <x-alert type="success" class="mb-5">
            Se envió un nuevo enlace de verificación a tu correo electrónico.
        </x-alert>
    @endif

    <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full sm:w-auto">
                Reenviar correo de verificación
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="kimy-btn-secondary w-full sm:w-auto">
                Cerrar sesión
            </button>
        </form>
    </div>
</x-guest-layout>
