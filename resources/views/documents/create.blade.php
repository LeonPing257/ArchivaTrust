@extends('layouts.app')

@section('title', 'Nouveau Document')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-5 h-5 bg-indigo-100 text-indigo-700 rounded text-xs font-bold">+</span> Créer un Nouveau Document
        </h1>
        <p class="text-gray-600 mt-2">Archivez un nouveau document dans la base de données</p>
    </div>

    <!-- Formulaire -->
    <div class="bg-white rounded-lg shadow p-8">
        <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Titre -->
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">T</span> Titre du Document <span class="text-red-500">*</span>
                </label>
                <input type="text" id="title" name="title" placeholder="Ex: Rapport mensuel janvier 2024"
                    value="{{ old('title') }}"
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
                    placeholder="Décrivez le contenu et la pertinence du document..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">Maximum 500 caractères</p>
            </div>

            <!-- Fichier -->
            <div>
                <label for="file" class="block text-sm font-semibold text-gray-700 mb-2">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">📎</span> Fichier <span class="text-red-500">*</span>
                </label>
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-indigo-500 transition"
                    id="dropZone">
                    <input type="file" id="file" name="file" 
                        class="hidden"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.zip"
                        required>
                    <div class="text-gray-600">
                        <p class="text-2xl mb-2">📁</p>
                        <p class="font-medium">Glissez et déposez votre fichier ici</p>
                        <p class="text-xs text-gray-500 mt-1">ou cliquez pour parcourir</p>
                        <p class="text-xs text-gray-400 mt-2">Formats acceptés: PDF, Word, Excel, PowerPoint, Images, ZIP</p>
                        <p class="text-xs text-gray-400">Taille maximum: 50 MB</p>
                    </div>
                </div>
                <p id="fileName" class="mt-2 text-sm text-green-600 font-medium hidden"></p>
                @error('file')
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
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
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
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-yellow-100 text-yellow-700 rounded text-xs font-bold mr-1">#</span> Tags (Optionnel)
                </label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
                    @foreach($tags as $tag)
                        <label class="flex items-center p-2 border border-gray-300 rounded cursor-pointer hover:bg-indigo-50 transition">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                @checked(in_array($tag->id, old('tags', [])))
                                class="rounded text-indigo-600">
                            <span class="ml-2 text-sm">{{ $tag->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('tags')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Publication -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <label class="flex items-start cursor-pointer">
                    <input type="checkbox" name="publish" value="1" class="mt-1 rounded text-indigo-600" @checked(old('publish'))>
                    <span class="ml-3">
                        <p class="font-semibold text-blue-900">Publier le document</p>
                        <p class="text-xs text-blue-700 mt-1">Le rendre visible aux autres utilisateurs immédiatement</p>
                    </span>
                </label>
            </div>

            <!-- Boutons -->
            <div class="flex gap-3 pt-6 border-t">
                <button type="submit" class="flex-1 bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                    ✅ Créer le Document
                </button>
                <a href="{{ route('documents.index') }}" class="flex-1 bg-gray-300 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-400 transition font-semibold text-center">
                    ❌ Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Script para drag & drop -->
<script>
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('file');
    const fileName = document.getElementById('fileName');

    // Click to select file
    dropZone.addEventListener('click', () => fileInput.click());

    // Drag and drop
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-indigo-500', 'bg-indigo-50');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('border-indigo-500', 'bg-indigo-50');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-indigo-500', 'bg-indigo-50');
        fileInput.files = e.dataTransfer.files;
        updateFileName();
    });

    fileInput.addEventListener('change', updateFileName);

    function updateFileName() {
        if (fileInput.files.length > 0) {
            const file = fileInput.files[0];
            fileName.textContent = `✓ ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
            fileName.classList.remove('hidden');
        }
    }
</script>
@endsection
