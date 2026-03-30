<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Archives') - {{ config('app.name', 'Archives Documentaires') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Icons -->
        <script src="https://unpkg.com/@phosphor-icons/web"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-archiva-gray text-archiva-dark">
        <div class="min-h-screen flex flex-col bg-[radial-gradient(circle_at_top,_rgba(0,87,164,0.18),_transparent_40%)_0_0_0_0,_radial-gradient(circle_at_bottom,_rgba(82,184,72,0.18),_transparent_55%)_0_0_0_0]">
            <!-- Navigation -->
            @include('layouts.navigation')

            <!-- Contenu principal -->
            <main class="flex-1">
                <!-- Alertes et messages -->
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                    <x-alert />
                </div>

                <!-- Contenu de la page -->
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
                    @yield('content')
                    {{ $slot ?? '' }}
                </div>
            </main>

            <!-- Footer -->
            @include('layouts.footer')
        </div>
    </body>
</html>

