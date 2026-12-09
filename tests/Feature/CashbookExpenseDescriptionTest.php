<?php

namespace Tests\Feature;

use App\Http\Controllers\ExpenseController;
use App\Livewire\Pages\Finance\Index as FinanceIndex;
use App\Models\Campus;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\FinancialTransaction;
use App\Models\User;
use Database\Seeders\CampusSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CashbookExpenseDescriptionTest extends TestCase
{
    use RefreshDatabase;

    protected Campus $campus;
    protected User $adminKampus;
    protected ExpenseCategory $category;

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
        $this->category = ExpenseCategory::firstOrFail();
    }

    public function test_expense_create_and_update_store_pure_description_in_cashbook(): void
    {
        $this->actingAs($this->adminKampus);

        $createRes = app(ExpenseController::class)->store([
            'campus_id' => $this->campus->id,
            'expense_category_id' => $this->category->id,
            'expense_date' => now()->format('Y-m-d'),
            'amount' => 35000,
            'description' => 'upah untuk petugas pilah sampah 1 orang',
        ]);

        $expenseId = $createRes['expense']->id;
        $tx = FinancialTransaction::with('expense.category')
            ->where('source', 'operational')
            ->where('ref_id', $expenseId)
            ->firstOrFail();

        $this->assertSame('upah untuk petugas pilah sampah 1 orang', $tx->description);
        $this->assertSame('upah untuk petugas pilah sampah 1 orang', $tx->keterangan);
        $this->assertSame($this->category->name, $tx->expense_category_name);

        app(ExpenseController::class)->update($expenseId, [
            'campus_id' => $this->campus->id,
            'expense_category_id' => $this->category->id,
            'expense_date' => now()->format('Y-m-d'),
            'amount' => 45000,
            'description' => 'upah lembur petugas pilah',
        ]);

        $tx->refresh();
        $this->assertSame('upah lembur petugas pilah', $tx->description);
        $this->assertSame('upah lembur petugas pilah', $tx->keterangan);
        $this->assertSame($this->category->name, $tx->expense_category_name);
    }

    public function test_legacy_prefixed_description_strips_category_into_separate_accessor(): void
    {
        $this->actingAs($this->adminKampus);

        $legacyTx = FinancialTransaction::create([
            'campus_id' => $this->campus->id,
            'transaction_date' => now()->format('Y-m-d'),
            'type' => 'debit',
            'source' => 'operational',
            'ref_id' => null,
            'amount' => 35000,
            'description' => 'Pengeluaran Operasional [Upah Pilah]: upah untuk petugas pilah sampah 1 orang',
            'created_by' => $this->adminKampus->id,
        ]);

        $this->assertSame('upah untuk petugas pilah sampah 1 orang', $legacyTx->display_description);
        $this->assertSame('upah untuk petugas pilah sampah 1 orang', $legacyTx->keterangan);
        $this->assertSame('Upah Pilah', $legacyTx->expense_category_name);

        Livewire::test(FinanceIndex::class)
            ->assertSee('upah untuk petugas pilah sampah 1 orang')
            ->assertSee('Upah Pilah')
            ->assertDontSee('Pengeluaran Operasional [Upah Pilah]:')
            ->call('viewTransaction', $legacyTx->id)
            ->assertSee('Kategori Pengeluaran')
            ->assertSee('Upah Pilah')
            ->assertSee('upah untuk petugas pilah sampah 1 orang')
            ->assertDontSee('Pengeluaran Operasional [Upah Pilah]:');
    }
}
