<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\User;
use App\Filament\Widgets\OverviewStatsWidget;
use App\Filament\Widgets\QuickActionsWidget;
use App\Filament\Widgets\RecentActivityWidget;
use App\Filament\Widgets\RevenueChartWidget;
use App\Filament\Widgets\UpcomingDeadlinesWidget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_authentication_pages_are_available(): void
    {
        $this->get('/admin/login')->assertOk();
        $this->get('/admin/register')->assertOk();
        $this->get('/admin/password-reset/request')->assertOk();
    }

    public function test_email_verification_routes_are_not_registered(): void
    {
        $this->assertFalse(Route::has('filament.admin.auth.email-verification.prompt'));
        $this->assertFalse(Schema::hasColumn('users', 'email_verified_at'));
    }

    public function test_database_seeder_does_not_add_demo_business_data(): void
    {
        Artisan::call('db:seed');

        $this->assertDatabaseCount('customers', 0);
        $this->assertDatabaseCount('projects', 0);
        $this->assertDatabaseCount('invoices', 0);
    }

    public function test_users_see_live_dashboard_totals_and_quick_actions(): void
    {
        $customer = Customer::create([
            'name' => 'Ayesha Khan',
            'company' => 'Northstar Studio',
            'email' => 'ayesha@example.test',
        ]);

        Project::create([
            'customer_id' => $customer->id,
            'name' => 'Brand refresh',
            'status' => 'in_progress',
            'deadline' => today()->addDays(4),
        ]);

        Invoice::create([
            'customer_id' => $customer->id,
            'number' => 'NEX-TEST-001',
            'amount' => 245000,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        Invoice::create([
            'customer_id' => $customer->id,
            'number' => 'NEX-TEST-002',
            'amount' => 65000,
            'status' => 'sent',
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertOk()->assertSee('Dashboard');

        Livewire::actingAs($user)
            ->test(OverviewStatsWidget::class)
            ->assertSee('Rs. 245,000')
            ->assertSee('Rs. 65,000');

        Livewire::actingAs($user)
            ->test(RevenueChartWidget::class)
            ->assertSee('Revenue overview');

        Livewire::actingAs($user)
            ->test(UpcomingDeadlinesWidget::class)
            ->assertSee('Brand refresh');

        Livewire::actingAs($user)
            ->test(RecentActivityWidget::class)
            ->assertSee('Customer added: Ayesha Khan');

        Livewire::actingAs($user)
            ->test(QuickActionsWidget::class)
            ->assertSee('/admin/customers/create')
            ->assertSee('/admin/projects/create')
            ->assertSee('/admin/invoices/create');

        $this->assertDatabaseHas('activity_logs', [
            'description' => 'Customer added: Ayesha Khan',
        ]);
    }
}
