# Quick Reference - Commandes & Concepts Clés

## 🚀 Commandes Essentielles

### Setup Initial

```bash
# Cloner et installer
git clone <repo> && cd archivage-doc
composer install && npm install

# Configuration
cp .env.example .env && php artisan key:generate

# Database
php artisan migrate:fresh --seed

# Storage
php artisan storage:link

# Lancer
php artisan serve &
npm run dev
```

### Development

```bash
# Créer une migration
php artisan make:migration create_table_name

# Créer un model
php artisan make:model ModelName -mcr

# Créer une policy
php artisan make:policy ModelNamePolicy --model=ModelName

# Créer un controller
php artisan make:controller ControllerName --resource

# Créer une form request
php artisan make:request FormRequestName

# Tests
php artisan test
php artisan test --filter TestName
```

### Database

```bash
# Migrer
php artisan migrate

# Rollback
php artisan migrate:rollback

# Reset complet
php artisan migrate:fresh --seed

# Seed spécifique
php artisan db:seed --class=RoleSeeder
```

---

## 🔐 RBAC en 3 Secondes

### 3 Rôles

```php
// admin@archivage.local    → ADMINISTRATEUR (all access)
// contrib@archivage.local  → CONTRIBUTEUR  (create own)
// reader@archivage.local   → LECTEUR       (read only)
```

### Check Rôle

```php
// Dans Controller
if (auth()->user()->isAdmin()) { ... }
if (auth()->user()->hasRole('contributeur')) { ... }

// Dans Route
Route::middleware('role:administrateur')->group(function () { ... });

// Dans Policy
public function update(User $user, Document $doc): bool
{
    return $user->isAdmin() || $user->id === $doc->user_id;
}
```

---

## 📊 Models Clés

### User

```php
auth()->user()->hasRole('slug');           // bool
auth()->user()->assignRole($role);          // assign
auth()->user()->roles;                      // BelongsToMany
auth()->user()->documents;                  // HasMany
auth()->user()->accessLogs;                 // HasMany
```

### Document

```php
$doc->search($keyword);                     // scope: titre + desc
$doc->byCategory($id);                      // scope: filter category
$doc->byTag('important');                   // scope: filter tag
$doc->byAuthor($userId);                    // scope: filter author
$doc->betweenDates($from, $to);             // scope: date range
$doc->active();                             // scope: not archived
$doc->published();                          // scope: published_at != null

$doc->publish();                            // set published_at = now()
$doc->archive();                            // is_archived = true
$doc->addTag($tag);                         // add + increment counter
$doc->syncTags([1,2,3]);                    // replace all tags
$doc->logAccess(auth()->user(), 'view');    // record access
```

### Category

```php
$cat->parent();                             // BelongsTo parent
$cat->children();                           // HasMany enfants
$cat->getFullPath();                        // "Parent > Enfant"
$cat->documents();                          // HasMany documents
```

---

## 🔍 Recherche Avancée

### Query Builder Pattern

```php
Document::query()
    ->when($search, fn($q) => $q->search($search))
    ->when($category_id, fn($q) => $q->byCategory($category_id))
    ->when($tag_id, fn($q) => $q->byTag($tag->slug))
    ->when($date_from && $date_to, fn($q) => $q->betweenDates($date_from, $date_to))
    ->when($file_type, fn($q) => $q->byFileType($file_type))
    ->when(!auth()->user()->isAdmin(),
        fn($q) => $q->where('published_at', '!=', null)
                    ->orWhere('user_id', auth()->id())
    )
    ->active()
    ->with(['category', 'user', 'tags'])
    ->paginate(15);
```

### Full-Text Search

```sql
-- Index exists in documents table
SELECT * FROM documents
WHERE MATCH(title, description) AGAINST('word' IN BOOLEAN MODE)
```

---

## 🛡️ Sécurité Couche par Couche

### 1️⃣ Middleware

```php
Route::middleware('role:administrateur')->group(...);
// → Check rôle avant d'atteindre le controller
```

### 2️⃣ Form Request

```php
class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool {
        return $this->user()->isContributor();
    }

    public function rules(): array {
        return ['file' => 'file|max:10240'];
    }
}
```

### 3️⃣ Policy

