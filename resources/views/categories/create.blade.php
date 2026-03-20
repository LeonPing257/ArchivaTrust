@extends('layouts.app')

@section('title', 'Nouvelle Catégorie')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-5 h-5 bg-indigo-100 text-indigo-700 rounded text-xs font-bold">+</span> Créer une Catégorie
        </h1>
        <p class="text-gray-600 mt-2">Ajoutez une nouvelle catégorie pour organiser les documents</p>
    </div>

    <!-- Formulaire -->
    <div class="bg-white rounded-lg shadow p-8">
        <form action="{{ route('categories.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Nom -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">T</span> Nom de la Catégorie <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name" placeholder="Ex: Ressources Humaines"
                    value="{{ old('name') }}"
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
                    placeholder="Décrivez l'objectif et le contenu de cette catégorie..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catégorie parente -->
            <div>
                <label for="parent_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-amber-100 text-amber-700 rounded text-xs font-bold mr-1">📂</span> Catégorie Parente (Optionnel)
                </label>
                <select id="parent_id" name="parent_id" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('parent_id') border-red-500 @enderror">
                    <option value="">-- Catégorie de premier niveau --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('parent_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('parent_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-gray-600">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-blue-300 text-blue-800 rounded text-xs font-bold mr-1">i</span>Sélectionnez une catégorie parente pour créer une sous-catégorie. Laissez vide pour une catégorie de premier niveau.
                </p>
            </div>

            <!-- Informations d'aide -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-semibold text-blue-900 mb-2"><span class="inline-flex items-center justify-center w-4 h-4 bg-blue-900 text-blue-100 rounded text-xs font-bold mr-1">i</span>Informations</h3>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Le nom de la catégorie doit être unique</li>
                    <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Une catégorie peut avoir des sous-catégories</li>
                    <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Vous pouvez modifier ou supprimer cette catégorie ultérieurement</li>
                </ul>
            </div>

            <!-- Boutons -->
            <div class="flex gap-3 pt-6 border-t">
                <button type="submit" class="flex-1 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">✓</span>Créer la Catégorie
                </button>
                <a href="{{ route('categories.index') }}" class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-semibold text-center">
                    ❌ Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
