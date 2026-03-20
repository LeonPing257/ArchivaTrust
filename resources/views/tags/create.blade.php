@extends('layouts.app')

@section('title', 'Nouveau Tag')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-5 h-5 bg-indigo-100 text-indigo-700 rounded text-xs font-bold">+</span> Créer un Nouveau Tag
        </h1>
        <p class="text-gray-600 mt-2">Ajoutez un tag pour classifier les documents</p>
    </div>

    <!-- Formulaire -->
    <div class="bg-white rounded-lg shadow p-8">
        <form action="{{ route('tags.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Nom -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">T</span> Nom du Tag <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" placeholder="Ex: Urgent, Confidentiel, Projet A"
                    value="{{ old('name') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('name') border-red-500 @enderror"
                    required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Utilisez un nom court et concis</p>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">D</span> Description
                </label>
                <textarea id="description" name="description" rows="4"
                    placeholder="Décrivez l'utilité et les usages de ce tag..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Maximum 500 caractères</p>
            </div>

            <!-- Suggestion de catégories de tags -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-semibold text-blue-900 mb-2"><span class="inline-flex items-center justify-center w-4 h-4 bg-blue-900 text-blue-100 rounded text-xs font-bold mr-1">i</span>Exemples de Tags</h3>
                <p class="text-sm text-blue-800 mb-3">Considérez créer des tags par catégorie:</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="font-medium text-blue-900 text-sm mb-1">Priorité:</p>
                        <p class="text-xs text-blue-700">Urgent, Important, Normal, Faible</p>
                    </div>
                    <div>
                        <p class="font-medium text-blue-900 text-sm mb-1">Confidentialité:</p>
                        <p class="text-xs text-blue-700">Public, Interne, Confidentiel, Secret</p>
                    </div>
                    <div>
                        <p class="font-medium text-blue-900 text-sm mb-1">Statut:</p>
                        <p class="text-xs text-blue-700">Brouillon, Validé, Archivé</p>
                    </div>
                    <div>
                        <p class="font-medium text-blue-900 text-sm mb-1">Domaine/Projet:</p>
                        <p class="text-xs text-blue-700">Projet A, Audit 2024, Formation</p>
                    </div>
                </div>
            </div>

            <!-- Boutons -->
            <div class="flex gap-3 pt-6 border-t">
                <button type="submit" class="flex-1 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">✓</span>Créer le Tag
                </button>
                <a href="{{ route('tags.index') }}" class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-semibold text-center">
                     Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
