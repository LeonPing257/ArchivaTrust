@if (session('success'))
    <div class="rounded-md bg-green-50 p-4 mb-6">
        <div class="flex gap-3">
            <span class="text-green-600 text-xl">✓</span>
            <div class="flex-1">
                <h3 class="font-semibold text-green-800">Succès</h3>
                <p class="text-sm text-green-700">{{ session('success') }}</p>
            </div>
        </div>
    </div>
@endif

@if (session('error'))
    <div class="rounded-md bg-red-50 p-4 mb-6">
        <div class="flex gap-3">
            <span class="text-red-600 text-xl">✕</span>
            <div class="flex-1">
                <h3 class="font-semibold text-red-800">Erreur</h3>
                <p class="text-sm text-red-700">{{ session('error') }}</p>
            </div>
        </div>
    </div>
@endif

@if (session('warning'))
    <div class="rounded-md bg-yellow-50 p-4 mb-6">
        <div class="flex gap-3">
            <span class="text-yellow-600 text-xl">⚠</span>
            <div class="flex-1">
                <h3 class="font-semibold text-yellow-800">Attention</h3>
                <p class="text-sm text-yellow-700">{{ session('warning') }}</p>
            </div>
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="rounded-md bg-red-50 p-4 mb-6">
        <div class="flex gap-3">
            <span class="text-red-600 text-xl">✕</span>
            <div class="flex-1">
                <h3 class="font-semibold text-red-800">Erreurs de validation</h3>
                <ul class="text-sm text-red-700 list-disc list-inside mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
