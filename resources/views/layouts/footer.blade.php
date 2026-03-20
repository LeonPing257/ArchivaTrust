<footer class="bg-gray-800 text-gray-300 py-8 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-gray-700">
            <!-- À propos -->
            <div>
                <h3 class="text-white font-semibold mb-4">{{ config('app.name', 'Archives') }}</h3>
                <p class="text-sm text-gray-400">Système d'archivage documentaire sécurisé et performant pour votre organisation.</p>
            </div>

            <!-- Navigation -->
            <div>
                <h3 class="text-white font-semibold mb-4">Navigation</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('dashboard') }}" class="hover:text-white transition">Dashboard</a></li>
                    <li><a href="{{ route('documents.index') }}" class="hover:text-white transition">Documents</a></li>
                    <li><a href="{{ route('categories.index') }}" class="hover:text-white transition">Catégories</a></li>
                    <li><a href="{{ route('tags.index') }}" class="hover:text-white transition">Tags</a></li>
                </ul>
            </div>

            <!-- Compte -->
            <div>
                <h3 class="text-white font-semibold mb-4">Compte</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('profile.edit') }}" class="hover:text-white transition">Profil</a></li>
                    @if(auth()->user()->isAdmin())
                        <li><a href="{{ route('users.index') }}" class="hover:text-white transition">Utilisateurs</a></li>
                    @endif
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div class="pt-8 text-center text-sm text-gray-400">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Archives') }}. Tous droits réservés.</p>
        </div>
    </div>
</footer>
