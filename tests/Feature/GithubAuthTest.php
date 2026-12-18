<?php

namespace Tests\Feature;

use App\Models\User;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as GithubUser;
use Tests\TestCase;

class GithubAuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        config()->set('services.github.client_id', 'test-client');
        config()->set('services.github.client_secret', 'test-secret');
        config()->set('services.github.redirect', 'http://127.0.0.1:8000/auth/github/callback');
        $this->artisan('migrate', ['--database' => 'sqlite'])->assertExitCode(0);
    }

    public function test_login_and_register_offer_github_when_configured(): void
    {
        $this->get('/login')->assertOk()->assertSee('Continue with GitHub')
            ->assertSee('href="'.route('github.redirect').'"', false);
        $this->get('/register')->assertOk()->assertSee('Continue with GitHub')
            ->assertSee('Sign up with email, Google or GitHub.');
    }

    public function test_redirect_starts_stateful_github_oauth(): void
    {
        Socialite::fake('github', GithubUser::fake());

        $this->get('/auth/github')->assertRedirect('https://socialite.fake/github/authorize');
    }

    public function test_real_github_redirect_requests_email_and_session_state(): void
    {
        $response = $this->get('/auth/github');

        $response->assertRedirect();
        $location = $response->headers->get('Location');
        $this->assertStringStartsWith('https://github.com/login/oauth/authorize?', $location);
        $this->assertStringContainsString('state=', $location);
        $this->assertStringContainsString('user%3Aemail', $location);
    }

    public function test_github_callback_creates_a_non_admin_account_and_logs_it_in(): void
    {
        Socialite::fake('github', GithubUser::fake([
            'id' => '4201', 'nickname' => 'admin', 'email' => 'github-user@example.test',
        ]));

        $this->get('/auth/github/callback')->assertRedirect('/dashboard');

        $user = User::where('github_id', '4201')->firstOrFail();
        $this->assertSame('github-user@example.test', $user->email);
        $this->assertNotSame('admin', $user->username);
        $this->assertNotEmpty($user->password);
        $this->assertAuthenticatedAs($user);
    }

    public function test_returning_github_user_reuses_linked_account(): void
    {
        $user = User::create([
            'username' => 'returning-driver', 'email' => 'returning@example.test',
            'password' => 'a-long-unique-password', 'github_id' => '4201',
        ]);
        Socialite::fake('github', GithubUser::fake(['id' => '4201', 'email' => null]));

        $this->get('/auth/github/callback')->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
        $this->assertSame(1, User::count());
    }

    public function test_github_cannot_take_over_an_existing_email_account(): void
    {
        User::create([
            'username' => 'existing-driver', 'email' => 'existing@example.test',
            'password' => 'a-long-unique-password',
        ]);
        Socialite::fake('github', GithubUser::fake([
            'id' => '4201', 'email' => 'existing@example.test',
        ]));

        $this->get('/auth/github/callback')->assertRedirect('/login')
            ->assertSessionHas('error');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['github_id' => '4201']);
    }

    public function test_github_cannot_register_without_a_verified_primary_email(): void
    {
        Socialite::fake('github', GithubUser::fake(['id' => '4201', 'email' => null]));

        $this->get('/auth/github/callback')->assertRedirect('/login')
            ->assertSessionHas('error');

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_callback_rejects_missing_oauth_state(): void
    {
        $this->get('/auth/github/callback?code=not-a-real-code')
            ->assertRedirect('/login')->assertSessionHas('error');

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_cancelling_github_authorization_returns_to_login(): void
    {
        $this->get('/auth/github/callback?error=access_denied')
            ->assertRedirect('/login')->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_github_oauth_is_unavailable_without_server_credentials(): void
    {
        config()->set('services.github.client_secret', null);

        $this->get('/auth/github')->assertRedirect('/login')->assertSessionHas('error');
        $this->get('/login')->assertSee('Continue with GitHub')
            ->assertSee('Social sign-in needs provider setup.');
    }
}
