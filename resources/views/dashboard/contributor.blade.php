@extends('layouts.app')

@section('title', 'Mes Documents')

@section('content')
<div class="space-y-8">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">
            <span class="inline-flex items-center justify-center px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm font-bold">Contributeur</span> Dashboard Contributeur
        </h1>
        <p class="text-gray-600 mt-2">Bienvenue {{ auth()->user()->name }}, gérez vos documents</p>
    </div>

    <!-- Statistiques personnelles -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card 
            title="Mes Documents" 
            :value="$stats['myDocuments']" 
            icon="📄"
            color="indigo" />
        <x-stat-card 
            title="Documents Archivés" 
            :value="$stats['myDocumentsArchived']" 
            icon="📦"
            color="orange" />
        <div class="bg-white rounded-lg shadow p-6">
            <div class="text-center">
                <p class="text-gray-600 text-sm font-medium">Action Rapide</p>
                <a href="{{ route('documents.create') }}" class="mt-3 inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-semibold">
                    <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">+</span>Nouveau Document
                </a>
            </div>
        </div>
    </div>

    <!-- Contenu principal -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Documents récents -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-semibold text-gray-900"><span class="inline-flex items-center justify-center w-5 h-5 bg-indigo-100 text-indigo-700 rounded text-xs font-bold mr-2">📚</span>Mes Documents Récents</h2>
                    <a href="{{ route('documents.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                        Tous les documents →
                    </a>
                </div>

                @if($stats['recentDocuments']->count() > 0)
                    <div class="space-y-3">
                        @foreach($stats['recentDocuments'] as $document)
                            <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded transition border-b last:border-b-0">
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('documents.show', $document) }}" class="font-medium text-gray-900 hover:text-indigo-600 truncate block">
                                        {{ $document->title }}
                                    </a>
                                    <div class="flex gap-2 mt-1 text-xs text-gray-500">
                                        @if($document->category)
                                            <span><span class="inline-flex items-center justify-center w-4 h-4 bg-amber-100 text-amber-700 rounded text-xs font-bold mr-1">📁</span>{{ $document->category->name }}</span>
                                        @endif
                                        <span><span class="inline-flex items-center justify-center w-4 h-4 bg-gray-200 text-gray-700 rounded text-xs font-bold mr-1">🕐</span>{{ $document->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <div class="ml-3 text-right text-sm">
                                    <p class="font-semibold text-gray-700"><span class="inline-flex items-center justify-center w-4 h-4 bg-green-100 text-green-700 rounded text-xs font-bold mr-1">👁️</span>{{ $document->view_count }}</p>
                                    <p class="text-gray-500"><span class="inline-flex items-center justify-center w-4 h-4 bg-blue-100 text-blue-700 rounded text-xs font-bold mr-1">⬇️</span>{{ $document->download_count }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-empty-state 
                        title="Aucun document créé"
                        message="Commencez à archiver vos documents">
                        <a href="{{ route('documents.create') }}" class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
                            Créer mon premier document
                        </a>
                    </x-empty-state>
                @endif
            </div>
        </div>

        <!-- Document le plus téléchargé -->
        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-xl font-semibold text-gray-900 mb-4"><span class="inline-flex items-center justify-center w-5 h-5 bg-blue-100 text-blue-700 rounded text-xs font-bold mr-2">⬇️</span>Top 5 Téléchargés</h2>

            @if($stats['mostDownloaded']->count() > 0)
                <div class="space-y-2">
                    @foreach($stats['mostDownloaded'] as $index => $document)
                        <a href="{{ route('documents.show', $document) }}" class="flex items-center gap-3 p-2 hover:bg-gray-50 rounded transition">
                            <span class="text-2xl font-bold text-gray-300">{{ $index + 1 }}</span>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-800 truncate text-sm">{{ $document->title }}</p>
                                <p class="text-xs text-blue-600">{{ $document->download_count }} téléchargements</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-sm italic">Aucun téléchargement encore</p>
            @endif
        </div>
    </div>

    <!-- Historique d'accès -->
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">
            <span class="inline-flex items-center justify-center w-5 h-5 bg-purple-100 text-purple-700 rounded text-xs font-bold mr-2">📊</span>Accès à Mes Documents
        </h2>

        @if($stats['recentAccess']->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Document</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Utilisateur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Action</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase">Quand</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($stats['recentAccess'] as $log)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-gray-900 font-medium truncate">
                                    {{ $log->document->title }}
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $log->user->name }}</td>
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
            <x-empty-state title="Aucun accès" message="Vos documents n'ont pas encore été consultés" />
        @endif
    </div>
</div>
@endsection
