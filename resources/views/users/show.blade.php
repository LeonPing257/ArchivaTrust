@extends('layouts.app')

@section('title', $user->name)

@section('content')
<div class="space-y-8">
    <!-- En-tête -->
    <div class="flex justify-between items-start gap-6">
        <div>
            <h1 class="text-4xl font-bold text-gray-900">{{ $user->name }}</h1>
            <p class="text-gray-600 mt-2">{{ $user->email }}</p>
            <div class="flex gap-2 mt-4">
                @foreach($user->roles as $role)
                    <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full
                        @if($role->isAdmin()) bg-red-100 text-red-800
                        @elseif($role->slug === 'contributeur') bg-purple-100 text-purple-800
                        @else bg-blue-100 text-blue-800
                        @endif">
                        {{ $role->name }}
                    </span>
                @endforeach
            </div>
        </div>
        @if(auth()->user()->isAdmin() && auth()->user()->id !== $user->id)
            <div class="flex gap-2">
                <a href="{{ route('users.edit-roles', $user) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-yellow-500 rounded text-xs font-bold mr-1">✏️</span>Rôles
                </a>
            </div>
        @endif
    </div>

    <!-- Informations utilisateur -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card 
            title="Documents Créés"
            :value="$documents->total()"
            icon="📄"
            color="indigo" />
        <x-stat-card 
            title="Accès Enregistrés"
            :value="$accessLogs->total()"
            icon=""
            color="blue" />
        <div class="bg-white rounded-lg shadow p-6">
            <p class="text-gray-600 text-sm font-medium">Authentification</p>
            @if($user->email_verified_at)
                <p class="text-green-600 font-semibold mt-2"><span class="inline-flex items-center justify-center w-4 h-4 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Vérifiée</p>
                <p class="text-xs text-gray-500 mt-1">{{ $user->email_verified_at->diffForHumans() }}</p>
            @else
                <p class="text-yellow-600 font-semibold mt-2"><span class="inline-flex items-center justify-center w-4 h-4 bg-yellow-600 text-yellow-100 rounded text-xs font-bold mr-1">⚠️</span>Non vérifiée</p>
            @endif
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Documents récents -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4"><span class="inline-flex items-center justify-center w-5 h-5 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-2">D</span> Documents Créés</h2>
            @if($documents->count() > 0)
                <div class="space-y-3">
                    @foreach($documents as $doc)
                        <a href="{{ route('documents.show', $doc) }}" class="block hover:bg-gray-50 p-2 rounded transition">
                            <p class="font-medium text-gray-900 truncate">{{ $doc->title }}</p>
                            <p class="text-xs text-gray-500">{{ $doc->created_at->diffForHumans() }}</p>
                        </a>
                    @endforeach
                </div>
                <div class="mt-4 pt-4 border-t">
                    {{ $documents->links() }}
                </div>
            @else
                <p class="text-gray-500 text-sm italic">Aucun document créé</p>
            @endif
        </div>

        <!-- Métadonnées de compte -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4"><span class="inline-flex items-center justify-center w-5 h-5 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-2">≡</span> Détails du Compte</h2>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-600">Inscrit le:</p>
                    <p class="font-semibold text-gray-900">{{ $user->created_at->format('d/m/Y à H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Dernière modification:</p>
                    <p class="font-semibold text-gray-900">{{ $user->updated_at->format('d/m/Y à H:i') }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Nombre de rôles:</p>
                    <p class="font-semibold text-gray-900">{{ $user->roles->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Historique d'accès -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-gray-900">
                <span class="inline-flex items-center justify-center w-6 h-6 bg-green-100 text-green-600 rounded-lg text-sm font-bold mr-2">📝</span>
                Historique d'Accès
            </h2>
            <a href="{{ route('users.access-history', $user) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                Voir tous →
            </a>
        </div>

        @if($accessLogs->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Document</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Action</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Quand</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($accessLogs->take(10) as $log)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-900 truncate">{{ $log->document->title }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs font-semibold rounded @if($log->action === 'download') bg-blue-100 text-blue-800 @else bg-green-100 text-green-800 @endif">
                                        {{ ucfirst($log->action) }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-500 text-xs">{{ $log->accessed_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 text-sm italic">Aucun accès enregistré</p>
        @endif
    </div>

    <!-- Actions sécurité -->
    @if(auth()->user()->id === $user->id)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
            <h3 class="font-semibold text-blue-900 mb-3">🔒 Compte</h3>
            <a href="{{ route('profile.edit') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                Gérer mon profil et modifier mon mot de passe →
            </a>
        </div>
    @endif
</div>
@endsection
