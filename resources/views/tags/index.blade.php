@extends('layouts.app')

@section('title', 'Tags')

@section('content')
<div class="space-y-8">
    <!-- En-tête -->
    <div class="flex justify-between items-start gap-6">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-6 h-6 bg-yellow-100 text-yellow-800 rounded text-xs font-bold">#</span> Tags
            </h1>
            <p class="text-gray-600 mt-2">Parcourez et gérez les tags pour une classification flexible</p>
        </div>
        @if(auth()->user()->isContributor() || auth()->user()->isAdmin())
            <a href="{{ route('tags.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold whitespace-nowrap">
                <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">+</span>Nouveau Tag
            </a>
        @endif
    </div>

    <!-- Statistiques -->
    @if($tags->count() > 0)
        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
            <p class="text-purple-900">
                <strong>{{ $tags->total() }}</strong> tag(s) disponible(s) 
                dans le système
            </p>
        </div>
    @endif

    <!-- Cloud de tags (version grid) -->
    @if($tags->count() > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($tags as $tag)
                    <a href="{{ route('tags.show', $tag) }}" 
                        class="block border-2 border-gray-200 rounded-lg p-4 hover:border-indigo-500 hover:bg-indigo-50 transition">
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="font-semibold text-gray-900 text-lg">
                                #{{ $tag->name }}
                            </h3>
                            @if(auth()->user()->can('update', $tag))
                                <a href="{{ route('tags.edit', $tag) }}" 
                                    class="text-yellow-600 hover:text-yellow-700 text-sm" 
                                    onclick="event.stopPropagation()">
                                    <span class="inline-flex items-center justify-center w-4 h-4 bg-yellow-100 text-yellow-700 rounded text-xs font-bold">✏️</span>
                                </a>
                            @endif
                        </div>
                        
                        @if($tag->description)
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ $tag->description }}</p>
                        @endif

                        <div class="flex items-end justify-between">
                            <div class="flex-1">
                                <p class="text-2xl font-bold text-indigo-600">{{ $tag->usage_count }}</p>
                                <p class="text-xs text-gray-500">utilisation(s)</p>
                            </div>
                            <span class="inline-block bg-indigo-100 text-indigo-800 px-2 py-1 rounded text-xs font-semibold">
                                Voir
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                {{ $tags->links() }}
            </div>
        </div>
    @else
        <x-empty-state 
            title="Aucun tag créé"
            message="Créez des tags pour faciliter la classification des documents.">
            @if(auth()->user()->isContributor() || auth()->user()->isAdmin())
                <a href="{{ route('tags.create') }}" class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">+</span>Créer un tag
                </a>
            @endif
        </x-empty-state>
    @endif

    <!-- Guide d'utilisation -->
    <div class="bg-green-50 border border-green-200 rounded-lg p-6">
        <h3 class="font-semibold text-green-900 mb-3"><span class="inline-flex items-center justify-center w-5 h-5 bg-green-900 text-green-100 rounded text-xs font-bold mr-1">i</span>À propos des Tags</h3>
        <ul class="text-sm text-green-800 space-y-2">
            <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Les tags permettent une classification flexible et transversale des documents</li>
            <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Un document peut avoir plusieurs tags provenant de différentes dimensions (priorité, confidentialité, projet, etc.)</li>
            <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Les tags sont comptabilisés automatiquement lors de leur utilisation dans les documents</li>
            <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Vous pouvez rechercher par tag pour trouver tous les documents associés</li>
            <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Seuls les administrateurs et contributeurs peuvent créer de nouveaux tags</li>
        </ul>
    </div>
</div>
@endsection
