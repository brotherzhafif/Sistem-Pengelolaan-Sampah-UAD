<?php

namespace Tests\Feature;

use App\Http\Controllers\WeighingController;
use App\Livewire\Pages\Expenses\Index as ExpensesIndex;
use App\Livewire\Pages\Reports\Index as ReportsIndex;
use App\Livewire\Pages\Stock\Index as StockIndex;
use App\Models\Campus;
use App\Models\User;
use App\Models\WasteSource;
use App\Models\WasteType;
use Database\Seeders\CampusSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StockDateFilterTest extends TestCase
{
    use RefreshDatabase;

    protected Campus $campus;
    protected User $adminKampus;
    protected WasteSource $source;
    protected WasteType $kardus;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            CampusSeeder::class,
            RolePermissionSeeder::class,
            MasterDataSeeder::class,
        ]);

        $this->campus = Campus::firstOrFail();
        $this->adminKampus = User::factory()->create(['campus_id' => $this->campus->id]);
        $this->adminKampus->assignRole('admin_kampus');
        $this->source = WasteSource::where('campus_id', $this->campus->id)->firstOrFail();
        $this->kardus = WasteType::where('name', 'Kardus')->firstOrFail();
    }

    public function test_stock_summary_filters_by_weighing_date_range(): void
    {
        $this->actingAs($this->adminKampus);

        app(WeighingController::class)->store([
            'campus_id' => $this->campus->id,
            'waste_source_id' => $this->source->id,
            'weigh_date' => '2026-10-01',
            'items' => [
                ['waste_type_id' => $this->kardus->id, 'weight_kg' => 15.0],
            ],
        ]);

        app(WeighingController::class)->store([
            'campus_id' => $this->campus->id,
            'waste_source_id' => $this->source->id,
            'weigh_date' => '2026-11-15',
            'items' => [
                ['waste_type_id' => $this->kardus->id, 'weight_kg' => 25.0],
            ],
        ]);

        $allSummary = WasteType::getStockSummary($this->campus->id);
        $kardusAll = $allSummary['items_breakdown']->firstWhere('waste_type_id', $this->kardus->id);
        $this->assertEquals(40.0, (float) $kardusAll['total_weighed_kg']);
        $this->assertEquals(40.0, (float) $kardusAll['available_stock_kg']);

        $octSummary = WasteType::getStockSummary($this->campus->id, '2026-10-01', '2026-10-31');
        $kardusOct = $octSummary['items_breakdown']->firstWhere('waste_type_id', $this->kardus->id);
        $this->assertEquals(15.0, (float) $kardusOct['total_weighed_kg']);
        $this->assertEquals(15.0, (float) $kardusOct['available_stock_kg']);

        $novSummary = WasteType::getStockSummary($this->campus->id, '2026-11-01', '2026-11-30');
        $kardusNov = $novSummary['items_breakdown']->firstWhere('waste_type_id', $this->kardus->id);
        $this->assertEquals(25.0, (float) $kardusNov['total_weighed_kg']);
        $this->assertEquals(25.0, (float) $kardusNov['available_stock_kg']);
    }

    public function test_stock_livewire_component_supports_date_filtering_and_reset(): void
    {
        $this->actingAs($this->adminKampus);

        app(WeighingController::class)->store([
            'campus_id' => $this->campus->id,
            'waste_source_id' => $this->source->id,
            'weigh_date' => '2026-10-10',
            'items' => [
                ['waste_type_id' => $this->kardus->id, 'weight_kg' => 12.5],
            ],
        ]);

        Livewire::test(StockIndex::class)
            ->assertStatus(200)
            ->set('filterDateFrom', '2026-10-01')
            ->set('filterDateTo', '2026-10-31')
            ->assertSee('12,5')
            ->call('resetFilters')
            ->assertSet('filterDateFrom', '')
            ->assertSet('filterDateTo', '');
    }

    public function test_expenses_close_view_modal_clears_selected_expense(): void
    {
        $this->actingAs($this->adminKampus);

        Livewire::test(ExpensesIndex::class)
            ->set('viewExpenseId', 42)
            ->call('closeViewModal')
            ->assertSet('viewExpenseId', null);
    }

    public function test_reports_view_processing_sets_and_clears_modal_state(): void
    {
        $this->actingAs($this->adminKampus);

        Livewire::test(ReportsIndex::class)
            ->call('viewProcessing', 7)
            ->assertSet('viewProcessingId', 7)
            ->call('closeViewModal')
            ->assertSet('viewProcessingId', null);
    }
}
