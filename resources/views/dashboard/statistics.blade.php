@extends('layouts.app')

@section('title', 'Statistiques Détaillées')

@section('content')
<div class="space-y-8">
    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-8 h-8 bg-blue-100 text-blue-600 rounded-lg font-bold">�</span>
            <span class="ml-2">Statistiques Détaillées</span>
        </h1>
        <p class="text-gray-600 mt-2">Analyse complète du système d'archivage</p>
    </div>

    <!-- KPIs globaux -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card 
            title="Total des Accès" 
            :value="$totalAccesses" 
            icon="👁️"
            color="indigo" />
        <x-stat-card 
            title="Téléchargements" 
            :value="$totalDownloads" 
            icon="⬇️"
            color="blue" />
        <x-stat-card 
            title="Consultations" 
            :value="$totalViews" 
            icon="👀"
            color="green" />
    </div>

    <!-- Graphiques et analyses -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Accès par jour (derniers 30 jours) -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6"><span class="inline-flex items-center justify-center w-5 h-5 bg-indigo-100 text-indigo-700 rounded text-xs font-bold mr-2">📈</span>Accès des 30 Derniers Jours</h2>
            
            @if($accessesByDay->count() > 0)
                <div class="space-y-4">
                    @foreach($accessesByDay as $entry)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700">{{ \Carbon\Carbon::parse($entry->date)->format('d M Y') }}</span>
                            <div class="flex items-center gap-2">
                                <div class="w-32 bg-gray-200 rounded-full h-2">
                                    <div class="bg-indigo-600 h-2 rounded-full" 
                                        style="width: {{ ($entry->count / $accessesByDay->max('count') * 100) }}%"></div>
                                </div>
                                <span class="text-sm font-semibold text-gray-600 w-8 text-right">{{ $entry->count }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Aucune donnée" message="Pas d'accès enregistrés pour le moment" />
            @endif
        </div>

        <!-- Accès par utilisateur -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6"><span class="inline-flex items-center justify-center w-5 h-5 bg-indigo-100 text-indigo-700 rounded text-xs font-bold mr-2">👥</span>Accès par Utilisateur</h2>
            
            @if($accessesByUser->count() > 0)
                <div class="space-y-3">
                    @foreach($accessesByUser as $entry)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                            <div>
                                <p class="font-medium text-gray-900">{{ $entry->user->name ?? 'Utilisateur supprimé' }}</p>
                                <p class="text-xs text-gray-500">{{ $entry->user->email ?? '' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">{{ $entry->count }}</p>
                                <p class="text-xs text-gray-500">accès</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Aucun utilisateur" message="Attendez que les utilisateurs accèdent aux documents" />
            @endif
        </div>
    </div>

    <!-- Résumé -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-indigo-900 mb-2">Taux d'Accès</h3>
            <p class="text-3xl font-bold text-indigo-600">
                @if($totalAccesses > 0)
                    {{ round(($totalDownloads / $totalAccesses * 100), 1) }}%
                @else
                    N/A
                @endif
            </p>
            <p class="text-sm text-indigo-700 mt-1">de téléchargements</p>
        </div>

        <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-purple-900 mb-2">Accès Moyens par Jour</h3>
            <p class="text-3xl font-bold text-purple-600">
                @if($accessesByDay->count() > 0)
                    {{ round($accessesByDay->avg('count'), 0) }}
                @else
                    0
                @endif
            </p>
            <p class="text-sm text-purple-700 mt-1">sur les 30 derniers jours</p>
        </div>

        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-2">Utilisateurs Actifs</h3>
            <p class="text-3xl font-bold text-blue-600">{{ $accessesByUser->count() }}</p>
            <p class="text-sm text-blue-700 mt-1">utilisateurs uniques</p>
        </div>
    </div>

    <!-- Action de retour -->
    <div class="text-center">
        <a href="{{ route('dashboard') }}" class="inline-block bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition font-medium">
            ← Retour au Dashboard
        </a>
    </div>
</div>
@endsection
