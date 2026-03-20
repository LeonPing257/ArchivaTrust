@extends('layouts.app')

@section('title', 'Documents')

@section('content')
<div class="space-y-8">
    <!-- En-tête avec actions -->
    <div class="flex justify-between items-start gap-6">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-6 h-6 bg-gray-300 text-gray-700 rounded text-xs font-bold">D</span> Documents
            </h1>
            <p class="text-gray-600 mt-2">Parcourez et gérez les documents de l'organisation</p>
        </div>
        @if(auth()->user()->isContributor() || auth()->user()->isAdmin())
            <a href="{{ route('documents.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold whitespace-nowrap">
                <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">+</span>Nouveau Document
            </a>
        @endif
    </div>

    <!-- Filtres et recherche -->
    <div class="bg-white rounded-lg shadow p-6">
        <x-search-filters :categories="$categories" :tags="$tags" />
    </div>

    <!-- Résultats -->
    @if($documents->count() > 0)
        <div class="space-y-6">
            <!-- Résumé des résultats -->
            <div class="flex items-center justify-between bg-blue-50 border border-blue-200 rounded-lg p-4">
                <p class="text-blue-900">
                    Affichage de <strong>{{ $documents->count() }}</strong> 
                    sur <strong>{{ $documents->total() }}</strong> document(s)
                </p>
                @if(request()->has('search') || request()->has('category') || request()->has('tag'))
                    <a href="{{ route('documents.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        Réinitialiser les filtres
                    </a>
                @endif
            </div>

            <!-- Grille de documents -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($documents as $document)
                    <x-document-card :document="$document" />
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center pt-6">
                {{ $documents->links() }}
            </div>
        </div>
    @else
        <!-- État vide -->
        <x-empty-state 
            title="Aucun document trouvé"
            message="@if(request()->has('search')) 
                Aucun résultat pour votre recherche. Essayez avec d'autres critères.
            @elseif(auth()->user()->isContributor() || auth()->user()->isAdmin())
                Commencez à créer vos premiers documents d'archivage.
            @else
                Aucun document n'est actuellement disponible pour consultation.
            @endif">
            @if(auth()->user()->isContributor() || auth()->user()->isAdmin())
                <a href="{{ route('documents.create') }}" class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                    ➕ Créer mon premier document
                </a>
            @endif
        </x-empty-state>
    @endif
</div>
@endsection

                <label class="block text-sm font-medium text-gray-700 mb-2">Rechercher</label>
                <input type="text" name="search" placeholder="Titre, description..." value="{{ request('search') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Catégorie</label>
                <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories ?? [] as $category)
                        <option value="{{ $category->id }}" @if(request('category') == $category->id) selected @endif>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tag</label>
                <select name="tag" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-600 focus:border-transparent">
                    <option value="">Tous les tags</option>
                    @foreach($tags ?? [] as $tag)
                        <option value="{{ $tag->id }}" @if(request('tag') == $tag->id) selected @endif>{{ $tag->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    🔍 Filtrer
                </button>
            </div>
        </form>
    </div>

    <!-- Liste des Documents -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($documents ?? [] as $document)
            <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6">
                <!-- En-tête -->
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                        <h3 class="font-bold text-lg truncate">{{ $document->title }}</h3>
                        <p class="text-sm text-gray-600">{{ $document->category->name }}</p>
                    </div>
                    @if(auth()->user()->isAdmin() || auth()->user()->id === $document->user_id)
                        <div class="dropdown relative">
                            <button class="text-gray-500 hover:text-gray-700">⋮</button>
                            <div class="hidden dropdown-menu absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg z-10">
                                <a href="{{ route('documents.edit', $document) }}" class="block px-4 py-2 text-sm hover:bg-gray-100">✏️ Éditer</a>
                                <form action="{{ route('documents.destroy', $document) }}" method="POST" class="block">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100 text-red-600" onclick="return confirm('Êtes-vous sûr?')">🗑️ Supprimer</button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Description -->
                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $document->description }}</p>

                <!-- Tags -->
                <div class="flex flex-wrap gap-2 mb-4">
                    @foreach($document->tags as $tag)
                        <span class="inline-block px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded">{{ $tag->name }}</span>
                    @endforeach
                </div>

                <!-- Métadonnées -->
                <div class="grid grid-cols-3 gap-2 text-center text-sm text-gray-600 mb-4 py-3 border-t border-b">
                    <div>👁️ {{ $document->view_count }}</div>
                    <div>⬇️ {{ $document->download_count }}</div>
                    <div>📅 {{ $document->created_at->format('d/m') }}</div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex gap-2">
                    <a href="{{ route('documents.show', $document) }}" class="flex-1 text-center bg-indigo-600 text-white px-3 py-2 rounded hover:bg-indigo-700 text-sm">
                        Voir
                    </a>
                    <a href="{{ route('documents.download', $document) }}" class="flex-1 text-center bg-green-600 text-white px-3 py-2 rounded hover:bg-green-700 text-sm">
                        Télécharger
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12">
                <p class="text-gray-500 text-lg">Aucun document trouvé</p>
                @if(auth()->user()->isContributor() || auth()->user()->isAdmin())
                    <a href="{{ route('documents.create') }}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-800">➕ Créer le premier document</a>
                @endif
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($documents instanceof \Illuminate\Pagination\Paginator)
        <div class="mt-8">
            {{ $documents->links() }}
        </div>
    @endif
</div>
@endsection
