<?php

namespace App\Http\Controllers;

use App\Models\BukuBesar;
use App\Models\Campus;
use App\Models\Expense;
use App\Models\Keuangan;
use App\Models\OrganicProcessing;
use App\Models\Pickup;
use App\Models\Sale;
use App\Models\WasteStockSummary;
use App\Models\WasteType;
use App\Models\WeighingItem;
use App\Models\WeighingSession;
use App\Livewire\Pages\Dashboard\Index as DashboardComponent;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan antarmuka Dashboard Teknis & Operasional PS2 UAD.
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        return app(DashboardComponent::class)();
    }

    /**
     * Mengagregasikan seluruh metrik operasional, timbulan, komposisi, stok, dan finansial dashboard.
     */
    public function getMetrics(?int $campusId): array
    {
        // 1. Timbangan Hari Ini & Akumulasi (dari Model WeighingItem)
        $todayWeighedKg = WeighingItem::getTodayWeighedKg($campusId);
        $todaySessionsCount = WeighingSession::whereDate('weigh_date', \Carbon\Carbon::today()->format('Y-m-d'))
            ->when($campusId, fn($q) => $q->where('campus_id', $campusId))
            ->count();
        $totalAccumulation = WeighingItem::getTotalAccumulation($campusId);

        // 2. Stok Terpilah, Organik & Residu Realtime (dari Model WasteType)
        $stockSummary = WasteType::getStockSummary($campusId);
        $organicTotals = OrganicProcessing::getTotals($campusId);

        $soldKg = (float) ($stockSummary['total_sold_kg'] ?? 0.0);
        $processedKg = (float) ($stockSummary['total_processed_kg'] ?? 0.0);
        $pickedUpKg = (float) ($stockSummary['total_picked_up_kg'] ?? 0.0);
        $managedKg = round($soldKg + $processedKg, 2);
        $unmanagedKg = round($pickedUpKg, 2);
        $handledKg = round($managedKg + $unmanagedKg, 2);
        $managedPct = $handledKg > 0 ? round(($managedKg / $handledKg) * 100, 1) : 0.0;
        $unmanagedPct = $handledKg > 0 ? round(max(0.0, 100.0 - $managedPct), 1) : 0.0;

        // 3. Komposisi Sampah & Diversion Rate (dari Model WeighingItem)
        $composition = WeighingItem::getCompositionStats($campusId);

        // 4. Tren Timbulan 7 Hari Terakhir (dari Model WeighingItem)
        $trendData = WeighingItem::getSevenDaysTrend($campusId);

        // 5. Kesehatan Finansial & Kas Sirkular (dari Model Keuangan & BukuBesar)
        $finances = Keuangan::getFinancialSummary($campusId);
        $saldoKas = BukuBesar::getLatestBalance($campusId);

        // 6. Sistem Peringatan Otomatis (Alerts dari NotificationController)
        $alerts = NotificationController::getAlerts($campusId);

        // 7. Aktivitas Terbaru 5 Transaksi Terakhir (dari Models)
        $recentSessions = WeighingSession::getRecentSessions($campusId, 5);
        $recentProcessings = OrganicProcessing::getRecentProcessings($campusId, 5);
        $recentSales = Sale::getRecentSales($campusId, 5);
        $recentPickups = Pickup::getRecentPickups($campusId, 5);
        $recentExpenses = Expense::getRecentExpenses($campusId, 5);

        // 8. Perbandingan Lintas Kampus (khusus tampilan Pusat / Semua Kampus)
        $campusComparison = [];
        if ($campusId === null) {
            $summaries = WasteStockSummary::all()->keyBy('campus_id');
            foreach (Campus::getActiveCampuses() as $campus) {
                $summary = $summaries->get($campus->id);
                $cSold = (float) ($summary?->total_sold_kg ?? 0.0);
                $cProc = (float) ($summary?->total_processed_kg ?? 0.0);
                $cPick = (float) ($summary?->total_picked_up_kg ?? 0.0);
                $cManaged = round($cSold + $cProc, 2);
                $cHandled = round($cManaged + $cPick, 2);

                $campusComparison[] = [
                    'campus_id' => $campus->id,
                    'campus_name' => $campus->name,
                    'weighed_kg' => (float) ($summary?->total_weighed_kg ?? 0.0),
                    'managed_kg' => $cManaged,
                    'unmanaged_kg' => round($cPick, 2),
                    'managed_pct' => $cHandled > 0 ? round(($cManaged / $cHandled) * 100, 1) : 0.0,
                    'stock_kg' => (float) ($summary?->current_stock_kg ?? 0.0),
                    'saldo_kas' => BukuBesar::getLatestBalance($campus->id),
                ];
            }
        }

        return [
            'todayWeighedKg' => $todayWeighedKg,
            'todaySessionsCount' => $todaySessionsCount,
            'totalAllWeighedKg' => $totalAccumulation['totalKg'],
            'totalAllVolumeM3' => $totalAccumulation['totalVolumeM3'],
            'sellableStockKg' => $stockSummary['sellable_stock_kg'],
            'organicStockKg' => $stockSummary['organic_stock_kg'] ?? 0.0,
            'potentialRevenue' => $stockSummary['potential_revenue'] ?? 0.0,
            'residualStockKg' => $stockSummary['residual_stock_kg'],
            'soldKg' => $soldKg,
            'processedKg' => $processedKg,
            'pickedUpKg' => $pickedUpKg,
            'managedKg' => $managedKg,
            'unmanagedKg' => $unmanagedKg,
            'managedPct' => $managedPct,
            'unmanagedPct' => $unmanagedPct,
            'organicInputKg' => $organicTotals['total_input_kg'] ?? 0.0,
            'organicOutputKg' => $organicTotals['total_output_kg'] ?? 0.0,
            'organicOutputsByCategory' => $organicTotals['by_category'] ?? [],
            'organikKg' => $composition['organikKg'],
            'anorganikKg' => $composition['anorganikKg'],
            'residuKg' => $composition['residuKg'],
            'totalCompositionKg' => $composition['totalCompositionKg'],
            'organikPct' => $composition['organikPct'],
            'anorganikPct' => $composition['anorganikPct'],
            'residuPct' => $composition['residuPct'],
            'diversionRate' => $composition['diversionRate'],
            'sevenDaysTrend' => $trendData['trend'],
            'maxTrendWeight' => $trendData['maxTrendWeight'],
            'salesRevenue' => $finances['salesRevenue'],
            'pickupExpense' => $finances['pickupExpense'],
            'operationalExpense' => $finances['operationalExpense'],
            'saldoKas' => $saldoKas,
            'alerts' => $alerts,
            'recentSessions' => $recentSessions,
            'recentProcessings' => $recentProcessings,
            'recentSales' => $recentSales,
            'recentPickups' => $recentPickups,
            'recentExpenses' => $recentExpenses,
            'campusComparison' => $campusComparison,
        ];
    }
}

