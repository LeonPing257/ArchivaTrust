# 🔐 ArchivaTrust — Gestion Documentaire Sécurisée

[![Laravel Version](https://img.shields.io/badge/Laravel-v10+-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-v8.1+-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

**ArchivaTrust** est une application web de gestion documentaire (GED) conçue pour répondre aux besoins de centralisation et de sécurité des PME et des ONG. Fini les documents éparpillés sur des clés USB ou dans des flux d'emails interminables.

---

## 💡 Le Problème
Dans de nombreuses organisations, la gestion des fichiers manque de structure :
- ❌ Perte de temps à chercher la "dernière version".
- ❌ Risques de fuites de données (fichiers stockés localement).
- ❌ Absence de traçabilité sur qui a consulté quoi.

## ✨ Ma Solution : ArchivaTrust
Une plateforme unique pour centraliser, sécuriser et tracer chaque document de l'organisation.

### Fonctions clés :
- 📁 **Gestion Multi-fichiers :** Support des formats PDF, Images, Word, etc.
- 🏷️ **Organisation intelligente :** Classement par catégories et tags personnalisables.
- 🔍 **Recherche Avancée :** Retrouvez n'importe quel document en quelques secondes.
- 🛡️ **Contrôle d'Accès (RBAC) :** Système de rôles granulaires (Lecteur, Contributeur, Administrateur).
- 📜 **Audit Trail :** Historique complet des consultations et modifications pour une transparence totale.

---

## 🛠️ Stack Technique

- **Backend :** [Laravel](https://laravel.com) (PHP 8.1+)
- **Frontend :** Blade / Tailwind CSS / Alpine.js (TALL Stack)
- **Base de données :** MySQL / PostgreSQL
- **Stockage :** Laravel Storage (local ou S3 compatible)

---

## 🚀 Installation Rapide

Suivez ces étapes pour cloner et lancer le projet en local :

1. **Cloner le dépôt**
   ```bash
   git clone [https://github.com/VOTRE_PSEUDO/archivatrust.git](https://github.com/VOTRE_PSEUDO/archivatrust.git)
   cd archivatrust
