<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création du compte Administrateur par défaut
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'full_name' => 'Administrateur Principal',
                'password' => Hash::make('admin'), // Mot de passe par défaut : admin
                'role' => 'ADMIN',
            ]
        );

        // Création d'un compte Agent de test
        User::updateOrCreate(
            ['username' => 'agent'],
            [
                'full_name' => 'Agent de Collecte 1',
                'password' => Hash::make('agent'), // Mot de passe par défaut : agent
                'role' => 'AGENT',
                'region_id' => 1, // Centre
            ]
        );
    }
}