```php
class DocumentPolicy
{
    public function delete(User $user, Document $document): bool {
        return $user->isAdmin() || $user->id === $document->user_id;
    }
}

// Dans Controller:
$this->authorize('delete', $document);
```

---

## 📁 Fichier Upload: Le Flux Complet

```php
// 1. Formulaire HTML
<form method="POST" action="/documents" enctype="multipart/form-data">
    <input type="file" name="file">
    <input type="text" name="title">
    <input type="text" name="category_id">
</form>

// 2. Route
POST /documents → DocumentController::store()

// 3. Middleware + Auth
middleware('auth') → user est connecté ✓

// 4. Form Request Validation
StoreDocumentRequest::authorize() → isContributor() ✓
StoreDocumentRequest::rules()    → file|max:10240 ✓

// 5. Controller
$file = $request->file('file');
$path = $file->storeAs('documents/' . auth()->id(), time() . '_' . $file->getClientOriginalName(), 'public');

$doc = Document::create([
    'file_path' => $path,
    'file_type' => $file->getClientOriginalExtension(),
    'file_size' => $file->getSize(),
    'user_id' => auth()->id(),
    ...
]);

// 6. File Storage
storage/app/public/documents/{user_id}/timestamp_filename.ext

// 7. Database
INSERT INTO documents (file_path, file_type, file_size, user_id, ...)

// 8. Accès
GET /documents/{doc}/download
→ DocumentPolicy::download() ✓
→ Document->logAccess() → access_logs
→ Storage::download(file_path)
```

---

## 📊 Accès aux Documents: Logging Automatique

```php
// Lors de chaque accès
$document->logAccess(
    auth()->user(),           // user_id
    'view|download|preview',  // action
    request()->ip(),          // ip_address
    request()->userAgent()    // user_agent
);

// Crée un AccessLog avec action + timestamps
// Et incrémente document->view_count ou download_count

// L'admin peut voir:
AccessLog::whereDate('accessed_at', today())->count();
// "Combien de consultations aujourd'hui?"

Document::orderBy('download_count', 'desc')->take(10);
// "Les 10 documents les plus téléchargés"
```

---

## 🎯 Cas d'Usage Rapide

### 1. Contributeur Upload

```
POST /documents
│
├─ StoreDocumentRequest::authorize()
│  └─ isContributor() ✓
│
├─ StoreDocumentRequest::rules()
│  └─ file|max:10240, category exists, tags exist ✓
│
├─ DocumentController::store()
│  ├─ Storage::put(file)
│  ├─ Document::create(...)
│  └─ $doc->syncTags($tags)
│
└─ Created ✓
```

### 2. Lecteur Search

```
GET /documents?search=contrat&category=1&tag=important
│
├─ DocumentController::index()
│
├─ $query->search('contrat')
│  └─ WHERE title LIKE '%contrat%' OR description...
│
├─ $query->byCategory(1)
│  └─ WHERE category_id = 1
│
├─ $query->byTag('important')
│  └─ WHERE id IN (SELECT... WHERE tag.slug = 'important')
│
└─ Results paginated ✓
```

### 3. Admin Dashboard

```
GET /dashboard
│
├─ DashboardController::index()
│  └─ isAdmin() → adminDashboard()
│
├─ Stats:
│  ├─ User::count() → 150
│  ├─ Document::count() → 5000
│  ├─ Tag::count() → 200
│  └─ Document::orderBy('download_count') → Top 10
│
└─ View with charts ✓
```

---

## 🧪 Testing Patterns

```php
// Test Policy
public function test_contributor_cannot_delete_others_doc()
{
    $contrib = User::factory()->create();
    $contrib->assignRole(Role::first());

    $other_doc = Document::factory()->create(['user_id' => 99]);

    $this->assertFalse($contrib->can('delete', $other_doc));
}

// Test Search
public function test_search_by_category()
{
    $docs = Document::factory(5)->create(['category_id' => 1]);
    $results = Document::byCategory(1)->get();

    $this->assertCount(5, $results);
}

// Test Authorization
$this->actingAs($user)
     ->post('/documents', [...])
     ->assertStatus(201);
```

---

## 🔧 config/app.php & bootstrap/app.php

