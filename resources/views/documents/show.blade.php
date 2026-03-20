@extends('layouts.app')

@section('title', $document->title)

@section('content')
<div class="space-y-8">
    <!-- En-tête avec breadcrumb -->
    <div>
        <nav class="flex gap-2 text-sm text-gray-600 mb-4">
            <a href="{{ route('documents.index') }}" class="hover:text-indigo-600">Tous les documents</a>
            <span>/</span>
            @if($document->category)
                <a href="{{ route('categories.show', $document->category) }}" class="hover:text-indigo-600">{{ $document->category->name }}</a>
                <span>/</span>
            @endif
            <span class="text-gray-900 font-semibold">{{ $document->title }}</span>
        </nav>

        <div class="flex justify-between items-start gap-6">
            <div class="flex-1">
                <h1 class="text-4xl font-bold text-gray-900 mb-3">{{ $document->title }}</h1>
                <p class="text-gray-600 text-lg">{{ $document->description }}</p>
            </div>
            <div class="flex gap-2">
                @if(auth()->user()->can('download', $document))
                    <a href="{{ route('documents.download', $document) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-semibold flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-blue-600 rounded text-xs font-bold">↓</span> Télécharger
                    </a>
                @endif
                @if(auth()->user()->can('update', $document))
                    <a href="{{ route('documents.edit', $document) }}" class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition font-semibold flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-yellow-500 rounded text-xs font-bold">✏️</span> Éditer
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Aperçu du document -->
        <div class="lg:col-span-2">
            <!-- Aperçu PDF/Image -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4"><span class="inline-flex items-center justify-center w-5 h-5 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-2">📋</span>Aperçu</h2>
                
                @if(in_array($document->file_type, ['pdf', 'jpg', 'jpeg', 'png', 'gif']))
                    <div class="bg-gray-100 rounded-lg p-4 text-center">
                        @if($document->file_type === 'pdf')
                            <p class="text-gray-600 py-12">
                                📄 Document PDF<br>
                                <a href="{{ route('documents.preview', $document) }}" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm mt-2 inline-block">
                                    Voir l'aperçu complet
                                </a>
                            </p>
                        @else
                            <img src="{{ Storage::url($document->file_path) }}" alt="{{ $document->title }}" class="max-h-96 mx-auto rounded">
                        @endif
                    </div>
                @else
                    <div class="bg-gray-100 rounded-lg p-8 text-center text-gray-600">
                        <p class="text-4xl mb-3">📎</p>
                        <p class="font-medium">{{ strtoupper($document->file_type) }}</p>
                        <p class="text-sm mt-2">Aperçu non disponible pour ce type de fichier</p>
                    </div>
                @endif
            </div>

            <!-- Métadonnées du document -->
            <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">
                    <span class="inline-flex items-center justify-center w-5 h-5 bg-blue-100 text-blue-700 rounded text-xs font-bold mr-2">i</span>
                    Détails
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Colonne 1 -->
                    <div class="space-y-4">
                        <div class="border-b pb-4">
                            <p class="text-sm text-gray-600"><span class="inline-flex items-center justify-center w-4 h-4 bg-amber-100 text-amber-700 rounded text-xs font-bold mr-1">📂</span> Catégorie</p>
                            @if($document->category)
                                <a href="{{ route('categories.show', $document->category) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                    {{ $document->category->name }}
                                </a>
                            @else
                                <p class="text-gray-500 italic">Non classé</p>
                            @endif
                        </div>

                        <div class="border-b pb-4">
                            <p class="text-sm text-gray-600">👤 Auteur</p>
                            <a href="{{ route('users.show', $document->user) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                {{ $document->user->name }}
                            </a>
                            <p class="text-xs text-gray-500">{{ $document->user->email }}</p>
                        </div>

                        <div class="border-b pb-4">
                            <p class="text-sm text-gray-600"><span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">📅</span> Créé</p>
                            <p class="font-semibold text-gray-900">{{ $document->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                    </div>

                    <!-- Colonne 2 -->
                    <div class="space-y-4">
                        <div class="border-b pb-4">
                            <p class="text-sm text-gray-600"><span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">📎</span> Fichier</p>
                            <p class="font-semibold text-gray-900">{{ $document->file_name }}</p>
                            <p class="text-sm text-gray-500">{{ strtoupper($document->file_type) }} • {{ number_format($document->file_size / 1024 / 1024, 2) }} MB</p>
                        </div>

                        <div class="border-b pb-4">
                            <p class="text-sm text-gray-600"><span class="inline-flex items-center justify-center w-4 h-4 bg-amber-100 text-amber-700 rounded text-xs font-bold mr-1">✏️</span> Modifié</p>
                            <p class="font-semibold text-gray-900">{{ $document->updated_at->format('d/m/Y à H:i') }}</p>
                        </div>

                        <div class="border-b pb-4">
                            <p class="text-sm text-gray-600">
                                <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">📈</span>
                                Statistiques
                            </p>
                            <div class="flex gap-4 mt-1">
                                <span class="font-semibold text-gray-900"><span class="inline-flex items-center justify-center w-4 h-4 bg-green-100 text-green-700 rounded text-xs font-bold mr-1">👁️</span>{{ $document->view_count }} consultations</span>
                                <span class="font-semibold text-gray-900"><span class="inline-flex items-center justify-center w-4 h-4 bg-blue-100 text-blue-700 rounded text-xs font-bold mr-1">⬇️</span>{{ $document->download_count }} téléchargements</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statut -->
                <div class="mt-4 pt-4 border-t">
                    @if($document->is_archived)
                        <span class="inline-block bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm font-semibold">
                            <span class="inline-flex items-center justify-center w-3 h-3 bg-orange-800 text-orange-100 rounded text-xs font-bold mr-1">📦</span>Archivé
                        </span>
                    @else
                        <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                            <span class="inline-flex items-center justify-center w-3 h-3 bg-green-800 text-green-100 rounded text-xs font-bold mr-1">✓</span>Actif
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Barre latérale -->
        <div class="space-y-6">
            <!-- Tags -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>
                @if($document->tags->count() > 0)
                    <x-tag-list :tags="$document->tags" />
                @else
                    <p class="text-gray-500 text-sm italic">Aucun tag</p>
                @endif
            </div>

            <!-- Partage et actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions</h3>
                <div class="space-y-2">
                    @if(auth()->user()->can('download', $document))
                        <a href="{{ route('documents.download', $document) }}" class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                            <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-blue-600 rounded text-xs font-bold mr-1">↓</span>Télécharger
                        </a>
                    @endif
                    
                    @if(auth()->user()->can('update', $document))
                        <a href="{{ route('documents.edit', $document) }}" class="block w-full text-center bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition font-medium">
                            <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-yellow-500 rounded text-xs font-bold mr-1">✏️</span>Éditer
                        </a>
                    @endif

                    @if(auth()->user()->can('delete', $document))
                        <form action="{{ route('documents.destroy', $document) }}" method="POST"
                            onsubmit="return confirm('Êtes-vous sûr ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition font-medium">
                                <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-red-600 rounded text-xs font-bold mr-1">✗</span>Supprimer
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <!-- Permissions -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="font-semibold text-blue-900 mb-2"><span class="inline-flex items-center justify-center w-5 h-5 bg-blue-900 text-blue-100 rounded text-xs font-bold mr-1">🔐</span>Permissions</h4>
                <ul class="text-xs text-blue-800 space-y-1">
                    <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Vous pouvez <strong>consulter</strong> ce document</li>
                    @if(auth()->user()->can('download', $document))
                        <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Vous pouvez <strong>télécharger</strong> ce document</li>
                    @endif
                    @if(auth()->user()->can('update', $document))
                        <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Vous pouvez <strong>modifier</strong> ce document</li>
                    @endif
                    @if(auth()->user()->can('delete', $document))
                        <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Vous pouvez <strong>supprimer</strong> ce document</li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Script de logging d'accès -->
<script>
    // Log the view access when the page loads
    fetch('{{ route("documents.download", $document) }}', {
        method: 'HEAD',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    }).catch(() => {}); // Silent fail if not possible
</script>
@endsection
