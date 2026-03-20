@extends('layouts.app')

@section('title', 'Gestion des Utilisateurs')

@section('content')
<div class="space-y-8">
    <!-- En-tête -->
    <div>
        <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-6 h-6 bg-indigo-100 text-indigo-800 rounded text-xs font-bold">👥</span> Utilisateurs
        </h1>
        <p class="text-gray-600 mt-2">Gérez les utilisateurs et leurs rôles dans le système</p>
    </div>

    <!-- Statistiques -->
    @if($users->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <x-stat-card 
                title="Total d'Utilisateurs"
                :value="$users->total()"
                icon=""
                color="blue" />
            <x-stat-card 
                title="Administrateurs"
                :value="\App\Models\User::whereHas('roles', fn($q) => $q->where('slug', 'administrateur'))->count()"
                icon=""
                color="red" />
            <x-stat-card 
                title="Contributeurs"
                :value="\App\Models\User::whereHas('roles', fn($q) => $q->where('slug', 'contributeur'))->count()"
                icon=""
                color="purple" />
        </div>
    @endif

    <!-- Tableau des utilisateurs -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($users->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Utilisateur</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Rôles</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Documents</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">V. Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <a href="{{ route('users.show', $user) }}" class="font-semibold text-gray-900 hover:text-indigo-600">
                                        {{ $user->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-1">
                                        @forelse($user->roles as $role)
                                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full
                                                @if($role->isAdmin()) bg-red-100 text-red-800
                                                @elseif($role->slug === 'contributeur') bg-purple-100 text-purple-800
                                                @else bg-blue-100 text-blue-800
                                                @endif">
                                                {{ $role->name }}
                                            </span>
                                        @empty
                                            <span class="text-gray-500 italic">Aucun rôle</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center font-semibold">{{ $user->documents_count ?? 0 }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if($user->email_verified_at)
                                        <span class="text-green-600"><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold">✓</span></span>
                                    @else
                                        <span class="text-red-600">✕</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 space-y-1">
                                    <div class="flex gap-2">
                                        <a href="{{ route('users.show', $user) }}" class="text-indigo-600 hover:text-indigo-800 text-xs font-medium">
                                            Profil
                                        </a>
                                        <a href="{{ route('users.edit-roles', $user) }}" class="text-yellow-600 hover:text-yellow-800 text-xs font-medium">
                                            Rôles
                                        </a>
                                        <a href="{{ route('users.access-history', $user) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium">
                                            Historique
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t">
                {{ $users->links() }}
            </div>
        @else
            <div class="p-8">
                <x-empty-state title="Aucun utilisateur" message="La base de données est vide." />
            </div>
        @endif
    </div>

    <!-- Légende des rôles -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <h3 class="font-semibold text-red-900 mb-2"><span class="inline-flex items-center justify-center w-5 h-5 bg-red-900 text-red-100 rounded text-xs font-bold mr-1">🔐</span>Administrateur</h3>
            <p class="text-sm text-red-800">Accès complet. Peut gérer utilisateurs, catégories, créer/modifier tous les documents.</p>
        </div>
        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
            <h3 class="font-semibold text-purple-900 mb-2"><span class="inline-flex items-center justify-center w-5 h-5 bg-purple-900 text-purple-100 rounded text-xs font-bold mr-1">✏️</span>Contributeur</h3>
            <p class="text-sm text-purple-800">Peut créer et gérer ses propres documents. Peut visualiser et télécharger les publications.</p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h3 class="font-semibold text-blue-900 mb-2"><span class="inline-flex items-center justify-center w-5 h-5 bg-blue-900 text-blue-100 rounded text-xs font-bold mr-1">👁️</span>Lecteur</h3>
            <p class="text-sm text-blue-800">Accès en lecture seule. Peut consulter et télécharger les documents publiés.</p>
        </div>
    </div>
</div>
@endsection
