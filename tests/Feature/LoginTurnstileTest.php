<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class LoginTurnstileTest extends TestCase
{
    public function test_login_requires_turnstile_token(): void
    {
        $response = $this->from('/login')->post(route('login.store'), [
            'email' => 'reader@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['cf-turnstile-response']);
    }

    public function test_login_rejects_invalid_turnstile_token(): void
    {
        Http::fake([
            'challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ]),
        ]);

        $response = $this->from('/login')->post(route('login.store'), [
            'email' => 'reader@example.com',
            'password' => 'password',
            'cf-turnstile-response' => 'invalid-token',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['captcha']);
        Http::assertSent(fn ($request) =>
            $request['response'] === 'invalid-token' &&
            $request['secret'] === config('services.turnstile.secret_key')
        );
    }

    public function test_successful_turnstile_verification_continues_to_credentials(): void
    {
        Http::fake([
            'challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
        ]);

        $response = $this->from('/login')->post(route('login.store'), [
            'cf-turnstile-response' => 'valid-token',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors(['email', 'password']);
        Http::assertSent(fn ($request) => $request['response'] === 'valid-token');
    }
}
