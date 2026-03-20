# Schéma Base de Données - Logiciel d'Archivage Documentaire

## Vue d'ensemble

Ce document décrit complètement la structure de la base de données MySQL utilisée par le système d'archivage documentaire.

---

## Tables Principales

### 1. users

Table standard Laravel pour l'authentification.

```sql
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  `email_verified_at` timestamp NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  INDEX `users_created_at_index` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### 2. roles

Table pour les rôles RBAC (Role-Based Access Control).

```sql
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_slug_unique` (`slug`),
  INDEX `roles_name_index` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Données initiales:**

- administrateur | Accès complet au système
- contributeur | Crée et modifie ses documents
- lecteur | Accès en lecture seule

---

### 3. role_user

Table pivot pour la relation M:N entre users et roles.

```sql
CREATE TABLE `role_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_user_user_id_role_id_unique` (`user_id`, `role_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  INDEX `role_user_role_id_index` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### 4. categories

Table pour les catégories de documents avec support hiérarchique.

```sql
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  `description` text COLLATE utf8mb4_unicode_ci,
  `parent_id` bigint unsigned NULL,  -- Self-referencing pour hiérarchie
  `order` int NOT NULL DEFAULT 0,
  `is_active` boolean NOT NULL DEFAULT 1,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  INDEX `categories_slug_index` (`slug`),
  INDEX `categories_parent_id_index` (`parent_id`),
  INDEX `categories_is_active_index` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Exemple de hiérarchie:**

```
Documentation Légale (parent_id = NULL)
  ├─ Contrats (parent_id = 1)
  └─ Mentions Légales (parent_id = 1)

Documentation Financière (parent_id = NULL)
  ├─ Factures (parent_id = 2)
  └─ Rapports Financiers (parent_id = 2)
```

---

### 5. tags

Table pour les tags libres avec compteur d'utilisation.

```sql
CREATE TABLE `tags` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL UNIQUE,
  `description` text COLLATE utf8mb4_unicode_ci,
  `usage_count` int NOT NULL DEFAULT 0,  -- Compteur pour trending
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tags_name_unique` (`name`),
  UNIQUE KEY `tags_slug_unique` (`slug`),
  INDEX `tags_slug_index` (`slug`),
  INDEX `tags_name_index` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### 6. documents

Table principale pour les documents avec soft deletes.

```sql
CREATE TABLE `documents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_type` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,  -- pdf, jpg, png, doc, docx
  `file_size` bigint NOT NULL,  -- en bytes
  `category_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,  -- Propriétaire/Auteur
  `download_count` int NOT NULL DEFAULT 0,
  `view_count` int NOT NULL DEFAULT 0,
  `is_archived` boolean NOT NULL DEFAULT 0,
  `published_at` timestamp NULL,  -- NULL = non publié (draft)
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  `deleted_at` timestamp NULL,  -- Soft delete
  PRIMARY KEY (`id`),
  FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  INDEX `documents_title_index` (`title`),
  INDEX `documents_category_id_index` (`category_id`),
  INDEX `documents_user_id_index` (`user_id`),
  INDEX `documents_file_type_index` (`file_type`),
  INDEX `documents_is_archived_index` (`is_archived`),
  INDEX `documents_published_at_index` (`published_at`),
  INDEX `documents_deleted_at_index` (`deleted_at`),
  FULLTEXT INDEX `documents_fulltext_search` (`title`, `description`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Explications:**

- `published_at`: NULL = en brouillon (visible que pour le propriétaire)
- `published_at` = date = publié (visible pour les rôles autorisés)
- `is_archived`: true = archivé (n'apparaît pas en recherche)
- `deleted_at`: soft delete (récupérable par admin)
- FULLTEXT index pour recherche rapide

---

### 7. document_tag

Table pivot pour la relation M:N entre documents et tags.

```sql
CREATE TABLE `document_tag` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `document_id` bigint unsigned NOT NULL,
  `tag_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `document_tag_document_id_tag_id_unique` (`document_id`, `tag_id`),
  FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE,
  INDEX `document_tag_tag_id_index` (`tag_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### 8. access_logs

Table pour l'historique détaillé des accès aux documents.

```sql
CREATE TABLE `access_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `document_id` bigint unsigned NOT NULL,
  `action` enum('view','download','preview') NOT NULL DEFAULT 'view',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci NULL,  -- IPv4 ou IPv6
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci NULL,  -- navigateur/client
  `accessed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`document_id`) REFERENCES `documents` (`id`) ON DELETE CASCADE,
  INDEX `access_logs_user_id_document_id_index` (`user_id`, `document_id`),
  INDEX `access_logs_action_index` (`action`),
  INDEX `access_logs_accessed_at_index` (`accessed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Actions enregistrées:**

- `view`: Consultation simple du document
- `download`: Téléchargement du fichier
- `preview`: Aperçu (PDF.js ou iframe)

---

## Relations de Contrainte

```
users →(1:N)→ documents (user_id)
users ←(M:N)→ roles (via role_user)

documents →(M:1)→ categories (category_id)
documents ←(M:M)→ tags (via document_tag)
documents →(1:N)→ access_logs (document_id)

users →(1:N)→ access_logs (user_id)

categories ←(1:1_Self)→ categories (parent_id)
categories →(1:N)→ documents (category_id)
```

---

## Indices SQL Recommandés

```sql
-- Déjà définis dans les migrations

-- Colonnes recherchées fréquemment
CREATE INDEX idx_documents_category ON documents(category_id);
CREATE INDEX idx_documents_user ON documents(user_id);
CREATE INDEX idx_documents_file_type ON documents(file_type);
CREATE INDEX idx_documents_is_archived ON documents(is_archived);
CREATE INDEX idx_documents_published_at ON documents(published_at);

-- Recherche full-text (MySQL 5.7+)
CREATE FULLTEXT INDEX idx_documents_search ON documents(title, description);

-- Tags
CREATE INDEX idx_tags_slug ON tags(slug);
CREATE INDEX idx_document_tag_tag_id ON document_tag(tag_id);

-- Access logs (importants pour requêtes statistiques)
CREATE INDEX idx_access_logs_user_doc ON access_logs(user_id, document_id);
CREATE INDEX idx_access_logs_action ON access_logs(action);
CREATE INDEX idx_access_logs_accessed_at ON access_logs(accessed_at);
```

---

## Requêtes Fréquentes

### 1. Lister les documents publiés d'une catégorie

```sql
SELECT d.* FROM documents d
WHERE d.category_id = ?
  AND d.published_at IS NOT NULL
  AND d.is_archived = 0
  AND d.deleted_at IS NULL
ORDER BY d.published_at DESC;
```

### 2. Recherche full-text

```sql
SELECT d.*,
       MATCH(d.title, d.description) AGAINST(? IN BOOLEAN MODE) as relevance
FROM documents d
WHERE MATCH(d.title, d.description) AGAINST(? IN BOOLEAN MODE)
  AND d.published_at IS NOT NULL
  AND d.is_archived = 0
ORDER BY relevance DESC;
```

### 3. Documents avec tags spécifiques

```sql
SELECT DISTINCT d.* FROM documents d
INNER JOIN document_tag dt ON d.id = dt.document_id
INNER JOIN tags t ON dt.tag_id = t.id
WHERE t.slug IN (?, ?)
  AND d.published_at IS NOT NULL
  AND d.is_archived = 0;
```

### 4. Historique d'accès par utilisateur (dernier mois)

```sql
SELECT al.* FROM access_logs al
WHERE al.user_id = ?
  AND al.accessed_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
ORDER BY al.accessed_at DESC;
```

### 5. Documents les plus consultés

```sql
SELECT d.* FROM documents d
WHERE d.published_at IS NOT NULL
  AND d.is_archived = 0
ORDER BY d.view_count DESC
LIMIT 10;
```

### 6. Statistiques d'utilisation par tag

```sql
SELECT t.name, t.usage_count, COUNT(dt.document_id) as doc_count
FROM tags t
LEFT JOIN document_tag dt ON t.id = dt.tag_id
GROUP BY t.id
ORDER BY t.usage_count DESC;
```

---

## Volume de Données Estimé

| Table        | Ligne   | Espace           |
| ------------ | ------- | ---------------- |
| users        | 100-10k | ~ 1MB            |
| roles        | 3-10    | < 1KB            |
| role_user    | 100-50k | ~ 1MB            |
| categories   | 20-1k   | ~ 100KB          |
| tags         | 50-5k   | ~ 1MB            |
| documents    | 1k-1M   | ~ 5-500MB        |
| document_tag | 5k-10M  | ~ 10-200MB       |
| access_logs  | 10k-1M+ | ~ 10-500MB       |
| **TOTAL**    |         | ~ **30MB-1.5GB** |

_Note: Le stockage principal est dans `/storage/app/public/documents/` (fichiers bruts)_

---

## Sauvegarde & Maintenance

### Sauvegarde

```bash
# Exporter la BD
mysqldump -u root -p archivage_doc > backup.sql

# Exporter les fichiers
tar -czf documents_backup.tar.gz storage/app/public/documents/
```

### Nettoyage

```sql
-- Supprimer les documents logiquement supprimés (> 30 jours)
DELETE FROM documents WHERE deleted_at IS NOT NULL
  AND deleted_at < DATE_SUB(NOW(), INTERVAL 30 DAY);

-- Supprimer les tags orphelins
DELETE FROM tags WHERE usage_count = 0;

-- Nettoyer les logs d'accès anciens (> 1 an)
DELETE FROM access_logs WHERE accessed_at < DATE_SUB(NOW(), INTERVAL 1 YEAR);
```

### Optimisation

```sql
-- Défragmenter les tables
OPTIMIZE TABLE documents, access_logs, document_tag;

-- Recalculer les statistiques
ANALYZE TABLE documents, access_logs, tags;
```

---

## Conformité & Sécurité

✅ **Bonne pratiques implémentées:**

- Charset UTF-8 pour tous les textes
- Soft deletes pour protection données
- Indices sur colonnes clés
- Foreign keys avec CASCADE
- Non-stockage de passwords en clair (Laravel Breeze hash)
- Limitation des tailles (file_type 32 chars, etc.)

⚠️ **À ajouter pour production:**

- Chiffrement des chemins fichiers sensibles
- Table audit pour modifications
- Archivage long terme
- Réplication (MySQL Replication ou Clustering)
- Backups automatisés
- Encryption de la BD entière

---

## Migration Laravel

```php
// database/migrations/*_create_all_tables.php

php artisan migrate
// ou
php artisan migrate --seed  // avec données initiales
```

**Rollback:**

```bash
php artisan migrate:rollback
php artisan migrate:refresh  # Réinitialise complètement
php artisan migrate:fresh --seed  # Reset + seed
```

---

_Dernière mise à jour: Mars 2026_
_Architecture stable et prête pour production_
