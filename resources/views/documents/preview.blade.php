@extends('layouts.app')

@section('title', 'Aperçu - ' . $document->title)

@section('content')
<div class="space-y-6">
    <!-- En-tête -->
    <div class="flex justify-between items-center bg-white rounded-lg shadow p-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $document->title }}</h1>
            <p class="text-gray-600 text-sm mt-1">Aperçu du document</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('documents.download', $document) }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                ⬇️ Télécharger
            </a>
            <a href="{{ route('documents.show', $document) }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition font-semibold">
                ← Retour
            </a>
        </div>
    </div>

    <!-- Aperçu -->
    <div class="bg-white rounded-lg shadow p-6">
        @if($document->file_type === 'pdf')
            <!-- Aperçu PDF -->
            <div class="border-2 border-gray-200 rounded-lg overflow-hidden" style="height: 800px;">
                <iframe src="{{ Storage::url($document->file_path) }}#toolbar=1&navpanes=0&scrollbar=1" 
                    style="width: 100%; height: 100%; border: none;"></iframe>
            </div>
        @elseif(in_array($document->file_type, ['jpg', 'jpeg', 'png', 'gif']))
            <!-- Aperçu Image -->
            <div class="flex justify-center bg-gray-100 rounded-lg p-4">
                <img src="{{ Storage::url($document->file_path) }}" alt="{{ $document->title }}" class="max-h-[600px] rounded">
            </div>
        @else
            <!-- Type non supporté -->
            <div class="bg-yellow-50 border-2 border-yellow-300 rounded-lg p-12 text-center">
                <p class="text-4xl mb-3">⚠️</p>
                <p class="text-lg font-semibold text-yellow-900">Aperçu non disponible</p>
                <p class="text-yellow-700 mt-2">Le type de fichier <strong>{{ strtoupper($document->file_type) }}</strong> ne peut pas être affiché en aperçu.</p>
                <a href="{{ route('documents.download', $document) }}" class="mt-4 inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                    ⬇️ Télécharger le fichier
                </a>
            </div>
        @endif
    </div>

    <!-- Informations du document -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div>
                <p class="text-sm text-gray-600">Au:</p>
                <p class="font-semibold text-gray-900">{{ $document->user->name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Catégorie:</p>
                <p class="font-semibold text-gray-900">{{ $document->category->name ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Fichier:</p>
                <p class="font-semibold text-gray-900">{{ strtoupper($document->file_type) }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Taille:</p>
                <p class="font-semibold text-gray-900">{{ number_format($document->file_size / 1024 / 1024, 2) }} MB</p>
            </div>
        </div>
    </div>
</div>
@endsection
