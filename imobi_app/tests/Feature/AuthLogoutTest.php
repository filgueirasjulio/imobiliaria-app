<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

class AuthLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_when_authenticated_via_session()
    {
        $user = User::factory()->create([
            'password' => Hash::make('secret123'),
        ]);

        $this->actingAs($user);

        $response = $this->postJson('/api/auth/logout');
        $response->assertStatus(200)->assertJson(['message' => 'Logged out']);
    }
}
