<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ArchivaTrust') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class="font-sans text-gray-900 antialiased bg-cover bg-center bg-no-repeat" 
      style="background-image: url('{{ asset('images/log5.png') }}');">
>
        
        <div class="min-h-screen flex flex-col sm:justify-center items-center p-4 sm:p-6 relative overflow-hidden">
            
               <!-- Conteneur Principal (Élargi pour le Split Screen) -->
            <!-- <div class="relative z-10 w-full sm:max-w-4xl bg-gray-50 shadow-2xl rounded-3xl overflow-hidden border border-gray-100 "> -->
                <div class="flex flex-col md:flex-row justify-start ml-[300px]">
                    
                    {{-- Contenu injecté (Le formulaire de login ou autre) --}}
                    @yield('content')
                    {{ $slot ?? '' }}
                    

                  </div>

                     <!-- Footer / Copyright -->
                     <div class="relative z-10 mt-8 text-center">
                     <p class="text-sm text-gray-400">
                    &copy; {{ date('Y') }} ArchivaTrust. Tous droits réservés.
                    </p>
                 </div>
             </div>
    </body>
</html>

