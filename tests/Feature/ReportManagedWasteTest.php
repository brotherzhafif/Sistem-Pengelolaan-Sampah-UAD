<?php

namespace Tests\Feature;

use App\Http\Controllers\OrganicProcessingController;
use App\Http\Controllers\PickupController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\WeighingController;
use App\Models\Buyer;
use App\Models\Campus;
use App\Models\OrganicOutputCategory;
use App\Models\User;
use App\Models\Vendor;
use App\Models\WasteSource;
use App\Models\WasteType;
use Barryvdh\DomPDF\Facade\Pdf;
use Database\Seeders\CampusSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportManagedWasteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CampusSeeder::class);
        $this->seed(RolePermissionSeeder::class);
        $this->seed(MasterDataSeeder::class);
    }

    public function test_reports_and_exports_include_organic_processing_and_managed_vs_unmanaged(): void
    {
        $admin = User::where('email', 'superadmin@uad.ac.id')->firstOrFail();
        $this->actingAs($admin);

        $campus = Campus::orderBy('id')->firstOrFail();
        $source = WasteSource::where('campus_id', $campus->id)->firstOrFail();
        $kardus = WasteType::where('name', 'Kardus')->firstOrFail();
        $organik = WasteType::where('name', 'Organik Sisa Makanan')->firstOrFail();
        $residu = WasteType::where('name', 'Residu Campur')->firstOrFail();
        $buyer = Buyer::firstOrFail();
        $vendor = Vendor::firstOrFail();
        $pupuk = OrganicOutputCategory::where('name', 'Pupuk')->firstOrFail();

        app(WeighingController::class)->store([
            'campus_id' => $campus->id,
            'waste_source_id' => $source->id,
            'weigh_date' => date('Y-m-d'),
            'items' => [
                ['waste_type_id' => $kardus->id, 'weight_kg' => 50],
                ['waste_type_id' => $organik->id, 'weight_kg' => 60],
                ['waste_type_id' => $residu->id, 'weight_kg' => 30],
            ],
        ]);

        // Terjual = 30 kg
        app(SaleController::class)->store([
            'campus_id' => $campus->id,
            'buyer_id' => $buyer->id,
            'sale_date' => date('Y-m-d'),
            'items' => [
                ['waste_type_id' => $kardus->id, 'weight_kg' => 30, 'price_per_kg' => 2000],
            ],
        ]);

        // Diolah mandiri = 40 kg -> output 18 kg Pupuk
        app(OrganicProcessingController::class)->store([
            'campus_id' => $campus->id,
            'process_date' => date('Y-m-d'),
            'organic_output_category_id' => $pupuk->id,
            'output_weight_kg' => 18,
            'items' => [
                ['waste_type_id' => $organik->id, 'weight_kg' => 40],
            ],
        ]);

        // Diangkut TPA = 30 kg
        app(PickupController::class)->store([
            'campus_id' => $campus->id,
            'vendor_id' => $vendor->id,
            'pickup_date' => date('Y-m-d'),
            'cost_per_kg' => 150,
            'items' => [
                ['waste_type_id' => $residu->id, 'weight_kg' => 30],
            ],
        ]);

        // 1. Tab Pengolahan Organik
        $this->get('/reports?tab=processing')
            ->assertOk()
            ->assertSee('Organik Diolah Mandiri')
            ->assertSee('40,0')
            ->assertSee('18,0')
            ->assertSee('Pupuk');

        // 2. Tab Persentase (Terkelola = 30 + 40 = 70 kg = 70,0%, Tidak Terkelola = 30 kg = 30,0%)
        $this->get('/reports?tab=persen')
            ->assertOk()
            ->assertSee('Sampah Terkelola')
            ->assertSee('70,0%')
            ->assertSee('70,0 kg')
            ->assertSee('30,0%')
            ->assertSee('30,0 kg');

        // 3. Export Excel (CSV) Processing & Persen
        $csvProc = $this->get('/reports/export/excel?type=processing');
        $csvProc->assertOk();
        $csvProcContent = $csvProc->streamedContent();
        $this->assertStringContainsString('LAPORAN PENGOLAHAN SAMPAH ORGANIK MANDIRI', $csvProcContent);
        $this->assertStringContainsString('Pupuk', $csvProcContent);

        $csvPersen = $this->get('/reports/export/excel?type=persen');
        $csvPersen->assertOk();
        $csvPersenContent = $csvPersen->streamedContent();
        $this->assertStringContainsString('Total Terkelola (kg)', $csvPersenContent);
        $this->assertStringContainsString('70%', $csvPersenContent);
        $this->assertStringContainsString('30%', $csvPersenContent);

        // 4. Export PDF controller data + Blade PDF template rendering
        $capturedViews = [];
        $fakePdf = \Mockery::mock(\Barryvdh\DomPDF\PDF::class);
        $fakePdf->shouldReceive('setPaper')->andReturnSelf();
        $fakePdf->shouldReceive('stream')->andReturn(response('pdf-ok', 200, ['content-type' => 'application/pdf']));
        Pdf::shouldReceive('loadView')
            ->twice()
            ->andReturnUsing(function (string $view, array $data) use (&$capturedViews, $fakePdf) {
                $html = view($view, $data)->render();
                $capturedViews[$data['type']] = $html;
                return $fakePdf;
            });

        $this->get('/reports/export/pdf?type=processing')->assertOk();
        $this->get('/reports/export/pdf?type=persen')->assertOk();

        $this->assertStringContainsString('LAPORAN PENGOLAHAN SAMPAH ORGANIK MANDIRI', $capturedViews['processing'] ?? '');
        $this->assertStringContainsString('Pupuk', $capturedViews['processing'] ?? '');
        $this->assertStringContainsString('LAPORAN ANALISIS PERSENTASE &amp; PENGELOLAAN SAMPAH KAMPUS UAD', $capturedViews['persen'] ?? '');
        $this->assertStringContainsString('70,0 (70.0%)', $capturedViews['persen'] ?? '');
    }
}
