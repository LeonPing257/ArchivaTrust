@extends('layouts.app')

@section('title', 'Erreur Serveur')

@section('content')
<div class="flex items-center justify-center min-h-screen">
    <div class="text-center max-w-md mx-auto p-8">
        <!-- Grand 500 -->
        <div class="text-9xl font-bold text-red-200 mb-4">500</div>

        <!-- Message -->
        <h1 class="text-4xl font-bold text-gray-900 mb-3">Erreur du Serveur</h1>
        <p class="text-gray-600 text-lg mb-6">
            Quelque chose s'est mal passé de notre côté. Nos équipes techniques ont été notifiées et travaillent à résoudre le problème.
        </p>

        <!-- Illustration -->
        <div class="text-6xl mb-8"><span class="text-8xl">⚠️</span></div>

        <!-- Message d'aide -->
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-8">
            <p class="text-red-900 font-semibold mb-3">Que faire?</p>
            <ul class="text-sm text-red-800 space-y-2 text-left">
                <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Attendez quelques moments et réessayez</li>
                <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Videz votre cache navigateur</li>
                <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Vérifiez votre connexion internet</li>
                <li><span class="inline-flex items-center justify-center w-3 h-3 bg-green-600 text-green-100 rounded text-xs font-bold mr-1">✓</span>Contactez le support si le problème persiste</li>
            </ul>
        </div>

        <!-- Boutons d'action -->
        <div class="space-y-3">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 w-full bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                <span class="inline-flex items-center justify-center w-5 h-5 bg-indigo-700 rounded text-sm font-bold">📊</span>
                Retour au Dashboard
            </a>
            <a href="{{ route('documents.index') }}" class="inline-flex items-center justify-center gap-2 w-full bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition font-semibold">
                <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-gray-600 rounded text-xs font-bold">D</span>Parcourir les Documents
            </a>
            <a href="javascript:location.reload()" class="inline-flex items-center justify-center gap-2 w-full bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300 transition font-semibold">
                <span class="inline-flex items-center justify-center w-4 h-4 bg-gray-800 text-gray-200 rounded text-xs font-bold">↻</span>Recharger la Page
            </a>
        </div>
    </div>
</div>
@endsection
