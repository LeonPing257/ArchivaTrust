@extends('layouts.app')

@section('title', 'Historique d\'Accès - ' . $user->name)

@section('content')
<div class="space-y-8">
    <!-- Breadcrumb -->
    <nav class="flex gap-2 text-sm text-gray-600 mb-4">
        <a href="{{ route('users.index') }}" class="hover:text-indigo-600 flex items-center gap-1"><i class="ph-duotone ph-users text-base"></i>Utilisateurs</a>
        <span>/</span>
        <a href="{{ route('users.show', $user) }}" class="hover:text-indigo-600 flex items-center gap-1"><i class="ph-duotone ph-user text-base"></i>{{ $user->name }}</a>
        <span>/</span>
        <span class="text-gray-900 font-semibold">Historique d'Accès</span>
    </nav>

    <!-- En-tête -->
    <div>
        <h1 class="text-4xl font-bold text-gray-900 flex items-center gap-3">
            <div class="p-2 bg-rose-50 text-rose-600 rounded-lg"><i class="ph-bold ph-clock-counter-clockwise text-2xl"></i></div> Historique d'Accès
        </h1>
        <p class="text-gray-600 mt-2">{{ $user->name }} ({{ $user->email }})</p>
    </div>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <x-stat-card 
            title="Total des Accès"
            :value="$accessLogs->total()"
            icon=""
            color="indigo" />
        <x-stat-card 
            title="Téléchargements"
            :value="$accessLogs->where('action', 'download')->count()"
            icon=""
            color="blue" />
        <x-stat-card 
            title="Consultations"
            :value="$accessLogs->where('action', 'preview')->count()"
            icon=""
            color="green" />
    </div>

    <!-- Tableau complet -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($accessLogs->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Document</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Catégorie</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Action</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Date & Heure</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Adresse IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($accessLogs as $log)
                            <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                    @if($log->document && !$log->document->trashed())
                                        <a href="{{ route('documents.show', $log->document) }}" class="font-medium text-gray-900 hover:text-indigo-600 truncate block flex items-center gap-2">
                                            <i class="ph-bold ph-file text-indigo-600"></i> {{ $log->document->title }}
                                        </a>
                                    @else
                                        <span class="font-medium text-gray-500 italic truncate block flex items-center gap-2">
                                            <i class="ph-bold ph-file text-gray-400"></i> {{ $log->document ? $log->document->title . ' (supprimé)' : 'Document supprimé' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-700">
                                    {{ $log->document && !$log->document->trashed() ? ($log->document->category->name ?? 'N/A') : 'N/A' }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold rounded-full 
                                        @if($log->action === 'download') bg-blue-100 text-blue-800
                                        @elseif($log->action === 'preview') bg-green-100 text-green-800
                                        @else bg-gray-100 text-gray-800
                                        @endif">
                                        @if($log->action === 'download')
                                            <i class="ph-bold ph-download-simple"></i>
                                        @elseif($log->action === 'preview')
                                            <i class="ph-bold ph-eye"></i>
                                        @else
                                            <i class="ph-bold ph-checkmark"></i>
                                        @endif
                                        {{ ucfirst($log->action) }}
                                    </span>
                                </td>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-700">{{ $log->accessed_at->format('d/m/Y H:i:s') }}</td>
                                <td class="px-6 py-4 text-gray-600 font-mono text-xs">{{ $log->ip_address }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t">
                {{ $accessLogs->links() }}
            </div>
        @else
            <div class="p-12 text-center">
                <x-empty-state 
                    title="Aucun accès enregistré"
                    message="{{ $user->name }} n'a accédé à aucun document pour le moment." />
            </div>
        @endif
    </div>

    <!-- Retour -->
    <div class="text-center">
        <a href="{{ route('users.show', $user) }}" class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
            ← Retour au Profil
        </a>
    </div>
</div>
@endsection
