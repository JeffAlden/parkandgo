<?php

namespace Tests\Feature;

use App\Models\User;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\User as SocialUser;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        config()->set('services.google.client_id', 'test-google-id');
        config()->set('services.google.client_secret', 'test-google-secret');
        config()->set('services.google.redirect', 'http://127.0.0.1:8000/auth/google/callback');
        $this->artisan('migrate', ['--database' => 'sqlite'])->assertExitCode(0);
    }

    public function test_signup_and_login_show_google_and_github_icons_without_credentials(): void
    {
        config()->set('services.google.client_secret', null);
        config()->set('services.github.client_secret', null);

        foreach (['/login', '/register'] as $path) {
            $response = $this->get($path);
            $response->assertOk()
                ->assertSee('Continue with Google')
                ->assertSee('Continue with GitHub')
                ->assertSee('href="'.route('google.redirect').'"', false)
                ->assertSee('href="'.route('github.redirect').'"', false)
                ->assertSee('Social sign-in needs provider setup.');

            if ($path === '/register') {
                $this->assertLessThan(
                    strpos($response->getContent(), 'Username'),
                    strpos($response->getContent(), 'Continue with Google')
                );
            }
        }
    }

    public function test_google_redirect_is_stateful_and_requests_email(): void
    {
        $response = $this->get('/auth/google');

        $response->assertRedirect();
        $location = $response->headers->get('Location');
        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/auth?', $location);
        $this->assertStringContainsString('state=', $location);
        $this->assertStringContainsString('email', $location);
    }

    public function test_verified_google_account_is_created_as_regular_user(): void
    {
        Socialite::fake('google', SocialUser::fake([
            'id' => 'google-4201', 'email' => 'google@example.test',
            'email_verified' => true, 'nickname' => 'admin',
        ]));

        $this->get('/auth/google/callback')->assertRedirect('/dashboard');

        $user = User::where('google_id', 'google-4201')->firstOrFail();
        $this->assertSame('google@example.test', $user->email);
        $this->assertNotSame('admin', $user->username);
        $this->assertAuthenticatedAs($user);
    }

    public function test_returning_google_account_uses_provider_id_not_profile_email(): void
    {
        $user = User::create([
            'username' => 'returning', 'email' => 'original@example.test',
            'password' => 'a-long-unique-password', 'google_id' => 'google-4201',
        ]);
        Socialite::fake('google', SocialUser::fake([
            'id' => 'google-4201', 'email' => null, 'email_verified' => false,
        ]));

        $this->get('/auth/google/callback')->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertSame(1, User::count());
    }

    public function test_unverified_google_email_cannot_create_an_account(): void
    {
        Socialite::fake('google', SocialUser::fake([
            'id' => 'google-4201', 'email' => 'unverified@example.test', 'email_verified' => false,
        ]));

        $this->get('/auth/google/callback')->assertRedirect('/login')->assertSessionHas('error');
        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_google_email_cannot_take_over_an_existing_account(): void
    {
        User::create([
            'username' => 'existing', 'email' => 'existing@example.test',
            'password' => 'a-long-unique-password',
        ]);
        Socialite::fake('google', SocialUser::fake([
            'id' => 'google-4201', 'email' => 'existing@example.test', 'email_verified' => true,
        ]));

        $this->get('/auth/google/callback')->assertRedirect('/login')->assertSessionHas('error');
        $this->assertGuest();
        $this->assertSame(1, User::count());
    }

    public function test_google_rejects_invalid_state_and_missing_configuration(): void
    {
        $this->get('/auth/google/callback?code=invalid')->assertRedirect('/login')->assertSessionHas('error');
        config()->set('services.google.client_secret', null);
        $this->get('/auth/google')->assertRedirect('/login')->assertSessionHas('error');
        $this->assertGuest();
    }
}
