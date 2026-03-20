# Logiciel d'Archivage Documentaire - Laravel 11

> **Système complet de gestion documentaire** avec recherche avancée, classification hiérarchique, RBAC et traçabilité complète des accès.

[![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=flat&logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat&logo=php)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.0+-00758f?style=flat&logo=mysql)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

---

## 🎯 Objectif

Fournir une **architecture technique complète, professionnelle et scalable** pour un système d'archivage documentaire entreprise, respectant les bonnes pratiques Laravel 11 et les standards de sécurité.

---

## 📋 Table des Matières

- [Fonctionnalités](#fonctionnalités)
- [Stack Technique](#stack-technique)
- [Structure Architecture](#structure-architecture)
- [Installation](#installation)
- [Utilisation](#utilisation)
- [Documentation](#documentation)
- [Rôles & Permissions](#rôles--permissions)
- [Cas d'Usage](#cas-dusage)

---

## ✨ Fonctionnalités

### 🔴 Fonctionnalités Obligatoires

✅ **Upload Sécurisé**

- Validation des types (PDF, JPG, PNG, DOC, DOCX)
- Limite de taille (max 10 MB)
- Stockage via Laravel Storage
- Nom fichier aléatoire en BD

✅ **Classification Hiérarchique**

- Catégories avec sous-catégories (N niveaux)
- Breadcrumb automatique
- Hiérarchie self-referencing

✅ **Tags Libres**

- Relation M:N flexible
- Compteur d'utilisation
- Trending tags

✅ **Recherche Avancée Multicritère**

- Mot-clé (titre + description)
- Filtre par catégorie
- Filtre par tag
- Filtre par auteur
- Intervalle de dates
- Type de fichier
- Full-text search MySQL

✅ **Système RBAC Complet**

- 3 rôles: Lecteur, Contributeur, Administrateur
- Policies Laravel pour contrôle fin
- Middleware pour protéger les routes
- Gestion des rôles par admin

✅ **Historique des Accès**

- Table `access_logs` complète
- Actions: view, download, preview
- IP address et User-Agent enregistrés
- Audit trail automatique

### 🟡 Fonctionnalités Bonus

📊 **Dashboards par Rôle**

- Admin: Statistiques globales
- Contributeur: Mes documents
- Lecteur: Documents récents

📈 **Statistiques Avancées**

- Top téléchargements
- Top consultations
- Activité par jour
- Utilisateurs les plus actifs

---

## 🛠️ Stack Technique

```
Backend:
  ✓ Framework: Laravel 11
  ✓ PHP: 8.2+
  ✓ ORM: Eloquent
  ✓ Base de données: MySQL 8.0+

Authentication:
  ✓ Laravel Breeze (Blade + Tailwind)
  ✓ Auth Guards
  ✓ Policies & Gates

Frontend:
  ✓ Blade Templates
  ✓ TailwindCSS
  ✓ Alpine.js (optionnel)

Validation:
  ✓ Form Request Classes
  ✓ Custom Rules

Authorization:
  ✓ Policies (Model-based)
  ✓ Middleware RBAC
  ✓ Gates

Stockage:
  ✓ Laravel Storage (Public Disk)
  ✓ Soft Deletes
  ✓ Timestamps Audit

Testing:
  ✓ PHPUnit
  ✓ Feature Tests
```

---

## 📁 Structure Architecture

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── DashboardController.php
│   │   ├── DocumentController.php
│   │   ├── CategoryController.php
│   │   ├── TagController.php
│   │   └── UserController.php
│   ├── Middleware/
│   │   ├── EnsureUserHasRole.php
│   │   └── LogDocumentAccess.php
│   ├── Requests/
│   │   ├── StoreDocumentRequest.php
│   │   ├── UpdateDocumentRequest.php
│   │   ├── StoreCategoryRequest.php
│   │   ├── StoreTagRequest.php
│   │   └── AssignRoleRequest.php
│
├── Models/
│   ├── User.php (+ roles, documents, accessLogs)
│   ├── Role.php
│   ├── Document.php (+ 8 scopes de recherche)
│   ├── Category.php (hiérarchie self-ref)
│   ├── Tag.php (compteur usage)
│   └── AccessLog.php (audit trail)
│
├── Policies/
│   ├── DocumentPolicy.php
│   ├── CategoryPolicy.php
│   └── TagPolicy.php

database/
├── migrations/
│   ├── roles & role_user
│   ├── categories (self-ref)
│   ├── tags
│   ├── documents (soft deletes)
│   ├── document_tag (pivot)
│   └── access_logs
├── seeders/
│   ├── RoleSeeder (3 rôles)
│   ├── UserSeeder (utilisateurs test)
│   ├── CategorySeeder (hiérarchie)
│   ├── TagSeeder (tags courants)
│   └── DatabaseSeeder (orchestration)

routes/
├── web.php (toutes les routes authentifiées)

resources/views/ (Blade templates)
├── dashboard/ (par rôle)
├── documents/ (CRUD + preview + search)
├── categories/ (hiérarchie)
├── tags/ (cloud)
├── users/ (profil + rôles)
```

---

## 🚀 Installation

### Prérequis

- PHP 8.2+
- MySQL 8.0+ (ou MariaDB)
- Composer
- Node.js & npm (optionnel, pour Vite)

### Étapes

```bash
# 1. Cloner le repository
git clone <url> archivage-doc
cd archivage-doc

# 2. Installer les dépendances
composer install
npm install

# 3. Configuration
cp .env.example .env
php artisan key:generate

# 4. Config BD dans .env
# DB_DATABASE=archivage_doc
# DB_USERNAME=root
# DB_PASSWORD=

# 5. Créer les tables
php artisan migrate

# 6. Remplir les données de test
php artisan db:seed

# 7. Lien symbolique pour storage
php artisan storage:link

# 8. Démarrer
php artisan serve
# Dans un autre terminal:
npm run dev
```

### Accès de Test

```
URL: http://localhost:8000

Admin:
Email: admin@archivage.local
Password: password123

Contributeur:
Email: contributeur@archivage.local
Password: password123

Lecteur:
Email: lecteur@archivage.local
Password: password123
```

---

## 📖 Utilisation

### Uploadez un Document

1. Connectez-vous avec un compte Contributeur
2. Menu → "Nouveau Document"
3. Remplissez le formulaire:
    - Titre
    - Description
    - Fichier (max 10MB)
    - Catégorie
    - Tags (optionnel)
4. Cochez "Publier" pour rendre accessible aux autres
5. Cliquez "Créer"

### Recherche Avancée

1. Menu → "Recherche"
2. Critères disponibles:
    - Mot-clé (titre/description)
    - Catégorie
    - Tag
    - Intervalle de dates
    - Auteur
    - Type de fichier
3. Les résultats se mettent à jour dynamiquement

### Gérez les Rôles (Admin)

1. Connectez-vous avec le compte Admin
2. Menu → "Utilisateurs"
3. Cliquez sur un utilisateur
4. "Modifier les rôles"
5. Cochez/décochez les rôles
6. Enregistrez

### Consultez l'Historique

1. Menu → "Mon Profil"
2. Onglet "Historique d'accès"
3. Voir toutes les consultations/téléchargements

---

## 📚 Documentation

| Document                                           | Contenu                                           |
| -------------------------------------------------- | ------------------------------------------------- |
| [ARCHITECTURE.md](ARCHITECTURE.md)                 | Vue d'ensemble technique, diagrammes, flux métier |
| [DATABASE_SCHEMA.md](DATABASE_SCHEMA.md)           | Schéma BD, requêtes SQL, indices                  |
| [GUIDE_IMPLEMENTATION.md](GUIDE_IMPLEMENTATION.md) | Exemples de code, Blade, requêtes Eloquent, tests |

---

## 🔐 Rôles & Permissions

### 🔹 LECTEUR (Read-Only)

**Peut:**

- ✅ Voir les documents publiés
- ✅ Télécharger les documents
- ✅ Utiliser la recherche
- ✅ Voir l'historique de ses accès

**Ne peut pas:**

- ❌ Créer des documents
- ❌ Modifier les documents
- ❌ Voir l'historique global

---

### 🔹 CONTRIBUTEUR (Create & Manage Own)

**Peut:**

- ✅ Upload de documents (max 10MB)
- ✅ Modifier ses propres documents
- ✅ Créer et modifier les tags
- ✅ Publier/archiver ses documents
- ✅ Voir l'historique de ses accès

**Ne peut pas:**

- ❌ Modifier les documents d'autres
- ❌ Supprimer les documents
- ❌ Gérer les catégories
- ❌ Assigner les rôles

---

### 🔹 ADMINISTRATEUR (Full Access)

**Peut:**

- ✅ CRUD complet sur les documents
- ✅ CRUD des catégories
- ✅ CRUD des tags
- ✅ Gestion des utilisateurs
- ✅ Assignation des rôles
- ✅ Voir l'historique complet
- ✅ Accès aux statistiques
- ✅ Archiver/restaurer tous les documents

**Restrictions:**

- ✅ Accès complet, aucune restriction

---

## 💡 Cas d'Usage

### Scénario 1: Contributeur Upload

```
1. Contributeur se connecte
2. Upload "Contrat_Service_2024.pdf"
   - Catégorie: "Documentation Légale > Contrats"
   - Tags: ["Contrat", "2024", "Important"]
   - Publie le document
3. Lecteur recherche "contrat"
4. Document apparaît dans les résultats
5. Lecteur télécharge → Access log enregistré
6. Admin voit "contrat" en top téléchargement
```

### Scénario 2: Recherche Multicritère

```
1. Utilisateur accède à la recherche
2. Cherche par:
   - Mot-clé: "facture"
   - Catégorie: "Documentation Financière"
   - Tag: "2024"
   - Dates: 01/01/2024 - 31/12/2024
3. Résultats: 15 documents
4. Clique sur une facture
5. Aperçu PDF intégré
6. Télécharge → action enregistrée
7. Admin voit l'accès dans l'historique
```

### Scénario 3: Gestion Admin

```
1. Admin accède au dashboard
   - Voit: 150 utilisateurs, 5000 documents, 1.2M accès
   - Top docs consultés
   - Activité des 7 derniers jours
2. Change le rôle d'un utilisateur Lecteur → Contributeur
3. Crée une nouvelle catégorie "Audit 2024"
4. Assigne le rôle "Administrateur" à un responsable
5. Consulte les statistiques d'accès
6. Exporte un rapport PDF
```

---

## 🧪 Tests

### Lancer les tests

```bash
php artisan test

# Avec coverage
php artisan test --coverage

# Tests spécifiques
php artisan test --filter DocumentPolicyTest
```

### Tests inclus

- ✅ Policies (view, create, update, delete)
- ✅ Recherche (keyword, category, tag, dates)
- ✅ Autorisation (middleware RBAC)
- ✅ Upload (validation, storage)
- ✅ AccessLogs (tracking)

---

## 🔄 Workflow Git Recommandé

```bash
# Branches principales
main              # Production
develop           # Integration

# Feature branches
feature/upload-feature
feature/search-optimization
feature/export-pdf

# Hotfix
hotfix/security-patch

# Convention commits
git commit -m "feat: ajouter export PDF"
git commit -m "fix: validation fichier"
git commit -m "docs: clarifier la recherche"
```

---

## 📊 Scalabilité

### Optimisations Déjà en Place

- ✅ Indices SQL sur colonnes clés
- ✅ Eager loading (with())
- ✅ Pagination de base
- ✅ Query scopes réutilisables
- ✅ Full-text search MySQL

### Améliorations Futures

- 🔄 Cache Redis pour tags populaires
- 🔄 Queue pour traitement async
- 🔄 Elasticsearch pour recherche massif
- 🔄 CDN pour les fichiers
- 🔄 Réplication BD multi-région

---

## 🛡️ Sécurité

### ✅ Implémentée

- Laravel CSRF tokens
- Password hashing (bcrypt)
- SQL injection prevention (Eloquent)
- XSS protection (Blade escaping)
- CORS configuration
- Rate limiting sur login

### À Considérer

- SSL/TLS en production
- Two-factor authentication
- Encryption des chemins fichiers
- Audit logging complet
- DLP (Data Loss Prevention)

---

## 📝 Licence

MIT License - Voir [LICENSE](LICENSE)

---

## 👤 Auteur

**Architecture Technique:** Senior Laravel Developer
**Année:** 2026
**Objectif:** Projet académique/Professionnel

---

## 🤝 Contribution

Les contributions sont bienvenues! Pour les modifications:

1. Fork le repository
2. Créez une branche feature (`git checkout -b feature/AmazingFeature`)
3. Commitez vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Poussez la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

---

## 📧 Support

Pour toute question ou problème, consultez la documentation complète:

- 📖 **ARCHITECTURE.md** - Vue d'ensemble technique
- 🗄️ **DATABASE_SCHEMA.md** - Schéma et requêtes SQL
- 💻 **GUIDE_IMPLEMENTATION.md** - Exemples de code

---

## ✂️ Résumé Fichiers Créés

| Type        | Fichier                                        | Objectif                    |
| ----------- | ---------------------------------------------- | --------------------------- |
| Migration   | roles_table                                    | Rôles RBAC                  |
| Migration   | categories_table                               | Classification hiérarchique |
| Migration   | tags_table                                     | Tags libres                 |
| Migration   | documents_table                                | Documents avec soft deletes |
| Migration   | document_tag_table                             | Relation M:N                |
| Migration   | access_logs_table                              | Historique d'accès          |
| Model       | User, Role, Document, Category, Tag, AccessLog | Eloquent models             |
| Controller  | DocumentController                             | CRUD + recherche            |
| Controller  | CategoryController                             | Gestion catégories          |
| Controller  | TagController                                  | Gestion tags                |
| Controller  | UserController                                 | Gestion utilisateurs        |
| Controller  | DashboardController                            | Dashboards par rôle         |
| Policy      | DocumentPolicy, CategoryPolicy, TagPolicy      | Autorisation fine           |
| Middleware  | EnsureUserHasRole, LogDocumentAccess           | Filtrage RBAC               |
| FormRequest | 5 requests                                     | Validation centralisée      |
| Seeder      | 4 seeders                                      | Données de test             |
| Route       | web.php                                        | Routes complètes            |
| Doc         | ARCHITECTURE.md                                | Vue d'ensemble              |
| Doc         | DATABASE_SCHEMA.md                             | Schéma BD                   |
| Doc         | GUIDE_IMPLEMENTATION.md                        | Exemples code               |
| Doc         | README.md                                      | Ce fichier                  |

---

**Application prête pour développement ou intégration en production! 🚀**

_Créée avec ❤️ en Laravel 11_
