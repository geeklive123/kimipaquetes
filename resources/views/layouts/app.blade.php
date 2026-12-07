<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', config('kimy.system_name')) }}</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-kimy-bg font-sans text-kimy-ink antialiased">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen">
            @include('layouts.navigation')

            <div class="lg:pl-64">
                <header class="sticky top-0 z-20 border-b border-kimy-border bg-kimy-surface/95 backdrop-blur">
                    <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                        <div class="flex min-w-0 items-center gap-3">
                            <button type="button" @click="sidebarOpen = true" class="inline-flex min-h-[2.5rem] min-w-[2.5rem] items-center justify-center rounded-xl border border-kimy-border bg-kimy-surface text-kimy-ink transition hover:bg-kimy-surface-muted focus:outline-none focus:ring-2 focus:ring-kimy-secondary lg:hidden" aria-label="Abrir menú">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16" /></svg>
                            </button>
                            <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5 lg:hidden" aria-label="{{ config('kimy.system_name') }}">
                                <x-application-logo variant="icon" />
                                <span class="truncate text-base font-extrabold tracking-tight text-kimy-primary">{{ config('kimy.system_name') }}</span>
                            </a>
                        </div>

                        <div class="flex items-center gap-3">
                            <x-dropdown align="right" width="56">
                                <x-slot name="trigger">
                                    <button type="button" class="flex items-center gap-3 rounded-xl border border-transparent px-2.5 py-1.5 text-left transition hover:border-kimy-border hover:bg-kimy-surface-muted focus:outline-none focus:ring-2 focus:ring-kimy-secondary">
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-kimy-primary-soft text-sm font-bold text-kimy-primary">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                                        <span class="hidden min-w-0 sm:block">
                                            <span class="block max-w-44 truncate text-sm font-semibold text-kimy-ink">{{ Auth::user()->name }}</span>
                                            <span class="block text-xs text-kimy-muted">{{ Auth::user()->role->label() }}</span>
                                        </span>
                                        <svg class="hidden h-4 w-4 text-kimy-muted sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7" /></svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <div class="border-b border-kimy-border px-4 py-3">
                                        <p class="truncate text-sm font-semibold text-kimy-ink">{{ Auth::user()->name }}</p>
                                        <p class="truncate text-xs text-kimy-muted">{{ Auth::user()->email }}</p>
                                    </div>
                                    <a href="{{ route('profile.edit') }}" class="block w-full px-4 py-2.5 text-left text-sm font-medium text-kimy-ink transition hover:bg-kimy-surface-muted hover:text-kimy-primary">Mi perfil</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full px-4 py-2.5 text-left text-sm font-medium text-rose-700 transition hover:bg-rose-50">Cerrar sesión</button>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                </header>

                @isset($header)
                    <div class="border-b border-kimy-border bg-kimy-surface">
                        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">{{ $header }}</div>
                    </div>
                @endisset

                <main class="min-w-0">{{ $slot }}</main>
            </div>
        </div>
    </body>
</html>
