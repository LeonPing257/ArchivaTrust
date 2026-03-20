<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer les rôles
        $adminRole = Role::where('slug', 'administrateur')->first();
        $contributorRole = Role::where('slug', 'contributeur')->first();
        $readerRole = Role::where('slug', 'lecteur')->first();

        // Créer l'administrateur
        $admin = User::firstOrCreate(
            ['email' => 'admin@archivage.local'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('password123'),
            ]
        );
        if ($admin->roles()->doesntExist()) {
            $admin->assignRole($adminRole);
        }

        // Créer un contributeur
        $contributor = User::firstOrCreate(
            ['email' => 'contributeur@archivage.local'],
            [
                'name' => 'Jean Contributeur',
                'password' => Hash::make('password123'),
            ]
        );
        if ($contributor->roles()->doesntExist()) {
            $contributor->assignRole($contributorRole);
        }

        // Créer un lecteur
        $reader = User::firstOrCreate(
            ['email' => 'lecteur@archivage.local'],
            [
                'name' => 'Marie Lecteur',
                'password' => Hash::make('password123'),
            ]
        );
        if ($reader->roles()->doesntExist()) {
            $reader->assignRole($readerRole);
        }

        // Créer d'autres contributeurs et lecteurs pour tester
        for ($i = 1; $i <= 3; $i++) {
            $user = User::firstOrCreate(
                ['email' => "contributeur{$i}@archivage.local"],
                [
                    'name' => "Contributeur {$i}",
                    'password' => Hash::make('password123'),
                ]
            );
            if ($user->roles()->doesntExist()) {
                $user->assignRole($contributorRole);
            }
        }

        for ($i = 1; $i <= 3; $i++) {
            $user = User::firstOrCreate(
                ['email' => "lecteur{$i}@archivage.local"],
                [
                    'name' => "Lecteur {$i}",
                    'password' => Hash::make('password123'),
                ]
            );
            if ($user->roles()->doesntExist()) {
                $user->assignRole($readerRole);
            }
        }
    }
}
