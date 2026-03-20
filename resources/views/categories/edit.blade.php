@extends('layouts.app')

@section('title', 'Éditer ' . $category->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-5 h-5 bg-amber-100 text-amber-700 rounded text-xs font-bold">✏️</span> Éditer la Catégorie
        </h1>
        <p class="text-gray-600 mt-2">{{ $category->name }}</p>
    </div>

    <!-- Formulaire -->
    <div class="bg-white rounded-lg shadow p-8">
        <form action="{{ route('categories.update', $category) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nom -->
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">T</span> Nom <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name"
                    value="{{ old('name', $category->name) }}"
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
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description', $category->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Statut actif -->
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="rounded text-green-600"
                        @checked(old('is_active', $category->is_active))>
                    <span class="ml-3">
                        <p class="font-semibold text-green-900">Catégorie Active</p>
                        <p class="text-xs text-green-700">Découcher pour désactiver cette catégorie</p>
                    </span>
                </label>
            </div>

            <!-- Informations -->
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                <h3 class="font-semibold text-gray-900 mb-3">
                    <span class="inline-flex items-center justify-center w-5 h-5 bg-orange-200 text-orange-700 rounded text-xs font-bold mr-2">ℹ</span>
                    Informations
                </h3>
                <div class="space-y-2 text-sm">
                    <p><span class="font-medium">Slug:</span> {{ $category->slug }}</p>
                    @if($category->parent)
                        <p><span class="font-medium">Catégorie Parente:</span> {{ $category->parent->name }}</p>
                    @else
                        <p><span class="font-medium">Niveau:</span> Premier niveau</p>
                    @endif
                    <p><span class="font-medium">Documents:</span> {{ $category->documents_count ?? 0 }}</p>
                    <p><span class="font-medium">Créée:</span> {{ $category->created_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>

            <!-- Boutons -->
            <div class="flex gap-3 pt-6 border-t">
                <button type="submit" class="flex-1 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">✓</span>Enregistrer
                </button>
                <a href="{{ route('categories.index') }}" class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-semibold text-center">
                    ❌ Annuler
                </a>
            </div>
        </form>

        <!-- Suppression -->
        <div class="border-t mt-8 pt-8">
            <h3 class="text-lg font-semibold text-red-600 mb-3"><span class="inline-flex items-center justify-center w-5 h-5 bg-orange-100 text-orange-800 rounded text-xs font-bold mr-2">⚠️</span>Zone Dangereuse</h3>
            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                onsubmit="return confirm('Êtes-vous sûr ? Les documents ne seront pas supprimés.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-red-600 rounded text-xs font-bold mr-1">✗</span>Supprimer cette Catégorie
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
