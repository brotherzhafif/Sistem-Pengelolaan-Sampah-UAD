<?php

namespace App\Livewire\Pages\Stock;

use App\Models\Campus;
use App\Models\WasteType;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public ?int $selectedCampusId = null;
    public string $search = '';
    public string $filterCategory = 'all';
    public string $filterSellable = 'all';
    public string $filterDateFrom = '';
    public string $filterDateTo = '';
    public string $sortBy = 'stock';
    public string $sortDirection = 'desc';
    public int $perPage = 10;

    public ?int $selectedWasteTypeId = null;

    public function updatingSelectedCampusId(): void { $this->resetPage(); }
    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingFilterCategory(): void { $this->resetPage(); }
    public function updatingFilterSellable(): void { $this->resetPage(); }
    public function updatingFilterDateFrom(): void { $this->resetPage(); }
    public function updatingFilterDateTo(): void { $this->resetPage(); }
    public function updatingPerPage(): void { $this->resetPage(); }

    public function mount(): void
    {
        $user = auth()->user();
        $isSuperAdmin = $user->hasRole(['super_admin', 'Super Admin', 'auditor_pimpinan', 'Auditor / Pimpinan']) || !$user->campus_id;
        
        if ($isSuperAdmin) {
            $activeCampus = session('active_campus_id');
            $this->selectedCampusId = !empty($activeCampus) ? (int) $activeCampus : null;
        } else {
            $this->selectedCampusId = (int) $user->campus_id;
        }
    }

    public function setSort(string $column): void
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = in_array($column, ['name', 'category']) ? 'asc' : 'desc';
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->filterCategory = 'all';
        $this->filterSellable = 'all';
        $this->filterDateFrom = '';
        $this->filterDateTo = '';
        $this->sortBy = 'stock';
        $this->sortDirection = 'desc';
        $this->resetPage();
    }

    public function viewStockDetail(int $wasteTypeId): void
    {
        $this->selectedWasteTypeId = $wasteTypeId;
    }

    public function closeDetailModal(): void
    {
        $this->selectedWasteTypeId = null;
    }

    public function render()
    {
        $user = auth()->user();
        $isSuperAdmin = $user->hasRole(['super_admin', 'Super Admin', 'auditor_pimpinan', 'Auditor / Pimpinan']) || !$user->campus_id;

        $campusQueryId = $isSuperAdmin 
            ? (!empty($this->selectedCampusId) ? (int) $this->selectedCampusId : null) 
            : (!empty($user->campus_id) ? (int) $user->campus_id : null);

        $dateFrom = !empty(trim($this->filterDateFrom)) ? trim($this->filterDateFrom) : null;
        $dateTo = !empty(trim($this->filterDateTo)) ? trim($this->filterDateTo) : null;

        $stockSummary = WasteType::getStockSummary($campusQueryId, $dateFrom, $dateTo);
        
        /** @var Collection $allItems */
        $allItems = $stockSummary['items_breakdown'] ?? collect();
        $items = $allItems;

        // Search query filter
        if (!empty(trim($this->search))) {
            $query = strtolower(trim($this->search));
            $items = $items->filter(function ($item) use ($query) {
                return str_contains(strtolower($item['waste_name']), $query) 
                    || str_contains(strtolower($item['waste_category']), $query);
            });
        }

        // Category filter
        if ($this->filterCategory !== 'all') {
            $items = $items->filter(function ($item) {
                return strtolower($item['waste_category']) === strtolower($this->filterCategory);
            });
        }

        // Sellable filter
        if ($this->filterSellable === 'sellable') {
            $items = $items->filter(fn ($item) => !empty($item['is_sellable']));
        } elseif ($this->filterSellable === 'non_sellable') {
            $items = $items->filter(fn ($item) => empty($item['is_sellable']));
        }

        // Sorting
        $isAsc = $this->sortDirection === 'asc';
        $items = match ($this->sortBy) {
            'name' => $items->sortBy('waste_name', descending: !$isAsc),
            'category' => $items->sortBy('waste_category', descending: !$isAsc),
            'weighed' => $items->sortBy('total_weighed_kg', descending: !$isAsc),
            'sold' => $items->sortBy('total_sold_kg', descending: !$isAsc),
            'stock' => $items->sortBy('available_stock_kg', descending: !$isAsc),
            'value' => $items->sortBy('potential_revenue', descending: !$isAsc),
            default => $items->sortBy('available_stock_kg', descending: true),
        };

        // Detail data if requested (consistent with active date filter)
        $detailData = null;
        if ($this->selectedWasteTypeId) {
            $detailData = $allItems->firstWhere('waste_type_id', $this->selectedWasteTypeId);
        }

        $currentPage = $this->getPage();
        $totalItems = $items->count();
        $pagedItems = $items->forPage($currentPage, $this->perPage)->values();

        $paginatedItems = new LengthAwarePaginator(
            $pagedItems,
            $totalItems,
            $this->perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('livewire.pages.stock.index', [
            'isSuperAdmin' => $isSuperAdmin,
            'campuses' => Campus::getActiveCampuses(),
            'stockSummary' => $stockSummary,
            'items' => $paginatedItems,
            'totalItemsCount' => $totalItems,
            'detailData' => $detailData,
        ]);
    }
}
