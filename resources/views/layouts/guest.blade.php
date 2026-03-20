<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-archiva-dark antialiased bg-archiva-soft">
        <div class="relative min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(0,87,164,0.25),_transparent_55%),radial-gradient(circle_at_bottom,_rgba(82,184,72,0.22),_transparent_60%)]"></div>
            <div class="absolute inset-0 z-0 flex items-center justify-center text-7xl font-black text-archiva-blue opacity-10 select-none tracking-widest">
                ArchivaTrust
            </div>

            <div class="relative z-10 text-center mb-4">
                <a href="/" class="inline-flex items-center gap-3">
                    <div class="w-12 h-12 bg-archiva-blue text-white rounded-full flex items-center justify-center font-bold text-xl">A</div>
                    <div class="text-2xl font-bold text-archiva-dark">ArchivaTrust</div>
                </a>
            </div>

            <div class="relative z-10 w-full sm:max-w-md mt-6 px-6 py-4 bg-white/95 border border-archiva-blue/30 shadow-lg overflow-hidden sm:rounded-xl backdrop-blur">
                {{-- allow use with @extends and components --}}
                @yield('content')
                {{ $slot ?? '' }}
            </div>
        </div>
    </body>
</html>
