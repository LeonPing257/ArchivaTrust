@extends('layouts.app')

@section('title', 'Dashboard Administrateur')

@section('content')
<div class="space-y-8">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">
            <span class="inline-flex items-center justify-center px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-bold">Admin</span> Dashboard Administrateur
        </h1>
        <p class="text-gray-600 mt-2">Vue d'ensemble complète du système d'archivage</p>
    </div>

    <!-- Statistiques principales -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card 
            title="Utilisateurs" 
            :value="$stats['totalUsers']" 
            icon="" 
            color="blue" />
        <x-stat-card 
            title="Documents" 
            :value="$stats['totalDocuments']" 
            icon=""
            color="purple" />
        <x-stat-card 
            title="Catégories" 
            :value="$stats['totalCategories']" 
            icon=""
            color="green" />
        <x-stat-card 
            title="Tags" 
            :value="$stats['totalTags']" 
            icon="#"
            color="yellow" />
    </div>

    <!-- Contenu principal -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Documents par catégorie -->
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">
                <span class="inline-flex items-center justify-center w-6 h-6 bg-indigo-100 text-indigo-600 rounded-lg text-sm font-bold mr-2">📈</span>
                Documents par Catégorie
            </h2>
            @if($stats['documentsPerCategory']->count() > 0)
                <div class="space-y-3">
                    @foreach($stats['documentsPerCategory'] as $category)
                        <div class="flex items-center justify-between">
                            <span class="text-gray-700">{{ $category->name }}</span>
                            <div class="flex items-center gap-2">
                                <div class="w-48 bg-gray-200 rounded-full h-3">
                                    <div class="bg-indigo-600 h-3 rounded-full" style="width: {{ $stats['totalDocuments'] > 0 ? ($category->documents_count / $stats['totalDocuments'] * 100) : 0 }}%"></div>
                                </div>
                                <span class="text-sm font-semibold text-gray-600">{{ $category->documents_count }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Aucune catégorie" message="Créez des catégories pour commencer" />
            @endif
        </div>

        <!-- Tags les plus utilisés -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4"><span class="inline-flex items-center justify-center w-5 h-5 bg-yellow-100 text-yellow-700 rounded text-xs font-bold mr-2">#</span>Tags Populaires</h2>
            @if($stats['topTags']->count() > 0)
                <div class="space-y-2">
                    @foreach($stats['topTags'] as $tag)
                        <a href="{{ route('tags.show', $tag) }}" class="flex items-center justify-between hover:bg-gray-50 p-2 rounded transition">
                            <span class="font-medium text-gray-800">{{ $tag->name }}</span>
                            <span class="text-xs font-semibold bg-indigo-100 text-indigo-700 px-2 py-1 rounded">{{ $tag->usage_count }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Aucun tag" message="Créez des tags pour les documents" />
            @endif
        </div>
    </div>

    <!-- Documents les plus consultés et téléchargés -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top Téléchargements -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4"><span class="inline-flex items-center justify-center w-5 h-5 bg-blue-100 text-blue-700 rounded text-xs font-bold mr-2">↓</span>Documents les Plus Téléchargés</h2>
            @if($stats['topDownloads']->count() > 0)
                <div class="space-y-3">
                    @foreach($stats['topDownloads']->take(10) as $doc)
                        <a href="{{ route('documents.show', $doc) }}" class="flex items-center justify-between hover:bg-gray-50 p-2 rounded transition">
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-800 truncate">{{ $doc->title }}</p>
                                <p class="text-xs text-gray-500">{{ $doc->user->name }}</p>
                            </div>
                            <span class="text-sm font-semibold text-blue-600 ml-2">{{ $doc->download_count }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Aucun document" message="Aucun téléchargement pour le moment" />
            @endif
        </div>

        <!-- Top Vues -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4"><span class="inline-flex items-center justify-center w-5 h-5 bg-green-100 text-green-700 rounded text-xs font-bold mr-2">◉</span>Documents les Plus Consultés</h2>
            @if($stats['topViews']->count() > 0)
                <div class="space-y-3">
                    @foreach($stats['topViews']->take(10) as $doc)
                        <a href="{{ route('documents.show', $doc) }}" class="flex items-center justify-between hover:bg-gray-50 p-2 rounded transition">
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-800 truncate">{{ $doc->title }}</p>
                                <p class="text-xs text-gray-500">{{ $doc->user->name }}</p>
                            </div>
                            <span class="text-sm font-semibold text-green-600 ml-2">{{ $doc->view_count }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Aucun document" message="Aucune consultation pour le moment" />
            @endif
        </div>
    </div>

    <!-- Historique des accès récents -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold text-gray-900"><span class="inline-flex items-center justify-center w-5 h-5 bg-indigo-100 text-indigo-700 rounded text-xs font-bold mr-2">≡</span>Accès Récents</h2>
            <a href="{{ route('dashboard.statistics') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
                Voir les statistiques détaillées →
            </a>
        </div>

        @if($stats['recentAccessLogs']->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Utilisateur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Document</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Action</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($stats['recentAccessLogs'] as $log)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $log->user->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600 truncate">
                                    <a href="{{ route('documents.show', $log->document) }}" class="hover:underline">
                                        {{ $log->document->title }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                                        {{ ucfirst($log->action) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $log->accessed_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <x-empty-state title="Aucun accès" message="Attendez que les utilisateurs accèdent aux documents" />
        @endif
    </div>
</div>
@endsection
