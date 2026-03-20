@extends('layouts.app')

@section('title', 'Non Trouvé')

@section('content')
<div class="flex items-center justify-center min-h-screen">
    <div class="text-center max-w-md mx-auto p-8">
        <!-- Grand 404 -->
        <div class="text-9xl font-bold text-gray-200 mb-4">404</div>

        <!-- Message -->
        <h1 class="text-4xl font-bold text-gray-900 mb-3">Page non trouvée</h1>
        <p class="text-gray-600 text-lg mb-6">
            Désolé, la page que vous recherchez n'existe pas ou a été supprimée.
        </p>

        <!-- Illustration -->
        <div class="text-6xl mb-8">🔍</div>

        <!-- Suggestions -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
            <p class="text-blue-900 font-semibold mb-3">Que faire?</p>
            <ul class="text-sm text-blue-800 space-y-2 text-left">
                <li>✓ Vérifiez l'URL dans la barre d'adresse</li>
                <li>✓ Retournez à la page précédente</li>
                <li>✓ Utilisez le menu de navigation</li>
                <li>✓ Utilisez la fonction de recherche</li>
            </ul>
        </div>

        <!-- Boutons d'action -->
        <div class="space-y-3">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 w-full bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                <span class="inline-flex items-center justify-center w-5 h-5 bg-indigo-700 rounded text-sm font-bold">📊</span>
                Retour au Dashboard
            </a>
            <a href="{{ route('documents.index') }}" class="inline-flex items-center justify-center gap-2 w-full bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition font-semibold">
                📄 Parcourir les Documents
            </a>
            <a href="javascript:history.back()" class="inline-flex items-center justify-center gap-2 w-full bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300 transition font-semibold">
                ← Page Précédente
            </a>
        </div>
    </div>
</div>
@endsection
