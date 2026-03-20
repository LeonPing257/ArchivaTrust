# Architecture - Logiciel d'Archivage Documentaire

## Table des Matières

1. [Vue d'ensemble](#vue-densemble)
2. [Architecture technique](#architecture-technique)
3. [Diagramme relationnel](#diagramme-relationnel)
4. [Structure des dossiers](#structure-des-dossiers)
5. [Modèles de données](#modèles-de-données)
6. [Système RBAC](#système-rbac)
7. [Flux de traitement](#flux-de-traitement)
8. [Recherche avancée](#recherche-avancée)
9. [Bonnes pratiques](#bonnes-pratiques)

---

## Vue d'ensemble

Le système d'archivage documentaire est une application **Laravel 11** permettant aux organisations de gérer de manière efficace leurs documents numériques avec :

- ✅ Upload sécurisé de documents
- ✅ Classification hiérarchique par catégories
- ✅ Tagging flexible et dynamique
- ✅ Recherche multicritère avancée
- ✅ Gestion des rôles et permissions (RBAC)
- ✅ Traçabilité complète des accès
- ✅ Contrôle d'accès granulaire via Policies

---

## Architecture technique

### Stack Technique

```
Framework:        Laravel 11
PHP:              8.2+
Base de données:  MySQL 8.0+
Frontend:         Blade + TailwindCSS
Authentification: Laravel Breeze
ORM:              Eloquent
Stockage:         Laravel Storage (disque public)
Validation:       Form Request classes
Authorization:    Policies + Gates + Middleware RBAC
```

### Principes Architecturaux

- **MVC Propre** : Séparation stricte entre Model, View, et Controller
- **Repository Pattern** : Les queries complexes sont dans les scopes du Model
- **Form Request** : Validation centralisée et autorisation du côté de la requête
- **Policies** : Autorisation granulaire et réutilisable
- **Middleware** : Filtrage des accès au niveau des routes
- **Soft Deletes** : Archivage logique des documents
- **Timestamps** : Audit automatique créé*à/modifié*à

---

## Diagramme relationnel

```sql
┌─────────────────┐
│     USERS       │
├─────────────────┤
│ id (PK)         │
│ name            │
│ email (UNIQUE)  │◄──────┐
│ password        │       │ 1:N
│ email_verified  │       │
│ created_at      │       │
│ updated_at      │       │
└─────────────────┘       │
        │ M:N             │
        │ (role_user)     │
        │                 │
        ▼                 │
┌─────────────────┐       │
│     ROLES       │       │
├─────────────────┤       │
│ id (PK)         │       │
│ name            │       │
│ slug            │       │
│ description     │       │
└─────────────────┘       │
                          │
        ┌──────────────────┤
        │                  │
        ▼ 1:N              ▼ 1:N (user_id)
┌───────────────────────────────────────┐
│        DOCUMENTS                      │
├───────────────────────────────────────┤
│ id (PK)                               │
│ title                                 │
│ description                           │
│ file_path                             │
│ file_name                             │
│ file_type                             │
│ file_size                             │
│ category_id (FK) ──┐                  │
│ user_id (FK)──────┼─────────┘         │
│ download_count    │                   │
│ view_count        │                   │
│ is_archived       │                   │
│ published_at      │                   │
│ created_at        │                   │
│ updated_at        │                   │
│ deleted_at        │                   │
└───────────────────────────────────────┘
        │ M:N
        │ (document_tag)
        │
        ▼
┌─────────────────┐
│     TAGS        │
├─────────────────┤
│ id (PK)         │
│ name            │
│ slug            │
│ description     │
│ usage_count     │
│ created_at      │
│ updated_at      │
└─────────────────┘

┌─────────────────────┐
│   CATEGORIES        │
├─────────────────────┤
│ id (PK)             │
│ name                │
│ slug                │
│ description         │
│ parent_id (FK)◄─────┤─ Self-referencing (hiérarchie)
│ order               │
│ is_active           │
│ created_at          │
│ updated_at          │
└─────────────────────┘
        ▲
        │ 1:N
        │ (category_id)
        │
┌───────────────────┐
│   ACCESS_LOGS     │
├───────────────────┤
│ id (PK)           │
│ user_id (FK)      │
│ document_id (FK)  │
│ action            │ ← view|download|preview
│ ip_address        │
│ user_agent        │
│ accessed_at       │
└───────────────────┘
```

---

## Structure des dossiers

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php      (Dashboards par rôle)
│   │   ├── DocumentController.php       (CRUD + recherche + téléchargement)
│   │   ├── CategoryController.php       (Gestion des catégories)
│   │   ├── TagController.php            (Gestion des tags)
│   │   └── UserController.php           (Gestion utilisateurs/rôles)
│   ├── Middleware/
│   │   ├── EnsureUserHasRole.php        (Check rôle: auth()->user()->hasRole('slug'))
│   │   └── LogDocumentAccess.php        (Enregistre après chaque accès)
│   ├── Requests/
│   │   ├── StoreDocumentRequest.php     (Validation + autorisation upload)
│   │   ├── UpdateDocumentRequest.php    (Validation + autorisation modification)
│   │   ├── StoreCategoryRequest.php     (Validation catégories)
│   │   ├── StoreTagRequest.php          (Validation tags)
│   │   └── AssignRoleRequest.php        (Validation assignation rôles)
│   └── Requests/
├── Models/
│   ├── User.php                         (Relations: roles, documents, accessLogs)
│   ├── Document.php                     (Scopes: search, byCategory, byTag, etc.)
│   ├── Category.php                     (Hiérarchie: parent/children)
│   ├── Tag.php                          (Compteur d'utilisation)
│   ├── Role.php                         (Rôles RBAC)
│   └── AccessLog.php                    (Historique des accès)
├── Policies/
│   ├── DocumentPolicy.php               (view, create, update, delete, download)
│   ├── CategoryPolicy.php               (view, create, update, delete)
│   └── TagPolicy.php                    (view, create, update, delete)
└── Casts/
    └── (si besoin pour conversions)

database/
├── migrations/
│   ├── *_create_roles_table.php
│   ├── *_create_role_user_table.php
│   ├── *_create_categories_table.php
│   ├── *_create_tags_table.php
│   ├── *_create_documents_table.php
│   ├── *_create_document_tag_table.php
│   └── *_create_access_logs_table.php
├── seeders/
│   ├── RoleSeeder.php                   (Crée: admin, contributeur, lecteur)
│   ├── UserSeeder.php                   (Crée users de test)
│   ├── CategorySeeder.php               (Démonstration de hiérarchie)
│   ├── TagSeeder.php                    (Tags courants)
│   └── DatabaseSeeder.php               (Orchestration)

resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php                (Layout principal avec navbar)
│   ├── dashboard/
│   │   ├── admin.blade.php              (Statistiques globales)
│   │   ├── contributor.blade.php        (Mes documents)
│   │   └── reader.blade.php             (Documents récents)
│   ├── documents/
│   │   ├── index.blade.php              (Liste paginée avec filtres)
│   │   ├── create.blade.php             (Formulaire d'upload)
│   │   ├── show.blade.php               (Affichage document)
│   │   ├── edit.blade.php               (Modification)
│   │   ├── preview.blade.php            (Aperçu PDF/Image)
│   │   └── search-results.blade.php     (Résultats recherche)
│   ├── categories/
│   │   ├── index.blade.php              (Hiérarchie)
│   │   ├── create.blade.php             (Nouvelle catégorie)
│   │   ├── show.blade.php               (Documents de la catégorie)
│   │   └── edit.blade.php               (Modification)
│   ├── tags/
│   │   ├── index.blade.php              (Cloud de tags)
│   │   ├── create.blade.php             (Nouveau tag)
│   │   ├── show.blade.php               (Documents du tag)
│   │   └── edit.blade.php               (Modification)
│   ├── users/
│   │   ├── index.blade.php              (Liste utilisateurs - ADMIN)
│   │   ├── show.blade.php               (Profil utilisateur)
│   │   ├── edit-roles.blade.php         (Assignation rôles - ADMIN)
│   │   └── access-history.blade.php     (Historique accès)
│   └── auth/
│       └── (géré par Laravel Breeze)

routes/
├── web.php                              (Routes publiques + auth)
├── api.php                              (à implémenter si besoin)
└── console.php

config/
├── app.php
├── auth.php
├── database.php
├── filesystems.php
├── logging.php
├── mail.php
├── queue.php
├── services.php
─── session.php

storage/
└── app/
    └── public/
        └── documents/
            ├── {user_id}/
            │   └── *.pdf, *.jpg, *.png, etc.
```

---

## Modèles de données

### User (Utilisateur)

```php
class User extends Authenticatable {
    // Relations
    belongsToMany(Role::class)              // M:N via role_user
    hasMany(Document::class)                // Propriétaire de documents
    hasMany(AccessLog::class)               // Historique d'accès

    // Méthodes
    hasRole(string $slug): bool            // Vérifie un rôle
    hasAnyRole(array $slugs): bool         // Vérifie parmi plusieurs
    isAdmin(): bool                        // Helper specifique
    isContributor(): bool
    isReader(): bool
    assignRole(Role)                       // Assigne un rôle
    syncRoles(array $ids)                  // Remplace les rôles
}
```

### Role (Rôle)

```php
class Role extends Model {
    // Rôles disponibles:
    // - administrateur  : Accès complet
    // - contributeur   : Peut créer et modifier ses docs
    // - lecteur         : Lecture seule

    belongsToMany(User::class)             // M:N
}
```

### Document (Document)

```php
class Document extends Model {
    use SoftDeletes;                       // Soft deletes pour archivage logique

    // Relations
    belongsTo(Category::class)             // Catégorie
    belongsTo(User::class)                 // Propriétaire
    belongsToMany(Tag::class)              // Tags (M:N)
    hasMany(AccessLog::class)              // Historique accès

    // Scopes de recherche
    search(string $keyword)                // Recherche titre/description
    byCategory(int $id)                    // Filtre par catégorie
    byAuthor(int $id)                      // Filtre par auteur
    byTag(string $slug)                    // Filtre par tag
    betweenDates(string $from, string $to) // Intervalle dates
    byFileType(string $type)               // Filtre par type fichier
    active()                               // Pas archivé
    published()                            // Publié (date_publish !== null)

    // Méthodes métier
    publish()                              // Publier (soft publish_at)
    archive()                              // Archiver
    unarchive()                            // Dés-archiver
    addTag(Tag)                           // Ajouter tag et incrémenter compteur
    removeTag(Tag)                        // Retirer tag et décrémenter compteur
    syncTags(array $ids)                  // Synchroniser tous les tags
    logAccess(User, string $action)       // Enregistrer accès
    getExtension(): string                // Extension du fichier
    getFullPath(): string                 // Chemin complet du fichier
    isPdf(): bool                         // Est-ce un PDF?
    isImage(): bool                       // Est-ce une image?
}
```

### Category (Catégorie)

```php
class Category extends Model {
    // Relations
    belongsTo(Category::class, 'parent_id')  // Parent (self-ref)
    hasMany(Category::class, 'parent_id')    // Enfants (self-ref)
    hasMany(Document::class)                 // Documents

    // Hiérarchie
    parent()                                  // Catégorie parente
    children()                               // Sous-catégories
    ancestors()                              // Tous les parents (récursif)
    allChildren()                            // Tous les enfants (récursif)
    getFullPath(): string                   // Breadcrumb: "Parent > Enfant"
}
```

### Tag (Tag)

```php
class Tag extends Model {
    belongsToMany(Document::class)  // M:N via document_tag

    // Compteur
    incrementUsage()                // usage_count++
    decrementUsage()                // usage_count--
    mostUsed(int $limit = 10)       // Tags les plus utilisés
}
```

### AccessLog (Historique d'accès)

```php
class AccessLog extends Model {
    // Actions: view, download, preview

    belongsTo(User::class)
    belongsTo(Document::class)

    // Méthodes statiques
    getRecentForUser(int $userId)
    getRecentForDocument(int $docId)
    getDownloadsForDocument(int $docId)
}
```

---

## Système RBAC

### Rôles Définis

#### 🔹 LECTEUR (Reader)

**Permissions:**

- Voir les documents publiés (published_at !== null)
- Consulter les détails d'un document
- Télécharger les documents
- Utiliser la recherche
- Voir l'historique de ses accès

**Restrictions:**

- ❌ Ne peut pas créer de documents
- ❌ Ne peut pas modifier les documents
- ❌ Ne peut pas accéder aux documents non publiés
- ❌ Ne peut pas voir l'historique global

#### 🔹 CONTRIBUTEUR (Contributor)

**Permissions:**

- Upload de documents (max 10MB)
- Types autorisés: pdf, jpg, jpeg, png, doc, docx
- Modifier uniquement ses propres documents
- Créer et modifier les tags
- Créer les catégories (via admin)
- Voir l'historique de ses accès

**Restrictions:**

- ❌ Ne peut pas modifier les documents d'autres
- ❌ Ne peut pas supprimer les documents
- ❌ Ne peut pas modifier les catégories
- ❌ Ne peut pas assigner les rôles

#### 🔹 ADMINISTRATEUR (Admin)

**Permissions:**

- CRUD complet sur les documents
- CRUD des catégories
- CRUD des tags
- Gestion complète des utilisateurs et rôles
- Voir l'historique global des accès
- Accès au dashboard avec statistiques
- Archiver/dés-archiver tous les documents

**Restrictions:**

- ✅ Accès complet (pas de restrictions)

### Implémentation Technique

#### 1. Middleware de vérification

```php
// routes/web.php
Route::middleware('role:administrateur')->group(function () {
    Route::resource('users', UserController::class);
});

// Accepte plusieurs rôles
Route::middleware('role:administrateur,contributeur')->group(function () {
    Route::post('documents', [DocumentController::class, 'store']);
});
```

#### 2. Policies pour contrôle fin

```php
// Dans la Policy DocumentPolicy
public function view(User $user, Document $document): bool {
    if ($user->isAdmin()) return true;
    if ($document->published_at !== null) return true;
    return $user->id === $document->user_id;
}
```

#### 3. Dans les Contrôleurs

```php
public function delete(Document $document) {
    $this->authorize('delete', $document); // Check Policy
    $document->delete();
}
```

#### 4. Dans les FormRequest

```php
public function authorize(): bool {
    return $this->user()->isContributor() || $this->user()->isAdmin();
}
```

---

## Flux de traitement

### 1️⃣ Cas d'usage: Upload par Contributeur

```
Contributeur (USER)
    │
    ├─ POST /documents/create
    │   └─ Affiche form (Blade)
    │
    ├─ POST /documents
    │   │
    │   ├─ Middleware: auth (check login)
    │   │
    │   ├─ DocumentController::store()
    │   │   ├─ StoreDocumentRequest::authorize()
    │   │   │   └─ Check: isContributor() || isAdmin() ✓
    │   │   │
    │   │   ├─ StoreDocumentRequest::validate()
    │   │   │   ├─ title: required, max:255
    │   │   │   ├─ file: required, max:10240KB, mimes:pdf,jpg,png,doc,docx
    │   │   │   ├─ category_id: required, exists:categories
    │   │   │   └─ tags: nullable, array, exists:tags
    │   │   │
    │   │   ├─ Traiter le fichier
    │   │   │   ├─ Storage::disk('public')->put(...)
    │   │   │   └─ Retourner: filePath, file_size, extension
    │   │   │
    │   │   ├─ Document::create([...])
    │   │   │   ├─ user_id = auth()->id()
    │   │   │   └─ published_at = null (pas publié par défaut)
    │   │   │
    │   │   ├─ Document->syncTags($request->tags)
    │   │   │   ├─ Ajouter relations M:N
    │   │   │   └─ Tag->incrementUsage() pour chaque tag
    │   │   │
    │   │   └─ Redirect avec success message
    │
    └─ Résultat: Document créé, non publié, accessible au propriétaire

```

### 2️⃣ Cas d'usage: Recherche par Lecteur

```
Lecteur (USER)
    │
    ├─ GET /documents?search=contrat&category=1&tag=urgent
    │   │
    │   ├─ DocumentController::index()
    │   │   ├─ Check: isAdmin() ?
    │   │   │   └─ Non → Filter only published + own docs
    │   │   │
    │   │   ├─ Query Builder avec scopes:
    │   │   │   ├─ $query->search('contrat')
    │   │   │   │   └─ WHERE title LIKE '%contrat%' OR desc LIKE '%contrat%'
    │   │   │   │
    │   │   │   ├─ $query->byCategory(1)
    │   │   │   │   └─ WHERE category_id = 1
    │   │   │   │
    │   │   │   ├─ $query->byTag('urgent')
    │   │   │   │   └─ WHERE id IN (SELECT document_id FROM document_tag
    │   │   │   │                   WHERE tag_id IN (SELECT id FROM tags
    │   │   │   │                                     WHERE slug = 'urgent'))
    │   │   │   │
    │   │   │   └─ $query->active()
    │   │   │       └─ WHERE is_archived = false
    │   │   │
    │   │   ├─ $documents = $query->paginate(12)
    │   │   │
    │   │   └─ return view('documents.index', [...])
    │
    ├─ Afficher les documents (Blade)
    │   ├─ Pour chaque document :
    │   │   ├─ Vérifier la policy DocumentPolicy::view()
    │   │   │   └─ Lecteur peut voir si published ✓
    │   │   │
    │   │   └─ Afficher: titre, résumé, catégorie, tags, auteur
    │
    └─ Résultat: Liste paginée de documents correspondant aux critères

```

### 3️⃣ Cas d'usage: Consultation + Historique

```
Utilisateur QUELCONQUE
    │
    ├─ GET /documents/5
    │   │
    │   ├─ DocumentController::show()
    │   │   ├─ DocumentPolicy::view() check ✓
    │   │   │
    │   │   ├─ Document->logAccess(
    │   │   │       user: auth()->user(),
    │   │   │       action: 'view',
    │   │   │       ip: request()->ip(),
    │   │   │       userAgent: request()->userAgent()
    │   │   │   )
    │   │   │   │
    │   │   │   ├─ AccessLog::create([...])
    │   │   │   │   └─ OK, nouveau log
    │   │   │   │
    │   │   │   └─ Document->increment('view_count')
    │   │   │       └─ view_count passé de N à N+1
    │   │   │
    │   │   └─ return view('documents.show', [...])
    │
    └─ BD conserve la trace complète dans access_logs

```

---

## Recherche Avancée

### Query Exemples

#### 1. Recherche par mot-clé

```php
$documents = Document::search('facture')
                     ->active()
                     ->paginate(15);
// SELECT * FROM documents
// WHERE (title LIKE '%facture%' OR description LIKE '%facture%')
// AND is_archived = false
```

#### 2. Recherche par catégorie ET

tag

```php
$documents = Document::byCategory(3)
                     ->byTag('important')
                     ->published()
                     ->paginate(15);
// WHERE category_id = 3
//   AND id IN (SELECT document_id FROM document_tag
//              WHERE tag_id = (SELECT id FROM tags WHERE slug = 'important'))
//   AND published_at IS NOT NULL
```

#### 3. Recherche par intervalle de dates

```php
$start = '2024-01-01';
$end = '2024-12-31';
$documents = Document::betweenDates($start, $end)
                     ->orderBy('published_at', 'desc')
                     ->paginate(15);
// WHERE published_at BETWEEN '2024-01-01' AND '2024-12-31'
```

#### 4. Recherche par auteur

```php
$documents = Document::byAuthor(5)
                     ->orderBy('created_at', 'desc')
                     ->paginate(15);
// WHERE user_id = 5
```

#### 5. Recherche complexe (combinée)

```php
$keyword = $request->input('keyword');
$categoryId = $request->input('category_id');
$tagId = $request->input('tag_id');
$dateFrom = $request->input('date_from');
$dateTo = $request->input('date_to');
$fileType = $request->input('file_type');

$documents = Document::query()
    ->when($keyword, fn($q) => $q->search($keyword))
    ->when($categoryId, fn($q) => $q->byCategory($categoryId))
    ->when($tagId, fn($q) => $q->byTag(Tag::find($tagId)->slug))
    ->when($dateFrom && $dateTo, fn($q) => $q->betweenDates($dateFrom, $dateTo))
    ->when($fileType, fn($q) => $q->byFileType($fileType))
    ->when(!auth()->user()->isAdmin(),
        fn($q) => $q->where('published_at', '!=', null)->orWhere('user_id', auth()->id())
    )
    ->active()
    ->paginate(15);
```

### Index SQL pour Performance

```sql
-- Indices importants pour les scopes
CREATE INDEX idx_documents_category ON documents(category_id);
CREATE INDEX idx_documents_user ON documents(user_id);
CREATE INDEX idx_documents_type ON documents(file_type);
CREATE INDEX idx_documents_published ON documents(published_at);
CREATE INDEX idx_documents_archived ON documents(is_archived);

-- Recherche full-text
FULLTEXT INDEX idx_documents_search ON documents(title, description);

-- Tags
CREATE INDEX idx_document_tag_tag ON document_tag(tag_id);
CREATE INDEX idx_tags_slug ON tags(slug);

-- Access logs
CREATE INDEX idx_access_logs_user_doc ON access_logs(user_id, document_id);
CREATE INDEX idx_access_logs_action ON access_logs(action);
```

---

## Bonnes pratiques

### ✅ À respecter

1. **Validation systématique**
    - Utiliser FormRequest pour centraliser la validation
    - Toujours valider taille fichier, type mime, etc.

2. **Autorisation granulaire**
    - Employer Policies pour les vérifications métier
    - Utiliser Middleware pour les rôles simples

3. **Audit et traçabilité**
    - Enregistrer chaque accès aux documents sensibles
    - Utiliser timestamps (created_at, updated_at)
    - Soft deletes pour conservation données

4. **Sécurité fichiers**
    - Stockage en dehors du webroot (possible)
    - Nom fichier aléatoire vs original dans BD
    - Vérifier mimetype et extension

5. **Performance**
    - Eager loading: `with(['category', 'user', 'tags'])`
    - Indexes SQL sur colonnes clés
    - Pagination pour listes longues
    - Cache si pertinent (Redis)

6. **Scalabilité**
    - Scopes réutilisables pour requêtes complexes
    - Service layer si logique métier complexe
    - Events/Queue pour traitements longs

### ❌ À éviter

- ❌ Autorisation dans le Contrôleur (`if($user->id === ...`)
- ❌ Queries sans pagination
- ❌ N+1 queries (utiliser with() pour eager loading)
- ❌ Storing files avec nom original direct
- ❌ Pas de soft deletes pour documents
- ❌ Hacher les images avec bcrypt
- ❌ Faire confiance au type du client (validation front ONLY)

---

## Installation & Setup

### 1. Créer project Laravel

```bash
composer create-project laravel/laravel archivage-documentaire
cd archivage-documentaire
```

### 2. Installer les migrations

```bash
php artisan migrate
```

### 3. Remplir la base avec les seeders

```bash
php artisan db:seed
```

### 4. Démarrer l'application

```bash
php artisan serve
```

Accès:

- 🔐 Admin: admin@archivage.local / password123
- 🤝 Contributeur: contributeur@archivage.local / password123
- 📖 Lecteur: lecteur@archivage.local / password123

---

## Prochaines Évolutions Possibles

- [ ] API REST pour mobile
- [ ] Upload par drag-drop (AJAX)
- [ ] Partage de documents (permissions fines)
- [ ] Suggestion de tags (ML/autocomplete)
- [ ] Notifications (document approuvé/rejeté)
- [ ] Signature digitale des documents
- [ ] Export de rapports (PDF/Excel)
- [ ] Intégration OneDrive/Google Drive
- [ ] Versioning des documents
- [ ] Workflow d'approbation
