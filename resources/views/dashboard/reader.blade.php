@extends('layouts.app')

@section('title', 'Documents Récents')

@section('content')
<div class="space-y-8">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">
            <span class="inline-flex items-center justify-center px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-bold">Lecteur</span> Dashboard Lecteur
        </h1>
        <p class="text-gray-600 mt-2">Bienvenue {{ auth()->user()->name }}, consulter et télécharger des documents</p>
    </div>

    <!-- Messages d'aide -->
    <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4 mb-6">
        <p class="text-indigo-900 text-sm">
            <span class="inline-flex items-center justify-center w-4 h-4 bg-indigo-300 text-indigo-900 rounded text-xs font-bold mr-2">📌</span>Vous êtes en mode lecture. Vous pouvez consulter et télécharger des documents partagés avec vous.
        </p>
    </div>

    <!-- Documents disponibles -->
    <div class="space-y-6">
        <!-- Documents récents -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold text-gray-900 mb-6"><span class="inline-flex items-center justify-center w-6 h-6 bg-indigo-100 text-indigo-700 rounded text-xs font-bold mr-2">📚</span>Documents Récents</h2>

            @if($stats['recentDocuments']->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($stats['recentDocuments'] as $document)
                        <x-document-card :document="$document" />
                    @endforeach
                </div>
            @else
                <x-empty-state 
                    title="Aucun document disponible"
                    message="Aucun document publié pour le moment">
                    <a href="{{ route('documents.index') }}" class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                        Parcourir tous les documents
                    </a>
                </x-empty-state>
            @endif
        </div>

        <!-- Documents populaires -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-semibold text-gray-900 mb-6">
            <span class="inline-flex items-center justify-center w-6 h-6 bg-amber-100 text-amber-800 rounded text-xs font-bold mr-2">★</span>
            </h2>

            @if($stats['mostPopular']->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($stats['mostPopular'] as $document)
                        <x-document-card :document="$document" />
                    @endforeach
                </div>
            @else
                <x-empty-state title="Aucun document" message="Pas de donnée pour le moment" />
            @endif
        </div>
    </div>

    <!-- Historique d'accès personnels -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-2xl font-semibold text-gray-900 mb-6"><span class="inline-flex items-center justify-center w-6 h-6 bg-indigo-100 text-indigo-700 rounded text-xs font-bold mr-2">≡</span>Votre Historique d'Accès</h2>

        @if($stats['recentAccess']->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Document</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Auteur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Action</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Quand</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($stats['recentAccess'] as $log)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-gray-900 font-medium">
                                    @if($log->document && !$log->document->trashed())
                                        <a href="{{ route('documents.show', $log->document) }}" class="hover:underline">
                                            {{ $log->document->title }}
                                        </a>
                                    @else
                                        <span class="text-gray-500 italic">
                                            {{ $log->document ? $log->document->title . ' (supprimé)' : 'Document supprimé' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $log->document && !$log->document->trashed() ? $log->document->user->name : 'N/A' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 text-xs font-semibold rounded @if($log->action === 'download') bg-blue-100 text-blue-800 @else bg-green-100 text-green-800 @endif">
                                        {{ ucfirst($log->action) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500 text-xs">{{ $log->accessed_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state title="Aucun accès enregistré" message="Consultez des documents pour voir l'historique" />
        @endif
    </div>
</div>
@endsection
