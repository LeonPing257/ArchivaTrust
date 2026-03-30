@extends('layouts.app')

@section('title', 'Documents')

@section('content')

<div class="space-y-8">
    <!-- En-tête avec actions -->
    <div class="flex justify-between items-start gap-6">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">
                <div class="p-2 bg-indigo-50 text-indigo-600 rounded-lg"><i class="ph-duotone ph-files text-2xl"></i></div> Documents
            </h1>
            <p class="text-gray-600 mt-2">Parcourez et gérez les documents de l'organisation</p>
        </div>
        @if(auth()->user()->isContributor() || auth()->user()->isAdmin())
            <a href="{{ route('documents.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold whitespace-nowrap flex items-center gap-2">
                <i class="ph-bold ph-plus text-lg"></i>Nouveau Document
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

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($documents as $document)
                    <x-document-card :document="$document" />
                @endforeach
            </div>

            <div class="flex justify-center pt-6">
                {{ $documents->links() }}
            </div>
        </div>
    @else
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

@endsection  {{-- ✅ Un seul @endsection --}}