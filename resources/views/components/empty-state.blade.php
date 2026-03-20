@props(['title' => 'Aucun résultat', 'message' => 'Il n\'y a rien à afficher ici.', 'action' => null])

<div class="bg-white rounded-lg shadow p-12 text-center">
    <!-- Icône -->
    <div class="text-6xl mb-4">📭</div>
    
    <!-- Titre -->
    <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $title }}</h3>
    
    <!-- Message -->
    <p class="text-gray-600 mb-6">{{ $message }}</p>
    
    <!-- Action (slot optionnel) -->
    @if($action)
        <div>{{ $action }}</div>
    @else
        {{ $slot }}
    @endif
</div>
