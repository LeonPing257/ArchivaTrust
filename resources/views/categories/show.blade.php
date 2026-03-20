@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="space-y-8">
    <!-- Breadcrumb -->
    <nav class="flex gap-2 text-sm text-gray-600 mb-4">
        <a href="{{ route('categories.index') }}" class="hover:text-indigo-600">Catégories</a>
        <span>/</span>
        <span class="text-gray-900 font-semibold">{{ $category->name }}</span>
    </nav>

    <!-- En-tête -->
    <div class="flex justify-between items-start gap-6">
        <div class="flex-1">
            <h1 class="text-4xl font-bold text-gray-900">{{ $category->name }}</h1>
            @if($category->description)
                <p class="text-gray-600 text-lg mt-2">{{ $category->description }}</p>
            @endif
        </div>
        @if(auth()->user()->isAdmin())
            <div class="flex gap-2">
                <a href="{{ route('categories.create', ['parent_id' => $category->id]) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">+</span>Sous-catégorie
                </a>
                <a href="{{ route('categories.edit', $category) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-yellow-500 rounded text-xs font-bold mr-1">✏️</span>Éditer
                </a>
            </div>
        @endif
    </div>

    <!-- Sous-catégories -->
    @if($category->children->count() > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold text-gray-900 mb-4"><span class="inline-flex items-center justify-center w-6 h-6 bg-amber-100 text-amber-800 rounded text-xs font-bold mr-2">📂</span>Sous-catégories</h2>
            <x-category-tree :categories="$category->children" />
        </div>
    @endif

    <!-- Documents -->
    <div class="space-y-6">
        <h2 class="text-2xl font-semibold text-gray-900">
            <span class="inline-flex items-center justify-center w-6 h-6 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-2">D</span> Documents de cette catégorie
        </h2>

        @if($documents->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($documents as $document)
                    <x-document-card :document="$document" />
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center">
                {{ $documents->links() }}
            </div>
        @else
            <x-empty-state 
                title="Aucun document dans cette catégorie"
                message="Commencez à ajouter des documents à cette catégorie.">
                @if(auth()->user()->isContributor() || auth()->user()->isAdmin())
                    <a href="{{ route('documents.create') }}" class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                        <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">+</span>Créer un document
                    </a>
                @endif
            </x-empty-state>
        @endif
    </div>

    <!-- Hiérarchie complète -->
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
        <h3 class="font-semibold text-gray-900 mb-3"><span class="inline-flex items-center justify-center w-5 h-5 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">📋</span>Chemin Complet</h3>
        <p class="text-gray-700 font-mono">{{ $category->getFullPath() }}</p>
    </div>
</div>
@endsection
