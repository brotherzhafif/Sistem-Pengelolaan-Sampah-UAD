<div x-data="{
    showModal: false,
    showEditModal: @entangle('showEditModal'),
    deleteModal: false
}"
@close-modal.window="showModal = false; showEditModal = false; deleteModal = false"
@open-processing-modal.window="showModal = true">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-3">
            <div class="min-w-0">
                <h2 class="font-bold text-base sm:text-xl text-slate-900 tracking-tight truncate">Pengolahan Sampah Organik</h2>
                <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Pencatatan bahan sampah organik awal, jenis hasil olahan, dan berat setelah diolah</p>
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
                            <span>Catat Pengolahan Organik</span>
                        </button>
                    </div>
                @endif
            </div>

            <!-- 3 Metric Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-4">
                <div class="bg-white border border-slate-200 rounded-xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 truncate">Berat Awal</span>
                        <div class="w-7 h-7 rounded-md bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="font-mono text-lg sm:text-2xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($totalsFiltered['total_input_kg'] ?? 0, 1, ',', '.') }}</span>
                        <span class="text-[11px] sm:text-xs text-slate-500 font-medium">kg</span>
                    </div>
                    <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Total bahan organik sebelum diolah</p>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-teal-500"></div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 truncate">Total Hasil Olah</span>
                        <div class="w-7 h-7 rounded-md bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="font-mono text-lg sm:text-2xl font-bold text-teal-700 whitespace-nowrap">{{ number_format($totalsFiltered['total_output_kg'] ?? 0, 1, ',', '.') }}</span>
                        <span class="text-[11px] sm:text-xs text-slate-500 font-medium">kg</span>
                    </div>
                    <div class="hidden sm:flex mt-2 flex-wrap gap-1.5">
                        @forelse ($totalsFiltered['by_category'] ?? [] as $catStat)
                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-teal-50 border border-teal-200/70 text-[10px] font-semibold text-teal-800">
                                <span>{{ $catStat['category_name'] }}:</span>
                                <span class="font-mono">{{ number_format($catStat['total_output_kg'], 1, ',', '.') }} kg</span>
                            </span>
                        @empty
                            <span class="text-[11px] text-slate-400">Belum ada hasil olahan tercatat</span>
                        @endforelse
                    </div>
                </div>

                <div class="col-span-2 sm:col-span-1 bg-white border border-slate-200 rounded-xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-slate-500"></div>
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-[10px] sm:text-[11px] font-semibold uppercase tracking-wider text-slate-500 block truncate">Stok Organik TPS</span>
                            <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Siap diolah dari penimbangan</p>
                        </div>
                        <div class="w-7 h-7 rounded-md bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-3 flex items-baseline gap-1 min-w-0">
                        <span class="font-mono text-lg sm:text-2xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($stockSummary['organic_stock_kg'] ?? 0, 1, ',', '.') }}</span>
                        <span class="text-[11px] sm:text-xs text-slate-500 font-medium">kg</span>
                    </div>
                    <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Sisa sampah organik belum diolah</p>
                </div>
            </div>

            <!-- Table Riwayat Pengolahan Organik -->
            <div class="relative bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden" id="processing-table-container">
                <div wire:loading wire:target="previousPage, nextPage, gotoPage, setPage, filterDateFrom, filterDateTo, selectedCampusId, perPage"
                     class="absolute inset-0 bg-white/70 backdrop-blur-[1px] z-20 flex items-center justify-center transition-all duration-150">
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-900/90 text-white text-xs font-semibold shadow-lg border border-slate-800">
                        <svg class="animate-spin w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Memperbarui riwayat pengolahan...</span>
                    </div>
                </div>

                <div class="px-4 sm:px-5 py-3.5 sm:py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2 min-w-0">
                        <h3 class="font-bold text-sm text-slate-900">Riwayat Pengolahan Organik</h3>
                        <span class="text-xs text-slate-400">({{ $processings->total() }} Log)</span>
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
                    @forelse ($processings as $proc)
                        <div class="px-4 py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $proc->outputCategory?->name ?? ($proc->method ?: 'Produk Olah') }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5 truncate">
                                    {{ $proc->process_date->format('d M Y') }}
                                    @if ($isSuperAdmin)
                                        &bull; {{ $proc->campus->name }}
                                    @endif
                                </p>
                            </div>
                            <div class="shrink-0 flex items-center gap-2.5">
                                <div class="text-right whitespace-nowrap">
                                    <span class="font-mono text-xs font-bold text-teal-700 block">{{ number_format($proc->output_weight_kg, 1, ',', '.') }} kg</span>
                                    <span class="font-mono text-[10px] text-slate-400 block">Awal {{ number_format($proc->input_weight_kg, 1, ',', '.') }} kg</span>
                                </div>
                                <button wire:click="viewProcessing({{ $proc->id }})"
                                        type="button"
                                        aria-label="Lihat detail pengolahan"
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
                            Belum ada pencatatan pengolahan sampah organik untuk filter yang dipilih.
                        </div>
                    @endforelse
                </div>

                <div class="hidden md:block overflow-x-auto overflow-y-auto max-h-[540px] sidebar-scroll">
                    <table class="w-full text-left text-xs text-slate-600 table-fixed border-collapse min-w-[760px]">
                        <thead class="sticky top-0 z-10 bg-slate-50/95 backdrop-blur-[2px] shadow-xs border-b border-slate-200 uppercase text-[10px] font-bold text-slate-500 tracking-wider">
                            <tr>
                                <th class="py-3 px-3 w-[13%]">Tanggal</th>
                                <th class="py-3 px-3 w-[16%]">Kampus</th>
                                <th class="py-3 px-3 w-[25%]">Apa yang Diolah</th>
                                <th class="py-3 px-3 text-right w-[12%]">Berat Awal</th>
                                <th class="py-3 px-3 w-[12%]">Jadi Apa</th>
                                <th class="py-3 px-3 text-right w-[12%]">Berat Hasil</th>
                                <th class="py-3 px-2 text-center w-[10%]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse ($processings as $proc)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-2.5 px-3">
                                        <div class="font-semibold text-slate-800 truncate">{{ $proc->process_date->format('d M Y') }}</div>
                                        <div class="text-[10px] text-slate-400 truncate">{{ $proc->creator?->name ?? 'Sistem' }}</div>
                                    </td>
                                    <td class="py-2.5 px-3 truncate">
                                        <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700 truncate max-w-full" title="{{ $proc->campus->name }}">
                                            {{ $proc->campus->name }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <div class="flex flex-wrap gap-1">
                                            @foreach ($proc->items as $item)
                                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-emerald-50 text-emerald-800 border border-emerald-200/70">
                                                    <span class="truncate max-w-[115px]" title="{{ $item->wasteType?->name }}">{{ $item->wasteType?->name ?? 'Organik' }}</span>
                                                    <span class="font-mono font-bold">{{ number_format($item->weight_kg, 1, ',', '.') }}</span>
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900 whitespace-nowrap">
                                        {{ number_format($proc->input_weight_kg, 1, ',', '.') }} <span class="text-xs font-sans font-normal text-slate-500">kg</span>
                                    </td>
                                    <td class="py-2.5 px-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-teal-50 text-teal-800 border border-teal-200/70 text-[11px] font-semibold">
                                            {{ $proc->outputCategory?->name ?? ($proc->method ?: 'Produk Olah') }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 px-3 text-right font-mono font-bold text-teal-700 whitespace-nowrap">
                                        {{ number_format($proc->output_weight_kg, 1, ',', '.') }} <span class="text-xs font-sans font-normal text-slate-500">kg</span>
                                    </td>
                                    <td class="py-2.5 px-2 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <button wire:click="viewProcessing({{ $proc->id }})"
                                                    type="button"
                                                    title="Lihat Rincian Pengolahan"
                                                    aria-label="Lihat Rincian Pengolahan"
                                                    class="p-1.5 text-slate-400 hover:text-emerald-600 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>
                                            @if ($canCreate)
                                                <button wire:click="openEditModal({{ $proc->id }})"
                                                        type="button"
                                                        title="Edit Pengolahan Organik"
                                                        aria-label="Edit Pengolahan Organik"
                                                        class="p-1.5 text-slate-400 hover:text-amber-600 rounded-lg hover:bg-amber-50 transition cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                                <button @click="deleteModal = true; $wire.confirmDelete({{ $proc->id }})"
                                                        type="button"
                                                        title="Hapus Catatan Pengolahan"
                                                        aria-label="Hapus Catatan Pengolahan"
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
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                        <span>Belum ada pencatatan pengolahan sampah organik untuk filter yang dipilih.</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/30">
                    {{ $processings->links(data: ['scrollTo' => false]) }}
                </div>
            </div>

            <!-- Modal Create Pengolahan Organik -->
            <template x-teleport="body">
                <div x-show="showModal"
                     x-cloak
                     style="display: none;"
                     @keydown.escape.window="if (showModal) { showModal = false; $wire.closeCreateModal(); }"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn">
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Catat Pengolahan Sampah Organik</h3>
                                <p class="hidden sm:block text-xs text-slate-500">Pilih sampah organik beserta berat awal, lalu tentukan jadi apa dan berat hasilnya</p>
                            </div>
                            <button @click="showModal = false; $wire.closeCreateModal()" type="button" aria-label="Tutup modal" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <form wire:submit="saveProcessing" class="p-6 space-y-5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50/75 p-4 rounded-xl border border-slate-200/60">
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
                                    @error('campus_id') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pengolahan <span class="text-rose-500">*</span></label>
                                    <input type="date" wire:model="formDate" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 bg-white">
                                    @error('process_date') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Input: Apa yang Diolah & Berapa Kilo Awalnya -->
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <div>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Apa yang Diolah &amp; Berat Awal (kg) <span class="text-rose-500">*</span></h4>
                                        <p class="text-[11px] text-slate-500">Isi jumlah kilogram sampah organik sebelum diolah.</p>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xs font-bold text-slate-700">Total Berat Awal: </span>
                                        <span class="font-mono text-sm font-bold text-emerald-700">{{ number_format($this->totalInputWeight, 1, ',', '.') }} kg</span>
                                    </div>
                                </div>

                                @error('processingItems')
                                    <div class="p-2.5 mb-3 rounded-lg bg-rose-50 text-rose-700 text-xs border border-rose-200">{{ $message }}</div>
                                @enderror

                                @if (empty($processingItems))
                                    <div class="p-5 text-center bg-slate-50 rounded-xl border border-dashed border-slate-200">
                                        <h5 class="text-xs font-bold text-slate-800">Belum Ada Stok Sampah Organik di TPS</h5>
                                        <p class="text-[11px] text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                                            Silakan catat penimbangan sampah kategori Organik terlebih dahulu pada menu Penimbangan.
                                        </p>
                                    </div>
                                @else
                                    <div class="border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-100">
                                        @foreach ($processingItems as $index => $item)
                                            <div class="p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/50 transition">
                                                <div>
                                                    <div class="text-xs font-semibold text-slate-800">{{ $item['waste_name'] }}</div>
                                                    <div class="inline-flex items-center gap-1 px-1.5 py-0.5 mt-1 rounded bg-emerald-50 text-[10px] font-semibold text-emerald-800 border border-emerald-200/60">
                                                        <span>Stok TPS:</span>
                                                        <span class="font-mono">{{ number_format($item['available_stock_kg'], 1, ',', '.') }} kg</span>
                                                    </div>
                                                </div>
                                                <div class="w-full sm:w-44">
                                                    <input type="number" step="0.01" min="0" max="{{ $item['available_stock_kg'] }}"
                                                           wire:model="processingItems.{{ $index }}.weight_kg"
                                                           wire:input="updateItemWeight({{ $index }})"
                                                           x-on:input="
                                                               let maxVal = {{ (float) $item['available_stock_kg'] }};
                                                               let val = parseFloat($el.value);
                                                               if (!isNaN(val) && val > maxVal) {
                                                                   $el.value = maxVal;
                                                                   $wire.set('processingItems.{{ $index }}.weight_kg', maxVal);
                                                                   $wire.updateItemWeight({{ $index }});
                                                                   window.dispatchEvent(new CustomEvent('top-alert', {
                                                                       detail: { message: 'Bobot ' + @js($item['waste_name']) + ' disesuaikan ke sisa stok (' + maxVal.toLocaleString('id-ID') + ' kg)', type: 'warning', title: 'Batas Stok Organik' }
                                                                   }));
                                                               }
                                                           "
                                                           placeholder="0.0 kg"
                                                           class="w-full text-right font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 py-2">
                                                    @error("processingItems.{$index}.weight_kg")
                                                        <span class="block text-rose-500 text-[10px] mt-0.5">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Output: Jadi Apa & Berapa Kilo Setelah Diolah -->
                            <div class="p-4 rounded-xl bg-teal-50/60 border border-teal-200/70 space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <h4 class="text-xs font-bold uppercase tracking-wider text-teal-900">Hasil Pengolahan Organik <span class="text-rose-500">*</span></h4>
                                        <p class="text-[11px] text-teal-700">Pilih produk hasil olah dari Master Data dan masukkan berat setelah diolah.</p>
                                    </div>
                                    <a href="{{ route('master-data') }}" class="text-[11px] font-semibold text-teal-800 hover:underline">Kelola di Master Data</a>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Diolah Jadi Apa <span class="text-rose-500">*</span></label>
                                        <select wire:model="formOutputCategoryId" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-teal-500 focus:border-teal-500 bg-white">
                                            <option value="">-- Pilih Hasil Olah --</option>
                                            @foreach ($outputCategories as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('organic_output_category_id') <span class="text-rose-500 text-[10px] block mt-0.5">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Berat Setelah Diolah (kg) <span class="text-rose-500">*</span></label>
                                        <input type="number" step="0.01" min="0.01" wire:model="formOutputWeightKg" placeholder="0.0" class="w-full font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-teal-500 focus:border-teal-500 bg-white">
                                        @error('output_weight_kg') <span class="text-rose-500 text-[10px] block mt-0.5">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan (Opsional)</label>
                                <textarea wire:model="formNotes" rows="2" placeholder="Keterangan tambahan lokasi atau proses pengolahan..." class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                                @error('notes') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                                <button @click="showModal = false; $wire.closeCreateModal()" type="button" class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit" wire:loading.attr="disabled" class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition active:scale-95 cursor-pointer disabled:opacity-50">
                                    <span wire:loading.remove wire:target="saveProcessing">Simpan Pengolahan</span>
                                    <span wire:loading wire:target="saveProcessing">Menyimpan...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            <!-- Modal Edit Pengolahan Organik -->
            <template x-teleport="body">
                <div x-show="showEditModal"
                     x-cloak
                     style="display: none;"
                     @keydown.escape.window="if (showEditModal) { showEditModal = false; $wire.closeEditModal(); }"
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn">
                    <div @click.away="showEditModal = false; $wire.closeEditModal()"
                         class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto animate-scaleUp">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
                            <div>
                                <h3 class="font-bold text-base text-slate-800">Edit Pengolahan Sampah Organik</h3>
                                <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Sesuaikan bahan organik awal, kategori hasil olah, dan berat hasilnya</p>
                            </div>
                            <button @click="showEditModal = false; $wire.closeEditModal()" type="button" aria-label="Tutup modal edit" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>

                        <form wire:submit="updateProcessing" class="p-6 space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pengolahan <span class="text-rose-500">*</span></label>
                                <input type="date" wire:model="editDate" class="w-full text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500">
                                @error('process_date') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Bahan Organik &amp; Berat Awal</h4>
                                    <span class="font-mono text-xs font-bold text-emerald-700">Total Awal: {{ number_format($this->editTotalInputWeight, 1, ',', '.') }} kg</span>
                                </div>
                                @error('editItems')
                                    <div class="p-2 mb-2 rounded-lg bg-rose-50 text-rose-700 text-xs border border-rose-200">{{ $message }}</div>
                                @enderror
                                <div class="border border-slate-200 rounded-xl overflow-hidden divide-y divide-slate-100">
                                    @foreach ($editItems as $index => $item)
                                        <div class="p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                            <div>
                                                <div class="text-xs font-semibold text-slate-800">{{ $item['waste_name'] }}</div>
                                                <div class="text-[10px] text-slate-500 mt-0.5">
                                                    Maks: <strong class="font-mono text-slate-700">{{ number_format($item['max_allowable_kg'], 1, ',', '.') }} kg</strong>
                                                </div>
                                            </div>
                                            <div class="w-full sm:w-44">
                                                <input type="number" step="0.01" min="0" max="{{ $item['max_allowable_kg'] }}"
                                                       wire:model.live.debounce.250ms="editItems.{{ $index }}.weight_kg"
                                                       class="w-full text-right font-mono text-xs rounded-lg border-slate-300 focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 py-2">
                                                @error("editItems.{$index}.weight_kg")
                                                    <span class="block text-rose-500 text-[10px] mt-0.5">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="p-4 rounded-xl bg-teal-50/60 border border-teal-200/70 space-y-3">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Diolah Jadi Apa <span class="text-rose-500">*</span></label>
                                        <select wire:model="editOutputCategoryId" class="w-full text-xs rounded-lg border-slate-300 bg-white">
                                            @foreach ($allOutputCategories as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->name }}{{ $cat->is_active ? '' : ' (Nonaktif)' }}</option>
                                            @endforeach
                                        </select>
                                        @error('organic_output_category_id') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-1">Berat Setelah Diolah (kg) <span class="text-rose-500">*</span></label>
                                        <input type="number" step="0.01" min="0.01" wire:model="editOutputWeightKg" class="w-full font-mono text-xs rounded-lg border-slate-300 bg-white">
                                        @error('output_weight_kg') <span class="text-rose-500 text-[10px]">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Tambahan</label>
                                <textarea wire:model="editNotes" rows="2" class="w-full text-xs rounded-lg border-slate-300"></textarea>
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
                                <button @click="showEditModal = false; $wire.closeEditModal()" type="button" class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                                    Batal
                                </button>
                                <button type="submit" wire:loading.attr="disabled" class="w-full sm:w-auto min-h-[40px] inline-flex items-center justify-center px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </template>

            <!-- Modal Konfirmasi Hapus -->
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
                        <h3 class="text-base font-bold text-slate-900">Hapus Catatan Pengolahan?</h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            Data pengolahan #{{ $confirmDeleteId }} tanggal {{ $deleteDateLabel }} (<span class="font-mono font-bold text-slate-900">{{ number_format($deleteInputWeight, 1, ',', '.') }} kg</span> menjadi <span class="font-semibold">{{ $deleteOutputLabel }}</span> {{ number_format($deleteOutputWeight, 1, ',', '.') }} kg) akan dihapus dan stok organik awal dikembalikan ke TPS.
                        </p>
                        <div class="flex flex-col-reverse sm:flex-row items-center justify-center gap-2.5 mt-6">
                            <button type="button" @click="deleteModal = false; $wire.cancelDelete()" class="w-full min-h-[40px] inline-flex items-center justify-center py-2 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-300 text-xs font-semibold text-slate-800 transition cursor-pointer">
                                Batal
                            </button>
                            <button type="button" wire:click="deleteProcessing" class="w-full min-h-[40px] inline-flex items-center justify-center py-2 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                Ya, Hapus Data
                            </button>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Modal Detail Pengolahan Organik -->
            @if ($viewProcessingId && $selectedProcessing)
                <template x-teleport="body">
                    <div class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn"
                         x-data
                         @click.self="$wire.closeViewModal()"
                         @keydown.escape.window="$wire.closeViewModal()">
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden">
                            <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-2 bg-white shrink-0">
                                <div class="min-w-0">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">OLAH #{{ $selectedProcessing->id }}</span>
                                    <h3 class="text-base font-bold text-slate-900 mt-1 truncate">Rincian Pengolahan Organik</h3>
                                </div>
                                <button wire:click="closeViewModal" type="button" aria-label="Tutup modal detail" class="min-w-[36px] min-h-[36px] inline-flex items-center justify-center text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>

                            <div class="p-4 sm:p-6 space-y-4 overflow-y-auto flex-1">
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 sm:gap-3">
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                                        <span class="text-[11px] font-medium text-slate-500">Berat Awal</span>
                                        <div class="font-mono text-base sm:text-lg font-bold text-slate-900 mt-0.5">{{ number_format($selectedProcessing->input_weight_kg, 1, ',', '.') }} kg</div>
                                    </div>
                                    <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200/70">
                                        <span class="text-[11px] font-medium text-emerald-700">Berat Hasil</span>
                                        <div class="font-mono text-base sm:text-lg font-bold text-emerald-800 mt-0.5">{{ number_format($selectedProcessing->output_weight_kg, 1, ',', '.') }} kg</div>
                                    </div>
                                    <div class="col-span-2 sm:col-span-1 p-3 rounded-xl bg-teal-50/70 border border-teal-200/70">
                                        <span class="text-[11px] font-medium text-teal-700">Diolah Menjadi</span>
                                        <div class="text-sm font-bold text-teal-900 mt-0.5">{{ $selectedProcessing->outputCategory?->name ?? ($selectedProcessing->method ?: 'Produk Olah') }}</div>
                                    </div>
                                </div>

                                <div class="rounded-xl border border-slate-200 overflow-hidden">
                                    <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-700">Rincian Bahan Organik Awal</div>
                                    <div class="divide-y divide-slate-100 text-xs">
                                        @foreach ($selectedProcessing->items as $item)
                                            <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                                                <span class="font-semibold text-slate-800">{{ $item->wasteType?->name ?? 'Organik' }}</span>
                                                <span class="font-mono font-bold text-slate-900 shrink-0">{{ number_format($item->weight_kg, 1, ',', '.') }} kg</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden text-xs">
                                    <div class="px-3.5 sm:px-4 py-2.5 flex items-center justify-between gap-2 bg-slate-50/50">
                                        <span class="text-slate-500 shrink-0">Unit Kampus</span>
                                        <span class="font-semibold text-slate-800 text-right">{{ $selectedProcessing->campus->name }}</span>
                                    </div>
                                    <div class="px-3.5 sm:px-4 py-2.5 flex items-center justify-between gap-2">
                                        <span class="text-slate-500 shrink-0">Tanggal Pengolahan</span>
                                        <span class="font-semibold text-slate-800 text-right">{{ $selectedProcessing->process_date->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <div class="px-3.5 sm:px-4 py-2.5 flex items-center justify-between gap-2 bg-slate-50/50">
                                        <span class="text-slate-500 shrink-0">Petugas Pencatat</span>
                                        <span class="text-slate-700 text-right">{{ $selectedProcessing->creator?->name ?? 'Sistem' }}</span>
                                    </div>
                                </div>

                                @if ($selectedProcessing->notes)
                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70 text-xs text-slate-700">
                                        <span class="font-semibold block text-slate-600 mb-0.5">Catatan:</span>
                                        {{ $selectedProcessing->notes }}
                                    </div>
                                @endif
                            </div>

                            <div class="px-4 sm:px-6 py-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-2 bg-slate-50/50 shrink-0">
                                @if ($canCreate)
                                    <div class="grid grid-cols-2 sm:flex items-center gap-2 w-full sm:w-auto">
                                        <button type="button"
                                                @click="$wire.closeViewModal(); $wire.openEditModal({{ $selectedProcessing->id }})"
                                                class="min-h-[40px] inline-flex items-center justify-center px-3.5 py-2 rounded-lg border border-amber-200 bg-amber-50 text-xs font-semibold text-amber-700 hover:bg-amber-100 transition cursor-pointer">
                                            Edit
                                        </button>
                                        <button type="button"
                                                @click="$wire.closeViewModal(); deleteModal = true; $wire.confirmDelete({{ $selectedProcessing->id }})"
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
