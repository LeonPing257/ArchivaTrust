<nav x-data="{ open: false }" class="bg-archiva-blue border-b border-archiva-dark shadow-lg text-white">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo & Brand -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 shrink-0">
                    <div class="text-2xl"><img src="{{ asset('images/log4.png') }}" alt="Logo" class="h-12"></div>
                    <div class="hidden sm:block">
                        <p class="text-white font-bold text-lg">{{ config('app.name', 'Archives') }}</p>
                        <p class="text-indigo-100 text-xs">Système d'archivage</p>
                    </div>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="hidden md:flex md:items-center md:space-x-1">
                <a href="{{ route('dashboard') }}" 
                    class="text-indigo-100 hover:text-white px-3 py-2 text-sm font-medium transition flex items-center gap-2 @if(request()->routeIs('dashboard')) bg-indigo-700 text-white @endif">
                    <i class="ph-bold ph-squares-four text-lg"></i>
                    <span class="hidden sm:inline">Dashboard</span>
                </a>
                <a href="{{ route('documents.index') }}" 
                    class="text-indigo-100 hover:text-white px-3 py-2 text-sm font-medium transition flex items-center gap-2 @if(request()->routeIs('documents.*')) bg-indigo-700 text-white @endif">
                     <i class="ph-bold ph-files text-lg"></i> Documents
                </a>
                <a href="{{ route('categories.index') }}" 
                    class="text-indigo-100 hover:text-white px-3 py-2 text-sm font-medium transition flex items-center gap-2 @if(request()->routeIs('categories.*')) bg-indigo-700 text-white @endif">
                    <i class="ph-bold ph-folders text-lg"></i> Catégories
                </a>
                <a href="{{ route('tags.index') }}" 
                    class="text-indigo-100 hover:text-white px-3 py-2 text-sm font-medium transition flex items-center gap-2 @if(request()->routeIs('tags.*')) bg-indigo-700 text-white @endif">
                    <i class="ph-bold ph-hash text-lg"></i> Tags
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('users.index') }}" 
                        class="text-indigo-100 hover:text-white px-3 py-2 text-sm font-medium transition flex items-center gap-2 @if(request()->routeIs('users.*')) bg-indigo-700 text-white @endif">
                        <i class="ph-bold ph-users text-lg"></i> Utilisateurs
                    </a>
                @endif
            </div>

            <!-- Settings Dropdown & Mobile Menu -->
            <div class="flex items-center gap-4">
                <!-- Rôle utilisateur -->
                <div class="hidden sm:flex items-center gap-2 px-3 py-2 bg-indigo-500 rounded text-white text-sm">
                    @if(auth()->user()->isAdmin())
                        <span> Administrateur</span>
                    @elseif(auth()->user()->isContributor())
                        <span> Contributeur</span>
                    @else
                        <span> Lecteur</span>
                    @endif
                </div>

                <!-- Dropdown utilisateur -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-indigo-300 text-sm leading-4 font-medium rounded-md text-white bg-indigo-500 hover:bg-indigo-700 focus:outline-none transition ease-in-out duration-150">
                            {{ Auth::user()->name }}
                            <svg class="fill-current h-4 w-4 ms-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                             Profil
                        </x-dropdown-link>

                        @if(auth()->user()->isAdmin() || auth()->user()->isContributor())
                            <hr class="my-1">
                            <x-dropdown-link :href="route('documents.create')">
                                Ajouter un nouveau document
                            </x-dropdown-link>
                        @endif

                        <hr class="my-1">

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                 Déconnexion
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>

                <!-- Mobile menu button -->
                <button @click="open = !open" class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-indigo-100 hover:text-white hover:bg-indigo-700 focus:outline-none transition">
                    <svg class="h-6 w-6" :class="{'hidden': open, 'inline-flex': !open}" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg class="h-6 w-6 hidden" :class="{'hidden': !open, 'inline-flex': open}" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Mobile Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden md:hidden bg-indigo-700 border-t border-indigo-600">
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" 
                class="text-indigo-100 hover:text-white hover:bg-indigo-600 block px-3 py-2 rounded-md text-base font-medium">
                📊 Dashboard
            </a>
            <a href="{{ route('documents.index') }}" 
                class="text-indigo-100 hover:text-white hover:bg-indigo-600 block px-3 py-2 rounded-md text-base font-medium">
                📄 Documents
            </a>
            <a href="{{ route('categories.index') }}" 
                class="text-indigo-100 hover:text-white hover:bg-indigo-600 block px-3 py-2 rounded-md text-base font-medium">
                📂 Catégories
            </a>
            <a href="{{ route('tags.index') }}" 
                class="text-indigo-100 hover:text-white hover:bg-indigo-600 block px-3 py-2 rounded-md text-base font-medium">
                #️⃣ Tags
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('users.index') }}" 
                    class="text-indigo-100 hover:text-white hover:bg-indigo-600 block px-3 py-2 rounded-md text-base font-medium">
                    👥 Utilisateurs
                </a>
            @endif
        </div>

        <!-- Mobile Settings -->
        <div class="pt-4 pb-3 border-t border-indigo-600">
            <div class="px-2 space-y-1">
                <a href="{{ route('profile.edit') }}" class="text-indigo-100 hover:text-white hover:bg-indigo-600 block px-3 py-2 rounded-md text-base font-medium">
                    👤 Profil
                </a>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="text-indigo-100 hover:text-white hover:bg-indigo-600 block w-full text-left px-3 py-2 rounded-md text-base font-medium">
                     Déconnexion
                </button>
            </form>
        </div>
    </div>
</nav>

