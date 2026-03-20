@extends('layouts.app')

@section('title', 'Catégories')

@section('content')
<div class="space-y-8">
    <!-- En-tête -->
    <div class="flex justify-between items-start gap-6">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">
                <span class="inline-flex items-center justify-center w-6 h-6 bg-amber-100 text-amber-800 rounded text-xs font-bold">F</span> Catégories
            </h1>
            <p class="text-gray-600 mt-2">Organisez les documents par catégories hiérarchiques</p>
        </div>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('categories.create') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold whitespace-nowrap">
                <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">+</span>Nouvelle Catégorie
            </a>
        @endif
    </div>

    <!-- Statistiques -->
    @if($categories->count() > 0)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <p class="text-blue-900">
                <strong>{{ $categories->count() }}</strong> catégorie(s) parent(s) disponible(s)
            </p>
        </div>
    @endif

    <!-- Arborescence des catégories -->
    @if($categories->count() > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <x-category-tree :categories="$categories" />
        </div>
    @else
        <x-empty-state 
            title="Aucune catégorie créée"
            message="Créez votre première catégorie pour organiser les documents.">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('categories.create') }}" class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">+</span>Créer une catégorie
                </a>
            @endif
        </x-empty-state>
    @endif

    <!-- Guide d'utilisation -->
    <div class="bg-amber-50 border border-amber-200 rounded-lg p-6">
        <h3 class="font-semibold text-amber-900 mb-3"><span class="inline-flex items-center justify-center w-5 h-5 bg-amber-900 text-amber-100 rounded text-xs font-bold mr-1">i</span>Comment utiliser les catégories</h3>
        <ul class="text-sm text-amber-800 space-y-2">
            <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Créez des catégories parent pour les grands domaines (RH, Finance, etc.)</li>
            <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Créez des sous-catégories pour affiner l'organisation</li>
            <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Vous pouvez avoir jusqu'à 3 niveaux de profondeur</li>
            <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Chaque document doit être assigné à une catégorie</li>
            <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Les catégories peuvent être modifiées ou supprimées (les documents ne sont pas affectés)</li>
        </ul>
    </div>
</div>
@endsection


@section('title', 'Catégories')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- En-tête -->
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold"> Catégories</h1>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('categories.create') }}" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                ➕ Nouvelle Catégorie
            </a>
        @endif
    </div>

    <!-- Affichage hiérarchique -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="space-y-2">
            @forelse($categories ?? [] as $category)
                <div class="border-l-4 border-indigo-500 pl-4 py-3 hover:bg-gray-50">
                    <div class="flex justify-between items-center">
                        <div class="flex-1">
                            <a href="{{ route('categories.show', $category) }}" class="font-semibold text-indigo-600 hover:text-indigo-800">
                                <span class="inline-flex items-center justify-center w-4 h-4 bg-amber-100 text-amber-700 rounded text-xs font-bold mr-1">F</span>{{ $category->name }}
                            </a>
                            @if($category->description)
                                <p class="text-sm text-gray-600 mt-1">{{ $category->description }}</p>
                            @endif
                            <p class="text-xs text-gray-500 mt-1">
                                📄 {{ $category->documents_count ?? 0 }} documents
                                @if($category->children_count ?? 0 > 0)
                                    • <span class="inline-flex items-center justify-center w-3 h-3 bg-amber-100 text-amber-700 rounded text-xs font-bold mr-1">F</span>{{ $category->children_count }} sous-catégories
                                @endif
                            </p>
                        </div>
                        @if(auth()->user()->isAdmin())
                            <div class="flex gap-2">
                                <a href="{{ route('categories.edit', $category) }}" class="text-indigo-600 hover:text-indigo-800 text-sm"><span class="inline-flex items-center justify-center w-4 h-4 bg-yellow-100 text-yellow-700 rounded text-xs font-bold mr-1">✏️</span>Éditer</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Êtes-vous sûr?')"><span class="inline-flex items-center justify-center w-4 h-4 bg-red-100 text-red-700 rounded text-xs font-bold mr-1">✗</span>Supprimer</button>
                                </form>
                            </div>
                        @endif
                    </div>

                    <!-- Sous-catégories -->
                    @if($category->children && $category->children->count() > 0)
                        <div class="mt-3 ml-4 space-y-2 border-l border-gray-300">
                            @foreach($category->children as $child)
                                <div class="pl-4 py-2">
                                    <a href="{{ route('categories.show', $child) }}" class="font-medium text-gray-700 hover:text-indigo-600">
                                        <span class="inline-flex items-center justify-center w-4 h-4 bg-amber-100 text-amber-700 rounded text-xs font-bold mr-1">F</span>{{ $child->name }}
                                    </a>
                                    <p class="text-xs text-gray-500 mt-1">
                                        <span class="inline-flex items-center justify-center w-3 h-3 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">D</span>{{ $child->documents_count ?? 0 }} documents
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-12">
                    <p class="text-gray-500 text-lg">Aucune catégorie</p>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('categories.create') }}" class="inline-block mt-4 text-indigo-600 hover:text-indigo-800"><span class="inline-flex items-center justify-center w-4 h-4 bg-indigo-100 text-indigo-700 rounded text-xs font-bold mr-1">+</span>Créer la première catégorie</a>
                    @endif
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
