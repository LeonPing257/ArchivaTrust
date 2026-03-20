@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Statistiques Rapides -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Documents</p>
                    <p class="text-3xl font-bold text-indigo-600">{{ $stats['total_documents'] ?? 0 }}</p>
                </div>
                <div class="text-4xl">📄</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Catégories</p>
                    <p class="text-3xl font-bold text-green-600">{{ $stats['total_categories'] ?? 0 }}</p>
                </div>
                <div class="text-4xl">📁</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Tags</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $stats['total_tags'] ?? 0 }}</p>
                </div>
                <div class="text-4xl"></div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Vues</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $stats['total_views'] ?? 0 }}</p>
                </div>
                <div class="text-4xl">👁️</div>
            </div>
        </div>
    </div>

    {{-- Dashboard Admin --}}
    @if(auth()->user()->isAdmin())
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Documents Récents -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-bold mb-4">📄 Documents Récents</h2>
                    <div class="space-y-4">
                        @forelse($recent_documents ?? [] as $doc)
                            <div class="flex items-center justify-between border-b pb-4">
                                <div>
                                    <p class="font-medium">{{ $doc->title }}</p>
                                    <p class="text-sm text-gray-500">
                                        Par {{ $doc->user->name }} • {{ $doc->created_at->diffForHumans() }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-600"> {{ $doc->view_count }} vues</p>
                                    <p class="text-sm text-gray-600">⬇ {{ $doc->download_count }} téléchargements</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500">Aucun document</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Utilisateurs Actifs -->
            <div>
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-bold mb-4">👥 Utilisateurs Actifs</h2>
                    <div class="space-y-3">
                        @forelse($active_users ?? [] as $user)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                                <div>
                                    <p class="font-medium text-sm">{{ $user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->roles->first()->name ?? 'Lecteur' }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm">Aucun utilisateur</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Dashboard Contributeur --}}
    @if(auth()->user()->isContributor() && !auth()->user()->isAdmin())
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4">📄 Mes Documents</h2>
            <div class="space-y-4">
                @forelse(auth()->user()->documents->take(10) ?? [] as $doc)
                    <div class="flex items-center justify-between border-b pb-4">
                        <div>
                            <p class="font-medium">{{ $doc->title }}</p>
                            <p class="text-sm text-gray-500">
                                {{ $doc->category->name }} • {{ $doc->created_at->format('d/m/Y') }}
                                @if($doc->published_at)
                                    <span class="inline-block ml-2 px-2 py-1 bg-green-100 text-green-800 text-xs rounded">Publié</span>
                                @else
                                    <span class="inline-block ml-2 px-2 py-1 bg-yellow-100 text-yellow-800 text-xs rounded">Brouillon</span>
                                @endif
                            </p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('documents.edit', $doc) }}" class="text-indigo-600 hover:text-indigo-800 text-sm">Éditer</a>
                            <form action="{{ route('documents.destroy', $doc) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Vous n'avez pas encore uploadé de documents</p>
                @endforelse
            </div>
        </div>
    @endif

    {{-- Dashboard Lecteur --}}
    @if(auth()->user()->isReader())
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-bold mb-4"> Derniers Documents Publiés</h2>
            <div class="space-y-4">
                @forelse($recent_docs ?? [] as $doc)
                    <div class="flex items-center justify-between border-b pb-4">
                        <div>
                            <a href="{{ route('documents.show', $doc) }}" class="font-medium hover:text-indigo-600">{{ $doc->title }}</a>
                            <p class="text-sm text-gray-500">
                                {{ $doc->category->name }} • Par {{ $doc->user->name }}
                            </p>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('documents.show', $doc) }}" class="text-indigo-600 hover:text-indigo-800 text-sm">Voir</a>
                            <a href="{{ route('documents.download', $doc) }}" class="text-green-600 hover:text-green-800 text-sm">Télécharger</a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Aucun document disponible</p>
                @endforelse
            </div>
        </div>
    @endif
</div>
@endsection
