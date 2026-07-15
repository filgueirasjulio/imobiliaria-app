<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthRegisterLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_then_login_user()
    {
        $registerPayload = [
            'name' => 'Test User',
            'email' => 'testuser@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ];

        $register = $this->postJson('/api/auth/register', $registerPayload);
        $register->assertStatus(201);
        $register->assertJsonStructure(['data', 'token']);

        // Now attempt login
        $loginPayload = [
            'email' => 'testuser@example.com',
            'password' => 'secret123',
        ];

        $login = $this->postJson('/api/auth/login', $loginPayload);
        $login->assertStatus(200);
        $login->assertJsonStructure(['data', 'token']);
    }
}
