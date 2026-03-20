@extends('layouts.app')

@section('title', 'Accès Refusé')

@section('content')
<div class="flex items-center justify-center min-h-screen">
    <div class="text-center max-w-md mx-auto p-8">
        <!-- Grand 403 -->
        <div class="text-9xl font-bold text-orange-200 mb-4">403</div>

        <!-- Message -->
        <h1 class="text-4xl font-bold text-gray-900 mb-3">Accès Refusé</h1>
        <p class="text-gray-600 text-lg mb-6">
            Vous n'avez pas les permissions nécessaires pour accéder à cette ressource.
        </p>

        <!-- Illustration -->
        <div class="text-6xl mb-8">🔐</div>

        <!-- Informations -->
        <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-8">
            <p class="text-orange-900 font-semibold mb-3">Raisons possibles:</p>
            <ul class="text-sm text-orange-800 space-y-2 text-left">
                <li>✓ Vous n'avez pas le rôle nécessaire pour cette action</li>
                <li>✓ Vous ne pouvez accéder que vos propres documents</li>
                <li>✓ L'administrateur doit vous donner les droits</li>
            </ul>
        </div>

        <!-- Boutons d'action -->
        <div class="space-y-3">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 w-full bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition font-semibold">
                <span class="inline-flex items-center justify-center w-5 h-5 bg-indigo-700 rounded text-sm font-bold">📊</span>
                Retour au Dashboard
            </a>
            <a href="{{ route('documents.index') }}" class="inline-flex items-center justify-center gap-2 w-full bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition font-semibold">
                📄 Tous les Documents
            </a>
            <a href="javascript:history.back()" class="inline-flex items-center justify-center gap-2 w-full bg-gray-200 text-gray-800 px-6 py-3 rounded-lg hover:bg-gray-300 transition font-semibold">
                ← Page Précédente
            </a>
        </div>

        <!-- Contact support -->
        <div class="mt-8 pt-8 border-t border-gray-200">
            <p class="text-gray-600 text-sm">
                Si vous pensez que c'est une erreur,<br>
                veuillez contacter l'administration.
            </p>
        </div>
    </div>
</div>
@endsection
