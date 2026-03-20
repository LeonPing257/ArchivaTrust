@props(['categories', 'level' => 0])

<div class="@if($level > 0) ml-6 border-l-2 border-gray-300 pl-4 @endif space-y-2">
    @foreach($categories as $category)
        <div class="py-2">
            <!-- Titre de catégorie avec actions -->
            <div class="flex items-center justify-between group">
                <div class="flex items-center gap-2 flex-1">
                    <!-- Icône de dépliage (pour les enfants) -->
                    @if($category->children->count() > 0)
                        <details class="cursor-pointer">
                            <summary class="flex items-center gap-2 font-semibold text-gray-800 hover:text-indigo-600 transition">
                                <span>▶</span>
                                <a href="{{ route('categories.show', $category) }}" class="hover:underline">
                                    {{ $category->name }}
                                </a>
                                <span class="text-xs text-gray-500">({{ $category->documents_count ?? 0 }} doc.)</span>
                            </summary>
                            
                            <!-- Enfants -->
                            <x-category-tree :categories="$category->children" :level="$level + 1" />
                        </details>
                    @else
                        <!-- Feuille sans enfants -->
                        <a href="{{ route('categories.show', $category) }}" class="flex items-center gap-2 text-gray-700 hover:text-indigo-600 transition">
                            <span class="text-gray-400"><span class="inline-flex items-center justify-center w-3 h-3 bg-gray-300 text-gray-700 rounded text-xs font-bold">D</span></span>
                            <span>{{ $category->name }}</span>
                            <span class="text-xs text-gray-500">({{ $category->documents_count ?? 0 }} doc.)</span>
                        </a>
                    @endif
                </div>

                <!-- Actions (admin seulement) -->
                @if(auth()->user()?->isAdmin())
                    <div class="opacity-0 group-hover:opacity-100 transition flex gap-1">
                        <a href="{{ route('categories.edit', $category) }}" class="text-yellow-600 hover:text-yellow-700" title="Modifier"><span class="inline-flex items-center justify-center w-4 h-4 bg-yellow-100 text-yellow-700 rounded text-xs font-bold">✏️</span></a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline"
                            onsubmit="return confirm('Êtes-vous certain ? Les documents ne seront pas supprimés.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-700" title="Supprimer"><span class="inline-flex items-center justify-center w-4 h-4 bg-red-100 text-red-700 rounded text-xs font-bold">✗</span></button>
                        </form>
                    </div>
                @endif
            </div>

            <!-- Description (optionnel) -->
            @if($category->description)
                <p class="text-xs text-gray-500 ml-6">{{ $category->description }}</p>
            @endif
        </div>
    @endforeach
</div>
