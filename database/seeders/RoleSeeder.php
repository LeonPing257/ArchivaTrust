<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer les 3 rôles principaux
        Role::firstOrCreate(
            ['slug' => 'administrateur'],
            [
                'name' => 'Administrateur',
                'description' => 'Accès complet au système. Gestion des utilisateurs, documents, catégories et historique global.',
            ]
        );

        Role::firstOrCreate(
            ['slug' => 'contributeur'],
            [
                'name' => 'Contributeur',
                'description' => 'Peut créer et modifier ses propres documents. Peut ajouter et gérer les tags.',
            ]
        );

        Role::firstOrCreate(
            ['slug' => 'lecteur'],
            [
                'name' => 'Lecteur',
                'description' => 'Peut consulter et télécharger les documents publiés. Accès en lecture seule.',
            ]
        );
    }
}