### Policies Auto-Discovery

Laravel 11 découvre automatiquement les policies dans `App\Policies`:

```php
// Pas besoin d'enregistrer manuellement!
// Les policies sont trouvées par convention:
// Document → DocumentPolicy
// Category → CategoryPolicy
```

### Middleware Registration

```php
// bootstrap/app.php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'role' => EnsureUserHasRole::class,
        'log-doc' => LogDocumentAccess::class,
    ]);
})

// Usage:
Route::middleware('role:contributeur')->group(...);
```

---

## 🎨 Blade Directives Utiles

```php
@can('view', $document)
    Montrer le lien de vue
@else
    Montrer un message d'accès refusé
@endcan

@auth
    Affichage si connecté
@guest
    Affichage si pas connecté
@endauth

@if(auth()->user()->isAdmin())
    Panel d'admin
@endif

@foreach($documents as $doc)
    {{ $doc->title }}
@empty
    Aucun document
@endforeach

{{ $doc->title ?? 'Sans titre' }}
```

---

## 💾 Backup & Restore

```bash
# Backup BD
mysqldump -u user -p db > backup_$(date +%Y%m%d).sql

# Backup files
tar -czf documents_backup.tar.gz storage/app/public/documents/

# Restore BD
mysql -u user -p db < backup_20260302.sql

# Restore files
tar -xzf documents_backup.tar.gz -C /
```

---

## 📈 Performance Tips

```php
// ✅ Bon: Eager Load
$docs = Document::with(['category', 'user', 'tags'])
                ->paginate();

// ❌ Mauvais: N+1 Queries
foreach($docs as $doc) {
    echo $doc->category->name; // Query par itération!
}

// ✅ Bon: Uses Scopes
Document::search($keyword)->byCategory($cat)->active()->get();

// ❌ Mauvais: Raw queries
DB::select("SELECT * FROM documents WHERE title LIKE ?", [$keyword]);

// ✅ Bon: Pagination
Document::paginate(15);

// ❌ Mauvais: Charger tout
Document::all(); // Too much data!
```

---

## 🔗 Relations Quick Reference

```ruby
User
  ├─ belongsToMany(Role) via role_user
  ├─ hasMany(Document)
  └─ hasMany(AccessLog)

Role
  └─ belongsToMany(User)

Document
  ├─ belongsTo(Category)
  ├─ belongsTo(User)
  ├─ belongsToMany(Tag) via document_tag
  └─ hasMany(AccessLog)

Category
  ├─ belongsTo(Category) parent_id
  └─ hasMany(Category) children

Tag
  └─ belongsToMany(Document)

AccessLog
  ├─ belongsTo(User)
  └─ belongsTo(Document)
```

---

## 🚀 Deploy Checklist

```
☐ .env configuré (DB, APP_KEY, etc.)
☐ php artisan migrate
☐ php artisan db:seed
☐ php artisan storage:link
☐ php artisan optimize
☐ php artisan config:cache
☐ npm run build
☐ HTTPS/SSL aktivieren
☐ Firewall règles
☐ Backup stratégie
☐ Monitoring setup
☐ Email configuration
```

---

## 📞 Common Issues & Solutions

| Problème                   | Solution                                  |
| -------------------------- | ----------------------------------------- |
| "SQLSTATE file not found"  | `php artisan migrate:fresh --seed`        |
| "Class not found"          | `composer dump-autoload`                  |
| "Permission denied upload" | `php artisan storage:link`                |
| "404 on download"          | Vérifie le chemin du fichier dans la BD   |
| "Policy not firing"        | Vérifie `authorize()` methode dans Policy |
| "Middleware not working"   | Enregistre dans `bootstrap/app.php`       |
| "N+1 queries"              | Utilise `with([...])` pour eager load     |

---

## 📚 Ressources

- [Laravel Docs](https://laravel.com/docs)
- [Eloquent Relations](https://laravel.com/docs/eloquent-relationships)
- [Authorization](https://laravel.com/docs/authorization)
- [Validation](https://laravel.com/docs/validation)
- [Storage](https://laravel.com/docs/filesystem)

---

**Keep it Simple. Make it Secure. Scale with Confidence.** 🚀
