<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthRoutesValidationTest extends TestCase
{
    public function test_register_requires_fields()
    {
        $response = $this->postJson('/api/auth/register', []);
        $response->assertStatus(422);
    }

    public function test_login_requires_fields()
    {
        $response = $this->postJson('/api/auth/login', []);
        $response->assertStatus(422);
    }
}
