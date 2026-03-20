<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            ['name' => 'Urgent', 'description' => 'Document urgent à traiter'],
            ['name' => 'Important', 'description' => 'Document important'],
            ['name' => 'Confidentiel', 'description' => 'Document confidentiel'],
            ['name' => 'À revoir', 'description' => 'Document à réviser'],
            ['name' => 'Approuvé', 'description' => 'Document approuvé'],
            ['name' => 'Archivé', 'description' => 'Document archivé'],
            ['name' => 'Template', 'description' => 'Document modèle'],
            ['name' => '2024', 'description' => 'Documents de l\'année 2024'],
            ['name' => '2025', 'description' => 'Documents de l\'année 2025'],
            ['name' => 'Projet A', 'description' => 'Documents du Projet A'],
            ['name' => 'Projet B', 'description' => 'Documents du Projet B'],
            ['name' => 'Client', 'description' => 'Documents clients'],
            ['name' => 'Fournisseur', 'description' => 'Documents fournisseurs'],
            ['name' => 'Interne', 'description' => 'Documents internes'],
            ['name' => 'Audit', 'description' => 'Documents d\'audit'],
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate(
                ['slug' => str()->slug($tag['name'])],
                $tag
            );
        }
    }
}
