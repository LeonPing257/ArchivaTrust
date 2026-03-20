@props(['tags' => [], 'editable' => false, 'selectedIds' => []])

<div class="space-y-2">
    @if($editable)
        <!-- Mode sélection pour formulaires -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2">
            @foreach($tags as $tag)
                <label class="flex items-center p-2 border border-gray-300 rounded cursor-pointer hover:bg-gray-50 transition">
                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                        @checked(in_array($tag->id, $selectedIds))
                        class="rounded">
                    <span class="ml-2 text-sm">{{ $tag->name }}</span>
                    <span class="ml-auto text-xs text-gray-500">({{ $tag->usage_count ?? 0 }})</span>
                </label>
            @endforeach
        </div>
    @else
        <!-- Mode affichage -->
        <div class="flex flex-wrap gap-2">
            @forelse($tags as $tag)
                <a href="{{ route('tags.show', $tag) }}" 
                    class="inline-flex items-center bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium hover:bg-indigo-200 transition">
                    #{{ $tag->name }}
                    <span class="ml-2 text-xs text-indigo-600">({{ $tag->usage_count ?? 0 }})</span>
                </a>
            @empty
                <p class="text-gray-500 text-sm italic">Aucun tag</p>
            @endforelse
        </div>
    @endif
</div>
