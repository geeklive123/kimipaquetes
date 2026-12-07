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
        <main class="relative flex min-h-screen items-center justify-center overflow-hidden bg-kimy-bg px-4 py-6 sm:px-6 sm:py-10">
            <div class="absolute inset-x-0 top-0 h-1.5 bg-kimy-primary"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-kimy-accent/15" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-kimy-secondary/10" aria-hidden="true"></div>

            <div class="relative w-full max-w-md">
                <div class="flex justify-center pb-5">
                    <a href="/" class="rounded-2xl focus:outline-none focus:ring-2 focus:ring-kimy-secondary" aria-label="{{ config('kimy.company.name') }}">
                        <x-application-logo variant="full" />
                    </a>
                </div>
                <div class="relative overflow-hidden rounded-2xl border border-kimy-border bg-kimy-surface p-6 shadow-kimy-lg sm:p-8">
                    <div class="absolute inset-x-0 top-0 h-1 bg-kimy-primary"></div>
                    {{ $slot }}
                </div>
                <p class="pt-6 text-center text-xs font-medium text-kimy-muted">Acceso exclusivo para personal autorizado</p>
            </div>
        </main>
    </body>
</html>
