<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordAccessTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        $this->artisan('migrate', ['--database' => 'sqlite'])->assertExitCode(0);
    }

    public function test_remember_me_creates_persistent_token_only_when_checked(): void
    {
        $remembered = User::create([
            'username' => 'remembered', 'email' => 'remembered@example.test', 'password' => 'valid-password',
        ]);
        $this->post(route('login.perform'), [
            'email' => $remembered->email, 'password' => 'valid-password', 'remember' => '1',
        ])->assertRedirect('/dashboard');
        $this->assertNotEmpty($remembered->fresh()->getRememberToken());

        $this->post(route('logout'));
        $regular = User::create([
            'username' => 'regular', 'email' => 'regular@example.test', 'password' => 'valid-password',
        ]);
        $this->post(route('login.perform'), [
            'email' => $regular->email, 'password' => 'valid-password',
        ])->assertRedirect('/dashboard');
        $this->assertEmpty($regular->fresh()->getRememberToken());
    }

    public function test_legacy_password_change_cannot_modify_an_account_without_a_reset_token(): void
    {
        $user = User::create([
            'username' => 'owner', 'email' => 'owner@example.test', 'password' => 'original-password',
        ]);
        $this->get('/change-password')->assertRedirect(route('reset-password'));
        $this->post('/change-password', [
            'email' => $user->email, 'password' => 'attacker-password', 'confirm-password' => 'attacker-password',
        ])->assertStatus(405);
        $this->assertTrue(Hash::check('original-password', $user->fresh()->password));
    }

    public function test_password_recovery_issues_a_token_and_resets_only_with_it(): void
    {
        Notification::fake();
        $user = User::create([
            'username' => 'owner', 'email' => 'owner@example.test', 'password' => 'original-password',
        ]);
        $this->post(route('reset.perform'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use (&$token) {
            $token = $notification->token;
            return true;
        });
        $this->assertNotEmpty($token);
        $this->get(route('reset-password'))->assertOk()->assertSee('role="status"', false);
        $this->post(route('reset.perform'), ['email' => 'missing@example.test'])
            ->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('original-password', $user->fresh()->password));

        $this->post(route('password.update'), [
            'token' => 'invalid-token', 'email' => $user->email,
            'password' => 'attacker-password', 'password_confirmation' => 'attacker-password',
        ])->assertSessionHasErrors('email');
        $this->assertTrue(Hash::check('original-password', $user->fresh()->password));

        $this->post(route('password.update'), [
            'token' => $token, 'email' => $user->email,
            'password' => 'new-valid-password', 'password_confirmation' => 'new-valid-password',
        ])->assertRedirect(\App\Providers\RouteServiceProvider::HOME);
        $this->assertTrue(Hash::check('new-valid-password', $user->fresh()->password));
    }
}
