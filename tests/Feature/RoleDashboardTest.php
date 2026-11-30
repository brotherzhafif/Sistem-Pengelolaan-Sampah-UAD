<?php

namespace Tests\Feature;

use App\Models\Campus;
use App\Models\User;
use Database\Seeders\CampusSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CampusSeeder::class);
        $this->seed(RolePermissionSeeder::class);
        $this->seed(MasterDataSeeder::class);
    }

    public function test_super_admin_sees_executive_multi_campus_dashboard(): void
    {
        $user = User::where('email', 'superadmin@uad.ac.id')->firstOrFail();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Dashboard Eksekutif Pusat')
            ->assertSee('Perbandingan Kinerja Antar Kampus')
            ->assertSee('Neraca Sirkular Keuangan TPS')
            ->assertSee('Sampah Terkelola')
            ->assertSee('Pengolahan');
    }

    public function test_auditor_sees_read_only_oversight_dashboard(): void
    {
        $user = User::factory()->create(['campus_id' => null]);
        $user->assignRole('viewer');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Dashboard Pengawasan &amp; Audit', false)
            ->assertSee('Perbandingan Kinerja Antar Kampus')
            ->assertSee('Neraca Sirkular Keuangan TPS');
    }

    public function test_admin_kampus_sees_campus_locked_coordinator_dashboard(): void
    {
        $campus = Campus::orderBy('id')->firstOrFail();
        $user = User::factory()->create(['campus_id' => $campus->id]);
        $user->assignRole('admin_kampus');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Dashboard Koordinator Kampus')
            ->assertSee($campus->name)
            ->assertSee('Neraca Sirkular Keuangan TPS')
            ->assertDontSee('Perbandingan Kinerja Antar Kampus');
    }

    public function test_petugas_tps_dashboard_hides_financial_balances_and_currency(): void
    {
        $campus = Campus::orderBy('id')->firstOrFail();
        $user = User::factory()->create(['campus_id' => $campus->id]);
        $user->assignRole('petugas_tps');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Dashboard Operasional TPS')
            ->assertSee('Stok Organik TPS')
            ->assertSee('Hasil Olah Organik')
            ->assertSee('Stok Residu TPA')
            ->assertDontSee('Saldo Kas Sirkular')
            ->assertDontSee('Neraca Sirkular Keuangan TPS')
            ->assertDontSee('Rp ');
    }

    public function test_petugas_penjualan_dashboard_focuses_on_sellable_stock_and_sales(): void
    {
        $campus = Campus::orderBy('id')->firstOrFail();
        $user = User::factory()->create(['campus_id' => $campus->id]);
        $user->assignRole('petugas_penjualan');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Dashboard Bank Sampah')
            ->assertSee('Stok Siap Jual')
            ->assertSee('Realisasi Penjualan')
            ->assertDontSee('Neraca Sirkular Keuangan TPS')
            ->assertDontSee('Pengeluaran Operasional');
    }

    public function test_keuangan_dashboard_focuses_on_cash_ledger_and_expenses(): void
    {
        $campus = Campus::orderBy('id')->firstOrFail();
        $user = User::factory()->create(['campus_id' => $campus->id]);
        $user->assignRole('keuangan');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk()
            ->assertSee('Dashboard Keuangan TPS')
            ->assertSee('Saldo Kas Sirkular')
            ->assertSee('Neraca Sirkular Keuangan TPS')
            ->assertSee('Pengeluaran Operasional')
            ->assertDontSee('Timbang Hari Ini');
    }
}

