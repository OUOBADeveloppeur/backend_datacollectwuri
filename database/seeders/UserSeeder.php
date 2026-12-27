<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Données de démonstration : jamais sur le serveur
        if (app()->isProduction()) {
            $this->command?->warn('UserSeeder ignoré en production.');
            return;
        }

        // Administrateur principal
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'full_name' => 'Administrateur Principal',
                'password'  => Hash::make(AdminSeeder::localPassword('admin_password', 'ADMIN_PASSWORD')),
                'role'      => 'ADMIN',
                'region_id' => null,
            ]
        );

        // Agents de collecte
        $agents = [
            ['username' => 'OUOBA', 'full_name' => 'Dambo OUOBA', 'region_id' => 1],
            ['username' => 'KONSEIGA', 'full_name' => 'YAMOGO KONSEIGA', 'region_id' => 2],
            ['username' => 'BARRO', 'full_name' => 'Abdourahamane BARRO', 'region_id' => 9],
        ];

        foreach ($agents as $agent) {
            User::updateOrCreate(
                ['username' => $agent['username']],
                [
                    'full_name' => $agent['full_name'],
                    'password'  => Hash::make(AdminSeeder::localPassword('agent_password', 'AGENT_PASSWORD')),
                    'role'      => 'AGENT',
                    'region_id' => $agent['region_id'],
                ]
            );
        }

        $this->command->info('✅ 4 utilisateurs créés (1 admin + 3 agents).');
    }
}
