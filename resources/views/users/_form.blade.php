<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div>
        <x-input-label for="name" value="Nombre" />
        <x-text-input id="name" name="name" type="text" class="mt-1.5" :value="old('name', $managedUser?->name)" required autofocus autocomplete="name" />
        <x-input-error :messages="$errors->get('name')" />
    </div>
    <div>
        <x-input-label for="email" value="Correo electrónico" />
        <x-text-input id="email" name="email" type="email" class="mt-1.5" :value="old('email', $managedUser?->email)" required autocomplete="email" />
        <x-input-error :messages="$errors->get('email')" />
    </div>
    <div>
        <x-input-label for="role" value="Rol" />
        <x-select-input id="role" name="role" class="mt-1.5" required>
            @foreach ($roles as $role)
                <option value="{{ $role->value }}" @selected(old('role', $managedUser?->role?->value) === $role->value)>{{ $role->label() }}</option>
            @endforeach
        </x-select-input>
        <x-input-error :messages="$errors->get('role')" />
    </div>
    <div>
        <input type="hidden" name="active" value="0">
        <label class="flex w-full cursor-pointer items-center justify-between gap-4 rounded-xl border border-kimy-border bg-kimy-surface-muted/60 px-4 py-3">
            <span>
                <span class="block text-sm font-semibold text-kimy-ink">Usuario activo</span>
                <span class="block text-xs text-kimy-muted">Puede iniciar sesión y usar el sistema.</span>
            </span>
            <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-kimy-border text-kimy-primary shadow-sm focus:ring-kimy-secondary" @checked((bool) old('active', $managedUser?->active ?? true))>
        </label>
        <x-input-error :messages="$errors->get('active')" />
    </div>
    <div>
        <x-input-label for="password" :value="$managedUser ? 'Nueva contraseña' : 'Contraseña'" />
        <x-text-input id="password" name="password" type="password" class="mt-1.5" :required="! $managedUser" autocomplete="new-password" />
        @if ($managedUser)
            <p class="pt-1.5 text-xs text-kimy-muted">Déjala vacía para conservar la contraseña actual.</p>
        @endif
        <x-input-error :messages="$errors->get('password')" />
    </div>
    <div>
        <x-input-label for="password_confirmation" value="Confirmar contraseña" />
        <x-text-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1.5" :required="! $managedUser" autocomplete="new-password" />
    </div>
</div>
