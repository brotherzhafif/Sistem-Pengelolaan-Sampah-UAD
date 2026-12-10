<div x-data="{ 
    showModal: false, 
    showEditModal: @entangle('showEditModal'),
    deleteModal: false 
}"
@close-modal.window="showModal = false; showEditModal = false; deleteModal = false"
@open-pickup-modal.window="showModal = true">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-3">
            <div class="min-w-0">
                <h2 class="font-bold text-base sm:text-xl text-slate-900 tracking-tight truncate">Pengangkutan Residu Sampah</h2>
                <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Pencatatan pengangkutan sisa residu ke TPA oleh vendor & debet biaya kas operasional</p>
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-6">
        <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 space-y-4 sm:space-y-5">
            <!-- Filter & Action Toolbar -->
            <div class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-sm flex flex-col md:flex-row md:items-center gap-3">
                <div class="grid grid-cols-1 sm:flex sm:flex-wrap sm:items-center gap-2.5 sm:gap-3 w-full md:flex-1">
                    @if ($isSuperAdmin)
                        <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 w-full sm:flex-1 sm:min-w-[190px]">
                            <label class="text-[11px] sm:text-xs font-medium text-slate-500 shrink-0">Kampus:</label>
                            <select wire:model.live="selectedCampusId" class="w-full sm:flex-1 sm:min-w-[165px] text-xs font-medium border-slate-200 rounded-lg pl-3 pr-10 py-2 sm:py-1.5 bg-slate-50 text-slate-800 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="">Semua Kampus</option>
                                @foreach ($campuses as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div class="w-full sm:flex-[1.4]">
                        <span class="block sm:hidden text-[11px] font-medium text-slate-500 mb-1">Rentang Tanggal:</span>
                        <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 w-full">
                            <label class="hidden sm:inline text-xs font-medium text-slate-500 shrink-0">Rentang:</label>
                            <input type="date" wire:model.live="filterDateFrom" aria-label="Tanggal Dari" class="w-full sm:flex-1 sm:min-w-[125px] text-xs border-slate-200 rounded-lg px-2.5 py-2 sm:py-1.5 bg-slate-50 text-slate-800 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                            <span class="hidden sm:inline text-xs text-slate-400">s/d</span>
                            <input type="date" wire:model.live="filterDateTo" aria-label="Tanggal Sampai" class="w-full sm:flex-1 sm:min-w-[125px] text-xs border-slate-200 rounded-lg px-2.5 py-2 sm:py-1.5 bg-slate-50 text-slate-800 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                        </div>
                    </div>
                </div>

                @if ($canCreate)
                <div class="w-full sm:w-auto sm:self-end md:self-auto shrink-0">
                    <button wire:click="openCreateModal"
                            type="button"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 min-h-[40px] rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold shadow-sm shadow-amber-600/20 transition active:scale-95 cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Catat Pengangkutan</span>
                    </button>
                </div>
                @endif
            </div>

            <!-- Metric Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-4">
                <!-- Total Biaya Pengangkutan -->
                <div class="bg-white border border-slate-200 rounded-xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-rose-500"></div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 truncate">Biaya Angkut</span>
                        <div class="w-7 h-7 rounded-md bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="text-[10px] sm:text-xs text-slate-400 font-medium">Rp</span>
                        <span class="font-mono text-base sm:text-xl lg:text-2xl font-bold text-rose-600 truncate">{{ number_format($totalCostFiltered, 0, ',', '.') }}</span>
                    </div>
                    <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Debet kas pengeluaran operasional</p>
                </div>

                <!-- Total Berat Residu Diangkut -->
                <div class="bg-white border border-slate-200 rounded-xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 truncate">Volume Angkut</span>
                        <div class="w-7 h-7 rounded-md bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="font-mono text-lg sm:text-xl lg:text-2xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($totalVolumeFiltered, 1, ',', '.') }}</span>
                        <span class="text-[11px] sm:text-xs text-slate-500 font-medium">kg</span>
                    </div>
                    <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Residu disalurkan ke TPA/Vendor</p>
                </div>

                <!-- Sisa Stok Non-Jual di TPS -->
                <div class="col-span-2 sm:col-span-1 bg-white border border-slate-200 rounded-xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-slate-500"></div>
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 block truncate">Sisa Residu &amp; Organik TPS</span>
                            <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Stok non-jual siap olah atau angkut TPA</p>
                        </div>
                        <div class="w-7 h-7 rounded-md bg-slate-50 text-slate-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="font-mono text-lg sm:text-xl lg:text-2xl font-bold text-slate-900 whitespace-nowrap">{{ number_format(($stockSummary['residual_stock_kg'] ?? 0) + ($stockSummary['organic_stock_kg'] ?? 0), 1, ',', '.') }}</span>
                        <span class="text-[11px] sm:text-xs text-slate-500 font-medium">kg</span>
                    </div>
                    <p class="text-[10px] sm:text-[11px] text-slate-400 mt-1">
                        Residu: {{ number_format($stockSummary['residual_stock_kg'] ?? 0, 1, ',', '.') }} kg | Organik: {{ number_format($stockSummary['organic_stock_kg'] ?? 0, 1, ',', '.') }} kg
                    </p>
                </div>
            </div>

            <!-- Table Riwayat Pengangkutan Residu -->
            <div class="relative bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden" id="pickups-table-container">
                <!-- Independent Table Loading State Indicator -->
                <div wire:loading wire:target="previousPage, nextPage, gotoPage, setPage, filterDateFrom, filterDateTo, selectedCampusId, perPage" 
                     class="absolute inset-0 bg-white/70 backdrop-blur-[1px] z-20 flex items-center justify-center transition-all duration-150">
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-900/90 text-white text-xs font-semibold shadow-lg border border-slate-800">
                        <svg class="animate-spin w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Memperbarui log pengangkutan...</span>
                    </div>
                </div>

                <div class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2 min-w-0">
                        <h3 class="font-bold text-sm text-slate-900">Riwayat Pengangkutan</h3>
                        <span class="text-xs text-slate-400">({{ $pickups->total() }} Log)</span>
                    </div>
                    <div class="flex items-center gap-2 ml-auto shrink-0">
                        <label class="text-[11px] font-medium text-slate-500">Tampilkan:</label>
                        <select wire:model.live="perPage" class="min-w-[96px] text-xs font-semibold border-slate-200 rounded-lg pl-2.5 pr-9 py-1 bg-slate-50 text-slate-700 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 cursor-pointer">
                            <option value="10">10 data</option>
                            <option value="25">25 data</option>
                            <option value="50">50 data</option>
                        </select>
                    </div>
                </div>

                <!-- Mobile Simplified List (Smartphone) -->
                <div class="md:hidden divide-y divide-slate-100">
                    @forelse ($pickups as $p)
                        <div class="px-4 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $p->vendor->name }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5 truncate">
                                    {{ $p->pickup_date->format('d M Y') }}
                                    @if ($isSuperAdmin)
                                        &bull; {{ $p->campus->name }}
                                    @endif
                                </p>
                            </div>
                            <div class="shrink-0 flex items-center gap-2.5">
                                <div class="text-right whitespace-nowrap">
                                    <span class="font-mono text-xs font-bold text-slate-900 block">{{ number_format($p->volume_kg, 1, ',', '.') }} kg</span>
                                    <span class="font-mono text-[10px] text-rose-600 font-semibold block">Rp {{ number_format($p->total_cost, 0, ',', '.') }}</span>
                                </div>
                                <button wire:click="viewPickup({{ $p->id }})"
                                        type="button"
                                        aria-label="Lihat detail pengangkutan"
                                        class="w-10 h-10 inline-flex items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-600 hover:text-emerald-600 hover:bg-emerald-50 transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 px-4 text-center text-xs text-slate-400">
                            Belum ada log pengangkutan residu untuk filter yang dipilih.
                        </div>
                    @endforelse
                </div>

                <div class="hidden md:block overflow-x-auto overflow-y-auto max-h-[540px] sidebar-scroll">
                    <table class="w-full text-left text-xs text-slate-600 table-fixed border-collapse min-w-[820px]">
                        <thead class="sticky top-0 z-10 bg-slate-50/95 backdrop-blur-[2px] shadow-xs border-b border-slate-200 uppercase text-[10px] font-bold text-slate-500 tracking-wider">
                            <tr>
                                <th class="py-3 px-3 w-[12%]">Tanggal</th>
                                <th class="py-3 px-3 w-[20%]">Kampus &amp; Vendor</th>
                                <th class="py-3 px-3 w-[22%]">Detail Sampah Diangkut</th>
                                <th class="py-3 px-3 w-[13%]">Armada / Driver</th>
                                <th class="py-3 px-3 text-right w-[11%]">Volume</th>
                                <th class="py-3 px-3 text-right w-[12%]">Total Biaya</th>
                                <th class="py-3 px-2 text-center w-[10%]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse ($pickups as $p)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-2.5 px-3">
                                        <div class="font-semibold text-slate-800 truncate">{{ $p->pickup_date->format('d M Y') }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $p->created_at->format('H:i') }} WIB</div>
                                    </td>
                                    <td class="py-2.5 px-3 truncate">
                                        <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700 mb-0.5 truncate max-w-full" title="{{ $p->campus->name }}">
                                            {{ $p->campus->name }}
                                        </span>
                                        <div class="font-semibold text-slate-800 truncate" title="{{ $p->vendor->name }}">{{ $p->vendor->name }}</div>
                                    </td>
                                    <td class="py-2.5 px-3">
                                        @if ($p->items && $p->items->count() > 0)
                                            <div class="flex flex-wrap gap-1">
                                                @foreach ($p->items as $item)
                                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-amber-50 text-amber-800 border border-amber-200/70">
                                                        <span class="truncate max-w-[110px]" title="{{ $item->wasteType?->name }}">{{ $item->wasteType?->name ?? 'Residu' }}</span>
                                                        <span class="font-mono font-bold">{{ number_format($item->weight_kg, 1, ',', '.') }}</span>
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-[11px] text-slate-400 italic">Total residu umum</span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3 truncate">
                                        <div class="text-slate-800 truncate" title="{{ $p->driver_name ?: '-' }}">{{ $p->driver_name ?: '-' }}</div>
                                        @if ($p->vehicle_plate)
                                            <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-mono bg-slate-100 text-slate-600 mt-0.5">
                                                {{ $p->vehicle_plate }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900 whitespace-nowrap">
                                        {{ number_format($p->volume_kg, 1, ',', '.') }} <span class="text-xs font-sans font-normal text-slate-500">kg</span>
                                    </td>
                                    <td class="py-2.5 px-3 text-right whitespace-nowrap">
                                        <div class="font-mono font-bold text-rose-600">Rp {{ number_format($p->total_cost, 0, ',', '.') }}</div>
                                        <div class="text-[10px] text-slate-400 font-mono">@ Rp {{ number_format($p->cost_per_kg, 0, ',', '.') }}/kg</div>
                                    </td>
                                    <td class="py-2.5 px-2 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <button wire:click="viewPickup({{ $p->id }})" 
                                                    type="button" 
                                                    title="Lihat Rincian Pengangkutan"
                                                    aria-label="Lihat Rincian Pengangkutan"
                                                    class="p-1.5 text-slate-400 hover:text-emerald-600 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>
                                            @if ($canCreate)
                                            <button wire:click="openEditModal({{ $p->id }})" 
                                                    type="button" 
                                                    title="Edit Catatan Pengangkutan"
                                                    aria-label="Edit Catatan Pengangkutan"
                                                    class="p-1.5 text-slate-400 hover:text-amber-600 rounded-lg hover:bg-amber-50 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <button @click="deleteModal = true; $wire.confirmDelete({{ $p->id }})" 
                                                    type="button" 
                                                    title="Hapus Catatan Pengangkutan"
                                                    aria-label="Hapus Catatan Pengangkutan"
                                                    class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400">
                                        <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                                        </svg>
                                        <span>Belum ada log pengangkutan residu untuk filter yang dipilih.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/30">
                    {{ $pickups->links(data: ['scrollTo' => false]) }}
                </div>
            </div>

            <!-- Modal Form Catat Pengangkutan (Teleported to Body for 100% Full Viewport Backdrop) -->
            <template x-teleport="body">
                <div x-show="showModal"
                     x-cloak
                     style="display: none;"
                     @keydown.escape.window="if (showModal) { showModal = false; $wire.closeCreateModal(); }"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Catat Pengangkutan Residu Sampah</h3>
                                <p class="hidden sm:block text-xs text-slate-500">Catat rincian jenis sampah residu yang diangkut ke TPA oleh vendor mitra</p>
                            </div>
                            <button @click="showModal = false; $wire.closeCreateModal()" type="button" aria-label="Tutup modal" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <form wire:submit="savePickup" class="p-6 space-y-5">
                            <!-- Info Lokasi & Vendor -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50/75 p-4 rounded-xl border border-slate-200/60">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kampus <span class="text-rose-500">*</span></label>
                                    @if ($isSuperAdmin)
                                        <select wire:model.live="formCampusId" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500 bg-white">
                                            @foreach ($campuses as $c)
                                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <div class="text-xs font-semibold text-slate-800 bg-white border border-slate-200 px-3 py-2 rounded-lg">
                                            {{ auth()->user()->campus?->name }}
                                        </div>
                                    @endif
                                    @error('formCampusId') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Vendor Pengangkut <span class="text-rose-500">*</span></label>
                                    <select wire:model.live="formVendorId" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500 bg-white">
                                        @foreach ($vendors as $v)
                                            <option value="{{ $v->id }}">{{ $v->name }} (Rp {{ number_format($v->cost_per_kg, 0, ',', '.') }}/kg)</option>
                                        @endforeach
                                    </select>
                                    @error('formVendorId') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Tanggal & Tarif -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Angkut <span class="text-rose-500">*</span></label>
                                    <input type="date" wire:model="formDate" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500 bg-white">
                                    @error('formDate') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tarif Vendor / kg (Rp) <span class="text-rose-500">*</span></label>
                                    <input type="number" 
                                           step="any" 
                                           min="0" 
                                           wire:model.live.debounce.250ms="formCostPerKg" 
                                           placeholder="Contoh: 150" 
                                           class="w-full font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500 bg-white">
                                    <div class="text-[10px] text-slate-400 mt-0.5">Otomatis terisi dari data vendor (dapat disesuaikan)</div>
                                    @error('formCostPerKg') <span class="text-rose-500 text-[10px] block mt-0.5">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Catatan Pemisahan & Opsi Organik -->
                            <div class="p-3 rounded-xl bg-teal-50/80 border border-teal-200/70 text-[11px] text-teal-900">
                                <span class="font-semibold">Info Kategori Organik:</span>
                                Sampah organik dianjurkan dikelola pada menu <a href="{{ route('processing') }}" class="font-bold underline hover:text-teal-700">Pengolahan Organik</a>. Jika stok organik berlebih dan perlu diangkut ke TPA, Anda tetap dapat memilihnya pada daftar di bawah.
                            </div>

                            <!-- Rincian Sampah Residu per Jenis -->
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <div>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Detail Jenis Sampah Diangkut <span class="text-rose-500">*</span></h4>
                                        <p class="text-[11px] text-slate-500">Masukkan bobot per jenis sampah (residu atau sisa organik berlebih) yang dimuat ke armada.</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-slate-700">Total Muatan: </span>
                                        <span class="font-mono text-sm font-bold text-slate-900">{{ number_format(floatval($formVolumeKg), 1, ',', '.') }} kg</span>
                                    </div>
                                </div>

                                @error('pickupItems')
                                    <div class="p-2.5 mb-3 rounded-lg bg-rose-50 text-rose-700 text-xs border border-rose-200">
                                        {{ $message }}
                                    </div>
                                @enderror

                                @if (empty($pickupItems))
                                    <div class="p-5 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200">
                                        <h5 class="text-xs font-bold text-slate-800">Belum Ada Stok Residu / Non-Jual di TPS</h5>
                                        <p class="text-[11px] text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                                            Belum terdapat stok sampah residu maupun sisa organik di TPS kampus ini. Pastikan penimbangan sudah tercatat.
                                        </p>
                                    </div>
                                @else
                                    <div class="border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-100">
                                        @foreach ($pickupItems as $index => $item)
                                            <div class="p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/50 transition">
                                                <div>
                                                    <div class="text-xs font-semibold text-slate-800">{{ $item['waste_name'] }}</div>
                                                    <div class="flex items-center gap-2 mt-1">
                                                        @if (strtolower(trim($item['waste_category'] ?? '')) === 'organik')
                                                            <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/70">Organik (Opsional)</span>
                                                        @else
                                                            <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-600">{{ $item['waste_category'] }}</span>
                                                        @endif
                                                        <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-amber-50 text-[10px] font-semibold text-amber-800 border border-amber-200/60">
                                                            <span>Sisa TPS:</span>
                                                            <span class="font-mono">{{ number_format($item['available_stock_kg'], 1, ',', '.') }} kg</span>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="w-full sm:w-44">
                                                    <input type="number" step="0.01" min="0" max="{{ $item['available_stock_kg'] }}"
                                                           wire:model="pickupItems.{{ $index }}.weight_kg"
                                                           wire:input="updatePickupItemWeight({{ $index }})"
                                                           x-on:input="
                                                               let maxVal = {{ (float) $item['available_stock_kg'] }};
                                                               let val = parseFloat($el.value);
                                                               if (!isNaN(val) && val > maxVal) {
                                                                   $el.value = maxVal;
                                                                   $wire.set('pickupItems.{{ $index }}.weight_kg', maxVal);
                                                                   $wire.updatePickupItemWeight({{ $index }});
                                                                   window.dispatchEvent(new CustomEvent('top-alert', {
                                                                       detail: { message: 'Bobot ' + @js($item['waste_name']) + ' disesuaikan ke sisa stok (' + maxVal.toLocaleString('id-ID') + ' kg)', type: 'warning', title: 'Batas Maksimum Residu' }
                                                                   }));
                                                               }
                                                           "
                                                           placeholder="0.0 kg"
                                                           class="w-full text-right font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500 py-2">
                                                    @error("pickupItems.{$index}.weight_kg")
                                                        <span class="block text-rose-500 text-[10px] mt-0.5">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Total Biaya Debet Preview Card -->
                            <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200/60 flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="text-xs font-bold text-amber-900">Total Biaya Operasional Pengangkutan:</span>
                                    <p class="text-[11px] text-amber-700 mt-0.5">Otomatis didebetkan ke Buku Kas saat disimpan</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="font-mono text-lg font-bold text-rose-600 whitespace-nowrap">Rp {{ number_format(floatval($formTotalCost), 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Armada & Driver Info -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Supir / Driver</label>
                                    <input type="text" wire:model="formDriverName" placeholder="Contoh: Pak Joko" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500">
                                    @error('formDriverName') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Plat Kendaraan</label>
                                    <input type="text" wire:model="formVehiclePlate" placeholder="Contoh: AB 1234 CD" class="w-full uppercase font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500">
                                    @error('formVehiclePlate') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Catatan -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan</label>
                                <textarea wire:model="formNotes" rows="2" placeholder="Keterangan kondisi residu atau ritase truk..." class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500"></textarea>
                                @error('formNotes') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                            </div>

                            <!-- Footer Form Modal -->
                            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                                <button @click="showModal = false; $wire.closeCreateModal()" type="button" class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit" 
                                        wire:loading.attr="disabled"
                                        class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold shadow-sm transition active:scale-95 cursor-pointer disabled:opacity-50">
                                    <span wire:loading.remove wire:target="savePickup">Simpan Pengangkutan</span>
                                    <span wire:loading wire:target="savePickup">Menyimpan...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            <!-- Modal Edit Pengangkutan (Teleported to Body) -->
            <template x-teleport="body">
                <div x-show="showEditModal"
                     x-cloak
                     style="display: none;"
                     @keydown.escape.window="if (showEditModal) { showEditModal = false; $wire.closeEditModal(); }"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn">
                    <div @click.away="showEditModal = false; $wire.closeEditModal()" 
                         class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto animate-scaleUp">
                        <!-- Header Modal Edit -->
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
                            <div>
                                <h3 class="font-bold text-base text-slate-800">Edit Catatan Pengangkutan Residu</h3>
                                <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Penyesuaian rincian jenis muatan residu dan sinkronisasi buku kas otomatis</p>
                            </div>
                            <button @click="showEditModal = false; $wire.closeEditModal()" type="button" aria-label="Tutup modal edit" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <!-- Form Modal Edit -->
                        <form wire:submit="updatePickup" class="p-6 space-y-4">
                            @if (!empty($editBindingInfo['is_bound']))
                                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 flex items-start gap-3">
                                    <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                    <div class="text-xs">
                                        <span class="font-bold">Transaksi pengangkutan ini terikat dengan Jurnal Buku Kas Keuangan.</span>
                                        <p class="mt-0.5 text-amber-800 leading-relaxed">
                                             Unit kampus dikunci. Perubahan volume muatan atau tarif akan otomatis memutakhirkan nominal biaya debet di buku kas.
                                        </p>
                                    </div>
                                </div>
                            @endif

                            <!-- Kampus & Vendor -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Unit Kampus <span class="text-rose-500">*</span></label>
                                    @if ($isSuperAdmin && empty($editBindingInfo['is_bound']))
                                        <select wire:model="editCampusId" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500 bg-white">
                                            @foreach ($campuses as $c)
                                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <div class="text-xs font-semibold text-slate-800 bg-slate-50 border border-slate-200 px-3 py-2 rounded-lg flex items-center justify-between">
                                            <span>{{ $campuses->firstWhere('id', $editCampusId)?->name ?? auth()->user()->campus?->name }}</span>
                                            @if (!empty($editBindingInfo['is_bound']))
                                                <span class="text-[10px] text-amber-700 font-bold bg-amber-100 px-1.5 py-0.5 rounded border border-amber-200">Terkunci</span>
                                            @endif
                                        </div>
                                    @endif
                                    @error('editCampusId') <span class="text-rose-500 text-[10px] block mt-0.5">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Mitra Vendor Pengangkut <span class="text-rose-500">*</span></label>
                                    <select wire:model.live="editVendorId" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500 bg-white">
                                        @foreach ($vendors as $v)
                                            <option value="{{ $v->id }}">{{ $v->name }} (Rp {{ number_format($v->cost_per_kg, 0, ',', '.') }}/kg)</option>
                                        @endforeach
                                    </select>
                                    @error('editVendorId') <span class="text-rose-500 text-[10px] block mt-0.5">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Tanggal & Tarif -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pengangkutan <span class="text-rose-500">*</span></label>
                                    <input type="date" wire:model="editDate" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500">
                                    @error('editDate') <span class="text-rose-500 text-[10px] block mt-0.5">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tarif Vendor / kg (Rp) <span class="text-rose-500">*</span></label>
                                    <input type="number" 
                                           step="any" 
                                           min="0" 
                                           wire:model.live.debounce.250ms="editCostPerKg" 
                                           placeholder="Contoh: 150" 
                                           class="w-full font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500 bg-white">
                                    @error('editCostPerKg') <span class="text-rose-500 text-[10px] block mt-0.5">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Detail Jenis Sampah Edit -->
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Detail Jenis Sampah Diangkut <span class="text-rose-500">*</span></h4>
                                    <div class="text-xs font-bold text-slate-800 font-mono">
                                        Total: {{ number_format(floatval($editVolumeKg), 1, ',', '.') }} kg
                                    </div>
                                </div>

                                @error('editItems')
                                    <div class="p-2.5 mb-2 rounded-lg bg-rose-50 text-rose-700 text-xs border border-rose-200">{{ $message }}</div>
                                @enderror

                                <div class="border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-100">
                                    @foreach ($editItems as $index => $item)
                                        <div class="p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                            <div>
                                                <div class="text-xs font-semibold text-slate-800">{{ $item['waste_name'] }}</div>
                                                <div class="text-[10px] text-slate-500 mt-0.5">
                                                    Maks: <strong class="font-mono text-slate-700">{{ number_format($item['max_allowable_kg'], 1, ',', '.') }} kg</strong>
                                                    (Sisa TPS: {{ number_format($item['available_stock_kg'], 1, ',', '.') }} kg)
                                                </div>
                                            </div>
                                            <div class="w-full sm:w-44">
                                                <input type="number" step="0.01" min="0" max="{{ $item['max_allowable_kg'] }}"
                                                       wire:model="editItems.{{ $index }}.weight_kg"
                                                       wire:input="updateEditItemWeight({{ $index }})"
                                                       x-on:input="
                                                           let maxVal = {{ (float) $item['max_allowable_kg'] }};
                                                           let val = parseFloat($el.value);
                                                           if (!isNaN(val) && val > maxVal) {
                                                               $el.value = maxVal;
                                                               $wire.set('editItems.{{ $index }}.weight_kg', maxVal);
                                                               $wire.updateEditItemWeight({{ $index }});
                                                               window.dispatchEvent(new CustomEvent('top-alert', {
                                                                   detail: { message: 'Muatan disesuaikan ke maksimal (' + maxVal.toLocaleString('id-ID') + ' kg)', type: 'warning', title: 'Batas Maksimum Residu' }
                                                               }));
                                                           }
                                                       "
                                                       placeholder="0.0 kg"
                                                       class="w-full text-right font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500 py-2">
                                                @error("editItems.{$index}.weight_kg")
                                                    <span class="block text-rose-500 text-[10px] mt-0.5">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Total Biaya Debet Preview Card -->
                            <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200/60 flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="text-xs font-bold text-amber-900">Total Biaya Operasional Pengangkutan:</span>
                                    <p class="text-[11px] text-amber-700 mt-0.5">Otomatis disinkronkan ke Buku Kas saat disimpan</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="font-mono text-lg font-bold text-rose-600 whitespace-nowrap">Rp {{ number_format(floatval($editTotalCost), 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Armada & Driver Info -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Supir / Driver</label>
                                    <input type="text" wire:model="editDriverName" placeholder="Contoh: Pak Joko" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500">
                                    @error('editDriverName') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Plat Kendaraan</label>
                                    <input type="text" wire:model="editVehiclePlate" placeholder="Contoh: AB 1234 CD" class="w-full uppercase font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500">
                                    @error('editVehiclePlate') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Catatan -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan</label>
                                <textarea wire:model="editNotes" rows="2" placeholder="Keterangan kondisi residu atau ritase truk..." class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-amber-500 focus:border-amber-500"></textarea>
                                @error('editNotes') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                            </div>

                            <!-- Footer Form Modal -->
                            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                                <button @click="showEditModal = false; $wire.closeEditModal()" type="button" class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit" 
                                        wire:loading.attr="disabled"
                                        class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition active:scale-95 cursor-pointer disabled:opacity-50">
                                    <span wire:loading.remove wire:target="updatePickup">Simpan Perubahan</span>
                                    <span wire:loading wire:target="updatePickup">Menyimpan...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            <!-- Modal Konfirmasi Hapus Kustom (Teleported to Body) -->
            <template x-teleport="body">
                <div x-show="deleteModal"
                     x-cloak
                     style="display: none;"
                     @keydown.escape.window="if (deleteModal) { deleteModal = false; $wire.cancelDelete(); }"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-6 text-center">
                        <div class="w-12 h-12 rounded-full bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">Hapus Pengangkutan Residu?</h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            Apakah Anda yakin ingin menghapus data pengangkutan <span class="font-bold text-slate-800">#{{ $confirmDeletePickupId }}</span> oleh <span class="font-bold text-slate-800">{{ $deletePickupVendor }}</span> seberat <span class="font-bold font-mono text-slate-900">{{ number_format($deletePickupVolume, 1, ',', '.') }} kg</span> (<span class="font-bold text-rose-600 font-mono">Rp {{ number_format($deletePickupCost, 0, ',', '.') }}</span>)?
                        </p>
                        
                        <div class="mt-3.5 p-3.5 bg-amber-50/90 border border-amber-200 rounded-xl text-left space-y-1.5">
                            <div class="flex items-center gap-1.5 text-amber-900 text-xs font-bold">
                                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Konsekuensi Penghapusan:</span>
                            </div>
                            <ul class="text-[11px] text-amber-800 space-y-1 list-disc list-inside">
                                <li>Catatan beban biaya pada <span class="font-semibold">Buku Kas & Buku Besar</span> akan otomatis ikut terhapus.</li>
                                <li>Stok residu sebesar <span class="font-bold font-mono text-amber-800">{{ number_format($deletePickupVolume, 1, ',', '.') }} kg</span> akan otomatis <span class="font-semibold text-amber-800">kembali bertambah</span> di sistem penimbangan.</li>
                            </ul>
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row items-center justify-center gap-2.5 mt-6">
                            <button type="button" @click="deleteModal = false; $wire.cancelDelete()" class="w-full min-h-[40px] inline-flex items-center justify-center py-2 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-300 text-xs font-semibold text-slate-800 transition text-center cursor-pointer">
                                Batal
                            </button>
                            <button type="button" wire:click="deletePickup" class="w-full min-h-[40px] inline-flex items-center justify-center py-2 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm shadow-rose-600/20 transition active:scale-95 cursor-pointer">
                                Ya, Hapus Pengangkutan
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Modal Detail Pengangkutan Residu (Teleported to Body) -->
            @if ($viewPickupId && $selectedPickup)
                <template x-teleport="body">
                    <div class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn"
                         x-data
                         @click.self="$wire.closeViewModal()"
                         @keydown.escape.window="$wire.closeViewModal()">
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden">
                            <!-- Header Modal Detail -->
                            <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-2 bg-white shrink-0">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">
                                            LOG #{{ $selectedPickup->id }}
                                        </span>
                                        <span class="text-xs text-slate-400 font-medium">
                                            {{ $selectedPickup->pickup_date->translatedFormat('d F Y') }}
                                        </span>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-900 mt-1 truncate">Rincian Pengangkutan Residu</h3>
                                </div>
                                <button wire:click="closeViewModal" type="button" aria-label="Tutup" class="min-w-[36px] min-h-[36px] inline-flex items-center justify-center text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <!-- Body Modal Detail -->
                            <div class="p-4 sm:p-6 space-y-5 overflow-y-auto flex-1">
                                <!-- Kartu Highlight -->
                                <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                                    <div class="p-3 sm:p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                        <span class="text-[11px] font-medium text-slate-500">Volume Muatan</span>
                                        <div class="font-mono text-base sm:text-xl font-bold text-slate-900 mt-0.5">
                                            {{ number_format($selectedPickup->volume_kg, 1, ',', '.') }} <span class="text-xs font-sans font-normal text-slate-500">kg</span>
                                        </div>
                                    </div>
                                    <div class="p-3 sm:p-3.5 rounded-xl bg-rose-50/60 border border-rose-200/60">
                                        <span class="text-[11px] font-medium text-rose-600">Total Biaya</span>
                                        <div class="font-mono text-base sm:text-xl font-bold text-rose-700 mt-0.5 whitespace-nowrap">
                                            Rp {{ number_format($selectedPickup->total_cost, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Rincian Jenis Sampah yang Diangkut -->
                                @if ($selectedPickup->items && $selectedPickup->items->count() > 0)
                                    <div class="rounded-xl border border-slate-200 overflow-hidden">
                                        <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                                            <span class="text-xs font-bold text-slate-700">Detail Jenis Sampah Diangkut</span>
                                            <span class="text-[11px] font-mono font-semibold text-slate-600">{{ $selectedPickup->items->count() }} item</span>
                                        </div>
                                        <div class="divide-y divide-slate-100 text-xs">
                                            @foreach ($selectedPickup->items as $item)
                                                <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                                                    <div class="min-w-0">
                                                        <span class="font-semibold text-slate-800">{{ $item->wasteType?->name ?? 'Residu' }}</span>
                                                        <span class="ml-1.5 inline-block px-1.5 py-0.5 rounded text-[10px] bg-slate-100 text-slate-600">{{ $item->wasteType?->category ?? 'Residu' }}</span>
                                                    </div>
                                                    <span class="font-mono font-bold text-slate-900 shrink-0">{{ number_format($item->weight_kg, 1, ',', '.') }} kg</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Rincian Granular -->
                                <div class="rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden text-xs">
                                    <div class="px-3.5 sm:px-4 py-3 flex items-center justify-between gap-2 bg-slate-50/50">
                                        <span class="text-slate-500 font-medium shrink-0">Kampus Asal</span>
                                        <span class="font-semibold text-slate-800 text-right">{{ $selectedPickup->campus->name }}</span>
                                    </div>
                                    <div class="px-3.5 sm:px-4 py-3 flex items-center justify-between gap-2">
                                        <span class="text-slate-500 font-medium shrink-0">Vendor Mitra</span>
                                        <span class="font-semibold text-slate-800 text-right">{{ $selectedPickup->vendor->name }}</span>
                                    </div>
                                    <div class="px-3.5 sm:px-4 py-3 flex items-center justify-between gap-2 bg-slate-50/50">
                                        <span class="text-slate-500 font-medium shrink-0">Tarif Satuan</span>
                                        <span class="font-mono text-slate-700 text-right">Rp {{ number_format($selectedPickup->cost_per_kg, 0, ',', '.') }} / kg</span>
                                    </div>
                                    <div class="px-3.5 sm:px-4 py-3 flex items-center justify-between gap-2">
                                        <span class="text-slate-500 font-medium shrink-0">Supir / Driver</span>
                                        <span class="font-semibold text-slate-800 text-right">{{ $selectedPickup->driver_name ?: '-' }}</span>
                                    </div>
                                    <div class="px-3.5 sm:px-4 py-3 flex items-center justify-between gap-2 bg-slate-50/50">
                                        <span class="text-slate-500 font-medium shrink-0">Nomor Plat</span>
                                        <span class="font-mono text-slate-700 font-semibold text-right">{{ $selectedPickup->vehicle_plate ?: '-' }}</span>
                                    </div>
                                    <div class="px-3.5 sm:px-4 py-3 flex items-center justify-between gap-2">
                                        <span class="text-slate-500 font-medium shrink-0">Petugas</span>
                                        <span class="text-slate-700 text-right">{{ $selectedPickup->creator?->name ?? 'Sistem' }} ({{ $selectedPickup->created_at->format('d/m/Y H:i') }} WIB)</span>
                                    </div>
                                    <div class="px-3.5 sm:px-4 py-3 flex flex-wrap items-center justify-between gap-2 bg-slate-50/50">
                                        <span class="text-slate-500 font-medium shrink-0">Status Buku Kas</span>
                                        <span class="inline-flex items-center gap-1 font-semibold text-rose-700 bg-rose-100 px-2 py-0.5 rounded text-[10px]">
                                            Terdebet Otomatis
                                        </span>
                                    </div>
                                </div>

                                <!-- Catatan -->
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                    <span class="text-[11px] font-semibold text-slate-600 block mb-1">Catatan Pengangkutan:</span>
                                    <p class="text-xs text-slate-700 italic">
                                        {{ $selectedPickup->notes ?: 'Tidak ada catatan tambahan.' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Footer Modal Detail -->
                            <div class="px-4 sm:px-6 py-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-2 bg-slate-50/50 shrink-0">
                                @if ($canCreate)
                                    <div class="grid grid-cols-2 sm:flex items-center gap-2 w-full sm:w-auto">
                                        <button type="button"
                                                @click="$wire.closeViewModal(); $wire.openEditModal({{ $selectedPickup->id }})"
                                                class="min-h-[40px] inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-amber-200 bg-amber-50 text-xs font-semibold text-amber-700 hover:bg-amber-100 transition cursor-pointer">
                                            Edit
                                        </button>
                                        <button type="button"
                                                @click="$wire.closeViewModal(); deleteModal = true; $wire.confirmDelete({{ $selectedPickup->id }})"
                                                class="min-h-[40px] inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-rose-200 bg-rose-50 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>
                                @endif
                                <button wire:click="closeViewModal" type="button" class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer sm:ml-auto">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            @endif

        </div>
    </div>
</div>
