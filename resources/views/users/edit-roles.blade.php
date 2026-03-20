@extends('layouts.app')

@section('title', 'Assigner des Rôles - ' . $user->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <span></span> Gérer les Rôles
        </h1>
        <p class="text-gray-600 mt-2">{{ $user->name }} ({{ $user->email }})</p>
    </div>

    <!-- Formulaire -->
    <div class="bg-white rounded-lg shadow p-8">
        <form action="{{ route('users.update-roles', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')

            <!-- Sélection des rôles -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-4">
                    <span class="inline-flex items-center justify-center w-5 h-5 bg-indigo-100 text-indigo-800 rounded text-xs font-bold mr-1">👥</span>Sélectionnez les Rôles pour cet Utilisateur
                </label>
                <div class="space-y-3">
                    @foreach($roles as $role)
                        <label class="flex items-start p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-indigo-500 hover:bg-indigo-50 transition @if(in_array($role->id, $userRoles)) border-indigo-500 bg-indigo-50 @endif">
                            <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                @checked(in_array($role->id, $userRoles))
                                class="mt-1 rounded text-indigo-600">
                            <span class="ml-3 flex-1">
                                <p class="font-semibold text-gray-900">{{ $role->name }}</p>
                                <p class="text-sm text-gray-600 mt-1">{{ $role->description }}</p>
                                <p class="text-xs text-gray-500 mt-2">Slug: <code class="bg-gray-100 px-1 rounded">{{ $role->slug }}</code></p>
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('roles')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Résumé des permissions -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-semibold text-blue-900 mb-3"><span class="inline-flex items-center justify-center w-4 h-4 bg-blue-900 text-blue-100 rounded text-xs font-bold mr-1">i</span>Résumé des Permissions par Rôle</h3>
                <div class="space-y-3 text-sm text-blue-800">
                    <div>
                        <p class="font-medium"><span class="inline-flex items-center justify-center w-5 h-5 bg-red-900 text-red-100 rounded text-xs font-bold mr-1">🔐</span>Administrateur:</p>
                        <ul class="list-disc list-inside text-xs mt-1 text-blue-700">
                            <li>Accès complet au système</li>
                            <li>Gestion des utilisateurs et rôles</li>
                            <li>Création et modification de catégories</li>
                            <li>Création, modification et suppression de documents</li>
                            <li>Accès aux statistiques complètes</li>
                        </ul>
                    </div>
                    <div>
                        <p class="font-medium"><span class="inline-flex items-center justify-center w-5 h-5 bg-purple-900 text-purple-100 rounded text-xs font-bold mr-1">✏️</span>Contributeur:</p>
                        <ul class="list-disc list-inside text-xs mt-1 text-blue-700">
                            <li>Créer ses propres documents</li>
                            <li>Modifier et supprimer ses documents</li>
                            <li>Ajouter des tags</li>
                            <li>Consulter et télécharger les publications</li>
                        </ul>
                    </div>
                    <div>
                        <p class="font-medium"><span class="inline-flex items-center justify-center w-5 h-5 bg-blue-900 text-blue-100 rounded text-xs font-bold mr-1">👁️</span>Lecteur:</p>
                        <ul class="list-disc list-inside text-xs mt-1 text-blue-700">
                            <li>Consulter les documents publiés</li>
                            <li>Télécharger les documents</li>
                            <li>Lecture seule</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Boutons -->
            <div class="flex gap-3 pt-6 border-t">
                <button type="submit" class="flex-1 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">✓</span>Enregistrer les Rôles
                </button>
                <a href="{{ route('users.show', $user) }}" class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-semibold text-center">
                    ❌ Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
