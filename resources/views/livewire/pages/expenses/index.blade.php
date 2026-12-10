<div x-data="{ 
    showModal: @entangle('showCreateModal'), 
    showEditModal: @entangle('showEditModal'),
    detailModal: @js(!empty($viewExpenseId)), 
    deleteModal: false 
}" 
@close-modal.window="showModal = false; showEditModal = false; detailModal = false; deleteModal = false"
@open-edit-expense-modal.window="showEditModal = true">

    <!-- Top Header -->
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-3">
            <div class="min-w-0">
                <h2 class="font-bold text-base sm:text-xl text-slate-900 tracking-tight truncate">Pengeluaran Operasional TPS</h2>
                <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Pencatatan biaya upah pilah, konsumsi, karung/plastik, pakan, &amp; peralatan TPS</p>
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-6">
        <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 space-y-4 sm:space-y-5">
            <!-- Filter & Action Toolbar -->
            <div class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-sm flex flex-col xl:flex-row xl:items-center justify-between gap-3">
                <div class="grid grid-cols-1 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3 w-full xl:flex-1">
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

                    <div class="flex flex-col sm:flex-row sm:items-center gap-1 sm:gap-2 w-full sm:flex-1 sm:min-w-[190px]">
                        <label class="text-[11px] sm:text-xs font-medium text-slate-500 shrink-0">Kategori:</label>
                        <select wire:model.live="filterCategoryId" class="w-full sm:flex-1 sm:min-w-[165px] text-xs font-medium border-slate-200 rounded-lg pl-3 pr-10 py-2 sm:py-1.5 bg-slate-50 text-slate-800 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="w-full sm:flex-[1.3]">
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
                <div class="w-full sm:w-auto sm:self-end xl:self-auto shrink-0">
                    <button @click="showModal = true; $wire.openCreateModal()"
                            type="button"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 min-h-[40px] rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm shadow-rose-600/20 transition active:scale-95 cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Catat Pengeluaran</span>
                    </button>
                </div>
                @endif
            </div>

            <!-- KPI Metric Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
                <!-- Total Biaya Operasional -->
                <div class="bg-white rounded-xl border border-slate-200 p-3.5 sm:p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 truncate">Total Pengeluaran</span>
                        <div class="w-7 h-7 rounded-md bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="text-[10px] sm:text-xs text-rose-600 font-bold">Rp</span>
                        <span class="font-mono text-base sm:text-2xl font-bold text-rose-600 truncate">{{ number_format($totalAmount, 0, ',', '.') }}</span>
                    </div>
                    <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Total debet operasional periode ini</p>
                </div>

                <!-- Total Transaksi -->
                <div class="bg-white rounded-xl border border-slate-200 p-3.5 sm:p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 truncate">Transaksi</span>
                        <div class="w-7 h-7 rounded-md bg-slate-50 text-slate-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="font-mono text-base sm:text-2xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($totalCount, 0, ',', '.') }}</span>
                        <span class="text-[11px] sm:text-xs text-slate-500 font-medium">nota</span>
                    </div>
                    <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Bukti pengeluaran terverifikasi</p>
                </div>

                <!-- Rata-rata Biaya -->
                <div class="bg-white rounded-xl border border-slate-200 p-3.5 sm:p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 truncate">Rata-rata</span>
                        <div class="w-7 h-7 rounded-md bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="text-[10px] sm:text-xs text-slate-500 font-bold">Rp</span>
                        <span class="font-mono text-base sm:text-2xl font-bold text-slate-900 truncate">{{ number_format($avgAmount, 0, ',', '.') }}</span>
                    </div>
                    <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Rerata pengeluaran per nota</p>
                </div>

                <!-- Pengeluaran Terbesar -->
                <div class="bg-white rounded-xl border border-slate-200 p-3.5 sm:p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 truncate">Biaya Terbesar</span>
                        <div class="w-7 h-7 rounded-md bg-slate-50 text-slate-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="text-[10px] sm:text-xs text-slate-500 font-bold">Rp</span>
                        <span class="font-mono text-base sm:text-2xl font-bold text-slate-900 truncate">{{ number_format($maxAmount, 0, ',', '.') }}</span>
                    </div>
                    <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Pengeluaran tunggal tertinggi</p>
                </div>
            </div>

            <!-- Table Riwayat Pengeluaran Operasional -->
            <div class="relative bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden" id="expenses-table-container">
                <!-- Independent Table Loading State Indicator -->
                <div wire:loading wire:target="previousPage, nextPage, gotoPage, setPage, filterDateFrom, filterDateTo, filterCategoryId, selectedCampusId, perPage" 
                     class="absolute inset-0 bg-white/70 backdrop-blur-[1px] z-20 flex items-center justify-center transition-all duration-150">
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-900/90 text-white text-xs font-semibold shadow-lg border border-slate-800">
                        <svg class="animate-spin w-4 h-4 text-rose-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Memperbarui data pengeluaran...</span>
                    </div>
                </div>

                <div class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2 min-w-0">
                        <h3 class="font-bold text-sm text-slate-900">Riwayat Pengeluaran</h3>
                        <span class="text-xs text-slate-400">({{ $expenses->total() }} Catatan)</span>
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

                <!-- Mobile Simplified List (md:hidden) -->
                <div class="md:hidden divide-y divide-slate-100">
                    @forelse ($expenses as $e)
                        <div class="px-4 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $e->category->name }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5 truncate">
                                    {{ $e->expense_date->format('d M Y') }}
                                    @if ($isSuperAdmin)
                                        &bull; {{ $e->campus->name }}
                                    @endif
                                </p>
                            </div>
                            <div class="shrink-0 flex items-center gap-2.5">
                                <span class="font-mono text-xs font-bold text-rose-600 whitespace-nowrap">Rp {{ number_format($e->amount, 0, ',', '.') }}</span>
                                <button @click="detailModal = true; $wire.viewExpense({{ $e->id }})"
                                        type="button"
                                        aria-label="Lihat rincian pengeluaran"
                                        class="w-10 h-10 inline-flex items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 px-4 text-center text-xs text-slate-400">
                            Belum ada catatan pengeluaran operasional untuk filter yang dipilih.
                        </div>
                    @endforelse
                </div>

                <div class="hidden md:block overflow-x-auto overflow-y-auto max-h-[540px] sidebar-scroll">
                    <table class="w-full min-w-[760px] text-left text-xs text-slate-600 table-fixed border-collapse">
                        <thead class="sticky top-0 z-10 bg-slate-50/95 backdrop-blur-[2px] shadow-xs border-b border-slate-200 uppercase text-[10px] font-bold text-slate-500 tracking-wider">
                            <tr>
                                <th class="py-3 px-3 w-[14%]">Tanggal</th>
                                <th class="py-3 px-3 w-[15%]">Kampus</th>
                                <th class="py-3 px-3 w-[15%]">Kategori Biaya</th>
                                <th class="py-3 px-3 w-[23%]">Keterangan</th>
                                <th class="py-3 px-3 text-right w-[13%]">Nominal</th>
                                <th class="py-3 px-3 w-[10%]">Petugas</th>
                                <th class="py-3 px-2 text-center w-[10%]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse ($expenses as $e)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-2.5 px-3">
                                        <div class="font-semibold text-slate-800 truncate">{{ $e->expense_date->format('d M Y') }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $e->created_at->format('H:i') }} WIB</div>
                                    </td>
                                    <td class="py-2.5 px-3 truncate">
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-700 truncate max-w-full" title="{{ $e->campus->name }}">
                                            {{ $e->campus->name }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 truncate">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200 truncate max-w-full">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span>
                                            <span class="truncate" title="{{ $e->category->name }}">{{ Str::words($e->category->name, 2, '') }}</span>
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 truncate text-slate-700" title="{{ $e->description }}">
                                        <span class="truncate block">{{ $e->description }}</span>
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-mono font-bold text-rose-600 text-sm whitespace-nowrap">
                                        Rp {{ number_format($e->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="py-2.5 px-3 text-slate-500 text-[11px] truncate" title="{{ $e->creator?->name ?? 'Sistem' }}">
                                        <span class="truncate block">{{ $e->creator?->name ?? 'Sistem' }}</span>
                                    </td>
                                    <td class="py-2.5 px-2 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <!-- Detail Eye Action Button -->
                                            <button @click="detailModal = true; $wire.viewExpense({{ $e->id }})"
                                                    type="button"
                                                    title="Lihat Rincian Pengeluaran"
                                                    class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>
                                            @if ($canCreate)
                                            <!-- Edit Action Button -->
                                            <button @click="showEditModal = true; $wire.openEditModal({{ $e->id }})"
                                                    type="button"
                                                    title="Edit Pengeluaran"
                                                    class="p-1.5 text-slate-400 hover:text-amber-600 rounded-lg hover:bg-amber-50 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <!-- Delete Action Button -->
                                            <button @click="deleteModal = true; $wire.confirmDelete({{ $e->id }})"
                                                    type="button"
                                                    title="Hapus Pengeluaran"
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
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span>Belum ada catatan pengeluaran operasional untuk filter yang dipilih.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/30">
                    {{ $expenses->links(data: ['scrollTo' => false]) }}
                </div>
            </div>

            <!-- Modal Form Catat Pengeluaran (Teleported to Body for 100% Full Viewport Backdrop) -->
            <template x-teleport="body">
                <div x-show="showModal"
                     x-cloak
                     style="display: none;"
                     class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-fadeIn">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Catat Pengeluaran Operasional</h3>
                                <p class="hidden sm:block text-xs text-slate-500">Input nota biaya non-angkut (otomatis debet kas)</p>
                            </div>
                            <button @click="showModal = false; $wire.closeCreateModal()" type="button" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <form wire:submit="saveExpense" class="p-6 space-y-4">
                            <!-- Unit Kampus -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Unit Kampus <span class="text-rose-500">*</span></label>
                                @if ($isSuperAdmin)
                                    <select wire:model="formCampusId" class="w-full text-xs border-slate-200 rounded-lg pl-3 pr-10 py-2 bg-slate-50 text-slate-800 focus:ring-1 focus:ring-rose-500 focus:border-rose-500">
                                        @foreach ($campuses as $campus)
                                            <option value="{{ $campus->id }}">{{ $campus->name }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" disabled value="{{ auth()->user()->campus?->name ?? 'Kampus Umum' }}" class="w-full text-xs border-slate-200 rounded-lg px-3 py-2 bg-slate-100 text-slate-500 cursor-not-allowed">
                                @endif
                                @error('formCampusId') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Kategori Pengeluaran -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Biaya Operasional <span class="text-rose-500">*</span></label>
                                <select wire:model="formCategoryId" class="w-full text-xs border-slate-200 rounded-lg pl-3 pr-10 py-2 bg-slate-50 text-slate-800 focus:ring-1 focus:ring-rose-500 focus:border-rose-500">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('formCategoryId') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Tanggal Pengeluaran -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi / Nota <span class="text-rose-500">*</span></label>
                                <input type="date" wire:model="formDate" class="w-full text-xs border-slate-200 rounded-lg px-3 py-2 bg-slate-50 text-slate-800 focus:ring-1 focus:ring-rose-500 focus:border-rose-500">
                                @error('formDate') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Nominal Biaya (Rp) -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Biaya (Rp) <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-bold text-slate-400">Rp</span>
                                    <input type="number" step="any" min="0" max="1000000000" wire:model="formAmount" placeholder="Contoh: 150000" class="w-full text-xs font-mono font-bold border-slate-200 rounded-lg pl-9 pr-3 py-2 bg-slate-50 text-slate-900 focus:ring-1 focus:ring-rose-500 focus:border-rose-500">
                                </div>
                                <span class="text-[10px] text-slate-400 mt-1 block">Nominal ini otomatis dicatat sebagai Debet (D) di Buku Kas.</span>
                                @error('formAmount') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Keterangan / Uraian -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Rincian Pengeluaran <span class="text-rose-500">*</span></label>
                                <textarea wire:model="formDescription" rows="3" placeholder="Uraikan peruntukan biaya (misal: Pembelian 30 karung bagor 50kg, snack lembur pilah, dll.)" class="w-full text-xs border-slate-200 rounded-lg px-3 py-2 bg-slate-50 text-slate-800 focus:ring-1 focus:ring-rose-500 focus:border-rose-500"></textarea>
                                @error('formDescription') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                                <button @click="showModal = false; $wire.closeCreateModal()" type="button" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit" wire:loading.attr="disabled" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition active:scale-95 cursor-pointer disabled:opacity-50">
                                    <span wire:loading.remove wire:target="saveExpense">Simpan & Debet Kas</span>
                                    <span wire:loading wire:target="saveExpense">Menyimpan...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            <!-- Modal Form Edit Pengeluaran (Teleported to Body for 100% Full Viewport Backdrop) -->
            <template x-teleport="body">
                <div x-show="showEditModal"
                     x-cloak
                     style="display: none;"
                     class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-fadeIn">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">
                                    Edit Pengeluaran Operasional
                                    @if ($editExpenseId)
                                        <span class="text-xs font-mono font-normal text-slate-500">#EXP-{{ str_pad($editExpenseId, 5, '0', STR_PAD_LEFT) }}</span>
                                    @endif
                                </h3>
                                <p class="hidden sm:block text-xs text-slate-500">Perbarui nota biaya operasional dan sinkronkan kas</p>
                            </div>
                            <button @click="showEditModal = false; $wire.closeEditModal()" type="button" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <form wire:submit="updateExpense" class="p-6 space-y-4">
                            <!-- Unit Kampus -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Unit Kampus <span class="text-rose-500">*</span></label>
                                @if ($isSuperAdmin)
                                    @if (!empty($editBindingInfo['is_bound']))
                                        <div class="flex items-center justify-between text-xs font-semibold text-slate-700 bg-slate-100 border border-slate-200 px-3 py-2 rounded-lg">
                                            <span>{{ $campuses->firstWhere('id', $editCampusId)?->name ?? 'Kampus' }}</span>
                                            <span class="text-[10px] text-amber-700 font-bold bg-amber-100 px-1.5 py-0.5 rounded border border-amber-200">Terkunci</span>
                                        </div>
                                    @else
                                        <select wire:model="editCampusId" class="w-full text-xs border-slate-200 rounded-lg pl-3 pr-10 py-2 bg-slate-50 text-slate-800 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                                            @foreach ($campuses as $campus)
                                                <option value="{{ $campus->id }}">{{ $campus->name }}</option>
                                            @endforeach
                                        </select>
                                    @endif
                                @else
                                    <div class="flex items-center justify-between text-xs font-semibold text-slate-800 bg-slate-100 border border-slate-200 px-3 py-2 rounded-lg">
                                        <span>{{ auth()->user()->campus?->name ?? 'Kampus Umum' }}</span>
                                        @if (!empty($editBindingInfo['is_bound']))
                                            <span class="text-[10px] text-amber-700 font-bold bg-amber-100 px-1.5 py-0.5 rounded border border-amber-200">Terkunci</span>
                                        @endif
                                    </div>
                                @endif
                                @error('editCampusId') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Kategori Pengeluaran -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Biaya Operasional <span class="text-rose-500">*</span></label>
                                <select wire:model="editCategoryId" class="w-full text-xs border-slate-200 rounded-lg pl-3 pr-10 py-2 bg-slate-50 text-slate-800 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                                @error('editCategoryId') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Tanggal Pengeluaran -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Transaksi / Nota <span class="text-rose-500">*</span></label>
                                <input type="date" wire:model="editDate" class="w-full text-xs border-slate-200 rounded-lg px-3 py-2 bg-slate-50 text-slate-800 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                                @error('editDate') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Nominal Biaya (Rp) -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nominal Biaya (Rp) <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-bold text-slate-400">Rp</span>
                                    <input type="number" step="any" min="0" max="1000000000" wire:model="editAmount" placeholder="Contoh: 150000" class="w-full text-xs font-mono font-bold border-slate-200 rounded-lg pl-9 pr-3 py-2 bg-slate-50 text-slate-900 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                                </div>
                                <span class="text-[10px] text-slate-400 mt-1 block">Otomatis disinkronkan ke Jurnal Debet (D) di Buku Kas saat disimpan.</span>
                                @error('editAmount') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <!-- Keterangan / Uraian -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Keterangan / Rincian Pengeluaran <span class="text-rose-500">*</span></label>
                                <textarea wire:model="editDescription" rows="3" placeholder="Uraikan peruntukan biaya..." class="w-full text-xs border-slate-200 rounded-lg px-3 py-2 bg-slate-50 text-slate-800 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                                @error('editDescription') <span class="text-[11px] text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                                <button @click="showEditModal = false; $wire.closeEditModal()" type="button" class="px-4 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit" 
                                        class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition active:scale-95 cursor-pointer"
                                        style="background-color: #059669; color: #ffffff;">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            <!-- Modal Detail Pengeluaran (Teleported to Body for 100% Full Viewport Backdrop) -->
            <template x-teleport="body">
                <div x-show="detailModal"
                     x-cloak
                     style="display: none;"
                     @click.self="detailModal = false; $wire.closeViewModal()"
                     @keydown.escape.window="if (detailModal) { detailModal = false; $wire.closeViewModal(); }"
                     class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-sm animate-fadeIn">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden">
                        <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-2 bg-slate-50/50 shrink-0">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500 shrink-0"></span>
                                <h3 class="text-sm font-bold text-slate-900 truncate">Rincian Pengeluaran Operasional</h3>
                            </div>
                            <button @click="detailModal = false; $wire.closeViewModal()" type="button" aria-label="Tutup" class="min-w-[36px] min-h-[36px] inline-flex items-center justify-center text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="p-4 sm:p-6 space-y-4 overflow-y-auto flex-1">
                            @if ($detailedExpense)
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                                    <div>
                                        <span class="text-[11px] text-slate-400 block">Unit Kampus</span>
                                        <span class="font-bold text-slate-900">{{ $detailedExpense->campus->name }}</span>
                                    </div>
                                    <div>
                                        <span class="text-[11px] text-slate-400 block">Tanggal Transaksi</span>
                                        <span class="font-bold text-slate-900">{{ $detailedExpense->expense_date->format('d F Y') }}</span>
                                    </div>
                                    <div>
                                        <span class="text-[11px] text-slate-400 block">Kategori Pengeluaran</span>
                                        <span class="font-semibold text-rose-700">{{ $detailedExpense->category->name }}</span>
                                    </div>
                                    <div>
                                        <span class="text-[11px] text-slate-400 block">Petugas Pencatat</span>
                                        <span class="font-semibold text-slate-800">{{ $detailedExpense->creator?->name ?? 'Sistem' }}</span>
                                    </div>
                                </div>

                                <div class="p-3.5 rounded-xl border border-rose-100 bg-rose-50/30">
                                    <span class="text-[11px] text-rose-500 uppercase font-semibold tracking-wider block mb-1">Nominal Biaya</span>
                                    <div class="text-xl sm:text-2xl font-mono font-bold text-rose-600">
                                        Rp {{ number_format($detailedExpense->amount, 0, ',', '.') }}
                                    </div>
                                    <span class="text-[11px] text-slate-400 mt-1 block">Tercatat sebagai Debet (D) di Buku Kas</span>
                                </div>

                                <div>
                                    <span class="text-xs font-bold text-slate-700 block mb-1">Uraian / Keterangan</span>
                                    <p class="text-xs text-slate-600 bg-slate-50 p-3 rounded-lg border border-slate-200/80 leading-relaxed">
                                        {{ $detailedExpense->description }}
                                    </p>
                                </div>
                            @else
                                <div class="py-8 text-center text-slate-400 text-xs">
                                    Memuat detail pengeluaran...
                                </div>
                            @endif
                        </div>

                        <div class="px-4 sm:px-6 py-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-2 bg-slate-50/50 shrink-0">
                            @if ($canCreate && $detailedExpense)
                                <div class="grid grid-cols-2 sm:flex items-center gap-2 w-full sm:w-auto">
                                    <button type="button"
                                            @click="detailModal = false; $wire.closeViewModal(); showEditModal = true; $wire.openEditModal({{ $detailedExpense->id }})"
                                            class="min-h-[40px] inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-amber-200 bg-amber-50 text-xs font-semibold text-amber-700 hover:bg-amber-100 transition cursor-pointer">
                                        Edit
                                    </button>
                                    <button type="button"
                                            @click="detailModal = false; $wire.closeViewModal(); deleteModal = true; $wire.confirmDelete({{ $detailedExpense->id }})"
                                            class="min-h-[40px] inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-rose-200 bg-rose-50 text-xs font-semibold text-rose-700 hover:bg-rose-100 transition cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            @endif
                            <button @click="detailModal = false; $wire.closeViewModal()" type="button" class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition cursor-pointer sm:ml-auto">
                                Tutup Rincian
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Modal Konfirmasi Hapus (Teleported to Body for 100% Full Viewport Backdrop) -->
            <template x-teleport="body">
                <div x-show="deleteModal"
                     x-cloak
                     style="display: none;"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-fadeIn">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-6 text-center">
                        @if ($deleteBindingInfo && $deleteBindingInfo['is_bound'])
                            <div class="w-12 h-12 rounded-full bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-slate-900">Data Tidak Dapat Dihapus</h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                Catatan pengeluaran operasional ini tidak dapat dihapus karena masih terikat dengan data pada fitur lain:
                            </p>
                            <div class="mt-3.5 p-3 bg-amber-50/80 border border-amber-200 rounded-xl text-left">
                                <p class="text-[11px] font-semibold text-amber-900 mb-2">Terikat dengan fitur:</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($deleteBindingInfo['features'] ?? $deleteBindingInfo['reasons'] ?? ['Buku Kas Keuangan'] as $feature)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-100 text-amber-900 border border-amber-300/60">
                                            {{ $feature }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="flex flex-col-reverse sm:flex-row items-center justify-center gap-2.5 mt-6">
                                <button type="button" @click="deleteModal = false; $wire.cancelDelete()" class="w-full min-h-[40px] inline-flex items-center justify-center py-2 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-300 text-xs font-semibold text-slate-800 transition text-center cursor-pointer">
                                    Tutup
                                </button>
                                @php
                                    $targetUrl = $deleteBindingInfo['primary_url'] ?? route('finance', ['view' => $deleteBindingInfo['financial_transaction']?->id]);
                                @endphp
                                <a href="{{ $targetUrl }}" 
                                   class="w-full min-h-[40px] inline-flex items-center justify-center py-2 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm shadow-emerald-600/20 transition active:scale-95 text-center cursor-pointer">
                                    <span>Lihat Jurnal Kas</span>
                                </a>
                            </div>
                        @else
                            <div class="w-12 h-12 rounded-full bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-slate-900">Hapus Catatan Pengeluaran?</h3>
                            <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                                Apakah Anda yakin ingin menghapus catatan pengeluaran ini? Data yang dihapus tidak dapat dipulihkan.
                            </p>
                            <div class="flex flex-col-reverse sm:flex-row items-center justify-center gap-2.5 mt-6">
                                <button type="button" @click="deleteModal = false; $wire.cancelDelete()" class="w-full min-h-[40px] inline-flex items-center justify-center py-2 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-300 text-xs font-semibold text-slate-800 transition text-center cursor-pointer">
                                    Batal
                                </button>
                                <button type="button" wire:click="deleteExpense" class="w-full min-h-[40px] inline-flex items-center justify-center py-2 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm shadow-rose-600/20 transition active:scale-95 cursor-pointer">
                                    Ya, Hapus Pengeluaran
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

