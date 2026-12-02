<?php

namespace Tests\Feature;

use App\Models\inspetoras;
use App\Models\InspetorasToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InspetoraAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_successful_login_token_allows_dashboard_access(): void
    {
        $this->travelTo(now()->startOfSecond());
        $inspetora = inspetoras::create([
            'cpf' => '12345678901',
            'senha' => Hash::make('senha123'),
        ]);

        $loginResponse = $this->postJson('/api/login_inspetoras', [
            'cpf' => '12345678901',
            'senha' => 'senha123',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('erro', 'n')
            ->assertJsonPath('inspetora.id', $inspetora->id);

        $token = $loginResponse->json('token');
        $inspetoraToken = InspetorasToken::where('inspetoras_id', $inspetora->id)->firstOrFail();

        $this->assertSame($inspetoraToken->token_inspetora, $token);
        $this->assertTrue(now()->addDays(7)->equalTo($inspetoraToken->valido_ate));
        $this->assertDatabaseCount('inspetoras_token', 1);

        $this->withUnencryptedCookie('inspetoras_id', (string) $inspetora->id)
            ->withUnencryptedCookie('inspetora_token', $token)
            ->get('/dashboard-inspetoras')
            ->assertOk()
            ->assertViewHas('inspetora', fn (inspetoras $dashboardInspetora): bool => $dashboardInspetora->is($inspetora));
    }

    public function test_incorrect_password_does_not_create_a_token(): void
    {
        inspetoras::create([
            'cpf' => '12345678901',
            'senha' => Hash::make('senha123'),
        ]);

        $this->postJson('/api/login_inspetoras', [
            'cpf' => '12345678901',
            'senha' => 'senha-errada',
        ])->assertOk()->assertJsonPath('erro', 's');

        $this->assertDatabaseCount('inspetoras_token', 0);
    }

    public function test_invalid_or_expired_session_redirects_to_login_and_clears_cookies(): void
    {
        $inspetora = inspetoras::create([
            'cpf' => '12345678901',
            'senha' => Hash::make('senha123'),
        ]);
        InspetorasToken::create([
            'inspetoras_id' => $inspetora->id,
            'token_inspetora' => 'token-expirado',
            'valido_ate' => now()->subSecond(),
        ]);

        $this->withUnencryptedCookie('inspetoras_id', (string) $inspetora->id)
            ->withUnencryptedCookie('inspetora_token', 'token-expirado')
            ->get('/dashboard-inspetoras')
            ->assertRedirect(route('login-inspetoras'))
            ->assertCookieExpired('inspetoras_id')
            ->assertCookieExpired('inspetora_token');
    }

    public function test_login_page_loads_the_inspetora_login_script(): void
    {
        $this->get('/login-inspetoras')
            ->assertOk()
            ->assertSee('assets/login-', false);

    }
}
