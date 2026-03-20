# Guide d'Implémentation - Exemples Pratiques

## Table des Matières

1. [Commandes de Setup](#commandes-de-setup)
2. [Exemples de Requêtes](#exemples-de-requêtes)
3. [Exemples de Routes](#exemples-de-routes)
4. [Exemples de Blade](#exemples-de-blade)
5. [Requêtes SQL Personnalisées](#requêtes-sql-personnalisées)
6. [Testings](#testings)

---

## Commandes de Setup

### Installation initiale

```bash
# 1. Cloner le projet
git clone <repo> archivage-doc
cd archivage-doc

# 2. Installer les dépendances
composer install
npm install

# 3. Copier la config
cp .env.example .env
php artisan key:generate

# 4. Configurer la DB dans .env
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=archivage_doc
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Créer les tables
php artisan migrate

# 6. Remplir les données de test
php artisan db:seed

# 7. Créer le lien symbolic pour storage
php artisan storage:link

# 8. Démarrer
php artisan serve
npm run dev  # (dans un autre terminal)
```

### Accès de test

```
URL: http://localhost:8000

Admin:
- Email: admin@archivage.local
- Password: password123

Contributeur:
- Email: contributeur@archivage.local
- Password: password123

Lecteur:
- Email: lecteur@archivage.local
- Password: password123
```

---

## Exemples de Requêtes

### Créer un document via API

```php
// Dans le contrôleur DocumentController
public function store(StoreDocumentRequest $request)
{
    // Validation effectuée automatiquement par la FormRequest
    $file = $request->file('file');
    $filename = time() . '_' . $file->getClientOriginalName();

    // Stocker le fichier
    $path = $file->storeAs(
        'documents/' . auth()->id(),
        $filename,
        'public'
    );

    // Créer l'enregistrement
    $document = Document::create([
        'title' => $request->input('title'),
        'description' => $request->input('description'),
        'file_path' => $path,
        'file_name' => $file->getClientOriginalName(),
        'file_type' => $file->getClientOriginalExtension(),
        'file_size' => $file->getSize(),
        'category_id' => $request->input('category_id'),
        'user_id' => auth()->id(),
        'published_at' => $request->has('publish') ? now() : null,
    ]);

    // Synchroniser les tags
    if ($request->has('tags')) {
        $document->syncTags($request->input('tags'));
    }

    return redirect()->route('documents.show', $document)
                   ->with('success', 'Document créé avec succès!');
}
```

### Recherche multicritère

```php
// Dans DocumentController::search()
public function search(Request $request)
{
    $query = Document::query();

    // Appliquer les filtres selon les critères
    $query->when($request->filled('keyword'), function ($q) use ($request) {
        return $q->search($request->input('keyword'));
    })
    ->when($request->filled('category_id'), function ($q) use ($request) {
        return $q->byCategory($request->input('category_id'));
    })
    ->when($request->filled('tag_id'), function ($q) use ($request) {
        $tag = Tag::find($request->input('tag_id'));
        return $tag ? $q->byTag($tag->slug) : $q;
    })
    ->when($request->filled('author_id'), function ($q) use ($request) {
        return $q->byAuthor($request->input('author_id'));
    })
    ->when(
        $request->filled('date_from') && $request->filled('date_to'),
        function ($q) use ($request) {
            return $q->betweenDates(
                $request->input('date_from'),
                $request->input('date_to')
            );
        }
    )
    ->when(
        !auth()->user()->isAdmin(),
        function ($q) {
            return $q->where('published_at', '!=', null)
                    ->orWhere('user_id', auth()->id());
        }
    )
    ->active();

    $documents = $query->with(['category', 'user', 'tags'])
                      ->orderBy('created_at', 'desc')
                      ->paginate(15);

    return view('documents.search-results', compact('documents'));
}
```

### Assigner les rôles à un utilisateur

```php
// Dans UserController::updateRoles()
public function updateRoles(AssignRoleRequest $request, User $user)
{
    // Synchroniser les rôles (remplacer les anciens)
    $user->syncRoles($request->input('roles'));

    // Log l'action (optionnel)
    activity()
        ->causedBy(auth()->user())
        ->performedOn($user)
        ->log('Rôles modifiés: ' . $request->input('roles'));

    return redirect()->route('users.show', $user)
                   ->with('success', 'Rôles mis à jour!');
}
```

### Obtenir l'historique d'accès d'un utilisateur

```php
// Dans UserController::accessHistory()
public function accessHistory(User $user)
{
    // Vérification de sécurité: admin ou propriétaire
    if (auth()->id() !== $user->id && !auth()->user()->isAdmin()) {
        abort(403, 'Accès non autorisé');
    }

    // Récupérer les logs avec pagination
    $accessLogs = $user->accessLogs()
                       ->with('document')
                       ->orderBy('accessed_at', 'desc')
                       ->paginate(50);

    return view('users.access-history', compact('user', 'accessLogs'));
}
```

### Télécharger un document

```php
// Dans DocumentController::download()
public function download(Document $document)
{
    // Vérifier que l'utilisateur peut télécharger
    $this->authorize('download', $document);

    // Enregistrer l'accès
    $document->logAccess(
        auth()->user(),
        'download',
        request()->ip(),
        request()->userAgent()
    );

    // Retourner le fichier
    return Storage::disk('public')
                 ->download($document->file_path, $document->file_name);
}
```

### Plugin/Extension: Ajouter un document à un tag existant

```php
// Quelque part dans le code
$document = Document::find(5);
$tag = Tag::find(3);

$document->addTag($tag); // Ajoute + incrémente le compteur

// Synchroniser plusieurs tags à la fois
$document->syncTags([1, 3, 5]); // Remplace les tags
```

---

## Exemples de Routes

```php
// routes/web.php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;

// ============ ROUTES PUBLIQUES ============
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ============ ROUTES AUTHENTIFIÉES ============
Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // DOCUMENTS
    Route::resource('documents', DocumentController::class);
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])
        ->name('documents.download');
    Route::get('documents/{document}/preview', [DocumentController::class, 'preview'])
        ->name('documents.preview');
    Route::get('/search', [DocumentController::class, 'search'])
        ->name('documents.search');

    // CATÉGORIES (ADMIN seulement)
    Route::middleware('role:administrateur')->group(function () {
        Route::resource('categories', CategoryController::class);
    });

    // TAGS (Contributeur+)
    Route::middleware('role:administrateur,contributeur')->group(function () {
        Route::resource('tags', TagController::class, ['only' => ['create', 'store']]);
    });

    // Tags (lecture seule pour tous)
    Route::get('tags', [TagController::class, 'index'])->name('tags.index');
    Route::get('tags/{tag}', [TagController::class, 'show'])->name('tags.show');

    // UTILISATEURS ET RÔLES (ADMIN seulement)
    Route::middleware('role:administrateur')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit-roles', [UserController::class, 'editRoles'])
            ->name('users.edit-roles');
        Route::put('/users/{user}/roles', [UserController::class, 'updateRoles'])
            ->name('users.update-roles');
        Route::get('/statistics', [DashboardController::class, 'statistics'])
            ->name('statistics');
    });

    // PROFIL UTILISATEUR (pour tous)
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/access-history', [UserController::class, 'accessHistory'])
        ->name('users.access-history');
});

// ============ AUTH ROUTES (Laravel Breeze) ============
require __DIR__ . '/auth.php';
```

---

## Exemples de Blade

### Liste des documents avec filtre

```blade
{{-- resources/views/documents/index.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Mes Documents</h1>
        @can('create', App\Models\Document::class)
            <a href="{{ route('documents.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
                + Nouveau document
            </a>
        @endcan
    </div>

    <!-- Filtres -->
    <form method="GET" action="{{ route('documents.index') }}" class="mb-6 bg-gray-100 p-4 rounded">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <!-- Recherche par mot-clé -->
            <div>
                <label class="block text-sm font-medium mb-1">Recherche</label>
                <input type="text" name="search" placeholder="Titre, description..."
                       value="{{ request('search') }}" class="w-full px-3 py-2 border rounded">
            </div>

            <!-- Catégorie -->
            <div>
                <label class="block text-sm font-medium mb-1">Catégorie</label>
                <select name="category" class="w-full px-3 py-2 border rounded">
                    <option value="">-- Toutes --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                                {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tags -->
            <div>
                <label class="block text-sm font-medium mb-1">Tag</label>
                <select name="tag" class="w-full px-3 py-2 border rounded">
                    <option value="">-- Tous les tags --</option>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}"
                                {{ request('tag') == $tag->id ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Bouton chercher -->
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Chercher
                </button>
            </div>
        </div>
    </form>

    <!-- Grille de documents -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse($documents as $document)
            @can('view', $document)
                <div class="bg-white rounded shadow hover:shadow-lg transition">
                    <div class="p-4 h-full flex flex-col">
                        <h3 class="font-semibold text-lg mb-2 line-clamp-2">
                            <a href="{{ route('documents.show', $document) }}" class="hover:text-blue-500">
                                {{ $document->title }}
                            </a>
                        </h3>

                        <p class="text-sm text-gray-600 mb-3 flex-grow line-clamp-3">
                            {{ Str::limit($document->description, 80) }}
                        </p>

                        <div class="border-t pt-2 mb-3">
                            <p class="text-xs text-gray-500">
                                Catégorie: <strong>{{ $document->category->name }}</strong>
                            </p>
                            <p class="text-xs text-gray-500">
                                Par: <strong>{{ $document->user->name }}</strong>
                            </p>
                        </div>

                        <!-- Tags -->
                        @if($document->tags->count())
                            <div class="mb-2 flex flex-wrap gap-1">
                                @foreach($document->tags as $tag)
                                    <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                                        {{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <!-- Actions -->
                        <div class="flex gap-2 mt-auto">
                            <a href="{{ route('documents.show', $document) }}"
                               class="flex-1 bg-blue-500 text-white px-2 py-1 text-center rounded text-sm">
                                Voir
                            </a>
                            @can('download', $document)
                                <a href="{{ route('documents.download', $document) }}"
                                   class="flex-1 bg-green-500 text-white px-2 py-1 text-center rounded text-sm">
                                    DL
                                </a>
                            @endcan
                            @can('update', $document)
                                <a href="{{ route('documents.edit', $document) }}"
                                   class="flex-1 bg-yellow-500 text-white px-2 py-1 text-center rounded text-sm">
                                    Edit
                                </a>
                            @endcan
                        </div>
                    </div>
                </div>
            @else
                <!-- Document non accessible -->
            @endcan
        @empty
            <div class="col-span-full text-center py-8 text-gray-500">
                Aucun document trouvé pour ces critères.
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $documents->links() }}
    </div>
</div>
@endsection
```

### Formulaire d'upload

```blade
{{-- resources/views/documents/create.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-2xl">
    <h1 class="text-3xl font-bold mb-6">Créer un nouveau document</h1>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong>Erreurs de validation:</strong>
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow">
        @csrf

        <!-- Titre -->
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium mb-1">Titre du document *</label>
            <input type="text" name="title" id="title" placeholder="Ex: Contrat de service..."
                   value="{{ old('title') }}" class="w-full px-3 py-2 border rounded @error('title') border-red-500 @enderror">
            @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" id="description" rows="4" placeholder="Description du document..."
                      class="w-full px-3 py-2 border rounded @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Fichier -->
        <div class="mb-4">
            <label for="file" class="block text-sm font-medium mb-1">Fichier (max 10 MB) *</label>
            <div class="border-2 border-dashed rounded p-4 text-center" id="drop-area">
                <input type="file" name="file" id="file" class="hidden"
                       accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                <p class="text-gray-500">
                    Cliquez ou glissez-déposez votre fichier
                </p>
                <p class="text-xs text-gray-400 mt-1">
                    Types autorisés: PDF, JPG, PNG, DOC, DOCX
                </p>
            </div>
            @error('file')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Catégorie -->
        <div class="mb-4">
            <label for="category_id" class="block text-sm font-medium mb-1">Catégorie *</label>
            <select name="category_id" id="category_id" class="w-full px-3 py-2 border rounded @error('category_id') border-red-500 @enderror">
                <option value="">-- Sélectionnez une catégorie --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->getFullPath() }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tags -->
        <div class="mb-4">
            <label for="tags" class="block text-sm font-medium mb-1">Tags</label>
            <div class="flex flex-wrap gap-2 mb-2">
                @foreach($tags as $tag)
                    <label class="flex items-center">
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                               {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                        <span class="ml-1 text-sm">{{ $tag->name }}</span>
                    </label>
                @endforeach
            </div>
            @error('tags')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Publier -->
        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="publish" {{ old('publish') ? 'checked' : '' }}>
                <span class="ml-2 text-sm">Publier le document immédiatement</span>
            </label>
        </div>

        <!-- Boutons -->
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Créer le document
            </button>
            <a href="{{ route('documents.index') }}" class="bg-gray-300 text-gray-800 px-4 py-2 rounded">
                Annuler
            </a>
        </div>
    </form>
</div>

<script>
// Drag and drop
const dropArea = document.getElementById('drop-area');
const fileInput = document.getElementById('file');

['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
    dropArea.addEventListener(eventName, preventDefaults, false);
});

function preventDefaults(e) {
    e.preventDefault();
    e.stopPropagation();
}

dropArea.addEventListener('drop', handleDrop, false);

function handleDrop(e) {
    const dt = e.dataTransfer;
    const files = dt.files;
    fileInput.files = files;
}

dropArea.addEventListener('click', () => fileInput.click());
</script>
@endsection
```

### Dashboard Admin

```blade
{{-- resources/views/dashboard/admin.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Dashboard Administrateur</h1>

    <!-- Statistiques -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-blue-500 text-white p-6 rounded shadow">
            <h3 class="text-sm font-medium mb-2">Total Utilisateurs</h3>
            <p class="text-3xl font-bold">{{ $stats['totalUsers'] }}</p>
        </div>
        <div class="bg-green-500 text-white p-6 rounded shadow">
            <h3 class="text-sm font-medium mb-2">Total Documents</h3>
            <p class="text-3xl font-bold">{{ $stats['totalDocuments'] }}</p>
        </div>
        <div class="bg-purple-500 text-white p-6 rounded shadow">
            <h3 class="text-sm font-medium mb-2">Catégories</h3>
            <p class="text-3xl font-bold">{{ $stats['totalCategories'] }}</p>
        </div>
        <div class="bg-orange-500 text-white p-6 rounded shadow">
            <h3 class="text-sm font-medium mb-2">Tags</h3>
            <p class="text-3xl font-bold">{{ $stats['totalTags'] }}</p>
        </div>
    </div>

    <!-- Documents les plus téléchargés -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-bold mb-4">📥 Top Téléchargements</h2>
            <table class="w-full text-sm">
                <tbody>
                    @forelse($stats['topDownloads'] as $doc)
                        <tr class="border-b">
                            <td class="py-2">{{ Str::limit($doc->title, 30) }}</td>
                            <td class="text-right font-bold">{{ $doc->download_count }} ⬇️</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="text-gray-500 py-3">Aucun donnée</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-bold mb-4">👁️ Top Consultations</h2>
            <table class="w-full text-sm">
                <tbody>
                    @forelse($stats['topViews'] as $doc)
                        <tr class="border-b">
                            <td class="py-2">{{ Str::limit($doc->title, 30) }}</td>
                            <td class="text-right font-bold">{{ $doc->view_count }} 👁️</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="text-gray-500 py-3">Aucun donnée</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Accès récents -->
    <div class="bg-white p-6 rounded shadow mb-6">
        <h2 class="text-xl font-bold mb-4">🔍 Accès Récents</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Utilisateur</th>
                        <th class="px-4 py-2 text-left">Document</th>
                        <th class="px-4 py-2 text-left">Action</th>
                        <th class="px-4 py-2 text-left">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stats['recentAccessLogs'] as $log)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $log->user->name }}</td>
                            <td class="px-4 py-2">{{ Str::limit($log->document->title, 30) }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    {{ $log->action === 'download' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="px-4 py-2 text-gray-500">{{ $log->accessed_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-gray-500 py-3 text-center">Aucun accès récent</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
```

---

## Requêtes SQL Personnalisées

### 1. Statistiques par catégorie

```php
// Dans un contrôleur ou rapport
$stats = Category::withCount('documents')
    ->where('parent_id', null)
    ->orderBy('documents_count', 'desc')
    ->get();

// Résultat:
// Category::$documents_count = nombre de documents dans cette catégorie
```

### 2. Utilisateurs les plus actifs

```php
$activeUsers = AccessLog::selectRaw('user_id, COUNT(*) as action_count')
    ->with('user')
    ->whereBetween('accessed_at', [now()->subMonth(), now()])
    ->groupBy('user_id')
    ->orderBy('action_count', 'desc')
    ->limit(10)
    ->get();
```

### 3. Tags orphelins (0 documents)

```php
$orphanTags = Tag::where('usage_count', 0)->get();

// Les supprimer:
Tag::where('usage_count', 0)->delete();
```

### 4. Documents jamais consultés

```php
$unvisited = Document::doesntHave('accessLogs')
    ->where('published_at', '!=', null)
    ->get();
```

### 5. Activité du jour

```php
$today = AccessLog::whereDate('accessed_at', today())
    ->selectRaw('action, COUNT(*) as count')
    ->groupBy('action')
    ->get();
```

---

## Testings

### Test d'autorisation

```php
// tests/Feature/DocumentPolicyTest.php

<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_reader_can_view_published_document()
    {
        // Arrange
        $reader = User::factory()->create();
        $reader->assignRole(Role::where('slug', 'lecteur')->first());

        $document = Document::factory()->create([
            'published_at' => now(),
        ]);

        // Act & Assert
        $this->assertTrue($reader->can('view', $document));
    }

    public function test_reader_cannot_view_unpublished_document()
    {
        // Arrange
        $reader = User::factory()->create();
        $reader->assignRole(Role::where('slug', 'lecteur')->first());

        $document = Document::factory()->create([
            'published_at' => null,
        ]);

        // Act & Assert
        $this->assertFalse($reader->can('view', $document));
    }

    public function test_contributor_can_update_own_document()
    {
        // Arrange
        $contributor = User::factory()->create();
        $contributor->assignRole(Role::where('slug', 'contributeur')->first());

        $document = Document::factory()->create([
            'user_id' => $contributor->id,
        ]);

        // Act & Assert
        $this->assertTrue($contributor->can('update', $document));
    }

    public function test_contributor_cannot_update_others_document()
    {
        // Arrange
        $contributor = User::factory()->create();
        $contributor->assignRole(Role::where('slug', 'contributeur')->first());

        $other = User::factory()->create();
        $document = Document::factory()->create([
            'user_id' => $other->id,
        ]);

        // Act & Assert
        $this->assertFalse($contributor->can('update', $document));
    }
}
```

### Test de recherche

```php
// tests/Feature/DocumentSearchTest.php

<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Document;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_by_keyword()
    {
        // Arrange
        $doc1 = Document::factory()->create(['title' => 'Contrat de service']);
        $doc2 = Document::factory()->create(['title' => 'Facture 2024']);
        $doc1->publish();
        $doc2->publish();

        // Act
        $results = Document::search('contrat')->active()->get();

        // Assert
        $this->assertCount(1, $results);
        $this->assertTrue($results->contains($doc1));
    }

    public function test_search_by_category()
    {
        // Arrange
        $cat = Category::factory()->create();
        $doc = Document::factory()->create(['category_id' => $cat->id]);
        $doc->publish();

        // Act
        $results = Document::byCategory($cat->id)->active()->get();

        // Assert
        $this->assertCount(1, $results);
        $this->assertTrue($results->contains($doc));
    }

    public function test_search_by_tag()
    {
        // Arrange
        $tag = Tag::factory()->create();
        $doc = Document::factory()->create();
        $doc->addTag($tag);
        $doc->publish();

        // Act
        $results = Document::byTag($tag->slug)->active()->get();

        // Assert
        $this->assertCount(1, $results);
        $this->assertTrue($results->contains($doc));
    }
}
```

---

## Support & Ressources

- 📚 [Laravel Documentation](https://laravel.com/docs)
- 🔐 [Laravel Policies](https://laravel.com/docs/authorization#creating-policies)
- 📝 [Form Requests](https://laravel.com/docs/validation#form-request-validation)
- 🏗️ [Eloquent Relations](https://laravel.com/docs/eloquent-relationships)
