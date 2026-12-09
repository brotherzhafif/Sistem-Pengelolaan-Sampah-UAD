<?php

namespace App\Http\Controllers;

use App\Livewire\Pages\Notifications\Index as NotificationComponent;
use App\Models\BukuBesar;
use App\Models\WasteType;
use App\Models\WeighingSession;
use Carbon\Carbon;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Menampilkan halaman notifikasi dan peringatan sistem.
     */
    public function index(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        return app(NotificationComponent::class)();
    }

    /**
     * Mengambil daftar peringatan dan notifikasi operasional sistem (M10).
     */
    public static function getAlerts(int|string|null $campusId = null): array
    {
        $campusId = !empty($campusId) ? (int) $campusId : null;
        $alerts = [];
        $today = Carbon::today()->format('Y-m-d');

        $user = auth()->user();
        $isSuperAdmin = $user ? $user->hasRole(['super_admin', 'Super Admin']) : false;
        $isAuditor = $user ? $user->hasRole(['viewer', 'Viewer', 'auditor_pimpinan', 'Auditor / Pimpinan']) : false;
        $isAdminKampus = $user ? $user->hasRole(['admin_kampus', 'Admin Kampus', 'koordinator_tps3r', 'Koordinator TPS3R']) : false;
        $isPetugasTps = $user ? $user->hasRole(['petugas_tps', 'Petugas TPS', 'operator_timbangan', 'Operator Timbangan']) : false;
        $isPetugasPenjualan = $user ? $user->hasRole(['petugas_penjualan', 'Petugas Penjualan', 'pengurus_bank_sampah']) : false;
        $isKeuangan = $user ? $user->hasRole(['keuangan', 'Keuangan']) : false;

        $canWeighing = $isSuperAdmin || $isAdminKampus || $isPetugasTps || $isAuditor;
        $canSales = $isSuperAdmin || $isAdminKampus || $isPetugasPenjualan || $isAuditor;
        $canPickups = $isSuperAdmin || $isAdminKampus || $isPetugasTps || $isAuditor;
        $canFinance = $isSuperAdmin || $isAdminKampus || $isKeuangan || $isAuditor;

        // 1. Reminder Input Harian
        $todaySessionsCount = WeighingSession::when($campusId, fn($q) => $q->where('campus_id', $campusId))
            ->whereDate('weigh_date', $today)
            ->count();

        if ($todaySessionsCount === 0) {
            $alerts[] = [
                'id' => 'daily_input_reminder',
                'type' => 'info',
                'title' => 'Reminder Input Harian',
                'message' => 'Belum ada catatan timbangan yang diinput hari ini (' . Carbon::today()->translatedFormat('l, d M Y') . ').',
                'action_url' => $canWeighing ? route('weighing') : null,
                'action_label' => 'Input Timbangan',
                'time' => 'Hari Ini',
            ];
        }

        // 2. Alert Stok Menumpuk & 3. Alert Akumulasi Residu Tinggi
        $stockSummary = WasteType::getStockSummary($campusId);
        $sellableKg = $stockSummary['sellable_stock_kg'] ?? 0;
        $residualKg = $stockSummary['residual_stock_kg'] ?? 0;

        if ($sellableKg >= 500) {
            $alerts[] = [
                'id' => 'stock_sellable_high',
                'type' => 'warning',
                'title' => 'Alert Stok Menumpuk',
                'message' => 'Akumulasi sampah terpilah siap jual mencapai ' . number_format($sellableKg, 1, ',', '.') . ' kg. Segera jadwalkan penjualan.',
                'action_url' => $canSales ? route('sales') : null,
                'action_label' => 'Catat Penjualan',
                'time' => 'Operasional',
            ];
        }

        if ($residualKg >= 1000) {
            $alerts[] = [
                'id' => 'stock_residual_high',
                'type' => 'danger',
                'title' => 'Alert Akumulasi Residu Tinggi',
                'message' => 'Akumulasi residu TPS mencapai ' . number_format($residualKg, 1, ',', '.') . ' kg. Segera jadwalkan pengangkutan armada.',
                'action_url' => $canPickups ? route('pickups') : null,
                'action_label' => 'Jadwalkan Angkut',
                'time' => 'Kritis',
            ];
        }

        // 4. Alert Saldo Menipis
        $saldoKas = BukuBesar::getLatestBalance($campusId);
        if ($saldoKas < 500000 && $saldoKas > 0) {
            $alerts[] = [
                'id' => 'balance_low',
                'type' => 'warning',
                'title' => 'Alert Saldo Menipis',
                'message' => 'Saldo kas operasional tersisa Rp ' . number_format($saldoKas, 0, ',', '.') . '. Pantau pengeluaran.',
                'action_url' => $canFinance ? route('finance') : null,
                'action_label' => 'Lihat Buku Kas',
                'time' => 'Finansial',
            ];
        }

        return $alerts;
    }
}
