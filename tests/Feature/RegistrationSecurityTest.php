<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_cannot_assign_admin_role(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Fixture',
            'email' => 'fixture@example.test',
            'password' => 'fixture-password',
            'role' => 'admin',
        ])->assertUnprocessable();
        $this->assertDatabaseMissing('users', ['email' => 'fixture@example.test']);
    }
}
