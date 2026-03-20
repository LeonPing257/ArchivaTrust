@extends('layouts.app')

@section('title', 'Éditer ' . $document->title)

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-5 h-5 bg-amber-100 text-amber-700 rounded text-xs font-bold">✏️</span> Éditer le Document
        </h1>
        <p class="text-gray-600 mt-2">{{ $document->title }}</p>
    </div>

    <!-- Formulaire -->
    <div class="bg-white rounded-lg shadow p-8 space-y-6">
        <form action="{{ route('documents.update', $document) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Titre -->
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">T</span> Titre <span class="text-red-500">*</span>
                </label>
                <input type="text" id="title" name="title"
                    value="{{ old('title', $document->title) }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('title') border-red-500 @enderror"
                    required>
                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">D</span> Description
                </label>
                <textarea id="description" name="description" rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description', $document->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Catégorie -->
            <div>
                <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-amber-100 text-amber-700 rounded text-xs font-bold mr-1">📂</span> Catégorie <span class="text-red-500">*</span>
                </label>
                <select id="category_id" name="category_id" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('category_id') border-red-500 @enderror"
                    required>
                    <option value="">-- Sélectionnez une catégorie --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $document->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tags -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-yellow-100 text-yellow-700 rounded text-xs font-bold mr-1">#</span> Tags
                </label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                    @foreach($tags as $tag)
                        <label class="flex items-center p-2 border border-gray-300 rounded cursor-pointer hover:bg-indigo-50 transition">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                @checked(old('tags', $document->tags->pluck('id')->toArray())->contains($tag->id))
                                class="rounded text-indigo-600">
                            <span class="ml-2 text-sm">{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('tags')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Informations du fichier -->
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                <h3 class="font-semibold text-gray-900 mb-3"><span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">📎</span>Informations Actuelles du Fichier</h3>
                <div class="space-y-2 text-sm">
                    <p><span class="font-medium">Fichier:</span> {{ $document->file_name }}</p>
                    <p><span class="font-medium">Type:</span> {{ strtoupper($document->file_type) }}</p>
                    <p><span class="font-medium">Taille:</span> {{ number_format($document->file_size / 1024, 0) }} KB</p>
                    <p><span class="font-medium">Uploadé:</span> {{ $document->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <p class="text-xs text-gray-500 mt-3">Note: Vous ne pouvez pas modifier le fichier après création. Pour changer le document, créez une nouvelle version.</p>
            </div>

            <!-- Statut d'archivage -->
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="is_archived" value="1" class="rounded text-orange-600"
                        @checked(old('is_archived', $document->is_archived))>
                    <span class="ml-3">
                        <p class="font-semibold text-orange-900">Archiver ce document</p>
                        <p class="text-xs text-orange-700 mt-1">Il ne sera plus visible en recherche standard</p>
                    </span>
                </label>
            </div>

            <!-- Métadonnées de suivi -->
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200 text-xs text-gray-600 space-y-1">
                <p><span class="text-blue-600 font-semibold">📈</span> <strong>Consultations:</strong> {{ $document->view_count }}</p>
                <p><span class="inline-flex items-center justify-center w-4 h-4 bg-blue-100 text-blue-700 rounded text-xs font-bold mr-1">⬇️</span> <strong>Téléchargements:</strong> {{ $document->download_count }}</p>
                <p><span class="inline-flex items-center justify-center w-4 h-4 bg-amber-100 text-amber-700 rounded text-xs font-bold mr-1">✏️</span> <strong>Dernière modification:</strong> {{ $document->updated_at->diffForHumans() }}</p>
            </div>

            <!-- Boutons -->
            <div class="flex gap-3 pt-6 border-t">
                <button type="submit" class="flex-1 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">✓</span>Enregistrer les Modifications
                </button>
                <a href="{{ route('documents.show', $document) }}" class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-semibold text-center">
                    ❌ Annuler
                </a>
            </div>
        </form>

        <!-- Section suppression -->
        <div class="border-t pt-6">
            <h3 class="text-lg font-semibold text-red-600 mb-3"><span class="inline-flex items-center justify-center w-5 h-5 bg-orange-100 text-orange-800 rounded text-xs font-bold mr-2">⚠️</span>Zone Dangereuse</h3>
            <form action="{{ route('documents.destroy', $document) }}" method="POST" 
                onsubmit="return confirm('Êtes-vous sûr ? Cette action est irréversible.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded-lg hover:bg-red-700 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-red-600 rounded text-xs font-bold mr-1">✗</span>Supprimer ce Document
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
