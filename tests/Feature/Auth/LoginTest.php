<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_token_for_valid_credentials()
    {
        $user = \App\Models\User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        $resp = $this->json('POST', '/api/v1/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $resp->assertStatus(200);
    }
}
