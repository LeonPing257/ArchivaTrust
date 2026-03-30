@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="space-y-8">
    <!-- Breadcrumb -->
    <nav class="flex gap-2 text-sm text-gray-600 mb-4">
        <a href="{{ route('categories.index') }}" class="hover:text-indigo-600 flex items-center gap-1"><i class="ph-duotone ph-folders"></i>Catégories</a>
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
                <a href="{{ route('categories.create', ['parent_id' => $category->id]) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition font-semibold flex items-center gap-2">
                    <i class="ph-bold ph-plus text-lg"></i>Sous-catégorie
                </a>
                <a href="{{ route('categories.edit', $category) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition font-semibold flex items-center gap-2">
                    <i class="ph-bold ph-pencil text-lg"></i>Éditer
                </a>
            </div>
        @endif
    </div>

    <!-- Sous-catégories -->
    @if($category->children->count() > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold text-gray-900 mb-4 flex items-center gap-2"><i class="ph-bold ph-folders text-amber-600"></i>Sous-catégories</h2>
            <x-category-tree :categories="$category->children" />
        </div>
    @endif

    <!-- Documents -->
    <div class="space-y-6">
        <h2 class="text-2xl font-semibold text-gray-900 flex items-center gap-2">
            <i class="ph-bold ph-files text-indigo-600"></i> Documents de cette catégorie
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
                    <a href="{{ route('documents.create') }}" class="mt-4 inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                        <i class="ph-bold ph-plus"></i>Créer un document
                    </a>
                @endif
            </x-empty-state>
        @endif
    </div>

    <!-- Hiérarchie complète -->
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
        <h3 class="font-semibold text-gray-900 mb-3 flex items-center gap-2"><i class="ph-bold ph-list text-gray-600"></i>Chemin Complet</h3>
        <p class="text-gray-700 font-mono">{{ $category->getFullPath() }}</p>
    </div>
</div>
@endsection
