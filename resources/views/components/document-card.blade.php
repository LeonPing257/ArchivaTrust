@props(['document'])

<div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
    <!-- En-tête avec catégorie -->
    <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-4 py-2">
        @if($document->category)
            <span class="text-xs font-semibold text-white">{{ $document->category->name }}</span>
        @else
            <span class="text-xs font-semibold text-gray-200">Non classé</span>
        @endif
    </div>

    <!-- Corps -->
    <div class="p-4">
        <!-- Titre (cliquable) -->
        <h3 class="font-bold text-lg text-gray-800 mb-2 line-clamp-2 hover:text-indigo-600">
            <a href="{{ route('documents.show', $document) }}">{{ $document->title }}</a>
        </h3>

        <!-- Description -->
        <p class="text-sm text-gray-600 mb-3 line-clamp-2">
            {{ $document->description ?? 'Pas de description' }}
        </p>

        <!-- Meta-information -->
        <div class="border-t pt-3 mb-3 text-xs text-gray-500 space-y-1">
            <p><span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">F</span>{{ strtoupper($document->file_type) }} • {{ number_format($document->file_size / 1024, 0) }} KB</p>
            <p>👤 Par <strong>{{ $document->user->name }}</strong></p>
            <p><span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">D</span>{{ $document->created_at->diffForHumans() }}</p>
        </div>

        <!-- Tags -->
        @if($document->tags->count() > 0)
            <div class="mb-3 flex flex-wrap gap-1">
                @foreach($document->tags->take(3) as $tag)
                    <a href="{{ route('tags.show', $tag) }}" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200">
                        #{{ $tag->name }}
                    </a>
                @endforeach
                @if($document->tags->count() > 3)
                    <span class="text-xs text-gray-500 px-2 py-1">+{{ $document->tags->count() - 3 }}</span>
                @endif
            </div>
        @endif

        <!-- Statistiques -->
        <div class="flex gap-2 text-xs text-gray-500 mb-3 border-t pt-2">
            <span><span class="inline-flex items-center justify-center w-3 h-3 bg-green-100 text-green-700 rounded text-xs font-bold mr-1">👁️</span>{{ $document->view_count }}</span>
            <span><span class="inline-flex items-center justify-center w-3 h-3 bg-blue-100 text-blue-700 rounded text-xs font-bold mr-1">⬇️</span>{{ $document->download_count }}</span>
            @if($document->is_archived)
                <span class="ml-auto badge badge-warning">Archivé</span>
            @endif
        </div>

        <!-- Actions -->
        <div class="flex gap-2">
            <a href="{{ route('documents.show', $document) }}" class="flex-1 bg-indigo-600 text-white text-center py-2 rounded text-sm font-medium hover:bg-indigo-700 transition">
                Voir
            </a>
            <a href="{{ route('documents.download', $document) }}" class="flex-1 bg-gray-200 text-gray-800 text-center py-2 rounded text-sm font-medium hover:bg-gray-300 transition">
                <span class="inline-flex items-center justify-center w-3 h-3 bg-gray-700 text-gray-200 rounded text-xs font-bold mr-1">⬇️</span>Télécharger
            </a>
            @if(auth()->user()->can('update', $document))
                <a href="{{ route('documents.edit', $document) }}" class="px-3 bg-yellow-100 text-yellow-800 rounded text-sm font-medium hover:bg-yellow-200 transition" title="Modifier">
                    <span class="inline-flex items-center justify-center w-4 h-4">✏️</span>
                </a>
            @endif
            @if(auth()->user()->can('delete', $document))
                <form action="{{ route('documents.destroy', $document) }}" method="POST" class="inline"
                    onsubmit="return confirm('Êtes-vous certain ?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 bg-red-100 text-red-800 rounded text-sm font-medium hover:bg-red-200 transition" title="Supprimer">
                        <span class="inline-flex items-center justify-center w-4 h-4">✗</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
