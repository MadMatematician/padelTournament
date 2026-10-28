<?php

namespace Tests\Unit;

use Illuminate\Auth\TokenGuard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\Request;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Regression test per CVE-2026-114509 (GHSA-f9x3-7vq9-cph6): nelle versioni
 * di laravel/framework < 12.68.0 e >= 13.0.0 < 13.29.0 il TokenGuard passava
 * all'UserProvider anche un api_token non stringa (array, intero, booleano).
 * Su MySQL/MariaDB il confronto con tipi diversi poteva far corrispondere un
 * utente esistente arbitrario, con bypass dell'autenticazione.
 *
 * Il test verifica che il framework installato rifiuti le credenziali non
 * stringa PRIMA di interrogare il provider, quindi non richiede database:
 * se fallisce, laravel/framework è tornato a una versione vulnerabile.
 */
class TokenGuardNonStringCredentialTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    /**
     * @return array<string, array{0: mixed}>
     */
    public static function credenzialiNonStringa(): array
    {
        return [
            'array vuoto' => [[]],
            'array con valore' => [['x']],
            'array associativo' => [['$ne' => '']],
            'intero zero' => [0],
            'intero' => [1],
            'booleano true' => [true],
        ];
    }

    #[DataProvider('credenzialiNonStringa')]
    public function test_user_non_interroga_il_provider_con_token_non_stringa(mixed $token): void
    {
        $provider = Mockery::mock(UserProvider::class);
        $provider->shouldNotReceive('retrieveByCredentials');

        $request = Request::create('/', 'GET', ['api_token' => $token]);
        $guard = new TokenGuard($provider, $request);

        $this->assertNull($guard->user());
    }

    #[DataProvider('credenzialiNonStringa')]
    public function test_validate_rifiuta_token_non_stringa(mixed $token): void
    {
        $provider = Mockery::mock(UserProvider::class);
        $provider->shouldNotReceive('retrieveByCredentials');

        $guard = new TokenGuard($provider, Request::create('/'));

        $this->assertFalse($guard->validate(['api_token' => $token]));
    }

    public function test_token_stringa_valido_viene_ancora_passato_al_provider(): void
    {
        $provider = Mockery::mock(UserProvider::class);
        $provider->shouldReceive('retrieveByCredentials')
            ->once()
            ->with(['api_token' => 'token-valido'])
            ->andReturnNull();

        $request = Request::create('/', 'GET', ['api_token' => 'token-valido']);
        $guard = new TokenGuard($provider, $request);

        $this->assertNull($guard->user());
    }
}
