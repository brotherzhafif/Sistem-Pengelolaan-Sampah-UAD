<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class WasteType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'default_price_per_kg',
        'is_sellable',
        'is_active',
    ];

    protected $casts = [
        'default_price_per_kg' => 'decimal:2',
        'is_sellable' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Mengambil daftar seluruh jenis sampah terurut kategori dan nama.
     */
    public static function getAllTypes()
    {
        return static::orderBy('category')->orderBy('name')->get();
    }

    /**
     * Mengambil daftar seluruh jenis sampah aktif terurut kategori dan nama.
     */
    public static function getActiveTypes()
    {
        return static::where('is_active', true)->orderBy('category')->orderBy('name')->get();
    }

    /**
     * Mengambil daftar jenis sampah aktif yang dapat dijual (anorganik/terpilah).
     */
    public static function getActiveSellableTypes()
    {
        return static::where('is_sellable', true)->where('is_active', true)->orderBy('name')->get();
    }

    /**
     * Mengambil daftar jenis sampah aktif kategori Organik yang dapat diolah sendiri.
     */
    public static function getActiveOrganicTypes()
    {
        return static::where('is_sellable', false)
            ->whereRaw('LOWER(category) = ?', ['organik'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Mengambil daftar jenis sampah residu non-organik aktif yang dapat diangkut ke TPA.
     */
    public static function getActiveResidualTypes()
    {
        return static::where('is_sellable', false)
            ->whereRaw('LOWER(category) != ?', ['organik'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Mengambil daftar seluruh jenis sampah non-jual (Residu diurutkan dulu, lalu Organik berlebih).
     */
    public static function getActiveNonSellableTypes()
    {
        return static::where('is_sellable', false)
            ->where('is_active', true)
            ->get()
            ->sortBy(fn ($t) => ($t->isOrganicCategory() ? '1_' : '0_') . $t->name)
            ->values();
    }

    public function isOrganicCategory(): bool
    {
        return !$this->is_sellable && strtolower(trim((string) $this->category)) === 'organik';
    }

    public function isResidualCategory(): bool
    {
        return !$this->is_sellable && strtolower(trim((string) $this->category)) !== 'organik';
    }

    /**
     * Mengambil ringkasan stok sampah terpilah, organik, dan residu per kampus atau keseluruhan (O(1) saat tanpa filter tanggal).
     */
    public static function getStockSummary(int|string|null $campusId = null, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $campusId = !empty($campusId) ? (int) $campusId : null;
        $dateFrom = !empty($dateFrom) ? trim($dateFrom) : null;
        $dateTo = !empty($dateTo) ? trim($dateTo) : null;

        if ($dateFrom === null && $dateTo === null) {
            $metrics = WasteStockSummary::getMetrics($campusId);

            $allWasteTypes = static::where('is_active', true)->orderBy('category')->orderBy('name')->get();
            $typeSummaries = WasteTypeStockSummary::when($campusId, fn($q) => $q->where('campus_id', $campusId))->get();

            $itemsBreakdown = [];
            foreach ($allWasteTypes as $type) {
                $typeRows = $typeSummaries->where('waste_type_id', $type->id);
                $weighed = (float) $typeRows->sum('total_weighed_kg');
                $sold = (float) $typeRows->sum('total_sold_kg');
                $processed = (float) $typeRows->sum('total_processed_kg');
                $pickedUp = (float) $typeRows->sum('total_picked_up_kg');
                $available = (float) $typeRows->sum('available_stock_kg');
                $itemPotentialRevenue = (float) $typeRows->sum('potential_revenue');

                $itemsBreakdown[] = [
                    'waste_type_id' => $type->id,
                    'waste_name' => $type->name,
                    'waste_category' => $type->category,
                    'is_sellable' => $type->is_sellable,
                    'default_price_per_kg' => (float) $type->default_price_per_kg,
                    'total_weighed_kg' => $weighed,
                    'total_sold_kg' => $sold,
                    'total_processed_kg' => $processed,
                    'total_picked_up_kg' => $pickedUp,
                    'available_stock_kg' => $available,
                    'potential_revenue' => $itemPotentialRevenue,
                ];
            }

            return [
                'total_weighed_kg' => $metrics['total_weighed_kg'],
                'total_sold_kg' => $metrics['total_sold_kg'],
                'total_processed_kg' => $metrics['total_processed_kg'],
                'total_picked_up_kg' => $metrics['total_picked_up_kg'],
                'sellable_stock_kg' => $metrics['sellable_stock_kg'],
                'organic_stock_kg' => $metrics['organic_stock_kg'],
                'total_compost_kg' => $metrics['total_compost_kg'],
                'total_feed_kg' => $metrics['total_feed_kg'],
                'potential_revenue' => $metrics['potential_revenue'],
                'residual_stock_kg' => $metrics['residual_stock_kg'],
                'total_sales_revenue' => $metrics['total_sales_revenue'],
                'total_pickup_cost' => $metrics['total_pickup_cost'],
                'current_stock_kg' => $metrics['current_stock_kg'],
                'items_breakdown' => collect($itemsBreakdown),
            ];
        }

        // Jalur terfilter rentang tanggal penimbangan / transaksi
        $allWasteTypes = static::where('is_active', true)->orderBy('category')->orderBy('name')->get();

        $weighedByType = WeighingItem::query()
            ->join('weighing_sessions', 'weighing_items.weighing_session_id', '=', 'weighing_sessions.id')
            ->when($campusId, fn ($q) => $q->where('weighing_sessions.campus_id', $campusId))
            ->when($dateFrom, fn ($q) => $q->whereDate('weighing_sessions.weigh_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('weighing_sessions.weigh_date', '<=', $dateTo))
            ->select('weighing_items.waste_type_id', DB::raw('SUM(weighing_items.weight_kg) as total_kg'))
            ->groupBy('weighing_items.waste_type_id')
            ->pluck('total_kg', 'waste_type_id')
            ->toArray();

        $soldByType = SaleItem::query()
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->when($campusId, fn ($q) => $q->where('sales.campus_id', $campusId))
            ->when($dateFrom, fn ($q) => $q->whereDate('sales.sale_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('sales.sale_date', '<=', $dateTo))
            ->select('sale_items.waste_type_id', DB::raw('SUM(sale_items.weight_kg) as total_kg'))
            ->groupBy('sale_items.waste_type_id')
            ->pluck('total_kg', 'waste_type_id')
            ->toArray();

        $processedByType = OrganicProcessingItem::query()
            ->join('organic_processings', 'organic_processing_items.organic_processing_id', '=', 'organic_processings.id')
            ->when($campusId, fn ($q) => $q->where('organic_processings.campus_id', $campusId))
            ->when($dateFrom, fn ($q) => $q->whereDate('organic_processings.process_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('organic_processings.process_date', '<=', $dateTo))
            ->select('organic_processing_items.waste_type_id', DB::raw('SUM(organic_processing_items.weight_kg) as total_kg'))
            ->groupBy('organic_processing_items.waste_type_id')
            ->pluck('total_kg', 'waste_type_id')
            ->toArray();

        $processingTotals = OrganicProcessing::query()
            ->when($campusId, fn ($q) => $q->where('campus_id', $campusId))
            ->when($dateFrom, fn ($q) => $q->whereDate('process_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('process_date', '<=', $dateTo))
            ->selectRaw('COALESCE(SUM(input_weight_kg), 0) as total_input, COALESCE(SUM(compost_output_kg), 0) as total_compost, COALESCE(SUM(feed_output_kg), 0) as total_feed')
            ->first();

        $pickedUpByType = PickupItem::query()
            ->join('pickups', 'pickup_items.pickup_id', '=', 'pickups.id')
            ->when($campusId, fn ($q) => $q->where('pickups.campus_id', $campusId))
            ->when($dateFrom, fn ($q) => $q->whereDate('pickups.pickup_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('pickups.pickup_date', '<=', $dateTo))
            ->select('pickup_items.waste_type_id', DB::raw('SUM(pickup_items.weight_kg) as total_kg'))
            ->groupBy('pickup_items.waste_type_id')
            ->pluck('total_kg', 'waste_type_id')
            ->toArray();

        $pickupTotals = Pickup::query()
            ->when($campusId, fn ($q) => $q->where('campus_id', $campusId))
            ->when($dateFrom, fn ($q) => $q->whereDate('pickup_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('pickup_date', '<=', $dateTo))
            ->selectRaw('COALESCE(SUM(volume_kg), 0) as total_volume, COALESCE(SUM(total_cost), 0) as total_cost')
            ->first();

        $totalSalesRevenue = (float) Sale::query()
            ->when($campusId, fn ($q) => $q->where('campus_id', $campusId))
            ->when($dateFrom, fn ($q) => $q->whereDate('sale_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('sale_date', '<=', $dateTo))
            ->sum('total_amount');

        $totalWeighed = 0.0;
        $totalSold = 0.0;
        $totalProcessed = (float) ($processingTotals->total_input ?? 0.0);
        $totalCompost = (float) ($processingTotals->total_compost ?? 0.0);
        $totalFeed = (float) ($processingTotals->total_feed ?? 0.0);
        $totalPickedUp = (float) ($pickupTotals->total_volume ?? 0.0);
        $totalPickupCost = (float) ($pickupTotals->total_cost ?? 0.0);
        $sellableStock = 0.0;
        $organicStock = 0.0;
        $residualStock = 0.0;
        $potentialRevenue = 0.0;
        $sumPickedUpInTypes = 0.0;
        $itemsBreakdown = [];

        foreach ($allWasteTypes as $type) {
            $weighed = (float) ($weighedByType[$type->id] ?? 0.0);
            $sold = (float) ($soldByType[$type->id] ?? 0.0);
            $processed = (float) ($processedByType[$type->id] ?? 0.0);
            $pickedUp = (float) ($pickedUpByType[$type->id] ?? 0.0);
            $available = max(0.0, $weighed - $sold - $processed - $pickedUp);

            $totalWeighed += $weighed;
            $totalSold += $sold;
            $sumPickedUpInTypes += $pickedUp;

            $itemPotential = 0.0;
            if ($type->is_sellable) {
                $sellableStock += $available;
                $itemPotential = round($available * (float) $type->default_price_per_kg, 2);
                $potentialRevenue += $itemPotential;
            } elseif (strtolower(trim((string) $type->category)) === 'organik') {
                $organicStock += $available;
            } else {
                $residualStock += $available;
            }

            $itemsBreakdown[] = [
                'waste_type_id' => $type->id,
                'waste_name' => $type->name,
                'waste_category' => $type->category,
                'is_sellable' => $type->is_sellable,
                'default_price_per_kg' => (float) $type->default_price_per_kg,
                'total_weighed_kg' => $weighed,
                'total_sold_kg' => $sold,
                'total_processed_kg' => $processed,
                'total_picked_up_kg' => $pickedUp,
                'available_stock_kg' => $available,
                'potential_revenue' => $itemPotential,
            ];
        }

        $unallocatedPickedUp = max(0.0, $totalPickedUp - $sumPickedUpInTypes);
        $residualStock = max(0.0, $residualStock - $unallocatedPickedUp);
        $currentStock = max(0.0, $totalWeighed - $totalSold - $totalProcessed - $totalPickedUp);

        return [
            'total_weighed_kg' => $totalWeighed,
            'total_sold_kg' => $totalSold,
            'total_processed_kg' => $totalProcessed,
            'total_picked_up_kg' => $totalPickedUp,
            'sellable_stock_kg' => $sellableStock,
            'organic_stock_kg' => $organicStock,
            'total_compost_kg' => $totalCompost,
            'total_feed_kg' => $totalFeed,
            'potential_revenue' => $potentialRevenue,
            'residual_stock_kg' => $residualStock,
            'total_sales_revenue' => $totalSalesRevenue,
            'total_pickup_cost' => $totalPickupCost,
            'current_stock_kg' => $currentStock,
            'items_breakdown' => collect($itemsBreakdown),
        ];
    }

    /**
     * Mengambil daftar jenis sampah terpilah yang memiliki stok tersedia (> 0 kg).
     */
    public static function getSellableTypesWithAvailableStock(int|string|null $campusId = null): array
    {
        $summary = static::getStockSummary($campusId);
        return $summary['items_breakdown']
            ->filter(fn ($item) => !empty($item['is_sellable']) && (float) $item['available_stock_kg'] > 0)
            ->values()
            ->all();
    }

    /**
     * Mengambil daftar jenis sampah organik yang memiliki stok tersedia (> 0 kg) untuk diolah mandiri.
     */
    public static function getOrganicTypesWithAvailableStock(int|string|null $campusId = null): array
    {
        $summary = static::getStockSummary($campusId);
        return $summary['items_breakdown']
            ->filter(fn ($item) => empty($item['is_sellable'])
                && strtolower(trim((string) ($item['waste_category'] ?? ''))) === 'organik'
                && (float) $item['available_stock_kg'] > 0)
            ->values()
            ->all();
    }

    /**
     * Mengambil daftar jenis sampah residu non-organik yang memiliki stok tersedia (> 0 kg) untuk diangkut ke TPA.
     */
    public static function getResidualTypesWithAvailableStock(int|string|null $campusId = null): array
    {
        $summary = static::getStockSummary($campusId);
        return $summary['items_breakdown']
            ->filter(fn ($item) => empty($item['is_sellable'])
                && strtolower(trim((string) ($item['waste_category'] ?? ''))) !== 'organik'
                && (float) $item['available_stock_kg'] > 0)
            ->values()
            ->all();
    }

    /**
     * Mengambil daftar seluruh jenis sampah non-jual yang memiliki stok tersedia (> 0 kg) untuk pengangkutan TPA
     * (Residu/B3 diutamakan di atas, disusul kategori Organik bila terdapat sisa berlebih).
     */
    public static function getPickableTypesWithAvailableStock(int|string|null $campusId = null): array
    {
        $summary = static::getStockSummary($campusId);
        return $summary['items_breakdown']
            ->filter(fn ($item) => empty($item['is_sellable']) && (float) $item['available_stock_kg'] > 0)
            ->sortBy(function ($item) {
                $isOrg = strtolower(trim((string) ($item['waste_category'] ?? ''))) === 'organik';
                return ($isOrg ? '1_' : '0_') . ($item['waste_name'] ?? '');
            })
            ->values()
            ->all();
    }

    /**
     * Mengambil sisa stok tersedia untuk jenis sampah tertentu di kampus tertentu (O(1)).
     */
    public static function getAvailableStock(int $wasteTypeId, int|string|null $campusId = null): float
    {
        $campusId = !empty($campusId) ? (int) $campusId : null;
        return WasteTypeStockSummary::getAvailableStock($wasteTypeId, $campusId);
    }

    /**
     * Relasi ke seluruh baris item penimbangan.
     */
    public function weighingItems()
    {
        return $this->hasMany(WeighingItem::class);
    }

    /**
     * Relasi ke seluruh baris item transaksi penjualan.
     */
    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Relasi ke seluruh baris item pengangkutan residu.
     */
    public function pickupItems()
    {
        return $this->hasMany(PickupItem::class);
    }

    /**
     * Relasi ke seluruh baris item pengolahan organik.
     */
    public function organicProcessingItems()
    {
        return $this->hasMany(OrganicProcessingItem::class);
    }

    /**
     * Memeriksa keterikatan data relasional (Foreign Key) yang merujuk ke jenis sampah ini.
     * Mencegah penghapusan jika sudah digunakan pada penimbangan, penjualan, pengangkutan, atau pengolahan organik.
     */
    public function getBindingInfo(): array
    {
        $features = [];
        $primaryUrl = null;
        $primaryLabel = null;

        if (WeighingItem::where('waste_type_id', $this->id)->exists()) {
            $features[] = 'Penimbangan Sampah';
            $primaryUrl = route('weighing');
            $primaryLabel = 'Lihat Penimbangan';
        }

        if (SaleItem::where('waste_type_id', $this->id)->exists()) {
            $features[] = 'Penjualan Sampah';
            if (!$primaryUrl) {
                $primaryUrl = route('sales');
                $primaryLabel = 'Lihat Penjualan';
            }
        }

        if (PickupItem::where('waste_type_id', $this->id)->exists()) {
            $features[] = 'Pengangkutan Residu';
            if (!$primaryUrl) {
                $primaryUrl = route('pickups');
                $primaryLabel = 'Lihat Pengangkutan';
            }
        }

        if (OrganicProcessingItem::where('waste_type_id', $this->id)->exists()) {
            $features[] = 'Pengolahan Organik';
            if (!$primaryUrl) {
                $primaryUrl = route('processing');
                $primaryLabel = 'Lihat Pengolahan';
            }
        }

        return [
            'is_bound' => !empty($features),
            'features' => $features,
            'primary_url' => $primaryUrl,
            'primary_label' => $primaryLabel,
            'reasons' => $features,
            'bindings' => $primaryUrl ? [['url' => $primaryUrl, 'label' => $primaryLabel]] : [],
        ];
    }
}

