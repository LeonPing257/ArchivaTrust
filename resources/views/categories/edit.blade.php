@extends('layouts.app')

@section('title', 'Éditer ' . $category->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <div class="p-2 bg-amber-50 text-amber-600 rounded-lg"><i class="ph-bold ph-pencil text-xl"></i></div> Éditer la Catégorie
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
                    <i class="ph-bold ph-text text-base text-amber-600 mr-2 align-text-bottom"></i>Nom <span class="text-red-500">*</span>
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
                    <i class="ph-bold ph-note-blank text-base text-amber-600 mr-2 align-text-bottom"></i>Description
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
                        <p class="font-semibold text-green-900 flex items-center gap-1"><i class="ph-bold ph-check-circle"></i>Catégorie Active</p>
                        <p class="text-xs text-green-700">Découcher pour désactiver cette catégorie</p>
                    </span>
                </label>
            </div>

            <!-- Informations -->
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                <h3 class="font-semibold text-gray-900 mb-3 flex items-center gap-2">
                    <i class="ph-bold ph-info text-gray-600"></i>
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
                <button type="submit" class="flex-1 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold flex items-center justify-center gap-2">
                    <i class="ph-bold ph-check text-lg"></i>Enregistrer
                </button>
                <a href="{{ route('categories.index') }}" class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-semibold text-center flex items-center justify-center gap-2">
                    <i class="ph-bold ph-x text-lg"></i>Annuler
                </a>
            </div>
        </form>

        <!-- Suppression -->
        <div class="border-t mt-8 pt-8">
            <h3 class="text-lg font-semibold text-red-600 mb-3 flex items-center gap-2"><i class="ph-bold ph-warning text-red-600"></i>Zone Dangereuse</h3>
            <form action="{{ route('categories.destroy', $category) }}" method="POST"
                onsubmit="return confirm('Êtes-vous sûr ? Les documents ne seront pas supprimés.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition font-semibold flex items-center gap-2">
                    <i class="ph-bold ph-trash text-lg"></i>Supprimer cette Catégorie
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
