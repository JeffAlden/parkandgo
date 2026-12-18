<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class FrontendTemplateTest extends TestCase
{
    public function test_authenticated_dashboard_uses_park_and_go_shell(): void
    {
        $response = $this->actingAs(User::factory()->make())->get('/dashboard');

        $response->assertOk()
            ->assertSee('assets/css/parkandgo.css')
            ->assertSee('assets/css/parkandgo-dashboard.css')
            ->assertSee('assets/js/parkandgo-dashboard.js')
            ->assertDontSee('assets/css/argon-dashboard.css')
            ->assertSee('Parked Fleet Overview')
            ->assertSee('Checked Out Vehicles')
            ->assertSee('Report Generator')
            ->assertSee('Income Generator');
    }

    public function test_login_page_links_to_email_registration(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Create an account')
            ->assertSee('href="'.route('register').'"', false);
    }

    public function test_guest_auth_pages_use_project_styling(): void
    {
        foreach (['/login', '/register', '/reset-password', '/change-password'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('assets/css/parkandgo-auth.css')
                ->assertDontSee('assets/css/argon-dashboard.css')
                ->assertSee('name="_token"', false);
        }
    }
}
