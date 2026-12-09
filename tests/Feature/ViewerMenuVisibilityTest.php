<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\CampusSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViewerMenuVisibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CampusSeeder::class);
        $this->seed(RolePermissionSeeder::class);
        $this->seed(MasterDataSeeder::class);
    }

    public function test_viewer_does_not_see_inaccessible_menus_or_dashboard_expense_link(): void
    {
        $user = User::factory()->create(['campus_id' => null]);
        $user->assignRole('viewer');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertDontSee('href="' . route('expenses') . '"', false)
            ->assertDontSee('href="' . route('master-data') . '"', false)
            ->assertDontSee('href="' . route('users.index') . '"', false)
            ->assertDontSee('href="' . route('logs.index') . '"', false)
            ->assertDontSee('Buka Modul Pengeluaran');
    }

    public function test_auditor_pimpinan_does_not_see_inaccessible_menus_and_can_open_allowed_pages(): void
    {
        $user = User::factory()->create(['campus_id' => null]);
        $user->assignRole('auditor_pimpinan');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertDontSee('href="' . route('expenses') . '"', false)
            ->assertDontSee('href="' . route('master-data') . '"', false)
            ->assertDontSee('href="' . route('users.index') . '"', false)
            ->assertDontSee('href="' . route('logs.index') . '"', false)
            ->assertDontSee('Buka Modul Pengeluaran');

        foreach ([
            '/weighing',
            '/processing',
            '/sales',
            '/pickups',
            '/stock',
            '/finance',
            '/kap',
            '/reports',
            '/notifications',
        ] as $route) {
            $this->actingAs($user)->get($route)->assertOk();
        }
    }

    public function test_super_admin_sees_admin_and_expense_menus(): void
    {
        $user = User::where('email', 'superadmin@uad.ac.id')->firstOrFail();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee('href="' . route('expenses') . '"', false)
            ->assertSee('href="' . route('master-data') . '"', false)
            ->assertSee('href="' . route('users.index') . '"', false)
            ->assertSee('href="' . route('logs.index') . '"', false);
    }
}
