@extends('layouts.app')

@section('title', 'Résultats de Recherche')

@section('content')
<div class="space-y-8">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">
            <span>🔍</span> Résultats de Recherche
        </h1>
        @if(request('search') || request('category') || request('tag'))
            <p class="text-gray-600 mt-3">
                Critères de recherche:
                @if(request('search'))
                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium ml-2">
                        "{{ request('search') }}"
                    </span>
                @endif
                @if(request('category'))
                    <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium ml-2">
                        Catégorie: {{ request('category') }}
                    </span>
                @endif
                @if(request('tag'))
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium ml-2">
                        Tag: #{{ request('tag') }}
                    </span>
                @endif
            </p>
        @endif
    </div>

    <!-- Formulaire de recherche -->
    <div class="bg-white rounded-lg shadow p-6">
        <x-search-filters :categories="$categories" :tags="$tags" />
    </div>

    <!-- Résultats -->
    @if($documents->count() > 0)
        <div class="space-y-6">
            <!-- Résumé -->
            <div class="flex items-center justify-between bg-green-50 border border-green-200 rounded-lg p-4">
                <div>
                    <p class="text-green-900 font-semibold">
                        ✓ {{ $documents->total() }} résultat(s) trouvé(s)
                    </p>
                    <p class="text-sm text-green-700">Affichage de {{ $documents->count() }} document(s) par page</p>
                </div>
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
        <!-- Aucun résultat -->
        <x-empty-state 
            title="Aucun document trouvé"
            message="Essayez de modifier vos critères de recherche ou de parcourir les catégories.">
            <div class="mt-6 space-y-3">
                <a href="{{ route('documents.index') }}" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                    ← Retour à tous les documents
                </a>
            </div>
        </x-empty-state>
    @endif
</div>
@endsection
