@props(['title', 'value', 'icon' => '�', 'change' => null, 'color' => 'indigo'])

<div class="bg-white rounded-lg shadow p-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-gray-600 text-sm font-medium">{{ $title }}</p>
            <p class="text-3xl font-bold text-{{ $color }}-600 mt-2">{{ $value }}</p>
            @if($change)
                <p class="text-xs text-green-600 mt-2">{{ $change }}</p>
            @endif
        </div>
        <div class="text-4xl">{{ $icon }}</div>
    </div>
</div>
