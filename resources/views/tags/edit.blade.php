@extends('layouts.app')

@section('title', 'Éditer #' . $tag->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-5 h-5 bg-amber-100 text-amber-700 rounded text-xs font-bold">✏️</span> Éditer le Tag
        </h1>
        <p class="text-gray-600 mt-2">#{{ $tag->name }}</p>
    </div>

    <!-- Formulaire -->
    <div class="bg-white rounded-lg shadow p-8">
        <form action="{{ route('tags.update', $tag) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nom -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">T</span> Nom <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name"
                    value="{{ old('name', $tag->name) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('name') border-red-500 @enderror"
                    required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">D</span> Description
                </label>
                <textarea id="description" name="description" rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description', $tag->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Statistiques -->
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                <h3 class="font-semibold text-gray-900 mb-3">
                    <span class="inline-flex items-center justify-center w-5 h-5 bg-indigo-200 text-indigo-700 rounded text-xs font-bold mr-2">📊</span>
                    Statistiques
                </h3>
                <div class="space-y-2 text-sm">
                    <p><span class="font-medium">Slug:</span> {{ $tag->slug }}</p>
                    <p><span class="font-medium">Utilisation:</span> {{ $tag->usage_count }} document(s)</p>
                    <p><span class="font-medium">Créé:</span> {{ $tag->created_at->format('d/m/Y H:i') }}</p>
                    <p><span class="font-medium">Modifié:</span> {{ $tag->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <!-- Boutons -->
            <div class="flex gap-3 pt-6 border-t">
                <button type="submit" class="flex-1 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">✓</span>Enregistrer
                </button>
                <a href="{{ route('tags.show', $tag) }}" class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-semibold text-center">
                    ❌ Annuler
                </a>
            </div>
        </form>

        <!-- Suppression -->
        <div class="border-t mt-8 pt-8">
            <h3 class="text-lg font-semibold text-red-600 mb-3"><span class="inline-flex items-center justify-center w-5 h-5 bg-orange-100 text-orange-800 rounded text-xs font-bold mr-2">⚠️</span>Zone Dangereuse</h3>
            <form action="{{ route('tags.destroy', $tag) }}" method="POST"
                onsubmit="return confirm('Êtes-vous sûr ? Les documents conserveront ce tag dans leurs métadonnées.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-red-600 rounded text-xs font-bold mr-1">✗</span>Supprimer ce Tag
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
