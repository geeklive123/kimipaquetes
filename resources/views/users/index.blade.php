<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Usuarios" :subtitle="'Gestiona el acceso del equipo de ' . Auth::user()->company->name . '.'">
            <x-slot name="actions">
                <a href="{{ route('users.create') }}" class="kimy-btn-primary">
                    <span aria-hidden="true">+</span> Nuevo usuario
                </a>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <x-alert type="success">{{ session('status') }}</x-alert>
            @endif

            @if ($errors->any())
                <x-alert type="error">{{ $errors->first() }}</x-alert>
            @endif

            <section class="kimy-card overflow-hidden">
                @if ($users->isEmpty())
                    <div class="p-6">
                        <x-empty-state title="No hay usuarios disponibles." description="Crea una cuenta para un integrante de tu equipo.">
                            <x-slot name="action">
                                <a href="{{ route('users.create') }}" class="kimy-btn-primary">Nuevo usuario</a>
                            </x-slot>
                        </x-empty-state>
                    </div>
                @else
                    <div class="divide-y divide-kimy-border md:hidden">
                        @foreach ($users as $managedUser)
                            <article class="space-y-4 p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="truncate font-semibold text-kimy-ink">{{ $managedUser->name }}</p>
                                        <p class="truncate text-sm text-kimy-muted">{{ $managedUser->email }}</p>
                                    </div>
                                    <span @class(['inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset', 'bg-emerald-50 text-emerald-800 ring-emerald-200' => $managedUser->active, 'bg-slate-100 text-slate-700 ring-slate-200' => ! $managedUser->active])>
                                        {{ $managedUser->active ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between gap-4 border-t border-kimy-border pt-3">
                                    <span class="rounded-full bg-kimy-primary-soft px-2.5 py-1 text-xs font-semibold text-kimy-primary ring-1 ring-inset ring-kimy-primary-border">{{ $managedUser->role->label() }}</span>
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('users.edit', $managedUser) }}" class="text-sm font-semibold text-kimy-primary hover:text-kimy-secondary">Editar</a>
                                        <form method="POST" action="{{ route('users.status.update', $managedUser) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="text-sm font-semibold text-kimy-muted hover:text-kimy-ink">{{ $managedUser->active ? 'Desactivar' : 'Activar' }}</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="hidden overflow-x-auto md:block">
                        <table class="kimy-table">
                            <thead>
                                <tr>
                                    @foreach (['Nombre', 'Correo electrónico', 'Rol', 'Estado', 'Acciones'] as $heading)
                                        <th class="kimy-th">{{ $heading }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-kimy-border bg-kimy-surface">
                                @foreach ($users as $managedUser)
                                    <tr class="transition hover:bg-kimy-surface-muted/50">
                                        <td class="kimy-td font-semibold">{{ $managedUser->name }}</td>
                                        <td class="kimy-td text-kimy-muted">{{ $managedUser->email }}</td>
                                        <td class="kimy-td"><span class="rounded-full bg-kimy-primary-soft px-2.5 py-1 text-xs font-semibold text-kimy-primary ring-1 ring-inset ring-kimy-primary-border">{{ $managedUser->role->label() }}</span></td>
                                        <td class="kimy-td">
                                            <span @class(['inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset', 'bg-emerald-50 text-emerald-800 ring-emerald-200' => $managedUser->active, 'bg-slate-100 text-slate-700 ring-slate-200' => ! $managedUser->active])>
                                                {{ $managedUser->active ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </td>
                                        <td class="kimy-td">
                                            <div class="flex items-center gap-4">
                                                <a href="{{ route('users.edit', $managedUser) }}" class="font-semibold text-kimy-primary hover:text-kimy-secondary">Editar</a>
                                                <form method="POST" action="{{ route('users.status.update', $managedUser) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="font-semibold text-kimy-muted hover:text-kimy-ink">{{ $managedUser->active ? 'Desactivar' : 'Activar' }}</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
