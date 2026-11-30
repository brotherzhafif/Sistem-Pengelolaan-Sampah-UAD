<?php

namespace App\Livewire\Pages\Dashboard;

use App\Http\Controllers\DashboardController;
use App\Models\Campus;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    public ?int $selectedCampusId = null;
    public string $activeActivityTab = 'weighing';

    public function mount(): void
    {
        $user = auth()->user();
        $profile = $this->resolveRoleProfile($user);

        if ($profile['canSwitchCampus']) {
            $sessionCampus = session('active_campus_id');
            $this->selectedCampusId = $sessionCampus !== null && $sessionCampus !== '' ? (int) $sessionCampus : null;
        } else {
            $this->selectedCampusId = $user->campus_id ? (int) $user->campus_id : null;
        }

        $this->activeActivityTab = $profile['defaultTab'];
    }

    public function updatedSelectedCampusId($value): void
    {
        $campusId = !empty($value) ? (int) $value : null;
        session(['active_campus_id' => $campusId]);
    }

    public function setActivityTab(string $tab): void
    {
        $profile = $this->resolveRoleProfile(auth()->user());
        if (in_array($tab, $profile['allowedTabs'], true)) {
            $this->activeActivityTab = $tab;
        }
    }

    public function render(DashboardController $controller)
    {
        $user = auth()->user();
        $profile = $this->resolveRoleProfile($user);

        $campusQueryId = $profile['canSwitchCampus']
            ? (!empty($this->selectedCampusId) ? (int) $this->selectedCampusId : null)
            : (!empty($user->campus_id) ? (int) $user->campus_id : null);

        $activeCampus = $campusQueryId ? Campus::find($campusQueryId) : null;
        $campuses = Campus::getActiveCampuses();
        $metrics = $controller->getMetrics($campusQueryId);

        if (!in_array($this->activeActivityTab, $profile['allowedTabs'], true)) {
            $this->activeActivityTab = $profile['defaultTab'];
        }

        return view('livewire.pages.dashboard.index', array_merge([
            'isSuperAdmin' => $profile['canSwitchCampus'],
            'roleMode' => $profile['mode'],
            'roleTitle' => $profile['title'],
            'roleSubtitle' => $profile['subtitle'],
            'roleBadge' => $profile['badge'],
            'canSeeFinance' => $profile['canSeeFinance'],
            'canSeePotentialRevenue' => $profile['canSeePotentialRevenue'],
            'canSeePickupCost' => $profile['canSeePickupCost'],
            'allowedTabs' => $profile['allowedTabs'],
            'quickActions' => $profile['quickActions'],
            'campuses' => $campuses,
            'activeCampus' => $activeCampus,
        ], $metrics));
    }

    /**
     * Memetakan profil dashboard, hak akses metrik, tab, dan aksi cepat berdasarkan role user.
     */
    private function resolveRoleProfile($user): array
    {
        $isAuditor = $user->hasRole(['viewer', 'Viewer', 'auditor_pimpinan', 'Auditor / Pimpinan']);
        $isSuperAdmin = !$isAuditor && ($user->hasRole(['super_admin', 'Super Admin']) || !$user->campus_id);
        $isAdminKampus = $user->hasRole(['admin_kampus', 'Admin Kampus', 'koordinator_tps3r', 'Koordinator TPS3R']);
        $isPetugasTps = $user->hasRole(['petugas_tps', 'Petugas TPS', 'operator_timbangan', 'Operator Timbangan']);
        $isPetugasPenjualan = $user->hasRole(['petugas_penjualan', 'Petugas Penjualan', 'pengurus_bank_sampah']);
        $isKeuangan = $user->hasRole(['keuangan', 'Keuangan']);

        if ($isSuperAdmin) {
            return [
                'mode' => 'super_admin',
                'title' => 'Dashboard Eksekutif Pusat',
                'subtitle' => 'Monitoring lintas kampus: timbulan, pengolahan organik, penjualan, pengangkutan, dan kas sirkular.',
                'badge' => 'Super Admin',
                'canSwitchCampus' => true,
                'canSeeFinance' => true,
                'canSeePotentialRevenue' => true,
                'canSeePickupCost' => true,
                'defaultTab' => 'weighing',
                'allowedTabs' => ['weighing', 'processing', 'sales', 'pickups', 'expenses'],
                'quickActions' => [
                    ['route' => 'weighing', 'label' => 'Penimbangan', 'desc' => 'Catat sampah masuk per sumber.', 'tone' => 'emerald'],
                    ['route' => 'processing', 'label' => 'Pengolahan Organik', 'desc' => 'Catat olah pupuk & pakan mandiri.', 'tone' => 'teal'],
                    ['route' => 'sales', 'label' => 'Penjualan Bank Sampah', 'desc' => 'Penyaluran anorganik & kas masuk.', 'tone' => 'sky'],
                    ['route' => 'pickups', 'label' => 'Pengangkutan TPA', 'desc' => 'Angkut residu & sisa berlebih.', 'tone' => 'amber'],
                    ['route' => 'finance', 'label' => 'Buku Kas & Besar', 'desc' => 'Jurnal mutasi & saldo per kampus.', 'tone' => 'emerald'],
                    ['route' => 'reports', 'label' => 'Laporan & Ekspor', 'desc' => 'Rekap PDF & Excel lintas unit.', 'tone' => 'indigo'],
                ],
            ];
        }

        if ($isAuditor) {
            return [
                'mode' => 'auditor',
                'title' => 'Dashboard Pengawasan & Audit',
                'subtitle' => 'Pemantauan read-only kinerja pengelolaan sampah, diversion rate, dan neraca kas unit kampus.',
                'badge' => 'Auditor / Pimpinan',
                'canSwitchCampus' => true,
                'canSeeFinance' => true,
                'canSeePotentialRevenue' => true,
                'canSeePickupCost' => true,
                'defaultTab' => 'weighing',
                'allowedTabs' => ['weighing', 'processing', 'sales', 'pickups', 'expenses'],
                'quickActions' => [
                    ['route' => 'reports', 'label' => 'Laporan & Ekspor', 'desc' => 'Unduh laporan periodik PDF/Excel.', 'tone' => 'indigo'],
                    ['route' => 'stock', 'label' => 'Rekap Stok TPS', 'desc' => 'Pantau stok terpilah, organik & residu.', 'tone' => 'emerald'],
                    ['route' => 'finance', 'label' => 'Buku Kas & Besar', 'desc' => 'Audit arus kas masuk dan keluar.', 'tone' => 'sky'],
                    ['route' => 'kap', 'label' => 'Survei KAP', 'desc' => 'Evaluasi indeks perilaku civitas.', 'tone' => 'amber'],
                ],
            ];
        }

        if ($isPetugasTps) {
            return [
                'mode' => 'petugas_tps',
                'title' => 'Dashboard Operasional TPS',
                'subtitle' => 'Fokus harian penimbangan sampah masuk, pengolahan organik mandiri, dan kesiapan pengangkutan TPA.',
                'badge' => 'Petugas TPS',
                'canSwitchCampus' => false,
                'canSeeFinance' => false,
                'canSeePotentialRevenue' => false,
                'canSeePickupCost' => false,
                'defaultTab' => 'weighing',
                'allowedTabs' => ['weighing', 'processing', 'pickups'],
                'quickActions' => [
                    ['route' => 'weighing', 'label' => 'Catat Penimbangan', 'desc' => 'Input sampah masuk per titik sumber.', 'tone' => 'emerald'],
                    ['route' => 'processing', 'label' => 'Pengolahan Organik', 'desc' => 'Olah sampah organik jadi pupuk/pakan.', 'tone' => 'teal'],
                    ['route' => 'pickups', 'label' => 'Pengangkutan TPA', 'desc' => 'Catat muatan residu/sisa ke armada.', 'tone' => 'amber'],
                    ['route' => 'stock', 'label' => 'Cek Rekap Stok', 'desc' => 'Pantau sisa stok organik & residu TPS.', 'tone' => 'sky'],
                ],
            ];
        }

        if ($isPetugasPenjualan) {
            return [
                'mode' => 'petugas_penjualan',
                'title' => 'Dashboard Bank Sampah',
                'subtitle' => 'Fokus kesiapan stok terpilah bernilai jual, realisasi penjualan anorganik, dan target pengalihan TPA.',
                'badge' => 'Petugas Penjualan',
                'canSwitchCampus' => false,
                'canSeeFinance' => false,
                'canSeePotentialRevenue' => true,
                'canSeePickupCost' => false,
                'defaultTab' => 'sales',
                'allowedTabs' => ['sales'],
                'quickActions' => [
                    ['route' => 'sales', 'label' => 'Catat Penjualan', 'desc' => 'Penyaluran anorganik ke pengepul mitra.', 'tone' => 'sky'],
                    ['route' => 'stock', 'label' => 'Stok Siap Jual', 'desc' => 'Cek stok per jenis sampah bernilai.', 'tone' => 'emerald'],
                ],
            ];
        }

        if ($isKeuangan) {
            return [
                'mode' => 'keuangan',
                'title' => 'Dashboard Keuangan TPS',
                'subtitle' => 'Fokus saldo kas sirkular, pemasukan penjualan bank sampah, biaya angkut residu, dan pengeluaran operasional.',
                'badge' => 'Keuangan',
                'canSwitchCampus' => false,
                'canSeeFinance' => true,
                'canSeePotentialRevenue' => true,
                'canSeePickupCost' => true,
                'defaultTab' => 'expenses',
                'allowedTabs' => ['expenses', 'sales', 'pickups'],
                'quickActions' => [
                    ['route' => 'expenses', 'label' => 'Catat Pengeluaran', 'desc' => 'Upah, perlengkapan, dan operasional TPS.', 'tone' => 'rose'],
                    ['route' => 'finance', 'label' => 'Buku Kas & Besar', 'desc' => 'Pantau mutasi debit/kredit dan saldo.', 'tone' => 'emerald'],
                    ['route' => 'reports', 'label' => 'Laporan Keuangan', 'desc' => 'Ekspor rekap arus kas periodik.', 'tone' => 'indigo'],
                ],
            ];
        }

        // Default: admin_kampus / koordinator_tps3r
        return [
            'mode' => 'admin_kampus',
            'title' => 'Dashboard Koordinator Kampus',
            'subtitle' => 'Monitoring operasional terpadu unit kampus: timbulan, pengolahan organik, penjualan, pengangkutan, dan kas.',
            'badge' => 'Admin Kampus',
            'canSwitchCampus' => false,
            'canSeeFinance' => true,
            'canSeePotentialRevenue' => true,
            'canSeePickupCost' => true,
            'defaultTab' => 'weighing',
            'allowedTabs' => ['weighing', 'processing', 'sales', 'pickups', 'expenses'],
            'quickActions' => [
                ['route' => 'weighing', 'label' => 'Penimbangan', 'desc' => 'Catat sampah masuk per sumber.', 'tone' => 'emerald'],
                ['route' => 'processing', 'label' => 'Pengolahan Organik', 'desc' => 'Olah organik menjadi pupuk/pakan.', 'tone' => 'teal'],
                ['route' => 'sales', 'label' => 'Penjualan Bank Sampah', 'desc' => 'Penyaluran anorganik & kas masuk.', 'tone' => 'sky'],
                ['route' => 'pickups', 'label' => 'Pengangkutan TPA', 'desc' => 'Pengangkutan residu & debet biaya.', 'tone' => 'amber'],
                ['route' => 'expenses', 'label' => 'Pengeluaran TPS', 'desc' => 'Biaya operasional & perlengkapan.', 'tone' => 'rose'],
                ['route' => 'finance', 'label' => 'Buku Kas & Besar', 'desc' => 'Jurnal mutasi & saldo unit kampus.', 'tone' => 'emerald'],
            ],
        ];
    }
}
