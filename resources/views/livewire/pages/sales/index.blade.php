<div x-data="{ 
    showModal: false, 
    showEditModal: false,
    deleteModal: false 
}"
@close-modal.window="showModal = false; showEditModal = false; deleteModal = false"
@open-sales-modal.window="showModal = true"
@open-edit-sales-modal.window="showEditModal = true">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-3">
            <div class="min-w-0">
                <h2 class="font-bold text-base sm:text-xl text-slate-900 tracking-tight truncate">Penjualan Sampah Terpilah</h2>
                <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Pencatatan transaksi penjualan ke pengepul dan penerimaan kredit kas kampus</p>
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
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 min-h-[40px] rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm shadow-emerald-600/20 transition active:scale-95 cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>Catat Penjualan</span>
                        </button>
                    </div>
                @endif
            </div>

            <!-- Metric Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-4">
                <!-- Total Pendapatan Penjualan -->
                <div class="bg-white border border-slate-200 rounded-xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-sky-500"></div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 truncate">Pendapatan</span>
                        <div class="w-7 h-7 rounded-md bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="text-[10px] sm:text-xs text-slate-400 font-medium">Rp</span>
                        <span class="font-mono text-base sm:text-xl lg:text-2xl font-bold text-sky-600 truncate">{{ number_format($totalRevenue, 0, ',', '.') }}</span>
                    </div>
                    <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Kredit kas masuk per filter aktif</p>
                </div>

                <!-- Total Berat Terjual -->
                <div class="bg-white border border-slate-200 rounded-xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 truncate">Berat Terjual</span>
                        <div class="w-7 h-7 rounded-md bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="font-mono text-lg sm:text-xl lg:text-2xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($totalSoldFiltered, 1, ',', '.') }}</span>
                        <span class="text-[11px] sm:text-xs text-slate-500 font-medium">kg</span>
                    </div>
                    <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Diserap oleh mitra pembeli/pengepul</p>
                </div>

                <!-- Sisa Stok Terpilah -->
                <div class="col-span-2 sm:col-span-1 bg-white border border-slate-200 rounded-xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 block truncate">Sisa Stok Terpilah</span>
                            <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Akumulasi sampah bernilai jual belum terjual</p>
                        </div>
                        <div class="w-7 h-7 rounded-md bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="font-mono text-lg sm:text-xl lg:text-2xl font-bold text-amber-600 whitespace-nowrap">{{ number_format($stockSummary['sellable_stock_kg'], 1, ',', '.') }}</span>
                        <span class="text-[11px] sm:text-xs text-slate-500 font-medium">kg</span>
                    </div>
                    <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                        <span class="text-slate-500 truncate">Potensi:</span>
                        <span class="font-mono font-semibold text-emerald-600 shrink-0 whitespace-nowrap">Rp {{ number_format($stockSummary['potential_revenue'] ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Sales History Table -->
            <div class="relative bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden" id="sales-table-container">
                <!-- Independent Table Loading State Indicator -->
                <div wire:loading wire:target="previousPage, nextPage, gotoPage, setPage, filterDateFrom, filterDateTo, selectedCampusId, perPage" 
                     class="absolute inset-0 bg-white/70 backdrop-blur-[1px] z-20 flex items-center justify-center transition-all duration-150">
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-900/90 text-white text-xs font-semibold shadow-lg border border-slate-800">
                        <svg class="animate-spin w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Memperbarui data penjualan...</span>
                    </div>
                </div>

                <div class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2 min-w-0">
                        <h3 class="text-sm font-bold text-slate-800">Riwayat Penjualan</h3>
                        <span class="text-xs text-slate-400">({{ $sales->total() }} Transaksi)</span>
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
                    @forelse ($sales as $sale)
                        <div class="px-4 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $sale->buyer->name }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5 truncate">
                                    {{ $sale->sale_date->translatedFormat('d M Y') }}
                                    @if ($isSuperAdmin)
                                        &bull; {{ $sale->campus->name }}
                                    @endif
                                </p>
                            </div>
                            <div class="shrink-0 flex items-center gap-2.5">
                                <div class="text-right whitespace-nowrap">
                                    <span class="font-mono text-xs font-bold text-emerald-600 block">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                                    <span class="font-mono text-[10px] text-slate-500 block">{{ number_format($sale->total_weight, 1, ',', '.') }} kg</span>
                                </div>
                                <button wire:click="viewSale({{ $sale->id }})"
                                        type="button"
                                        aria-label="Lihat detail penjualan"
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
                            Belum ada transaksi penjualan untuk filter yang dipilih.
                        </div>
                    @endforelse
                </div>

                <div class="hidden md:block overflow-x-auto overflow-y-auto max-h-[540px] sidebar-scroll">
                    <table class="w-full min-w-[780px] text-left border-collapse text-xs table-fixed">
                        <thead class="sticky top-0 z-10 bg-slate-50/95 backdrop-blur-[2px] shadow-xs border-b border-slate-200">
                            <tr class="text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
                                <th class="py-3 px-3 w-[14%]">Tanggal</th>
                                <th class="py-3 px-3 w-[23%]">Kampus & Pembeli</th>
                                <th class="py-3 px-2 w-[13%]">Rincian</th>
                                <th class="py-3 px-3 text-right w-[15%]">Total Berat</th>
                                <th class="py-3 px-3 text-right w-[15%]">Total Nilai</th>
                                <th class="py-3 px-3 w-[10%]">Petugas</th>
                                <th class="py-3 px-2 text-center w-[10%]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse ($sales as $sale)
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="py-2.5 px-3 font-medium text-slate-900">
                                        <div class="truncate">{{ $sale->sale_date->translatedFormat('d M Y') }}</div>
                                        <div class="text-[10px] text-slate-400 font-normal">{{ $sale->created_at->format('H:i') }} WIB</div>
                                    </td>
                                    <td class="py-2.5 px-3 truncate">
                                        <div class="font-semibold text-slate-900 truncate" title="{{ $sale->campus->name }}">{{ $sale->campus->name }}</div>
                                        <div class="text-[11px] text-sky-700 flex items-center gap-1 mt-0.5 font-medium truncate" title="{{ $sale->buyer->name }}">
                                            <svg class="w-3 h-3 text-sky-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                            <span class="truncate">{{ $sale->buyer->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-2.5 px-2 truncate">
                                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-sky-50 text-sky-700 border border-sky-200 truncate">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span>
                                            <span>{{ $sale->items->count() }} Jenis</span>
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900 text-sm whitespace-nowrap">
                                        {{ number_format($sale->total_weight, 1) }} <span class="text-xs font-sans font-normal text-slate-500">kg</span>
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-mono font-bold text-emerald-600 text-sm whitespace-nowrap">
                                        Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-2.5 px-3 text-slate-500 text-[11px] truncate" title="{{ $sale->creator?->name ?? 'Sistem' }}">
                                        <span class="truncate block">{{ $sale->creator?->name ?? 'Sistem' }}</span>
                                    </td>
                                    <td class="py-2.5 px-2 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <button wire:click="viewSale({{ $sale->id }})" 
                                                    type="button"
                                                    title="Lihat Rincian Penjualan"
                                                    class="p-1.5 text-slate-400 hover:text-emerald-600 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>
                                            @if ($canCreate)
                                                <button @click="showEditModal = true; $wire.openEditModal({{ $sale->id }})" 
                                                        type="button"
                                                        class="p-1.5 text-slate-400 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition cursor-pointer"
                                                        title="Edit Transaksi Penjualan">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                                <button @click="deleteModal = true; $wire.confirmDelete({{ $sale->id }})" 
                                                        type="button"
                                                        class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer"
                                                        title="Hapus Transaksi">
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
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>Belum ada transaksi penjualan untuk filter yang dipilih.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/30">
                    {{ $sales->links(data: ['scrollTo' => false]) }}
                </div>
            </div>

            <!-- Modal Form Catat Penjualan (Teleported to Body for 100% Full Viewport Backdrop) -->
            <template x-teleport="body">
                <div x-show="showModal"
                     x-cloak
                     style="display: none;"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Catat Penjualan Sampah Terpilah</h3>
                                <p class="hidden sm:block text-xs text-slate-500">Pencatatan transaksi penjualan ke pembeli/pengepul mitra</p>
                            </div>
                            <button @click="showModal = false; $wire.closeCreateModal()" type="button" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <form wire:submit="saveSale" class="p-6 space-y-6">
                            <!-- Info Transaksi Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-50/75 p-4 rounded-xl border border-slate-200/60">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kampus <span class="text-rose-500">*</span></label>
                                    @if ($isSuperAdmin)
                                        <select wire:model.live="formCampusId" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 bg-white">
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
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Mitra Pembeli / Pengepul <span class="text-rose-500">*</span></label>
                                    <select wire:model="formBuyerId" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 bg-white">
                                        @foreach ($buyers as $b)
                                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('formBuyerId') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                                    <input type="date" wire:model="formDate" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 bg-white">
                                    @error('formDate') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Items Matrix -->
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <div>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Rincian Jenis Sampah Terjual</h4>
                                        <p class="text-[11px] text-slate-500">Masukkan bobot aktual terjual (kg) dan harga kesepakatan per kg.</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-slate-700">Total Nilai: </span>
                                        <span class="font-mono text-sm font-bold text-emerald-600 whitespace-nowrap">Rp {{ number_format($this->totalSaleAmount, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                @error('saleItems')
                                    <div class="p-2.5 mb-3 rounded-lg bg-rose-50 text-rose-700 text-xs border border-rose-200">
                                        {{ $message }}
                                    </div>
                                @enderror

                                @if (empty($saleItems))
                                    <div class="p-6 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200 my-2">
                                        <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-2.5">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                        </div>
                                        <h5 class="text-xs font-bold text-slate-800">Belum Ada Stok Sampah Bernilai Jual</h5>
                                        <p class="text-[11px] text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                                            Hanya jenis sampah yang bernilai jual (siap jual) dan telah ditimbang serta memiliki sisa stok (> 0 kg) yang dapat dijual. Silakan lakukan penimbangan sampah terlebih dahulu pada modul Penimbangan.
                                        </p>
                                    </div>
                                @else
                                    <div class="border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-100">
                                        <div class="hidden sm:grid sm:grid-cols-12 gap-2 bg-slate-50 px-3 py-2 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                                            <div class="col-span-4">Jenis Sampah</div>
                                            <div class="col-span-3 text-right">Berat Terjual (kg)</div>
                                            <div class="col-span-2 text-right">Harga / kg (Rp)</div>
                                            <div class="col-span-3 text-right">Subtotal (Rp)</div>
                                        </div>

                                        @foreach ($saleItems as $index => $item)
                                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 px-3 py-2.5 items-center hover:bg-slate-50/50 transition">
                                                <div class="sm:col-span-4">
                                                    <div class="text-xs font-semibold text-slate-800">{{ $item['waste_name'] }}</div>
                                                    <div class="inline-flex items-center gap-1 px-1.5 py-0.5 mt-1 rounded bg-emerald-50 text-[10px] font-semibold text-emerald-800 border border-emerald-200/60">
                                                        <span>Stok:</span>
                                                        <span class="font-mono">{{ number_format($item['available_stock_kg'], 1, ',', '.') }} kg</span>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 items-end sm:contents">
                                                    <div class="sm:col-span-3">
                                                        <label class="sm:hidden block text-[10px] font-semibold text-slate-500 mb-0.5">Berat (kg)</label>
                                                        <input type="number" step="0.01" min="0" max="{{ $item['available_stock_kg'] }}"
                                                               wire:model="saleItems.{{ $index }}.weight_kg" 
                                                               wire:input="updateSubtotal({{ $index }})"
                                                               x-on:input="
                                                                   let maxVal = {{ (float) $item['available_stock_kg'] }};
                                                                   let val = parseFloat($el.value);
                                                                   if (!isNaN(val) && val > maxVal) {
                                                                       $el.value = maxVal;
                                                                       $wire.set('saleItems.{{ $index }}.weight_kg', maxVal);
                                                                       $wire.updateSubtotal({{ $index }});
                                                                       window.dispatchEvent(new CustomEvent('top-alert', {
                                                                           detail: { message: 'Bobot ' + @js($item['waste_name']) + ' disesuaikan ke maksimal stok (' + maxVal.toLocaleString('id-ID') + ' kg)', type: 'warning' }
                                                                       }));
                                                                   }
                                                               "
                                                               placeholder="0.0" 
                                                               class="w-full text-right font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 py-1.5">

                                                        @error("saleItems.{$index}.weight_kg")
                                                            <span class="block text-rose-500 text-[10px] mt-0.5">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="sm:col-span-2">
                                                        <label class="sm:hidden block text-[10px] font-semibold text-slate-500 mb-0.5">Harga/kg</label>
                                                        <input type="number" step="any" min="0" 
                                                               wire:model="saleItems.{{ $index }}.price_per_kg" 
                                                               wire:input="updateSubtotal({{ $index }})"
                                                               class="w-full text-right font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 py-1.5">
                                                    </div>
                                                    <div class="col-span-2 sm:col-span-3 text-right font-mono font-bold text-xs text-slate-800 pb-1.5 sm:pb-0 flex items-center justify-between sm:block">
                                                        <span class="sm:hidden text-[10px] font-sans font-semibold text-slate-500">Subtotal:</span>
                                                        <span>Rp {{ number_format($item['subtotal'] ?? 0, 0, ',', '.') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Notes Field -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Transaksi (Opsional)</label>
                                <textarea wire:model="formNotes" rows="2" placeholder="Nomor nota, keterangan pembayaran tunai/transfer, catatan armada pengepul..." class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                                @error('formNotes') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                            </div>

                            <!-- Actions -->
                            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 pt-3 border-t border-slate-100">
                                <button type="button" @click="showModal = false; $wire.closeCreateModal()" class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit" 
                                        wire:loading.attr="disabled"
                                        class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-5 py-2 text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg shadow-sm shadow-emerald-600/20 transition active:scale-95 cursor-pointer disabled:opacity-50">
                                    <span wire:loading.remove wire:target="saveSale">Simpan Penjualan</span>
                                    <span wire:loading wire:target="saveSale">Menyimpan...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            <!-- Modal Form Edit Penjualan (Teleported to Body for 100% Full Viewport Backdrop) -->
            <template x-teleport="body">
                <div x-show="showEditModal"
                     x-cloak
                     style="display: none;"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">
                                    Edit Transaksi Penjualan Sampah 
                                    @if ($editSaleId)
                                        <span class="text-xs font-mono font-normal text-slate-500">#SALE-{{ str_pad($editSaleId, 5, '0', STR_PAD_LEFT) }}</span>
                                    @endif
                                </h3>
                                <p class="hidden sm:block text-xs text-slate-500">Perbarui rincian muatan penjualan sampah terpilah dan sinkronkan kas</p>
                            </div>
                            <button @click="showEditModal = false; $wire.closeEditModal()" type="button" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <form wire:submit="updateSale" class="p-6 space-y-6">
                            <!-- Info Transaksi Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-slate-50/75 p-4 rounded-xl border border-slate-200/60">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kampus <span class="text-rose-500">*</span></label>
                                    @if ($isSuperAdmin)
                                        @if (!empty($editBindingInfo['is_bound']))
                                            <div class="flex items-center justify-between text-xs font-semibold text-slate-700 bg-slate-100 border border-slate-200 px-3 py-2 rounded-lg">
                                                <span>{{ $campuses->firstWhere('id', $editCampusId)?->name ?? 'Kampus' }}</span>
                                                <span class="text-[10px] text-amber-700 font-bold bg-amber-100 px-1.5 py-0.5 rounded border border-amber-200">Terkunci</span>
                                            </div>
                                        @else
                                            <select wire:model="editCampusId" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 bg-white">
                                                @foreach ($campuses as $c)
                                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                                @endforeach
                                            </select>
                                        @endif
                                    @else
                                        <div class="flex items-center justify-between text-xs font-semibold text-slate-800 bg-white border border-slate-200 px-3 py-2 rounded-lg">
                                            <span>{{ auth()->user()->campus?->name }}</span>
                                            @if (!empty($editBindingInfo['is_bound']))
                                                <span class="text-[10px] text-amber-700 font-bold bg-amber-100 px-1.5 py-0.5 rounded border border-amber-200">Terkunci</span>
                                            @endif
                                        </div>
                                    @endif
                                    @error('editCampusId') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Mitra Pembeli / Pengepul <span class="text-rose-500">*</span></label>
                                    <select wire:model="editBuyerId" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 bg-white">
                                        @foreach ($buyers as $b)
                                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('editBuyerId') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                                    <input type="date" wire:model="editDate" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 bg-white">
                                    @error('editDate') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Items Matrix -->
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <div>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Rincian Jenis Sampah Terjual</h4>
                                        <p class="text-[11px] text-slate-500">Sesuaikan bobot aktual terjual (kg) dan harga kesepakatan per kg.</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-slate-700">Total Nilai Baru: </span>
                                        <span class="font-mono text-sm font-bold text-emerald-600 whitespace-nowrap">Rp {{ number_format($this->totalEditSaleAmount, 0, ',', '.') }}</span>
                                    </div>
                                </div>

                                @error('editItems')
                                    <div class="p-2.5 mb-3 rounded-lg bg-rose-50 text-rose-700 text-xs border border-rose-200">
                                        {{ $message }}
                                    </div>
                                @enderror

                                @if (empty($editItems))
                                    <div class="p-6 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200 my-2">
                                        <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mx-auto mb-2.5">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                        </div>
                                        <h5 class="text-xs font-bold text-slate-800">Tidak Ada Jenis Sampah Yang Dapat Diedit</h5>
                                    </div>
                                @else
                                    <div class="border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-100">
                                        <div class="hidden sm:grid sm:grid-cols-12 gap-2 bg-slate-50 px-3 py-2 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                                            <div class="col-span-4">Jenis Sampah</div>
                                            <div class="col-span-3 text-right">Berat Terjual (kg)</div>
                                            <div class="col-span-2 text-right">Harga / kg (Rp)</div>
                                            <div class="col-span-3 text-right">Subtotal (Rp)</div>
                                        </div>

                                        @foreach ($editItems as $index => $item)
                                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 px-3 py-2.5 items-center hover:bg-slate-50/50 transition">
                                                <div class="sm:col-span-4">
                                                    <div class="text-xs font-semibold text-slate-800">{{ $item['waste_name'] }}</div>
                                                    <div class="inline-flex items-center gap-1 px-1.5 py-0.5 mt-1 rounded bg-emerald-50 text-[10px] font-semibold text-emerald-800 border border-emerald-200/60" title="Sisa TPS + Terjual di transaksi ini">
                                                        <span>Maks:</span>
                                                        <span class="font-mono">{{ number_format($item['available_stock_kg'], 1, ',', '.') }} kg</span>
                                                    </div>
                                                </div>
                                                <div class="grid grid-cols-2 sm:contents gap-2 items-end">
                                                    <div class="sm:col-span-3">
                                                        <label class="sm:hidden block text-[10px] font-semibold text-slate-500 mb-0.5">Berat (kg)</label>
                                                        <input type="number" step="0.01" min="0" max="{{ $item['available_stock_kg'] }}"
                                                               wire:model="editItems.{{ $index }}.weight_kg" 
                                                               wire:input="updateEditSubtotal({{ $index }})"
                                                               x-on:input="
                                                                   let maxVal = {{ (float) $item['available_stock_kg'] }};
                                                                   let val = parseFloat($el.value);
                                                                   if (!isNaN(val) && val > maxVal) {
                                                                       $el.value = maxVal;
                                                                       $wire.set('editItems.{{ $index }}.weight_kg', maxVal);
                                                                       $wire.updateEditSubtotal({{ $index }});
                                                                       window.dispatchEvent(new CustomEvent('top-alert', {
                                                                           detail: { message: 'Bobot ' + @js($item['waste_name']) + ' disesuaikan ke maksimal (' + maxVal.toLocaleString('id-ID') + ' kg)', type: 'warning' }
                                                                       }));
                                                                   }
                                                               "
                                                               placeholder="0.0" 
                                                               class="w-full text-right font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 py-1.5">
                                                        @error("editItems.{$index}.weight_kg")
                                                            <span class="block text-rose-500 text-[10px] mt-0.5">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                    <div class="sm:col-span-2">
                                                        <label class="sm:hidden block text-[10px] font-semibold text-slate-500 mb-0.5">Harga / kg</label>
                                                        <input type="number" step="any" min="0" 
                                                               wire:model="editItems.{{ $index }}.price_per_kg" 
                                                               wire:input="updateEditSubtotal({{ $index }})"
                                                               class="w-full text-right font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 py-1.5">
                                                    </div>
                                                    <div class="col-span-2 sm:col-span-3 text-right font-mono font-bold text-xs text-slate-800 flex items-center justify-between sm:block">
                                                        <span class="sm:hidden text-[10px] font-sans font-semibold text-slate-500">Subtotal:</span>
                                                        <span>Rp {{ number_format($item['subtotal'] ?? 0, 0, ',', '.') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Total Pendapatan Kredit Preview Card -->
                            <div class="p-4 rounded-xl bg-emerald-50/70 border border-emerald-200/60 flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="text-xs font-bold text-emerald-900">Total Kredit Pemasukan Penjualan:</span>
                                    <p class="text-[11px] text-emerald-700 mt-0.5">Otomatis disinkronkan ke Buku Kas saat disimpan</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="font-mono text-lg font-bold text-emerald-700 whitespace-nowrap">Rp {{ number_format(floatval($this->totalEditSaleAmount), 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <!-- Notes Field -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Transaksi (Opsional)</label>
                                <textarea wire:model="editNotes" rows="2" placeholder="Nomor nota, keterangan pembayaran tunai/transfer, catatan armada pengepul..." class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                                @error('editNotes') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                            </div>

                            <!-- Actions -->
                            <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5 pt-3 border-t border-slate-100">
                                <button type="button" @click="showEditModal = false; $wire.closeEditModal()" class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit" 
                                        wire:loading.attr="disabled"
                                        class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-5 py-2 text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg shadow-sm shadow-emerald-600/20 transition active:scale-95 cursor-pointer disabled:opacity-50">
                                    <span wire:loading.remove wire:target="updateSale">Simpan Perubahan</span>
                                    <span wire:loading wire:target="updateSale">Menyimpan...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            <!-- Modal Konfirmasi Hapus Transaksi (Teleported to Body) -->
            <template x-teleport="body">
                <div x-show="deleteModal"
                     x-cloak
                     style="display: none;"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-6 text-center">
                        <div class="w-12 h-12 rounded-full bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900">Hapus Transaksi Penjualan?</h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            Apakah Anda yakin ingin menghapus penjualan <span class="font-bold text-slate-800">#{{ $confirmDeleteSaleId }}</span> ke <span class="font-bold text-slate-800">{{ $deleteSaleBuyer }}</span> senilai <span class="font-bold text-emerald-700 font-mono">Rp {{ number_format($deleteSaleAmount, 0, ',', '.') }}</span>?
                        </p>
                        
                        <div class="mt-3.5 p-3.5 bg-amber-50/90 border border-amber-200 rounded-xl text-left space-y-1.5">
                            <div class="flex items-center gap-1.5 text-amber-900 text-xs font-bold">
                                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Konsekuensi Penghapusan:</span>
                            </div>
                            <ul class="text-[11px] text-amber-800 space-y-1 list-disc list-inside">
                                <li>Catatan kas masuk pada <span class="font-semibold">Buku Kas & Buku Besar</span> akan otomatis ikut terhapus.</li>
                                <li>Stok sampah sebesar <span class="font-bold font-mono text-emerald-800">{{ number_format($deleteSaleWeight, 1, ',', '.') }} kg</span> akan otomatis <span class="font-semibold text-emerald-800">kembali bertambah</span> di sistem penimbangan.</li>
                            </ul>
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row items-center justify-center gap-2.5 mt-6">
                            <button type="button" @click="deleteModal = false; $wire.cancelDelete()" class="w-full min-h-[40px] inline-flex items-center justify-center py-2 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-300 text-xs font-semibold text-slate-800 transition text-center cursor-pointer">
                                Batal
                            </button>
                            <button type="button" wire:click="deleteSale" class="w-full min-h-[40px] inline-flex items-center justify-center py-2 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm shadow-rose-600/20 transition active:scale-95 cursor-pointer">
                                Ya, Hapus Penjualan
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Modal Detail Transaksi Penjualan (Teleported to Body) -->
            @if ($viewSaleId && $selectedSale)
                <template x-teleport="body">
                    <div class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn"
                         x-data
                         @click.self="$wire.closeViewModal()"
                         @keydown.escape.window="$wire.closeViewModal()">
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
                            <!-- Header Modal Detail -->
                            <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-2 bg-white shrink-0">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-100 text-sky-800">
                                            FAKTUR #SALE-{{ str_pad($selectedSale->id, 5, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <span class="text-xs text-slate-400 font-medium">
                                            {{ $selectedSale->sale_date->translatedFormat('d F Y') }}
                                        </span>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-900 mt-1 truncate">Rincian Transaksi Penjualan</h3>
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
                                        <span class="text-[11px] font-medium text-slate-500">Total Berat Terjual</span>
                                        <div class="font-mono text-base sm:text-xl font-bold text-slate-900 mt-0.5">
                                            {{ number_format($selectedSale->total_weight, 1, ',', '.') }} <span class="text-xs font-sans font-normal text-slate-500">kg</span>
                                        </div>
                                    </div>
                                    <div class="p-3 sm:p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-200/60">
                                        <span class="text-[11px] font-medium text-emerald-700">Total Pendapatan</span>
                                        <div class="font-mono text-base sm:text-xl font-bold text-emerald-700 mt-0.5 whitespace-nowrap">
                                            Rp {{ number_format($selectedSale->total_amount, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Info Pembeli & Lokasi -->
                                <div class="rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden text-xs">
                                    <div class="px-3.5 sm:px-4 py-3 flex items-center justify-between gap-2 bg-slate-50/50">
                                        <span class="text-slate-500 font-medium shrink-0">Kampus Asal</span>
                                        <span class="font-semibold text-slate-800 text-right">{{ $selectedSale->campus->name }}</span>
                                    </div>
                                    <div class="px-3.5 sm:px-4 py-3 flex items-center justify-between gap-2">
                                        <span class="text-slate-500 font-medium shrink-0">Mitra Pembeli</span>
                                        <div class="text-right">
                                            <span class="font-semibold text-slate-800">{{ $selectedSale->buyer->name }}</span>
                                            @if ($selectedSale->buyer->phone)
                                                <span class="text-[11px] text-slate-400 block">{{ $selectedSale->buyer->phone }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="px-3.5 sm:px-4 py-3 flex items-center justify-between gap-2 bg-slate-50/50">
                                        <span class="text-slate-500 font-medium shrink-0">Petugas</span>
                                        <span class="text-slate-700 text-right">{{ $selectedSale->creator?->name ?? 'Sistem' }} ({{ $selectedSale->created_at->format('d/m/Y H:i') }} WIB)</span>
                                    </div>
                                    <div class="px-3.5 sm:px-4 py-3 flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-slate-500 font-medium shrink-0">Status Buku Kas</span>
                                        <span class="inline-flex items-center gap-1 font-semibold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded text-[10px]">
                                            Terkredit Otomatis
                                        </span>
                                    </div>
                                </div>

                                <!-- Tabel Granular Rincian Item Terjual -->
                                <div>
                                    <h4 class="text-xs font-bold text-slate-800 mb-2">Item Sampah Terpilah</h4>
                                    <div class="rounded-xl border border-slate-200 overflow-x-auto">
                                        <table class="w-full min-w-[440px] text-left text-xs">
                                            <thead class="bg-slate-50 text-[10px] uppercase font-bold text-slate-500 border-b border-slate-200">
                                                <tr>
                                                    <th class="py-2.5 px-3">Jenis Sampah</th>
                                                    <th class="py-2.5 px-3 text-right">Berat (kg)</th>
                                                    <th class="py-2.5 px-3 text-right">Harga Satuan</th>
                                                    <th class="py-2.5 px-3 text-right">Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                                                @foreach ($selectedSale->items as $item)
                                                    <tr class="hover:bg-slate-50/50">
                                                        <td class="py-2.5 px-3">
                                                            <div class="font-semibold text-slate-800">{{ $item->wasteType->name }}</div>
                                                            <span class="text-[10px] text-slate-400">{{ $item->wasteType->category }}</span>
                                                        </td>
                                                        <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">
                                                            {{ number_format($item->weight_kg, 1, ',', '.') }} kg
                                                        </td>
                                                        <td class="py-2.5 px-3 text-right font-mono text-slate-600">
                                                            Rp {{ number_format($item->price_per_kg, 0, ',', '.') }}
                                                        </td>
                                                        <td class="py-2.5 px-3 text-right font-mono font-bold text-emerald-600">
                                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot class="bg-slate-50 border-t border-slate-200 font-bold text-xs">
                                                <tr>
                                                    <td class="py-2.5 px-3 text-slate-700">Total Keseluruhan</td>
                                                    <td class="py-2.5 px-3 text-right font-mono text-slate-900">
                                                        {{ number_format($selectedSale->total_weight, 1, ',', '.') }} kg
                                                    </td>
                                                    <td class="py-2.5 px-3"></td>
                                                    <td class="py-2.5 px-3 text-right font-mono text-emerald-600">
                                                        Rp {{ number_format($selectedSale->total_amount, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <!-- Catatan -->
                                @if ($selectedSale->notes)
                                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                        <span class="text-[11px] font-semibold text-slate-600 block mb-1">Catatan Transaksi:</span>
                                        <p class="text-xs text-slate-700 italic">
                                            {{ $selectedSale->notes }}
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <!-- Footer Modal Detail -->
                            <div class="px-4 sm:px-6 py-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-2 bg-slate-50/50 shrink-0">
                                @if ($canCreate)
                                    <div class="grid grid-cols-2 sm:flex items-center gap-2 w-full sm:w-auto">
                                        <button type="button"
                                                @click="$wire.closeViewModal(); showEditModal = true; $wire.openEditModal({{ $selectedSale->id }})"
                                                class="min-h-[40px] inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-amber-200 bg-amber-50 text-xs font-semibold text-amber-700 hover:bg-amber-100 transition cursor-pointer">
                                            Edit
                                        </button>
                                        <button type="button"
                                                @click="$wire.closeViewModal(); deleteModal = true; $wire.confirmDelete({{ $selectedSale->id }})"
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

