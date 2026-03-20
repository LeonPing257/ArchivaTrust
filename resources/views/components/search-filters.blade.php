@props(['categories' => [], 'tags' => []])

<form action="{{ route('documents.search') }}" method="GET" class="space-y-4">
    <!-- Recherche textuelle -->
    <div>
        <label for="search" class="block text-sm font-medium text-gray-700 mb-2"><span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">?</span>Rechercher</label>
        <input type="text" id="search" name="search" placeholder="Titre ou description..." 
            value="{{ request('search') }}"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Catégorie -->
        <div>
            <label for="category" class="block text-sm font-medium text-gray-700 mb-2"><span class="inline-flex items-center justify-center w-4 h-4 bg-amber-100 text-amber-700 rounded text-xs font-bold mr-1">F</span> Catégorie</label>
            <select id="category" name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                <option value="">-- Toutes --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Tag -->
        <div>
            <label for="tag" class="block text-sm font-medium text-gray-700 mb-2"><span class="inline-flex items-center justify-center w-4 h-4 bg-yellow-100 text-yellow-700 rounded text-xs font-bold mr-1">#</span> Tag</label>
            <select id="tag" name="tag" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                <option value="">-- Tous --</option>
                @foreach($tags as $tag)
                    <option value="{{ $tag->slug }}" @selected(request('tag') == $tag->slug)>
                        {{ $tag->name }} ({{ $tag->documents_count ?? 0 }})
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Auteur -->
        <div>
            <label for="author" class="block text-sm font-medium text-gray-700 mb-2"><span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">A</span> Auteur</label>
            <select id="author" name="author" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
                <option value="">-- Tous --</option>
                @foreach(\App\Models\User::whereHas('documents')->get() as $user)
                    <option value="{{ $user->id }}" @selected(request('author') == $user->id)>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Plage de dates -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="date_from" class="block text-sm font-medium text-gray-700 mb-2"><span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">D</span> Du</label>
            <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
            <label for="date_to" class="block text-sm font-medium text-gray-700 mb-2"><span class="inline-flex items-center justify-center w-4 h-4 bg-gray-300 text-gray-700 rounded text-xs font-bold mr-1">D</span> Au</label>
            <input type="date" id="date_to" name="date_to" value="{{ request('date_to') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500">
        </div>
    </div>

    <!-- Boutons -->
    <div class="flex gap-3 pt-2">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition font-medium">
            <span class="inline-flex items-center justify-center w-4 h-4 bg-white text-indigo-600 rounded text-xs font-bold mr-1">?</span>Rechercher
        </button>
        <a href="{{ route('documents.index') }}" class="bg-gray-300 text-gray-800 px-6 py-2 rounded-lg hover:bg-gray-400 transition font-medium">
            Réinitialiser
        </a>
    </div>
</form>
