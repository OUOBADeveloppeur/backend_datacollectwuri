<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PasswordSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $username, string $role = 'AGENT'): User
    {
        return User::create([
            'username' => $username, 'full_name' => $username, 'password' => 'Correct-Horse-42', 'role' => $role,
        ]);
    }

    private function production(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
    }

    public function test_production_refuse_un_mot_de_passe_faible(): void
    {
        $this->production();
        Sanctum::actingAs($this->user('chef', 'ADMIN'));
        $data = ['username' => 'nouveau', 'fullName' => 'Nouveau', 'role' => 'AGENT'];

        foreach (['court1A', 'toutenminuscules1', 'SansAucunChiffre'] as $weak) {
            $this->postJson('/api/users', $data + ['password' => $weak])->assertJsonValidationErrors('password');
        }
        $this->postJson('/api/users', $data + ['password' => 'Solide-Phrase-2027'])->assertCreated();
    }

    public function test_connexion_bloquee_apres_cinq_echecs(): void
    {
        $this->user('cible');
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/auth/login', ['username' => 'cible', 'password' => 'faux'])->assertStatus(422);
        }
        $this->postJson('/api/auth/login', ['username' => 'cible', 'password' => 'Correct-Horse-42'])->assertStatus(429);

        $this->user('autre');
        $this->postJson('/api/auth/login', ['username' => 'autre', 'password' => 'Correct-Horse-42'])->assertOk();
    }

    public function test_changer_le_mot_de_passe_ferme_les_anciennes_sessions(): void
    {
        $agent = $this->user('agent1');
        $agent->createToken('ancien');
        $token = $this->user('chef', 'ADMIN')->createToken('t')->plainTextToken;

        $this->withToken($token)->putJson("/api/users/{$agent->id}", ['password' => 'Nouveau-Secret-99'])->assertOk();
        $this->assertSame(0, $agent->tokens()->count());
    }

    public function test_inscription_publique_desactivee(): void
    {
        $this->postJson('/api/auth/register', [
            'username' => 'intrus', 'fullName' => 'Intrus',
            'password' => 'Solide-Phrase-2027', 'password_confirmation' => 'Solide-Phrase-2027',
        ])->assertNotFound();
        $this->assertSame(0, User::count());
    }

    public function test_seeders_en_production(): void
    {
        $this->production();
        config(['app.admin_password' => 'court']);
        try {
            (new AdminSeeder)->run();
            $this->fail('Un mot de passe trop court aurait dû être refusé.');
        } catch (\RuntimeException) {
            $this->assertSame(0, User::count());
        }

        config(['app.admin_password' => 'Un-Secret-Serveur-2027']);
        (new AdminSeeder)->run();
        (new UserSeeder)->run();
        $this->assertSame(['admin'], User::pluck('username')->all());
    }
}
