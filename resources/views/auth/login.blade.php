<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-50">
        <div class="w-full sm:max-w-4xl mt-6 flex overflow-hidden bg-white shadow-2xl shadow-black/100 rounded-2xl border border-gray-100">
            
            <!-- Section Gauche : Le Visuel / Logo -->
            <div class="hidden md:flex md:w-1/2 bg-gradient-to-br from-[#0054A6] to-[#003d7a] p-12 text-white flex-col justify-center items-center text-center">
               <img src="{{ asset('images/log4.png') }}" alt="ArchivaTrust Logo" class="w-24 h-auto mb-4 object-contain">

                <h2 class="text-3xl font-bold mb-4">ArchivaTrust</h2>
                <p class="text-blue-100 italic">"Sécuriser la mémoire • Renforcer l’impact"</p>
                <div class="mt-8 w-16 h-1 bg-[#4CAF50] rounded"></div>
            </div>

            <!-- Section Droite : Le Formulaire -->
            <div class="w-full md:w-1/2 p-8 sm:p-12">
                <div class="mb-8 md:hidden flex justify-center">
                    <!-- <img src="{{ asset('images/log.png') }}" alt="Logo" class="h-12"> -->
                </div>

                <h1 class="text-2xl font-bold text-gray-800 mb-2">Connexion</h1>
                <p class="text-gray-500 mb-8 text-sm">Veuillez entrer vos accès pour continuer.</p>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div>
                        <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-semibold" />
                        <x-text-input id="email" class="block mt-1 w-full border-gray-300 focus:border-[#0054A6] focus:ring-[#0054A6] rounded-lg" 
                                      type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="mt-6">
                        <div class="flex justify-between items-center">
                            <x-input-label for="password" :value="__('Mot de passe')" class="text-gray-700 font-semibold" />
                            @if (Route::has('password.request'))
                                <a class="text-xs text-[#0054A6] hover:underline" href="{{ route('password.request') }}">
                                    {{ __('Oublié ?') }}
                                </a>
                            @endif
                        </div>
                        <x-text-input id="password" class="block mt-1 w-full border-gray-300 focus:border-[#0054A6] focus:ring-[#0054A6] rounded-lg"
                                        type="password"
                                        name="password"
                                        required autocomplete="current-password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me -->
                    <div class="block mt-6">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#0054A6] shadow-sm focus:ring-[#4CAF50]" name="remember">
                            <span class="ms-2 text-sm text-gray-600">{{ __('Se souvenir de moi') }}</span>
                        </label>
                    </div>

                    <div class="mt-8">
                        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-[#0054A6] hover:bg-[#003d7a] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#4CAF50] transition duration-150 ease-in-out">
                            {{ __('SE CONNECTER') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
