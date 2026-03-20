@extends('layouts.app')

@section('title', 'Tag #' . $tag->name)

@section('content')
<div class="space-y-8">
    <!-- Breadcrumb -->
    <nav class="flex gap-2 text-sm text-gray-600 mb-4">
        <a href="{{ route('tags.index') }}" class="hover:text-indigo-600">Tags</a>
        <span>/</span>
        <span class="text-gray-900 font-semibold">#{{ $tag->name }}</span>
    </nav>

    <!-- En-tête -->
    <div class="flex justify-between items-start gap-6">
        <div class="flex-1">
            <h1 class="text-4xl font-bold text-gray-900">#{{ $tag->name }}</h1>
            @if($tag->description)
                <p class="text-gray-600 text-lg mt-2">{{ $tag->description }}</p>
            @endif
            <div class="mt-4 flex gap-4">
                <div class="flex items-center gap-2">
                    <span class="text-3xl font-bold text-indigo-600">{{ $tag->usage_count }}</span>
                    <p class="text-gray-600">document(s)<br>taggé(s)</p>
                </div>
            </div>
        </div>
        @if(auth()->user()->can('update', $tag))
            <div class="flex gap-2">
                <a href="{{ route('tags.edit', $tag) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-yellow-500 rounded text-xs font-bold mr-1">✏️</span>Éditer
                </a>
            </div>
        @endif
    </div>

    <!-- Documents avec ce tag -->
    <div class="space-y-6">
        <h2 class="text-2xl font-semibold text-gray-900">
            <span class="inline-flex items-center justify-center w-6 h-6 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-2">D</span> Documents avec ce tag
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
                title="Aucun document avec ce tag"
                message="Commencez à ajouter ce tag aux documents.">
                @if(auth()->user()->isContributor() || auth()->user()->isAdmin())
                    <a href="{{ route('documents.index') }}" class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                        <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">D</span>Parcourir les documents
                    </a>
                @endif
            </x-empty-state>
        @endif
    </div>

    <!-- Métadonnées -->
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
        <h3 class="font-semibold text-gray-900 mb-3">
            <span class="inline-flex items-center justify-center w-5 h-5 bg-gray-200 text-gray-700 rounded text-xs font-bold mr-2">ⓘ</span>
            Informations
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
            <div>
                <p class="text-gray-600">Slug:</p>
                <p class="font-family-mono text-gray-900">{{ $tag->slug }}</p>
            </div>
            <div>
                <p class="text-gray-600">Créé:</p>
                <p class="text-gray-900">{{ $tag->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
