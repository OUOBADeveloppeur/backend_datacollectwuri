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
        if (app()->isProduction()) {
            $this->createProductionAdmin();
            return;
        }

        // Création du compte Administrateur par défaut
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'full_name' => 'Administrateur Principal',
                'password' => Hash::make(self::localPassword('admin_password', 'ADMIN_PASSWORD')),
                'role' => 'ADMIN',
            ]
        );

        // Création d'un compte Agent de test
        User::updateOrCreate(
            ['username' => 'agent'],
            [
                'full_name' => 'Agent de Collecte 1',
                'password' => Hash::make(self::localPassword('agent_password', 'AGENT_PASSWORD')),
                'role' => 'AGENT',
                'region_id' => 1, // Centre
            ]
        );
    }

    /**
     * Mot de passe local lu dans le .env : jamais écrit dans le code, donc jamais publié.
     */
    public static function localPassword(string $key, string $envName): string
    {
        $password = (string) config("app.{$key}");
        if ($password === '') {
            throw new \RuntimeException("Définissez {$envName} dans le .env avant de lancer les seeders.");
        }
        return $password;
    }

    /**
     * En production : aucun mot de passe par défaut, aucun compte de test,
     * et un compte admin existant n'est jamais réinitialisé.
     */
    private function createProductionAdmin(): void
    {
        if (User::where('username', 'admin')->exists()) {
            $this->command?->info('Compte admin déjà présent : inchangé.');
            return;
        }

        $password = (string) config('app.admin_password');
        if (strlen($password) < 12) {
            throw new \RuntimeException(
                'Définissez ADMIN_PASSWORD (12 caractères minimum) dans le .env du serveur, puis relancez config:cache.'
            );
        }

        User::create([
            'username'  => 'admin',
            'full_name' => 'Administrateur Principal',
            'password'  => Hash::make($password),
            'role'      => 'ADMIN',
        ]);
    }
}
