<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="bg-slate-950">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-950 font-sans text-slate-100 antialiased">
        <div class="min-h-screen bg-slate-950">
            <livewire:layout.navigation />

            <!-- Page Heading -->
            @if (isset($header))
                <header class="relative overflow-hidden border-b border-slate-800 bg-slate-950">
                    <div class="pointer-events-none absolute inset-x-0 -top-28 h-56 bg-gradient-to-b from-indigo-600/20 via-violet-600/10 to-transparent blur-3xl"></div>
                    <div class="relative mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
