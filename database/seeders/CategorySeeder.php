<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Catégories principales
        $legal = Category::firstOrCreate(
            ['slug' => 'documentation-legal'],
            [
                'name' => 'Documentation Légale',
                'description' => 'Documents légaux et réglementaires',
                'order' => 1,
            ]
        );

        $financial = Category::firstOrCreate(
            ['slug' => 'documentation-financiere'],
            [
                'name' => 'Documentation Financière',
                'description' => 'Rapports financiers, devis, factures',
                'order' => 2,
            ]
        );

        $hr = Category::firstOrCreate(
            ['slug' => 'ressources-humaines'],
            [
                'name' => 'Ressources Humaines',
                'description' => 'Contrats, fiches de paie, formations',
                'order' => 3,
            ]
        );

        $technical = Category::firstOrCreate(
            ['slug' => 'documentation-technique'],
            [
                'name' => 'Documentation Technique',
                'description' => 'Manuels, guides techniques, architecture',
                'order' => 4,
            ]
        );

        $marketing = Category::firstOrCreate(
            ['slug' => 'marketing'],
            [
                'name' => 'Marketing',
                'description' => 'Campagnes, stratégies, analyses',
                'order' => 5,
            ]
        );

        // Sous-catégories
        Category::firstOrCreate(
            ['slug' => 'contrats'],
            [
                'name' => 'Contrats',
                'description' => 'Contrats commerciaux et de travail',
                'parent_id' => $legal->id,
                'order' => 1,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'mentions-legales'],
            [
                'name' => 'Mentions Légales',
                'description' => 'Politique de confidentialité, conditions',
                'parent_id' => $legal->id,
                'order' => 2,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'factures'],
            [
                'name' => 'Factures',
                'description' => 'Factures clients et fournisseurs',
                'parent_id' => $financial->id,
                'order' => 1,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'rapports-financiers'],
            [
                'name' => 'Rapports Financiers',
                'description' => 'Rapports mensuels, trimestriels, annuels',
                'parent_id' => $financial->id,
                'order' => 2,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'formations'],
            [
                'name' => 'Formations',
                'description' => 'Matériel de formation, certifications',
                'parent_id' => $hr->id,
                'order' => 1,
            ]
        );

        Category::firstOrCreate(
            ['slug' => 'manuels-techniques'],
            [
                'name' => 'Manuels Techniques',
                'description' => 'Guides d\'utilisation, documentation API',
                'parent_id' => $technical->id,
                'order' => 1,
            ]
        );
    }
}
