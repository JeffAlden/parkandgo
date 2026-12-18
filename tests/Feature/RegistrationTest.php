<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        $this->artisan('migrate', ['--database' => 'sqlite'])->assertExitCode(0);
    }

    public function test_anyone_can_register_with_email_and_password(): void
    {
        $this->post('/register', [
            'username' => 'new-driver',
            'email' => 'driver@example.test',
            'password' => 'a-long-unique-password',
            'terms' => '1',
        ])->assertRedirect('/dashboard');

        $user = User::where('email', 'driver@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('a-long-unique-password', $user->password));
    }

    public function test_public_registration_cannot_grant_itself_admin_access(): void
    {
        $this->post('/register', [
            'username' => 'admin',
            'email' => 'attacker@example.test',
            'password' => 'a-long-unique-password',
            'terms' => '1',
        ])->assertSessionHasErrors('username');

        $this->assertDatabaseMissing('users', ['email' => 'attacker@example.test']);
        $this->assertGuest();
    }
}
