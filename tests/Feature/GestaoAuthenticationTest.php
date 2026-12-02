<?php

namespace Tests\Feature;

use App\Models\gestao;
use App\Models\GestaoToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class GestaoAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_login_cookie_allows_access_to_management_dashboard(): void
    {
        $this->travelTo(now()->startOfSecond());
        $gestao = gestao::create([
            'cpf' => '12345678901',
            'senha' => Hash::make('senha123'),
        ]);

        $loginResponse = $this->postJson('/api/Login_gestao', [
            'cpf' => '12345678901',
            'senha' => 'senha123',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('erro', 'n')
            ->assertJsonPath('gestao.id', $gestao->id);

        $token = $loginResponse->json('token');
        $gestaoToken = GestaoToken::where('gestao_id', $gestao->id)->firstOrFail();

        $this->assertSame($gestaoToken->token_gestao, $token);
        $this->assertTrue(now()->addDays(7)->equalTo($gestaoToken->valido_ate));
        $this->assertDatabaseCount('gestao_token', 1);

        $this->withUnencryptedCookie('gestao_id', (string) $gestao->id)
            ->withUnencryptedCookie('token_gestao', $token)
            ->get('/dashboard-coordenacao')
            ->assertOk()
            ->assertViewHas('gestao', fn (gestao $dashboardGestao): bool => $dashboardGestao->is($gestao));
    }

    public function test_invalid_management_cookie_redirects_to_login_and_is_cleared(): void
    {
        $gestao = gestao::create([
            'cpf' => '12345678901',
            'senha' => Hash::make('senha123'),
        ]);
        GestaoToken::create([
            'gestao_id' => $gestao->id,
            'token_gestao' => Hash::make('token-valido'),
            'valido_ate' => now()->addDays(7),
        ]);

        $response = $this->withUnencryptedCookie('gestao_id', (string) $gestao->id)
            ->withUnencryptedCookie('token_gestao', 'token-invalido')
            ->get('/dashboard-coordenacao');

        $response->assertRedirect(route('login-gestao'))
            ->assertCookieExpired('gestao_id')
            ->assertCookieExpired('token_gestao');
    }

    public function test_expired_management_token_redirects_to_login(): void
    {
        $gestao = gestao::create([
            'cpf' => '12345678901',
            'senha' => Hash::make('senha123'),
        ]);
        GestaoToken::create([
            'gestao_id' => $gestao->id,
            'token_gestao' => 'token-expirado',
            'valido_ate' => now()->subSecond(),
        ]);

        $this->withUnencryptedCookie('gestao_id', (string) $gestao->id)
            ->withUnencryptedCookie('token_gestao', 'token-expirado')
            ->get('/dashboard-coordenacao')
            ->assertRedirect(route('login-gestao'));
    }
}
