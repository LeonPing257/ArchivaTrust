@extends('layouts.app')

@section('title', 'Dashboard Administrateur')

@section('content')
<div class="space-y-10 max-w-7xl mx-auto pb-12 font-sans text-gray-800">

    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 bg-white p-8 rounded-3xl shadow-xl shadow-gray-200/40 border border-gray-100/50">
        <div>
            <h1 class="text-3xl md:text-4xl font-black text-gray-900 tracking-tight flex items-center gap-5">
                <div class="p-3.5 bg-gradient-to-br from-indigo-600 to-blue-700 text-white rounded-2xl shadow-lg shadow-indigo-300/50">
                    <i class="ph-duotone ph-squares-four text-3xl"></i>
                </div>
                Dashboard Administrateur
            </h1>
            <p class="text-gray-500 font-medium mt-3 md:ml-20 flex items-center gap-2">
                <i class="ph-duotone ph-info text-lg"></i>
                Vue d'ensemble complète et pilotage du système d'archivage
            </p>
        </div>
        <a href="{{ route('dashboard.statistics') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:text-indigo-600 transition-all shadow-sm hover:shadow">
            <i class="ph-bold ph-chart-line-up text-lg"></i> Rapport complet
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card 
            title="Utilisateurs" 
            :value="$stats['totalUsers']" 
            class="ph-duotone ph-users" 
            color="blue" />
        <x-stat-card 
            title="Documents" 
            :value="$stats['totalDocuments']" 
            class="ph-duotone ph-files"
            color="purple" />
        <x-stat-card 
            title="Catégories" 
            :value="$stats['totalCategories']" 
            class="ph-duotone ph-folders"
            color="green" />
        <x-stat-card 
            title="Tags" 
            :value="$stats['totalTags']" 
            class="ph-duotone ph-hash"
            color="yellow" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white rounded-3xl shadow-xl shadow-gray-200/40 border border-gray-100/50 overflow-hidden">
            <div class="p-6 md:p-8 border-b border-gray-50 flex items-center gap-4">
                <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl"><i class="ph-duotone ph-chart-pie-slice text-2xl"></i></div>
                <h2 class="text-xl font-extrabold text-gray-900 tracking-tight">Documents par Catégorie</h2>
            </div>

            <div class="p-6 md:p-8">
                @if($stats['documentsPerCategory']->count() > 0)
                    <div class="space-y-6">
                        @foreach($stats['documentsPerCategory'] as $category)
                            <div class="flex items-center justify-between group">
                                <div class="flex items-center gap-3 w-1/3">
                                    <i class="ph-duotone ph-folder-notch text-indigo-400 text-xl group-hover:text-indigo-600 transition-colors"></i>
                                    <span class="text-gray-800 font-semibold truncate">{{ $category->name }}</span>
                                </div>
                                <div class="flex items-center gap-4 w-2/3 justify-end">
                                    <div class="w-full max-w-xs bg-gray-100 rounded-full h-3 overflow-hidden shadow-inner">
                                        <div class="bg-gradient-to-r from-indigo-500 to-blue-500 h-full rounded-full transition-all duration-1000 ease-out" style="width: {{ $stats['totalDocuments'] > 0 ? ($category->documents_count / $stats['totalDocuments'] * 100) : 0 }}%"></div>
                                    </div>
                                    <span class="text-sm font-black text-indigo-900 bg-indigo-50 px-3 py-1 rounded-lg">{{ $category->documents_count }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <x-empty-state title="Aucune catégorie" message="Créez des catégories pour commencer" />
                @endif
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/40 border border-gray-100/50 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex items-center gap-4">
                <div class="p-3 bg-amber-50 text-amber-600 rounded-xl"><i class="ph-duotone ph-tag text-2xl"></i></div>
                <h2 class="text-xl font-extrabold text-gray-900 tracking-tight">Tags Populaires</h2>
            </div>
            
            <div class="p-6">
                @if($stats['topTags']->count() > 0)
                    <div class="flex flex-wrap gap-3">
                        @foreach($stats['topTags'] as $tag)
                            <a href="{{ route('tags.show', $tag) }}" class="group flex items-center gap-2 bg-white border border-gray-200 hover:border-amber-300 hover:bg-amber-50 px-4 py-2.5 rounded-xl transition-all shadow-sm hover:shadow-md">
                                <i class="ph-bold ph-hash text-gray-400 group-hover:text-amber-500 transition-colors"></i>
                                <span class="font-bold text-gray-700 group-hover:text-gray-900">{{ $tag->name }}</span>
                                <span class="text-xs font-black bg-gray-100 group-hover:bg-amber-200 text-gray-600 group-hover:text-amber-800 px-2 py-0.5 rounded-md transition-colors">{{ $tag->usage_count }}</span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <x-empty-state title="Aucun tag" message="Créez des tags pour les documents" />
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/40 border border-gray-100/50 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex items-center gap-4">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-xl"><i class="ph-duotone ph-cloud-arrow-down text-2xl"></i></div>
                <h2 class="text-xl font-extrabold text-gray-900 tracking-tight">Top Téléchargements</h2>
            </div>
            <div class="p-4">
                @if($stats['topDownloads']->count() > 0)
                    <div class="space-y-1">
                        @foreach($stats['topDownloads']->take(10) as $doc)
                            <a href="{{ route('documents.show', $doc) }}" class="group flex items-center justify-between p-4 rounded-2xl hover:bg-blue-50/50 border border-transparent hover:border-blue-100 transition-all">
                                <div class="flex items-center gap-4 overflow-hidden">
                                    <div class="hidden sm:flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gray-50 border border-gray-100 group-hover:bg-white group-hover:border-blue-200 transition-colors">
                                        <i class="ph-duotone ph-file-pdf text-gray-400 group-hover:text-blue-500 text-xl"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-bold text-gray-800 truncate group-hover:text-blue-700 transition-colors">{{ $doc->title }}</p>
                                        <p class="text-xs text-gray-500 font-medium mt-1 flex items-center gap-1">
                                            <i class="ph-fill ph-user text-gray-400"></i> {{ $doc->user->name }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 bg-white shadow-sm border border-gray-100 px-3 py-1.5 rounded-lg group-hover:border-blue-300 transition-colors shrink-0">
                                    <i class="ph-bold ph-download-simple text-blue-500"></i>
                                    <span class="text-sm font-black text-gray-700">{{ $doc->download_count }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <x-empty-state title="Aucun document" message="Aucun téléchargement pour le moment" />
                @endif
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/40 border border-gray-100/50 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex items-center gap-4">
                <div class="p-3 bg-emerald-50 text-emerald-600 rounded-xl"><i class="ph-duotone ph-eye text-2xl"></i></div>
                <h2 class="text-xl font-extrabold text-gray-900 tracking-tight">Top Consultations</h2>
            </div>
            <div class="p-4">
                @if($stats['topViews']->count() > 0)
                    <div class="space-y-1">
                        @foreach($stats['topViews']->take(10) as $doc)
                            <a href="{{ route('documents.show', $doc) }}" class="group flex items-center justify-between p-4 rounded-2xl hover:bg-emerald-50/50 border border-transparent hover:border-emerald-100 transition-all">
                                <div class="flex items-center gap-4 overflow-hidden">
                                    <div class="hidden sm:flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gray-50 border border-gray-100 group-hover:bg-white group-hover:border-emerald-200 transition-colors">
                                        <i class="ph-duotone ph-file-text text-gray-400 group-hover:text-emerald-500 text-xl"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="font-bold text-gray-800 truncate group-hover:text-emerald-700 transition-colors">{{ $doc->title }}</p>
                                        <p class="text-xs text-gray-500 font-medium mt-1 flex items-center gap-1">
                                            <i class="ph-fill ph-user text-gray-400"></i> {{ $doc->user->name }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 bg-white shadow-sm border border-gray-100 px-3 py-1.5 rounded-lg group-hover:border-emerald-300 transition-colors shrink-0">
                                    <i class="ph-bold ph-eye text-emerald-500"></i>
                                    <span class="text-sm font-black text-gray-700">{{ $doc->view_count }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <x-empty-state title="Aucun document" message="Aucune consultation pour le moment" />
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-xl shadow-gray-200/40 border border-gray-100/50 overflow-hidden">
        <div class="p-6 md:p-8 border-b border-gray-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gray-50/30">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-rose-50 text-rose-600 rounded-xl"><i class="ph-duotone ph-clock-counter-clockwise text-2xl"></i></div>
                <h2 class="text-xl font-extrabold text-gray-900 tracking-tight">Accès Récents</h2>
            </div>
            <a href="{{ route('dashboard.statistics') }}" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:text-indigo-600 transition-all shadow-sm hover:shadow">
                <i class="ph-bold ph-chart-line-up text-lg"></i> Rapport complet
            </a>
        </div>

        @if($stats['recentAccessLogs']->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 border-b border-gray-100">
                            <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Utilisateur</th>
                            <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Document</th>
                            <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Action</th>
                            <th class="px-8 py-5 text-xs font-black text-gray-400 uppercase tracking-widest">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($stats['recentAccessLogs'] as $log)
                            <tr class="hover:bg-gray-50/50 transition-colors group">
                                <td class="px-8 py-5 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs ring-2 ring-white">
                                            {{ substr($log->user->name, 0, 2) }}
                                        </div>
                                        <span class="text-sm font-bold text-gray-900">{{ $log->user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <a href="{{ route('documents.show', $log->document) }}" class="flex items-center gap-2 text-sm font-semibold text-gray-600 hover:text-indigo-600 transition-colors">
                                        <i class="ph-duotone ph-file text-lg text-gray-400 group-hover:text-indigo-500"></i>
                                        <span class="truncate max-w-xs block">{{ $log->document->title }}</span>
                                    </a>
                                </td>
                                <td class="px-8 py-5 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-bold ring-1 ring-inset 
                                        {{ $log->action == 'téléchargement' ? 'bg-blue-50 text-blue-700 ring-blue-600/20' : 'bg-emerald-50 text-emerald-700 ring-emerald-600/20' }}">
                                        @if($log->action == 'téléchargement')
                                            <i class="ph-bold ph-download-simple"></i>
                                        @else
                                            <i class="ph-bold ph-eye"></i>
                                        @endif
                                        {{ ucfirst($log->action) }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 whitespace-nowrap text-sm text-gray-500 font-medium flex items-center gap-2">
                                    <i class="ph-duotone ph-calendar-blank text-gray-400"></i>
                                    {{ $log->accessed_at->diffForHumans() }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-12">
                <x-empty-state title="Aucun accès" message="L'historique des accès apparaîtra ici." />
            </div>
        @endif
    </div>
</div>
@endsection