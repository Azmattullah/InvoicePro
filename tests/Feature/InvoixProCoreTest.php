<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\SubscriptionPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceProCoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_installer_page_is_accessible()
    {
        $response = $this->get('/install');
        $response->assertStatus(200);
        $response->assertSee('InvoicePro Installation');
    }

    public function test_installer_creates_admin_and_locks()
    {
        $response = $this->post('/install');
        $response->assertStatus(302);
        
        $this->assertDatabaseHas('users', [
            'email' => 'admin@demo.com',
            'role' => 'admin'
        ]);

        $this->assertDatabaseHas('installer_locks', [
            'installed' => 1
        ]);
        
        // Installer should now be locked
        $response = $this->get('/install');
        $response->assertStatus(404);
    }

    public function test_admin_dashboard_requires_admin_role()
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
    }

    public function test_user_dashboard_requires_user_role()
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/user/dashboard')->assertStatus(403);
        $this->actingAs($user)->get('/user/dashboard')->assertStatus(200);
    }
}
