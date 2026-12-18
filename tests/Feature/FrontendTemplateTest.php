<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\VehicleInfo;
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
            ->assertSee('Dashboard');
    }

    public function test_signed_in_user_sees_and_opens_each_sidebar_tab(): void
    {
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        $this->artisan('migrate', ['--database' => 'sqlite'])->assertExitCode(0);

        $response = $this->actingAs(User::factory()->make(['username' => 'member']))->get('/dashboard');

        $response->assertOk();
        foreach (['vehicles.index', 'getCheckedOutVehicles', 'showReportGenerator', 'income-report'] as $route) {
            $response->assertSee('href="'.route($route).'"', false);
            $this->get(route($route))->assertOk()
                ->assertSee('href="'.route('home').'"', false)
                ->assertDontSee('http://localhost:8000/dashboard');
        }
    }

    public function test_signed_in_user_can_manage_vehicles_and_generate_reports(): void
    {
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        $this->artisan('migrate', ['--database' => 'sqlite'])->assertExitCode(0);
        $this->actingAs(User::factory()->make(['username' => 'member']));

        $this->get('/list-vehicles', ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();
        $this->post('/add-vehicle', [])->assertSessionHasErrors('PlateNumber');
        $this->post('/checkout-vehicle/999', [])->assertNotFound();
        $this->delete('/delete-vehicle/999')->assertNotFound();
        $this->get(route('getPeriodicReport', ['startDate' => '2026-01-01', 'endDate' => '2026-01-31']))->assertOk();
        $this->get(route('income-report', ['start_date' => '2026-01-01', 'end_date' => '2026-01-31', 'download' => 'csv']))->assertOk();
    }

    public function test_signed_in_user_can_create_checkout_and_delete_a_vehicle(): void
    {
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        $this->artisan('migrate', ['--database' => 'sqlite'])->assertExitCode(0);
        $this->actingAs(User::factory()->make(['username' => 'member']));

        $this->post('/add-vehicle', [
            'PlateNumber' => 'ABC123',
            'VehicleMake' => 'Toyota',
            'DriverName' => 'Test Driver',
            'DriverNumber' => '1234567890',
            'Remark' => 'Test entry',
        ])->assertOk();

        $vehicle = VehicleInfo::where('PlateNumber', 'ABC123')->firstOrFail();
        $this->post('/checkout-vehicle/'.$vehicle->id, [
            'calculatedParkingFee' => '80.00',
            'remark' => 'Paid',
        ])->assertOk();
        $this->assertSame('Checked Out', $vehicle->fresh()->Status);

        $this->delete('/delete-vehicle/'.$vehicle->id)->assertOk();
        $this->assertDatabaseMissing('vehicle_info', ['id' => $vehicle->id]);
    }

    public function test_guests_cannot_access_sidebar_data_or_actions(): void
    {
        foreach (['vehicles.index', 'getCheckedOutVehicles', 'showReportGenerator', 'income-report', 'getPeriodicReport'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
        $this->post('/add-vehicle', [])->assertRedirect(route('login'));
    }

    public function test_income_report_generate_button_submits_its_date_filters(): void
    {
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        $this->artisan('migrate', ['--database' => 'sqlite'])->assertExitCode(0);

        $html = $this->actingAs(User::factory()->make(['username' => 'member']))
            ->get(route('income-report'))->assertOk()->getContent();

        $this->assertMatchesRegularExpression('/<form[^>]+action="'.preg_quote(route('income-report'), '/').'"[^>]*>.*?<button type="submit"[^>]*>Generate Report<\/button>.*?<\/form>/s', $html);
    }

    public function test_income_report_displays_filtered_rows_and_total(): void
    {
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        $this->artisan('migrate', ['--database' => 'sqlite'])->assertExitCode(0);
        $this->actingAs(User::factory()->make(['username' => 'member']));
        VehicleInfo::create([
            'TicketNumber' => 'PG-001', 'PlateNumber' => 'ABC123', 'VehicleMake' => 'Toyota',
            'DriverName' => 'Test Driver', 'DriverNumber' => '1234567890',
            'EntryTime' => '2026-12-18 08:00:00', 'ExitTime' => '2026-12-18 10:00:00',
            'ParkingFee' => 80, 'Remark' => 'Paid', 'Status' => 'Checked Out',
        ]);

        $this->get(route('income-report', ['start_date' => '2026-12-18', 'end_date' => '2026-12-19']))
            ->assertOk()
            ->assertSee('PG-001')
            ->assertSee('ABC123')
            ->assertSee('₱80.00');
    }

    public function test_operations_pages_share_navigation_and_table_layout(): void
    {
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        $this->artisan('migrate', ['--database' => 'sqlite'])->assertExitCode(0);
        $this->actingAs(User::factory()->make(['username' => 'member']));

        foreach (['vehicles.index', 'getCheckedOutVehicles', 'showReportGenerator', 'income-report'] as $route) {
            $response = $this->get(route($route));
            $response->assertOk()
                ->assertSee('assets/css/parkandgo-operations.css')
                ->assertSee('name="viewport"', false)
                ->assertSee('id="sidenav-main"', false)
                ->assertSee('class="pg-ops-header"', false)
                ->assertSee('class="pg-ops-actions"', false)
                ->assertSee('class="pg-table-scroll', false)
                ->assertSee('pg-ops-btn', false)
                ->assertSee('href="'.route('home').'"', false);
        }
    }

    public function test_admin_sees_sidebar_links_to_authorized_pages(): void
    {
        $response = $this->actingAs(User::factory()->make(['username' => 'admin']))->get('/dashboard');

        $response->assertOk();
        foreach (['vehicles.index', 'getCheckedOutVehicles', 'showReportGenerator', 'income-report'] as $route) {
            $response->assertSee('href="'.route($route).'"', false);
        }
    }

    public function test_login_page_links_to_email_registration(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Create an account')
            ->assertSee('href="'.route('register').'"', false);
    }

    public function test_register_uses_compact_split_form_with_accessible_social_options(): void
    {
        $this->get('/register')->assertOk()
            ->assertSee('class="pg-auth pg-auth--split pg-auth--register"', false)
            ->assertSee('class="pg-auth__form-wrap pg-auth__form-wrap--register"', false)
            ->assertSee('Continue with Google')
            ->assertSee('Continue with GitHub')
            ->assertSee('name="terms"', false)
            ->assertDontSee('class="pg-auth__providers-label"', false)
            ->assertDontSee('class="pg-auth__banner"', false);
    }

    public function test_guest_auth_pages_use_project_styling(): void
    {
        foreach (['/login', '/register', '/reset-password'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('assets/css/parkandgo-auth.css')
                ->assertDontSee('assets/css/argon-dashboard.css')
                ->assertSee('name="_token"', false);
        }
    }
}
