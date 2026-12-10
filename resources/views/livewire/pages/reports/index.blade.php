
<div>
    <!-- Header Slot -->
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-lg sm:text-xl text-slate-900 tracking-tight">Laporan & Ekspor</h2>
                <p class="hidden sm:block text-xs text-slate-500 mt-0.5">{{ $selectedCampusName }} &bull; Periode: {{ $selectedPeriodLabel }}</p>
            </div>
            
            <!-- Quick Export Buttons in Header Slot (Desktop) -->
            <div class="hidden sm:flex sm:items-center gap-2 shrink-0">
                <a href="{{ route('reports.export.excel', ['type' => $activeTab, 'campus_id' => $filterCampusId, 'date_from' => $filterDateFrom, 'date_to' => $filterDateTo]) }}"
                   class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm shadow-emerald-600/20 transition active:scale-95 cursor-pointer min-h-[40px]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Ekspor Excel</span>
                </a>
                <a href="{{ route('reports.export.pdf', ['type' => $activeTab, 'campus_id' => $filterCampusId, 'date_from' => $filterDateFrom, 'date_to' => $filterDateTo]) }}"
                   target="_blank"
                   class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-xl text-xs font-semibold bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 shadow-sm transition active:scale-95 cursor-pointer min-h-[40px]">
                    <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span>Ekspor PDF</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-5 sm:py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 sm:space-y-6">

            <!-- Quick Export Buttons (Mobile) -->
            <div class="grid grid-cols-2 gap-2 sm:hidden">
                <a href="{{ route('reports.export.excel', ['type' => $activeTab, 'campus_id' => $filterCampusId, 'date_from' => $filterDateFrom, 'date_to' => $filterDateTo]) }}"
                   class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm shadow-emerald-600/20 transition active:scale-95 cursor-pointer min-h-[40px]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Ekspor Excel</span>
                </a>
                <a href="{{ route('reports.export.pdf', ['type' => $activeTab, 'campus_id' => $filterCampusId, 'date_from' => $filterDateFrom, 'date_to' => $filterDateTo]) }}"
                   target="_blank"
                   class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 shadow-sm transition active:scale-95 cursor-pointer min-h-[40px]">
                    <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                    </svg>
                    <span>Ekspor PDF</span>
                </a>
            </div>

            <!-- 1. Top Control Bar: Filters & Period Selector -->
            <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Periode Laporan</label>
                        <select wire:model.live="presetPeriod" class="w-full pl-3 pr-10 py-2 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 bg-slate-50/50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                            <option value="this_month">Bulan Ini ({{ \Carbon\Carbon::now()->translatedFormat('F Y') }})</option>
                            <option value="last_month">Bulan Lalu ({{ \Carbon\Carbon::now()->subMonth()->translatedFormat('F Y') }})</option>
                            <option value="q_this">Q{{ \Carbon\Carbon::now()->quarter }} {{ \Carbon\Carbon::now()->year }} (Kuartal Berjalan)</option>
                            <option value="this_year">Tahun {{ \Carbon\Carbon::now()->year }}</option>
                            <option value="all">Semua Periode (Sejak Awal)</option>
                            <option value="custom">Kustom Rentang Tanggal</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kampus / Unit Lokasi</label>
                        @if ($isSuperAdmin)
                            <select wire:model.live="filterCampusId" class="w-full pl-3 pr-10 py-2 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 bg-slate-50/50 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                                <option value="">Semua Kampus (Agregat Universitas)</option>
                                @foreach($campuses as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        @else
                            <div class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700">
                                {{ auth()->user()->campus?->name ?? 'Kampus Saya' }}
                            </div>
                        @endif
                    </div>
                </div>

                @if($presetPeriod === 'custom')
                    <div class="mt-3 pt-3 border-t border-slate-100 text-xs flex flex-col sm:flex-row sm:items-center gap-2 w-full">
                        <span class="text-slate-500 font-medium shrink-0">Rentang Tanggal:</span>
                        <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 w-full sm:flex-1">
                            <input type="date" wire:model.live="filterDateFrom" class="w-full sm:flex-1 px-2.5 py-2 sm:py-1.5 rounded-lg border border-slate-200 text-xs text-slate-800">
                            <span class="hidden sm:inline text-slate-400">s/d</span>
                            <input type="date" wire:model.live="filterDateTo" class="w-full sm:flex-1 px-2.5 py-2 sm:py-1.5 rounded-lg border border-slate-200 text-xs text-slate-800">
                        </div>
                    </div>
                @endif
            </div>

            <!-- 2. Clean Modern Tab Bar: 7 Canonical Tabs with High-Quality SVG Icons -->
            <div class="flex items-center gap-1.5 sm:gap-2 overflow-x-auto pb-1 scrollbar-none">
                <!-- Tab 1: Penimbangan -->
                <button type="button"
                        wire:click="setTab('weighing')"
                        class="shrink-0 inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer border whitespace-nowrap {{ $activeTab === 'weighing' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm shadow-emerald-600/25' : 'bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 border-slate-200' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $activeTab === 'weighing' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                    </svg>
                    <span>Penimbangan</span>
                </button>

                <!-- Tab 2: Penjualan -->
                <button type="button"
                        wire:click="setTab('sales')"
                        class="shrink-0 inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer border whitespace-nowrap {{ $activeTab === 'sales' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm shadow-emerald-600/25' : 'bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 border-slate-200' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $activeTab === 'sales' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Penjualan</span>
                </button>

                <!-- Tab 3: Pengangkutan -->
                <button type="button"
                        wire:click="setTab('pickups')"
                        class="shrink-0 inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer border whitespace-nowrap {{ $activeTab === 'pickups' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm shadow-emerald-600/25' : 'bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 border-slate-200' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $activeTab === 'pickups' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8h4.586a1 1 0 01.707.293l2.414 2.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h2" />
                    </svg>
                    <span>Pengangkutan</span>
                </button>

                <!-- Tab 3B: Pengolahan Organik -->
                <button type="button"
                        wire:click="setTab('processing')"
                        class="shrink-0 inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer border whitespace-nowrap {{ $activeTab === 'processing' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm shadow-emerald-600/25' : 'bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 border-slate-200' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $activeTab === 'processing' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span>Pengolahan Organik</span>
                </button>

                <!-- Tab 4: Keuangan -->
                <button type="button"
                        wire:click="setTab('finance')"
                        class="shrink-0 inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer border whitespace-nowrap {{ $activeTab === 'finance' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm shadow-emerald-600/25' : 'bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 border-slate-200' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $activeTab === 'finance' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                    <span>Keuangan</span>
                </button>

                <!-- Tab 5: Persentase -->
                <button type="button"
                        wire:click="setTab('persen')"
                        class="shrink-0 inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer border whitespace-nowrap {{ $activeTab === 'persen' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm shadow-emerald-600/25' : 'bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 border-slate-200' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $activeTab === 'persen' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                    <span>Persentase</span>
                </button>

                <!-- Tab 6: KAP -->
                <button type="button"
                        wire:click="setTab('kap')"
                        class="shrink-0 inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 rounded-xl text-xs font-semibold transition cursor-pointer border whitespace-nowrap {{ $activeTab === 'kap' ? 'bg-emerald-600 text-white border-emerald-600 shadow-sm shadow-emerald-600/25' : 'bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 border-slate-200' }}">
                    <svg class="w-4 h-4 shrink-0 {{ $activeTab === 'kap' ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                    </svg>
                    <span>KAP</span>
                </button>
            </div>

            <!-- ══════════════════════════════════════════════════════════════ -->
            <!-- TAB 1: PENIMBANGAN (weighing)                                 -->
            <!-- ══════════════════════════════════════════════════════════════ -->
            @if ($activeTab === 'weighing')
                <div class="space-y-5 sm:space-y-6">
                    <!-- 4 Metric Cards -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-sky-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Total Sesi</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-slate-900">{{ number_format($tabData['total_sessions'] ?? 0, 0, ',', '.') }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">sesi</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Pencatatan penimbangan aktif</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Total Berat</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-emerald-600">{{ number_format($tabData['total_kg'] ?? 0, 1, ',', '.') }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">kg</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">{{ number_format(($tabData['total_kg'] ?? 0) / 1000, 2, ',', '.') }} ton sampah terkumpul</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-teal-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Total Volume</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-teal-600">{{ number_format($tabData['total_m3'] ?? 0, 1, ',', '.') }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">m³</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Estimasi densitas timbunan</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Rata-rata / Hari</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-amber-600">{{ number_format($tabData['avg_per_day'] ?? 0, 1, ',', '.') }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">kg/hari</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Berdasarkan hari aktif operasional</p>
                        </div>
                    </div>

                    <!-- Responsive Full-Width & Full-Height SVG Area/Line Chart -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Tren Bobot Sampah Masuk Harian</h3>
                                <p class="hidden sm:block text-xs text-slate-400 mt-0.5">{{ $selectedPeriodLabel }} &bull; {{ $selectedCampusName }}</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1.5 text-[11px] sm:text-xs text-emerald-700 font-semibold px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span>Bobot Aktual (kg)</span>
                                </span>
                            </div>
                        </div>

                        <div class="w-full">
                            @if (!empty($tabData['chart_data']['has_data']))
                                @php
                                    $cd = $tabData['chart_data'];
                                @endphp
                                <div x-data="{
                                    activePt: null,
                                    setPoint(pt) {
                                        this.activePt = pt;
                                    },
                                    clearPoint() {
                                        this.activePt = null;
                                    }
                                }" 
                                class="relative w-full overflow-visible"
                                @mouseleave="clearPoint()">

                                    <!-- Floating Interactive Tooltip Popup -->
                                    <div x-show="activePt !== null" 
                                         x-cloak
                                         x-transition:enter="transition ease-out duration-150"
                                         x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                         x-transition:leave="transition ease-in duration-100"
                                         x-transition:leave-start="opacity-100 scale-100"
                                         x-transition:leave-end="opacity-0 scale-95"
                                         class="absolute z-30 pointer-events-none -translate-x-1/2 -translate-y-full mb-3 pb-2"
                                         :style="activePt ? `left: ${Math.max(20, Math.min(80, activePt.x))}%; top: ${activePt.y}%;` : ''">
                                        <div class="relative bg-slate-900/95 backdrop-blur-sm text-white rounded-xl shadow-xl px-3.5 py-2 text-xs border border-slate-700/80 whitespace-nowrap">
                                            <div class="flex items-center gap-1.5 text-slate-300 text-[10px] font-medium border-b border-slate-800 pb-1 mb-1">
                                                <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                <span x-text="activePt ? activePt.date : ''"></span>
                                            </div>
                                            <div class="flex items-baseline gap-1.5">
                                                <span class="text-emerald-400 font-bold font-mono text-sm" x-text="activePt ? activePt.kg : '0'"></span>
                                                <span class="text-slate-300 font-semibold text-[11px]">kg</span>
                                                <span class="text-slate-400 text-[10px]" x-text="activePt ? `(${activePt.sessions} sesi)` : ''"></span>
                                            </div>
                                            <!-- Bottom Arrow -->
                                            <div class="absolute left-1/2 -bottom-1 -translate-x-1/2 w-2 h-2 bg-slate-900/95 rotate-45 border-r border-b border-slate-700/80"></div>
                                        </div>
                                    </div>

                                    <svg viewBox="0 0 1000 240" class="w-full h-56 sm:h-72" preserveAspectRatio="none">
                                        <defs>
                                            <linearGradient id="areaGrad" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0%" stop-color="#10b981" stop-opacity="0.30" />
                                                <stop offset="100%" stop-color="#10b981" stop-opacity="0.0" />
                                            </linearGradient>
                                        </defs>

                                        <!-- Grid Lines & Y Axis -->
                                        <g stroke="#f1f5f9" stroke-width="1">
                                            <line x1="60" y1="30" x2="960" y2="30" stroke-dasharray="4" />
                                            <line x1="60" y1="115" x2="960" y2="115" stroke-dasharray="4" />
                                            <line x1="60" y1="200" x2="960" y2="200" />
                                        </g>

                                        <!-- Y Axis Labels -->
                                        <g font-size="11" fill="#94a3b8" font-family="monospace" text-anchor="end">
                                            <text x="50" y="34">{{ number_format($cd['max_kg'], 0) }} kg</text>
                                            <text x="50" y="119">{{ number_format($cd['max_kg'] / 2, 0) }} kg</text>
                                            <text x="50" y="204">0 kg</text>
                                        </g>

                                        <!-- Area Fill -->
                                        @if (!empty($cd['polygon']))
                                            <polygon points="{{ $cd['polygon'] }}" fill="url(#areaGrad)" />
                                        @endif

                                        <!-- Line Stroke -->
                                        @if (!empty($cd['polyline']))
                                            <polyline points="{{ $cd['polyline'] }}" fill="none" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                                        @endif

                                        <!-- Dynamic Active Guide Line and Halo Highlight -->
                                        <g x-show="activePt !== null" class="transition-opacity pointer-events-none">
                                            <line :x1="activePt ? (activePt.x / 100) * 1000 : 0" y1="30" :x2="activePt ? (activePt.x / 100) * 1000 : 0" y2="200" stroke="#10b981" stroke-width="1.5" stroke-dasharray="3" opacity="0.6" />
                                            <circle :cx="activePt ? (activePt.x / 100) * 1000 : 0" :cy="activePt ? (activePt.y / 100) * 240 : 0" r="8" fill="#10b981" fill-opacity="0.25" stroke="#059669" stroke-width="2" />
                                        </g>

                                        <!-- Circles and Base Points -->
                                        @foreach($cd['points'] as $pt)
                                            <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="4" fill="#ffffff" stroke="#059669" stroke-width="2" class="transition-all pointer-events-none" />
                                        @endforeach

                                        <!-- Invisible Hover Trigger Strips for Effortless Point Selection -->
                                        @php
                                            $ptCount = count($cd['points']);
                                            $stripWidth = $ptCount > 1 ? max(16, (int)(900 / $ptCount)) : 60;
                                        @endphp
                                        @foreach($cd['points'] as $pt)
                                            <rect x="{{ max(0, $pt['x'] - ($stripWidth / 2)) }}" y="20" width="{{ $stripWidth }}" height="190" fill="transparent" class="cursor-pointer"
                                                  @mouseenter="setPoint({ date: '{{ $pt['date_str'] }}', kg: '{{ number_format($pt['kg'], 1, ',', '.') }}', sessions: {{ $pt['sessions'] }}, x: {{ round(($pt['x'] / 1000) * 100, 2) }}, y: {{ round(($pt['y'] / 240) * 100, 2) }} })"
                                                  @click="setPoint({ date: '{{ $pt['date_str'] }}', kg: '{{ number_format($pt['kg'], 1, ',', '.') }}', sessions: {{ $pt['sessions'] }}, x: {{ round(($pt['x'] / 1000) * 100, 2) }}, y: {{ round(($pt['y'] / 240) * 100, 2) }} })">
                                                <title>{{ $pt['date_str'] }}: {{ number_format($pt['kg'], 1) }} kg ({{ $pt['sessions'] }} sesi)</title>
                                            </rect>
                                        @endforeach

                                        <!-- X Axis Labels -->
                                        <g font-size="11" fill="#94a3b8" font-family="monospace" text-anchor="middle">
                                            @php
                                                $step = max(1, (int) ceil(count($cd['points']) / 10));
                                            @endphp
                                            @foreach($cd['points'] as $i => $pt)
                                                @if ($i % $step === 0 || $i === count($cd['points']) - 1)
                                                    <text x="{{ $pt['x'] }}" y="222">Tgl {{ $pt['day'] }}</text>
                                                @endif
                                            @endforeach
                                        </g>
                                    </svg>
                                </div>
                            @else
                                <div class="py-14 text-center text-xs text-slate-400">
                                    <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                    </svg>
                                    <span>Belum ada data grafik penimbangan pada periode ini.</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Rekap Kategori & Rekap Sumber (Atas-Bawah Layout) -->
                    <div class="flex flex-col gap-6">
                        <!-- Rekap per Kategori Sampah -->
                        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                                    <h3 class="text-sm font-bold text-slate-900">Rekap per Kategori Sampah</h3>
                                    <span class="text-xs text-slate-400">{{ count($tabData['category_recap'] ?? []) }} Jenis</span>
                                </div>
                                {{-- Mobile Compact List --}}
                                <div class="md:hidden divide-y divide-slate-100">
                                    @forelse($tabData['category_recap'] ?? [] as $row)
                                        <div class="px-4 py-3 flex items-center justify-between gap-3">
                                            <div class="min-w-0">
                                                <div class="font-semibold text-sm text-slate-900 truncate">{{ $row['name'] }}</div>
                                                <div class="text-xs text-slate-400 mt-0.5">{{ number_format($row['pct'], 1) }}% komposisi</div>
                                            </div>
                                            <div class="shrink-0 font-mono text-sm font-bold text-emerald-700">{{ number_format($row['kg'], 1, ',', '.') }} kg</div>
                                        </div>
                                    @empty
                                        <div class="px-4 py-6 text-center text-xs text-slate-400">Belum ada data kategori.</div>
                                    @endforelse
                                </div>
                                {{-- Desktop Table --}}
                                <div class="hidden md:block overflow-x-auto">
                                    <table class="w-full min-w-[540px] text-left text-xs table-fixed">
                                        <thead class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-[11px] border-b border-slate-100">
                                            <tr>
                                                <th class="py-3 px-3 w-[30%]">Kategori</th>
                                                <th class="py-3 px-3 text-right w-[18%]">Total Kg</th>
                                                <th class="py-3 px-3 text-right w-[17%]">Volume (m³)</th>
                                                <th class="py-3 px-3 text-right w-[17%]">% Komposisi</th>
                                                <th class="py-3 px-3 text-right w-[18%]">Avg/Hari</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-slate-700">
                                            @forelse($tabData['category_recap'] ?? [] as $row)
                                                <tr class="hover:bg-slate-50/50 transition">
                                                    <td class="py-2.5 px-3 font-semibold text-slate-900 truncate" title="{{ $row['name'] }}">{{ $row['name'] }}</td>
                                                    <td class="py-2.5 px-3 text-right font-mono font-medium text-slate-800">{{ number_format($row['kg'], 1, ',', '.') }}</td>
                                                    <td class="py-2.5 px-3 text-right font-mono text-slate-600">{{ number_format($row['m3'], 2, ',', '.') }}</td>
                                                    <td class="py-2.5 px-3 text-right">
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700">
                                                            {{ number_format($row['pct'], 1) }}%
                                                        </span>
                                                    </td>
                                                    <td class="py-2.5 px-3 text-right font-mono text-slate-600">{{ number_format($row['avg_day'], 1, ',', '.') }} kg</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="5" class="text-center py-6 text-slate-400">Belum ada data kategori.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Rekap per Sumber Sampah (Distinct Sources Top List) -->
                        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden flex flex-col justify-between">
                            <div>
                                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                                    <h3 class="text-sm font-bold text-slate-900">Rekap per Sumber Sampah</h3>
                                    <span class="text-xs text-slate-400">Top {{ count($tabData['source_recap'] ?? []) }} Titik Sumber</span>
                                </div>
                                {{-- Mobile Compact List --}}
                                <div class="md:hidden divide-y divide-slate-100">
                                    @forelse($tabData['source_recap'] ?? [] as $row)
                                        <div class="px-4 py-3 flex items-center justify-between gap-3">
                                            <div class="min-w-0">
                                                <div class="font-semibold text-sm text-slate-900 truncate">{{ $row['name'] }}</div>
                                                <div class="text-xs text-slate-400 mt-0.5">{{ $row['sessions'] }} kali &bull; {{ number_format($row['pct'], 1) }}%</div>
                                            </div>
                                            <div class="shrink-0 font-mono text-sm font-bold text-slate-800">{{ number_format($row['kg'], 1, ',', '.') }} kg</div>
                                        </div>
                                    @empty
                                        <div class="px-4 py-6 text-center text-xs text-slate-400">Belum ada data sumber.</div>
                                    @endforelse
                                </div>
                                {{-- Desktop Table --}}
                                <div class="hidden md:block overflow-x-auto">
                                    <table class="w-full min-w-[540px] text-left text-xs table-fixed">
                                        <thead class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-[11px] border-b border-slate-100">
                                            <tr>
                                                <th class="py-3 px-3 w-[34%]">Titik Sumber</th>
                                                <th class="py-3 px-3 text-right w-[18%]">Total Kg</th>
                                                <th class="py-3 px-3 text-right w-[16%]">Total m³</th>
                                                <th class="py-3 px-3 text-right w-[14%]">Sesi</th>
                                                <th class="py-3 px-3 text-right w-[18%]">% Kontribusi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-slate-700">
                                            @forelse($tabData['source_recap'] ?? [] as $row)
                                                <tr class="hover:bg-slate-50/50 transition">
                                                    <td class="py-2.5 px-3 font-semibold text-slate-900 truncate" title="{{ $row['name'] }}">{{ $row['name'] }}</td>
                                                    <td class="py-2.5 px-3 text-right font-mono font-medium text-slate-800">{{ number_format($row['kg'], 1, ',', '.') }}</td>
                                                    <td class="py-2.5 px-3 text-right font-mono text-slate-600">{{ number_format($row['m3'], 2, ',', '.') }}</td>
                                                    <td class="py-2.5 px-3 text-right font-mono text-slate-600">{{ $row['sessions'] }} kali</td>
                                                    <td class="py-2.5 px-3 text-right">
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold bg-sky-50 text-sky-700">
                                                            {{ number_format($row['pct'], 1) }}%
                                                        </span>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="5" class="text-center py-6 text-slate-400">Belum ada data sumber.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Riwayat Sesi Penimbangan Detail (Uniform with weighing/index.blade.php) -->
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Riwayat Sesi Penimbangan</h3>
                                <p class="text-xs text-slate-400 mt-0.5">({{ $items->total() }} Sesi Terdata)</p>
                            </div>
                        </div>

                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse($items as $session)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $session->wasteSource?->name ?? 'Titik Kampus Umum' }}</div>
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-0.5 text-xs text-slate-500">
                                            <span>{{ $session->weigh_date ? $session->weigh_date->translatedFormat('d M Y') : '-' }}</span>
                                            <span>&bull;</span>
                                            <span class="font-mono font-bold text-emerald-700">{{ number_format($session->total_weight, 1, ',', '.') }} kg</span>
                                        </div>
                                    </div>
                                    <button wire:click="viewSession({{ $session->id }})"
                                            type="button"
                                            title="Lihat Rincian Sesi Timbang"
                                            aria-label="Lihat Rincian Sesi Timbang"
                                            class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-700 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition-colors cursor-pointer shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            @empty
                                <div class="px-4 py-8 text-center text-xs text-slate-400">Belum ada catatan penimbangan pada periode ini.</div>
                            @endforelse
                        </div>

                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full min-w-[720px] text-left text-xs border-collapse table-fixed">
                                <thead class="bg-slate-50/75 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
                                    <tr>
                                        <th class="py-3 px-3 w-[15%]">Tanggal</th>
                                        <th class="py-3 px-3 w-[26%]">Kampus & Lokasi Sumber</th>
                                        <th class="py-3 px-3 w-[24%]">Rincian Komposisi Sampah</th>
                                        <th class="py-3 px-3 text-right w-[15%]">Total Berat</th>
                                        <th class="py-3 px-3 w-[14%]">Petugas</th>
                                        <th class="py-3 px-3 text-center w-[6%]">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    @forelse($items as $session)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <td class="py-2.5 px-3 font-medium text-slate-900">
                                                <div>{{ $session->weigh_date ? $session->weigh_date->translatedFormat('d M Y') : '-' }}</div>
                                                <div class="text-[10px] text-slate-400 font-normal">{{ $session->created_at->format('H:i') }} WIB</div>
                                            </td>
                                            <td class="py-2.5 px-3">
                                                <div class="font-semibold text-slate-900 truncate">{{ $session->campus?->name ?? '-' }}</div>
                                                <div class="text-[11px] text-slate-500 flex items-center gap-1 mt-0.5 truncate" title="{{ $session->wasteSource?->name ?? 'Titik Kampus Umum' }}">
                                                    <svg class="w-3 h-3 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    </svg>
                                                    <span class="truncate">{{ $session->wasteSource?->name ?? 'Titik Kampus Umum' }}</span>
                                                </div>
                                            </td>
                                            <td class="py-2.5 px-3">
                                                <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                                                    <span class="truncate">{{ $session->items->count() }} Jenis Terdata</span>
                                                </div>
                                            </td>
                                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900 text-sm">
                                                {{ number_format($session->total_weight, 1, ',', '.') }} <span class="text-xs font-sans font-normal text-slate-500">kg</span>
                                            </td>
                                            <td class="py-2.5 px-3 text-slate-500 text-[11px] truncate" title="{{ $session->creator?->name ?? 'Petugas TPS' }}">
                                                {{ $session->creator?->name ?? 'Petugas TPS' }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center">
                                                <button wire:click="viewSession({{ $session->id }})"
                                                        type="button"
                                                        title="Lihat Rincian Sesi Timbang"
                                                        class="p-1.5 text-slate-400 hover:text-emerald-600 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada catatan penimbangan pada periode ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50 text-xs">
                            {{ $items->links(data: ['scrollTo' => false]) }}
                        </div>
                    </div>
                </div>

            <!-- ══════════════════════════════════════════════════════════════ -->
            <!-- TAB 2: PENJUALAN (sales)                                      -->
            <!-- ══════════════════════════════════════════════════════════════ -->
            @elseif ($activeTab === 'sales')
                <div class="space-y-5 sm:space-y-6">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pemasukan</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1">
                                <span class="text-base sm:text-2xl font-bold font-mono text-emerald-600 truncate">Rp {{ number_format($tabData['total_revenue'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Penerimaan kas dari penjualan sampah</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-sky-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Volume Terjual</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-slate-900">{{ number_format($tabData['total_weight'] ?? 0, 1, ',', '.') }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">kg</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Total anorganik tersalurkan</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-indigo-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Transaksi</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-slate-900">{{ $tabData['total_count'] ?? 0 }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">kali</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Transaksi nota tervalidasi</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Avg Harga Jual</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1">
                                <span class="text-base sm:text-2xl font-bold font-mono text-amber-600">Rp {{ number_format($tabData['avg_price'] ?? 0, 0, ',', '.') }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">/kg</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Indeks rata-rata nilai ekonomi</p>
                        </div>
                    </div>

                    <!-- Penjualan per Kategori Sampah Breakdown Bars (Full Width) -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Penjualan per Kategori Sampah</h3>
                                <p class="hidden sm:block text-xs text-slate-400 mt-0.5">Distribusi penerimaan kas dan volume berdasarkan material anorganik</p>
                            </div>
                        </div>

                        @php $totRev = max(1.0, (float)($tabData['total_revenue'] ?? 1.0)); @endphp
                        <div class="space-y-4">
                            @forelse($tabData['category_sales'] ?? [] as $cName => $cData)
                                @php
                                    $cRev = is_array($cData) ? ($cData['revenue'] ?? 0) : $cData;
                                    $cKg = is_array($cData) ? ($cData['kg'] ?? 0) : 0;
                                    $pct = round(($cRev / $totRev) * 100, 1);
                                @endphp
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-1 text-xs mb-1.5">
                                        <div class="flex items-center gap-1.5 min-w-0">
                                            <span class="font-semibold text-slate-800 truncate">{{ $cName }}</span>
                                            @if($cKg > 0)
                                                <span class="text-slate-400 font-mono shrink-0">({{ number_format($cKg, 1) }} kg)</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-1.5 font-mono shrink-0">
                                            <span class="font-bold text-emerald-700">Rp {{ number_format($cRev, 0, ',', '.') }}</span>
                                            <span class="text-slate-400">({{ $pct }}%)</span>
                                        </div>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                        <div class="bg-emerald-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <div class="py-8 text-center text-xs text-slate-400">Belum ada data penjualan pada periode ini.</div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Riwayat Penjualan Table (Uniform with sales/index.blade.php) -->
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-slate-900">Riwayat Penjualan Sampah</h3>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 shrink-0">
                                {{ $items->total() }} Transaksi
                            </span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse($items as $sale)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $sale->buyer?->name ?? '-' }}</div>
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-0.5 text-xs text-slate-500">
                                            <span>{{ $sale->sale_date ? $sale->sale_date->translatedFormat('d M Y') : '-' }}</span>
                                            <span>&bull;</span>
                                            <span class="font-mono font-bold text-emerald-600">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                    <button wire:click="viewSale({{ $sale->id }})"
                                            type="button"
                                            title="Lihat Rincian Penjualan"
                                            aria-label="Lihat Rincian Penjualan"
                                            class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-700 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition cursor-pointer shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            @empty
                                <div class="px-4 py-8 text-center text-xs text-slate-400">Belum ada transaksi penjualan pada periode ini.</div>
                            @endforelse
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full min-w-[760px] text-left text-xs border-collapse table-fixed">
                                <thead class="bg-slate-50/75 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
                                    <tr>
                                        <th class="py-3 px-3 w-[14%]">Tanggal</th>
                                        <th class="py-3 px-3 w-[22%]">Kampus & Pembeli / Pengepul</th>
                                        <th class="py-3 px-3 w-[20%]">Rincian Sampah Terjual</th>
                                        <th class="py-3 px-3 text-right w-[14%]">Total Berat</th>
                                        <th class="py-3 px-3 text-right w-[16%]">Total Nilai (Rp)</th>
                                        <th class="py-3 px-3 w-[10%]">Petugas</th>
                                        <th class="py-3 px-3 text-center w-[4%]">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    @forelse($items as $sale)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <td class="py-2.5 px-3 font-medium text-slate-900">
                                                <div>{{ $sale->sale_date ? $sale->sale_date->translatedFormat('d M Y') : '-' }}</div>
                                                <div class="text-[10px] text-slate-400 font-normal">{{ $sale->created_at->format('H:i') }} WIB</div>
                                            </td>
                                            <td class="py-2.5 px-3">
                                                <div class="font-semibold text-slate-900 truncate">{{ $sale->campus?->name ?? '-' }}</div>
                                                <div class="text-[11px] text-sky-700 flex items-center gap-1 mt-0.5 font-medium truncate" title="{{ $sale->buyer?->name ?? '-' }}">
                                                    <svg class="w-3 h-3 text-sky-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                    </svg>
                                                    <span class="truncate">{{ $sale->buyer?->name ?? '-' }}</span>
                                                </div>
                                            </td>
                                            <td class="py-2.5 px-3">
                                                <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span>
                                                    <span class="truncate">{{ $sale->items->count() }} Jenis Terpilah</span>
                                                </div>
                                            </td>
                                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900 text-sm">
                                                {{ number_format($sale->total_weight, 1, ',', '.') }} <span class="text-xs font-sans font-normal text-slate-500">kg</span>
                                            </td>
                                            <td class="py-2.5 px-3 text-right font-mono font-bold text-emerald-600 text-sm">
                                                Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                                            </td>
                                            <td class="py-2.5 px-3 text-slate-500 text-[11px] truncate" title="{{ $sale->creator?->name ?? 'Petugas TPS' }}">
                                                {{ $sale->creator?->name ?? 'Petugas TPS' }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center">
                                                <button wire:click="viewSale({{ $sale->id }})"
                                                        type="button"
                                                        title="Lihat Rincian Penjualan"
                                                        class="p-1.5 text-slate-400 hover:text-emerald-600 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="text-center py-6 text-slate-400">Belum ada transaksi penjualan pada periode ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50">
                            {{ $items->links(data: ['scrollTo' => false]) }}
                        </div>
                    </div>
                </div>

            <!-- ══════════════════════════════════════════════════════════════ -->
            <!-- TAB 3: PENGANGKUTAN (pickups)                                 -->
            <!-- ══════════════════════════════════════════════════════════════ -->
            @elseif ($activeTab === 'pickups')
                <div class="space-y-5 sm:space-y-6">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Total Diangkut</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-slate-900">{{ number_format($tabData['total_kg'] ?? 0, 1, ',', '.') }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">kg</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Volume residu ke TPA</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-rose-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Total Biaya Angkut</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1">
                                <span class="text-base sm:text-2xl font-bold font-mono text-rose-600 truncate">Rp {{ number_format($tabData['total_cost'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Biaya pengeluaran kas ritase</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-sky-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Frekuensi Ritase</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-slate-900">{{ $tabData['total_trips'] ?? 0 }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">rit</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Armada pengangkutan beroperasi</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-indigo-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Avg Biaya / Kg</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1">
                                <span class="text-base sm:text-2xl font-bold font-mono text-indigo-600">Rp {{ number_format($tabData['avg_cost_kg'] ?? 0, 0, ',', '.') }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">/kg</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Tarif efektif armada vendor</p>
                        </div>
                    </div>

                    <!-- Perbandingan Vendor Table -->
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-slate-900">Perbandingan Vendor Pengangkut</h3>
                            <span class="text-xs text-slate-400 shrink-0">{{ count($tabData['vendor_comparison'] ?? []) }} Vendor</span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse($tabData['vendor_comparison'] ?? [] as $v)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $v['name'] }}</div>
                                        <div class="text-xs text-slate-400 mt-0.5">{{ $v['count'] }} rit &bull; {{ number_format($v['kg'], 1, ',', '.') }} kg</div>
                                    </div>
                                    <div class="shrink-0 text-right">
                                        <div class="font-mono text-sm font-bold text-rose-600">Rp {{ number_format($v['cost'], 0, ',', '.') }}</div>
                                        <div class="text-[11px] text-slate-400">{{ number_format($v['pct'], 1) }}%</div>
                                    </div>
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-400">Belum ada data pengangkutan vendor.</div>
                            @endforelse
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full min-w-[600px] text-left text-xs table-fixed">
                                <thead class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-[11px] border-b border-slate-100">
                                    <tr>
                                        <th class="py-3 px-3 w-[26%]">Nama Vendor</th>
                                        <th class="py-3 px-3 text-right w-[14%]">Ritase</th>
                                        <th class="py-3 px-3 text-right w-[18%]">Total Kg</th>
                                        <th class="py-3 px-3 text-right w-[18%]">Tarif Efektif</th>
                                        <th class="py-3 px-3 text-right w-[24%]">Total Biaya (% Rasio)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    @forelse($tabData['vendor_comparison'] ?? [] as $v)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <td class="py-2.5 px-3 font-bold text-slate-900 truncate" title="{{ $v['name'] }}">{{ $v['name'] }}</td>
                                            <td class="py-2.5 px-3 text-right font-mono">{{ $v['count'] }} rit</td>
                                            <td class="py-2.5 px-3 text-right font-mono font-medium">{{ number_format($v['kg'], 1, ',', '.') }} kg</td>
                                            <td class="py-2.5 px-3 text-right font-mono text-slate-600">Rp {{ number_format($v['rate'], 0, ',', '.') }}/kg</td>
                                            <td class="py-2.5 px-3 text-right">
                                                <div class="font-mono font-bold text-rose-600">Rp {{ number_format($v['cost'], 0, ',', '.') }}</div>
                                                <div class="text-[10px] text-slate-400 font-medium">({{ number_format($v['pct'], 1) }}% dari total)</div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="5" class="text-center py-6 text-slate-400">Belum ada data pengangkutan vendor.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Riwayat Pengangkutan Table (Uniform with pickups/index.blade.php) -->
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-slate-900">Riwayat Pengangkutan Residu</h3>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 shrink-0">
                                {{ $items->total() }} Log
                            </span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse($items as $p)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $p->vendor?->name ?? '-' }}</div>
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-0.5 text-xs text-slate-500">
                                            <span>{{ $p->pickup_date ? $p->pickup_date->translatedFormat('d M Y') : '-' }}</span>
                                            <span>&bull;</span>
                                            <span class="font-mono font-bold text-slate-800">{{ number_format($p->volume_kg, 1, ',', '.') }} kg</span>
                                        </div>
                                    </div>
                                    <button wire:click="viewPickup({{ $p->id }})"
                                            type="button"
                                            title="Lihat Rincian Pengangkutan"
                                            aria-label="Lihat Rincian Pengangkutan"
                                            class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-700 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition cursor-pointer shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            @empty
                                <div class="px-4 py-8 text-center text-xs text-slate-400">Belum ada catatan ritase pengangkutan pada periode ini.</div>
                            @endforelse
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full min-w-[780px] text-left text-xs border-collapse table-fixed">
                                <thead class="bg-slate-50/75 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
                                    <tr>
                                        <th class="py-3 px-3 w-[14%]">Tanggal</th>
                                        <th class="py-3 px-3 w-[22%]">Kampus & Vendor</th>
                                        <th class="py-3 px-3 w-[18%]">Armada / Driver</th>
                                        <th class="py-3 px-3 text-right w-[14%]">Volume (kg)</th>
                                        <th class="py-3 px-3 text-right w-[18%]">Total Biaya & Tarif</th>
                                        <th class="py-3 px-3 w-[10%]">Petugas</th>
                                        <th class="py-3 px-3 text-center w-[4%]">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    @forelse($items as $p)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <td class="py-2.5 px-3 font-medium text-slate-900">
                                                <div>{{ $p->pickup_date ? $p->pickup_date->translatedFormat('d M Y') : '-' }}</div>
                                                <div class="text-[10px] text-slate-400 font-normal">{{ $p->created_at->format('H:i') }} WIB</div>
                                            </td>
                                            <td class="py-2.5 px-3">
                                                <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700 mb-0.5 truncate max-w-full">
                                                    {{ $p->campus?->name ?? '-' }}
                                                </span>
                                                <div class="font-semibold text-slate-800 truncate" title="{{ $p->vendor?->name ?? '-' }}">{{ $p->vendor?->name ?? '-' }}</div>
                                            </td>
                                            <td class="py-2.5 px-3">
                                                <div class="text-slate-800 truncate">{{ $p->driver_name ?: '-' }}</div>
                                                @if ($p->vehicle_plate)
                                                    <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-mono bg-slate-100 text-slate-600 mt-0.5">
                                                        {{ $p->vehicle_plate }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900 text-sm">
                                                {{ number_format($p->volume_kg, 1, ',', '.') }} kg
                                            </td>
                                            <td class="py-2.5 px-3 text-right">
                                                <div class="font-mono font-bold text-rose-600 text-sm">
                                                    Rp {{ number_format($p->total_cost, 0, ',', '.') }}
                                                </div>
                                                <div class="text-[10px] font-mono text-slate-400">
                                                    @ Rp {{ number_format($p->cost_per_kg, 0, ',', '.') }}/kg
                                                </div>
                                            </td>
                                            <td class="py-2.5 px-3 text-slate-500 text-[11px] truncate" title="{{ $p->creator?->name ?? 'Petugas TPS' }}">
                                                {{ $p->creator?->name ?? 'Petugas TPS' }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center">
                                                <button wire:click="viewPickup({{ $p->id }})"
                                                        type="button"
                                                        title="Lihat Rincian Pengangkutan"
                                                        class="p-1.5 text-slate-400 hover:text-emerald-600 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="text-center py-6 text-slate-400">Belum ada catatan ritase pengangkutan pada periode ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50">
                            {{ $items->links(data: ['scrollTo' => false]) }}
                        </div>
                    </div>
                </div>

            <!-- ══════════════════════════════════════════════════════════════ -->
            <!-- TAB 4: KEUANGAN (finance)                                     -->
            <!-- ══════════════════════════════════════════════════════════════ -->
            @elseif ($activeTab === 'finance')
                <div class="space-y-5 sm:space-y-6">
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Pemasukan (Kredit)</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1">
                                <span class="text-base sm:text-2xl font-bold font-mono text-emerald-600 truncate">Rp {{ number_format($tabData['total_kredit'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Penjualan sampah & hasil daur ulang</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-rose-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Pengeluaran (Debet)</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1">
                                <span class="text-base sm:text-2xl font-bold font-mono text-rose-600 truncate">Rp {{ number_format($tabData['total_debet'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Biaya angkut, upah & sarana TPS</p>
                        </div>

                        <div class="col-span-2 sm:col-span-1 bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 {{ ($tabData['saldo_bersih'] ?? 0) >= 0 ? 'bg-sky-500' : 'bg-rose-500' }}"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Surplus / Defisit Periode</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1">
                                <span class="text-lg sm:text-2xl font-bold font-mono {{ ($tabData['saldo_bersih'] ?? 0) >= 0 ? 'text-sky-600' : 'text-rose-600' }}">
                                    Rp {{ number_format($tabData['saldo_bersih'] ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Net arus kas operasional</p>
                        </div>
                    </div>

                    <!-- Komposisi Pengeluaran Bars (Full Width) -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Komposisi Pengeluaran Operasional TPS3R</h3>
                                <p class="hidden sm:block text-xs text-slate-400 mt-0.5">Rincian alokasi biaya debet kas operasional</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            @forelse($tabData['expense_composition'] ?? [] as $exp)
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-1 text-xs mb-1.5">
                                        <span class="font-semibold text-slate-800">{{ $exp['label'] }}</span>
                                        <div class="flex items-center gap-1.5 font-mono shrink-0">
                                            <span class="font-bold text-rose-600">Rp {{ number_format($exp['nominal'], 0, ',', '.') }}</span>
                                            <span class="text-slate-400">({{ $exp['pct'] }}%)</span>
                                        </div>
                                    </div>
                                    <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                                        <div class="bg-rose-500 h-2.5 rounded-full transition-all duration-500" style="width: {{ $exp['pct'] }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <div class="py-8 text-center text-xs text-slate-400">Belum ada rincian pengeluaran pada periode ini.</div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Arus Kas Harian Table -->
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-slate-900">Buku Kas & Mutasi Harian</h3>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 shrink-0">
                                {{ $items->total() }} Transaksi
                            </span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse($items as $row)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $row->keterangan }}</div>
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-0.5 text-xs text-slate-500">
                                            <span>{{ $row->tanggal ? $row->tanggal->translatedFormat('d M Y') : '-' }}</span>
                                            @if ($row->expense_category_name)
                                                <span>&bull;</span>
                                                <span class="text-slate-600 font-medium">{{ $row->expense_category_name }}</span>
                                            @endif
                                            <span>&bull;</span>
                                            <span class="font-mono font-bold {{ $row->jenis === 'K' ? 'text-emerald-600' : 'text-rose-600' }}">
                                                {{ $row->jenis === 'K' ? '+' : '-' }}Rp {{ number_format($row->nominal, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                    <button wire:click="viewKeuangan({{ $row->id }})"
                                            type="button"
                                            title="Lihat Rincian Mutasi Kas"
                                            aria-label="Lihat Rincian Mutasi Kas"
                                            class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-700 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition cursor-pointer shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            @empty
                                <div class="px-4 py-8 text-center text-xs text-slate-400">Belum ada mutasi arus kas pada periode ini.</div>
                            @endforelse
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full min-w-[780px] text-left text-xs border-collapse table-fixed">
                                <thead class="bg-slate-50/75 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
                                    <tr>
                                        <th class="py-3 px-3 w-[14%]">Tanggal</th>
                                        <th class="py-3 px-3 w-[18%]">Kampus & Sumber</th>
                                        <th class="py-3 px-3 w-[13%]">Tipe Mutasi</th>
                                        <th class="py-3 px-3 w-[27%]">Keterangan</th>
                                        <th class="py-3 px-3 text-right w-[14%]">Nominal (Rp)</th>
                                        <th class="py-3 px-3 w-[10%]">Petugas</th>
                                        <th class="py-3 px-3 text-center w-[4%]">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    @forelse($items as $row)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <td class="py-2.5 px-3 font-medium text-slate-900">
                                                <div>{{ $row->tanggal ? $row->tanggal->translatedFormat('d M Y') : '-' }}</div>
                                                <div class="text-[10px] text-slate-400 font-normal">{{ $row->created_at->format('H:i') }} WIB</div>
                                            </td>
                                            <td class="py-2.5 px-3">
                                                <div class="font-semibold text-slate-900 truncate">{{ $row->campus?->name ?? '-' }}</div>
                                                <div class="text-[10px] text-slate-500 capitalize mt-0.5 truncate">
                                                    {{ str_replace('_', ' ', $row->sumber) }}
                                                    @if ($row->expense_category_name)
                                                        <span class="text-slate-400">&bull; {{ $row->expense_category_name }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-2.5 px-3">
                                                @if ($row->jenis === 'K')
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                        + KREDIT
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">
                                                        - DEBET
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-2.5 px-3 text-slate-600 truncate" title="{{ $row->keterangan }}">
                                                {{ $row->keterangan }}
                                            </td>
                                            <td class="py-2.5 px-3 text-right font-mono font-bold text-sm {{ $row->jenis === 'K' ? 'text-emerald-600' : 'text-rose-600' }}">
                                                {{ $row->jenis === 'K' ? '+' : '-' }}Rp {{ number_format($row->nominal, 0, ',', '.') }}
                                            </td>
                                            <td class="py-2.5 px-3 text-slate-500 text-[11px] truncate" title="{{ $row->creator?->name ?? 'Petugas Kas' }}">
                                                {{ $row->creator?->name ?? 'Petugas Kas' }}
                                            </td>
                                            <td class="py-2.5 px-3 text-center">
                                                <button wire:click="viewKeuangan({{ $row->id }})"
                                                        type="button"
                                                        title="Lihat Rincian Mutasi Kas"
                                                        class="p-1.5 text-slate-400 hover:text-emerald-600 rounded-lg hover:bg-emerald-50 transition cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" class="text-center py-6 text-slate-400">Belum ada mutasi arus kas pada periode ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50">
                            {{ $items->links(data: ['scrollTo' => false]) }}
                        </div>
                    </div>
                </div>

            <!-- ══════════════════════════════════════════════════════════════ -->
            <!-- TAB 4B: PENGOLAHAN ORGANIK (processing)                        -->
            <!-- ══════════════════════════════════════════════════════════════ -->
            @elseif ($activeTab === 'processing')
                <div class="space-y-5 sm:space-y-6">
                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-teal-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Organik Diolah Mandiri</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-teal-700">{{ number_format($tabData['total_input_kg'] ?? 0, 1, ',', '.') }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">kg</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Total bahan organik yang dikelola sendiri</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Total Hasil Olah</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-emerald-700">{{ number_format($tabData['total_output_kg'] ?? 0, 1, ',', '.') }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">kg</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Akumulasi pupuk, pakan & produk olah</p>
                        </div>

                        <div class="col-span-2 lg:col-span-1 bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-sky-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Frekuensi Pengolahan</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-slate-900">{{ $tabData['total_batches'] ?? 0 }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">pencatatan</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Batch pengolahan organik tercatat</p>
                        </div>
                    </div>

                    @if (!empty($tabData['by_category']))
                        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 shadow-sm">
                            <h3 class="text-sm font-bold text-slate-900 mb-3">Rincian Hasil Olah per Kategori Master</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-3">
                                @foreach ($tabData['by_category'] as $catRow)
                                    <div class="p-3 sm:p-3.5 rounded-xl bg-teal-50/60 border border-teal-100 flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-teal-900 truncate">{{ $catRow['category_name'] }}</span>
                                        <span class="font-mono text-sm font-bold text-teal-700 shrink-0">{{ number_format($catRow['total_output_kg'], 1, ',', '.') }} kg</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-slate-900">Riwayat Pengolahan Organik</h3>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 shrink-0">
                                {{ $items->total() }} Batch
                            </span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse ($items as $proc)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $proc->outputCategory?->name ?? 'Olahan Organik' }}</div>
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-0.5 text-xs text-slate-500">
                                            <span>{{ $proc->process_date ? $proc->process_date->translatedFormat('d M Y') : '-' }}</span>
                                            <span>&bull;</span>
                                            <span class="font-mono font-bold text-teal-700">{{ number_format($proc->output_weight_kg, 1, ',', '.') }} kg</span>
                                        </div>
                                    </div>
                                    <button wire:click="viewProcessing({{ $proc->id }})"
                                            type="button"
                                            title="Lihat Rincian Pengolahan"
                                            aria-label="Lihat Rincian Pengolahan"
                                            class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-teal-700 bg-slate-50 hover:bg-teal-50 border border-slate-200 transition cursor-pointer shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            @empty
                                <div class="px-4 py-8 text-center text-xs text-slate-400">Belum ada transaksi pengolahan organik pada periode ini.</div>
                            @endforelse
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full min-w-[780px] text-left text-xs border-collapse">
                                <thead class="bg-slate-50/75 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
                                    <tr>
                                        <th class="py-3 px-4">Tanggal</th>
                                        <th class="py-3 px-4">Kampus</th>
                                        <th class="py-3 px-4">Bahan Organik Diolah</th>
                                        <th class="py-3 px-4 text-right">Berat Awal</th>
                                        <th class="py-3 px-4">Diolah Jadi</th>
                                        <th class="py-3 px-4 text-right">Berat Hasil</th>
                                        <th class="py-3 px-4">Petugas</th>
                                        <th class="py-3 px-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    @forelse ($items as $proc)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <td class="py-2.5 px-4 font-medium text-slate-900 whitespace-nowrap">
                                                {{ $proc->process_date ? $proc->process_date->translatedFormat('d M Y') : '-' }}
                                            </td>
                                            <td class="py-2.5 px-4">{{ $proc->campus?->name ?? '-' }}</td>
                                            <td class="py-2.5 px-4">
                                                @foreach ($proc->items as $pItem)
                                                    <span class="inline-block px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] mr-1 mb-0.5">
                                                        {{ $pItem->wasteType?->name ?? '-' }} ({{ number_format($pItem->weight_kg, 1, ',', '.') }} kg)
                                                    </span>
                                                @endforeach
                                            </td>
                                            <td class="py-2.5 px-4 text-right font-mono font-semibold text-slate-900 whitespace-nowrap">
                                                {{ number_format($proc->input_weight_kg, 1, ',', '.') }} kg
                                            </td>
                                            <td class="py-2.5 px-4">
                                                <span class="inline-block px-2 py-0.5 rounded-md bg-teal-50 text-teal-800 border border-teal-200 text-[11px] font-semibold">
                                                    {{ $proc->outputCategory?->name ?? '-' }}
                                                </span>
                                            </td>
                                            <td class="py-2.5 px-4 text-right font-mono font-bold text-teal-700 whitespace-nowrap">
                                                {{ number_format($proc->output_weight_kg, 1, ',', '.') }} kg
                                            </td>
                                            <td class="py-2.5 px-4 text-slate-500 text-[11px]">{{ $proc->creator?->name ?? '-' }}</td>
                                            <td class="py-2.5 px-4 text-center">
                                                <button wire:click="viewProcessing({{ $proc->id }})"
                                                        type="button"
                                                        title="Lihat Rincian Pengolahan"
                                                        class="p-1.5 text-slate-400 hover:text-teal-600 rounded-lg hover:bg-teal-50 transition cursor-pointer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" class="text-center py-6 text-slate-400">Belum ada transaksi pengolahan organik pada periode ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50">
                            {{ $items->links(data: ['scrollTo' => false]) }}
                        </div>
                    </div>
                </div>

            <!-- ══════════════════════════════════════════════════════════════ -->
            <!-- TAB 5: PERSENTASE (persen)                                    -->
            <!-- ══════════════════════════════════════════════════════════════ -->
            @elseif ($activeTab === 'persen')
                <div class="space-y-5 sm:space-y-6">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-teal-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Sampah Terkelola</span>
                            <div class="mt-1.5 sm:mt-2 flex flex-wrap items-baseline gap-1">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-teal-700">{{ number_format($tabData['pct_terkelola'] ?? 0, 1, ',', '.') }}%</span>
                                <span class="text-[11px] sm:text-xs font-mono text-slate-500">({{ number_format($tabData['managed_kg'] ?? 0, 1, ',', '.') }} kg)</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Dijual + Diolah mandiri (dari total ditangani)</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Terjual (Bank Sampah)</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-emerald-600">{{ number_format($tabData['sold_kg'] ?? 0, 1, ',', '.') }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">kg</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Anorganik terjual ke pengepul mitra</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-sky-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Diolah Mandiri</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-sky-700">{{ number_format($tabData['processed_kg'] ?? 0, 1, ',', '.') }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">kg</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Hasil olah: {{ number_format($tabData['processed_output_kg'] ?? 0, 1, ',', '.') }} kg</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Tidak Terkelola (TPA)</span>
                            <div class="mt-1.5 sm:mt-2 flex flex-wrap items-baseline gap-1">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-amber-700">{{ number_format($tabData['pct_tidak_terkelola'] ?? 0, 1, ',', '.') }}%</span>
                                <span class="text-[11px] sm:text-xs font-mono text-slate-500">({{ number_format($tabData['unmanaged_kg'] ?? 0, 1, ',', '.') }} kg)</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Total diangkut armada ke TPA</p>
                        </div>
                    </div>

                    <!-- Responsive Full-Width YoY Residual Waste Reduction Chart -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 mb-4 sm:mb-5">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Tren Persentase Residu (Year-over-Year)</h3>
                                <p class="hidden sm:block text-xs text-slate-400 mt-0.5">Penurunan rasio residu sampah kampus menuju standar kampus lestari &lt; 10%</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3 text-xs">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3 h-0.5 bg-rose-400 border-b border-dashed border-rose-500"></span>
                                    <span class="text-slate-500">Baseline 2024 (11.5% - 8.0%)</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3 h-1 bg-emerald-500 rounded"></span>
                                    <span class="font-semibold text-emerald-700">{{ $tabData['current_realization_label'] ?? 'Realisasi 2026' }}</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-100 border border-emerald-400"></span>
                                    <span class="text-slate-500">Target Zero Waste &lt; 10%</span>
                                </div>
                            </div>
                        </div>

                        <div x-data="{
                            activeResidu: null
                        }"
                        class="w-full relative overflow-visible"
                        @mouseleave="activeResidu = null">

                            <!-- Floating Tooltip Popup for Persentase Residu -->
                            <div x-show="activeResidu !== null" 
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute z-30 pointer-events-none -translate-x-1/2 -translate-y-full mb-3 pb-2"
                                 :style="activeResidu ? `left: ${Math.min(Math.max(activeResidu.x, 22), 78)}%; top: ${activeResidu.y}%;` : ''">
                                <div class="relative bg-slate-900/95 backdrop-blur-sm text-white rounded-xl shadow-xl px-3.5 py-2 text-xs border border-slate-700/80 whitespace-nowrap min-w-[180px]">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-[10px] text-slate-300 font-medium" x-text="activeResidu ? activeResidu.label : ''"></span>
                                        <span :class="activeResidu && activeResidu.hasData ? 'bg-emerald-950 text-emerald-300 border-emerald-700/60' : 'bg-slate-800 text-slate-300 border-slate-600'" class="px-1.5 py-0.5 rounded text-[9px] font-bold border" x-text="activeResidu ? activeResidu.desc : ''"></span>
                                    </div>
                                    <div class="flex items-baseline gap-2 mt-1">
                                        <span class="text-emerald-400 font-bold font-mono text-base" x-text="activeResidu ? activeResidu.val : ''"></span>
                                        <span class="text-[10px] text-rose-300 line-through" x-text="activeResidu ? `vs ${activeResidu.baseline}` : ''"></span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5" x-text="activeResidu ? (activeResidu.hasData ? `Residu: ${activeResidu.residuKg} kg dari ${activeResidu.totalKg} kg` : 'Belum ada data penimbangan') : ''"></div>
                                    <div class="absolute left-1/2 -bottom-1 -translate-x-1/2 w-2 h-2 bg-slate-900/95 rotate-45 border-r border-b border-slate-700/80"></div>
                                </div>
                            </div>

                            @php
                                $rPoints = $tabData['residu_points'] ?? [];
                                $hasResiduData = !empty($tabData['has_residu_data']);
                                $activePoly = implode(' ', array_map(fn($p) => $p['x'].','.$p['y'], $rPoints));
                                $basePoly = implode(' ', array_map(fn($p) => $p['x'].','.$p['y_baseline'], $rPoints));
                                $areaPoly = ($hasResiduData && count($rPoints) > 0) ? "70,210 {$activePoly} 970,210" : '';
                            @endphp

                            <svg viewBox="0 0 1000 240" class="w-full h-60 sm:h-64" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="residuAreaGrad" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0%" stop-color="#10b981" stop-opacity="0.35" />
                                        <stop offset="100%" stop-color="#10b981" stop-opacity="0.02" />
                                    </linearGradient>
                                </defs>

                                <!-- Grid Lines & Threshold -->
                                <g stroke="#f1f5f9" stroke-width="1">
                                    <line x1="60" y1="30" x2="970" y2="30" stroke-dasharray="3" />
                                    <line x1="60" y1="150" x2="970" y2="150" stroke-dasharray="3" />
                                    <line x1="60" y1="210" x2="970" y2="210" />
                                </g>

                                <!-- 10% Target Zero Waste Threshold Guideline -->
                                <line x1="60" y1="90" x2="970" y2="90" stroke="#10b981" stroke-width="1.5" stroke-dasharray="4" opacity="0.5" />
                                <text x="965" y="85" font-size="10" fill="#059669" font-family="sans-serif" text-anchor="end" font-weight="600">
                                    Target Zero Waste &lt; 10%
                                </text>

                                <!-- Y Axis Labels -->
                                <g font-size="10" fill="#94a3b8" font-family="monospace" text-anchor="end">
                                    <text x="50" y="34">15%</text>
                                    <text x="50" y="94">10%</text>
                                    <text x="50" y="154">5%</text>
                                    <text x="50" y="214">0%</text>
                                </g>

                                <!-- Area Gradient Fill under Active Line -->
                                @if($areaPoly)
                                    <polygon points="{{ $areaPoly }}" fill="url(#residuAreaGrad)" />
                                @endif

                                <!-- Baseline 2024 Curve (Dashed Rose) -->
                                @if($basePoly)
                                    <polyline points="{{ $basePoly }}" fill="none" stroke="#f43f5e" stroke-width="2" stroke-dasharray="6" opacity="0.65" />
                                @endif

                                <!-- Realization Trend Curve (Solid Emerald) -->
                                @if($activePoly && $hasResiduData)
                                    <polyline points="{{ $activePoly }}" fill="none" stroke="#10b981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                                @endif

                                <!-- Interactive Vertical Guideline on Hover -->
                                <g x-show="activeResidu !== null" class="transition-opacity pointer-events-none">
                                    <line :x1="activeResidu ? (activeResidu.x / 100) * 1000 : 0" y1="30" :x2="activeResidu ? (activeResidu.x / 100) * 1000 : 0" y2="210" stroke="#10b981" stroke-width="1.5" stroke-dasharray="3" opacity="0.7" />
                                    <circle :cx="activeResidu ? (activeResidu.x / 100) * 1000 : 0" :cy="activeResidu ? (activeResidu.y / 100) * 240 : 0" r="7" fill="#10b981" fill-opacity="0.25" stroke="#059669" stroke-width="2" />
                                </g>

                                <!-- Points on EVERY Month (Jan s.d. Okt) -->
                                @foreach($rPoints as $rp)
                                    <!-- Baseline dot -->
                                    <circle cx="{{ $rp['x'] }}" cy="{{ $rp['y_baseline'] }}" r="3" fill="#ffffff" stroke="#f43f5e" stroke-width="1.5" opacity="0.8" />
                                    <!-- Active dot -->
                                    @if(!empty($rp['has_data']))
                                        <circle cx="{{ $rp['x'] }}" cy="{{ $rp['y'] }}" r="4" fill="#ffffff" stroke="#10b981" stroke-width="2.5" class="transition-all" />
                                    @else
                                        <circle cx="{{ $rp['x'] }}" cy="{{ $rp['y'] }}" r="2.5" fill="#f8fafc" stroke="#cbd5e1" stroke-width="1.5" class="transition-all" />
                                    @endif
                                    <!-- Hover hit zone -->
                                    <rect x="{{ $rp['x'] - 45 }}" y="20" width="90" height="200" fill="transparent" class="cursor-pointer"
                                          @mouseenter="activeResidu = { label: '{{ $rp['month'] }}', val: '{{ number_format($rp['pct'], 1) }}%', baseline: '{{ number_format($rp['baseline_pct'], 1) }}%', residuKg: '{{ number_format($rp['residu_kg'], 1, ',', '.') }}', totalKg: '{{ number_format($rp['total_kg'], 1, ',', '.') }}', desc: '{{ $rp['desc'] }}', hasData: {{ !empty($rp['has_data']) ? 'true' : 'false' }}, x: {{ round(($rp['x'] / 1000) * 100, 2) }}, y: {{ round(($rp['y'] / 240) * 100, 2) }} }"
                                          @click="activeResidu = { label: '{{ $rp['month'] }}', val: '{{ number_format($rp['pct'], 1) }}%', baseline: '{{ number_format($rp['baseline_pct'], 1) }}%', residuKg: '{{ number_format($rp['residu_kg'], 1, ',', '.') }}', totalKg: '{{ number_format($rp['total_kg'], 1, ',', '.') }}', desc: '{{ $rp['desc'] }}', hasData: {{ !empty($rp['has_data']) ? 'true' : 'false' }}, x: {{ round(($rp['x'] / 1000) * 100, 2) }}, y: {{ round(($rp['y'] / 240) * 100, 2) }} }" />
                                @endforeach

                                <!-- X Axis Labels -->
                                <g font-size="11" fill="#94a3b8" font-family="monospace" text-anchor="middle">
                                    @foreach($rPoints as $rp)
                                        <text x="{{ $rp['x'] }}" y="230">{{ $rp['label'] }}</text>
                                    @endforeach
                                </g>
                            </svg>
                        </div>
                    </div>

                    <!-- Perbandingan Antar Kampus Matrix Table -->
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-slate-900">Perbandingan Antar Kampus</h3>
                            <span class="text-xs text-slate-400 shrink-0">Kampus 1 s.d. 6 UAD</span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @foreach($tabData['campus_rows'] ?? [] as $crow)
                                <div class="px-4 py-3 flex items-center justify-between gap-3 {{ $campusId == $crow['id'] ? 'bg-emerald-50/50' : '' }}">
                                    <div class="min-w-0">
                                        <div class="font-bold text-sm text-slate-900 truncate">{{ $crow['name'] }}</div>
                                        <div class="text-xs text-slate-500 mt-0.5">
                                            Terkelola <span class="font-mono font-semibold text-teal-700">{{ number_format($crow['pct_terkelola'] ?? 0, 1) }}%</span>
                                            &bull; TPA <span class="font-mono font-semibold text-amber-700">{{ number_format($crow['pct_tidak_terkelola'] ?? 0, 1) }}%</span>
                                        </div>
                                    </div>
                                    <div class="shrink-0 text-right font-mono text-xs font-bold {{ $crow['saldo'] >= 0 ? 'text-slate-900' : 'text-rose-600' }}">
                                        Rp {{ number_format($crow['saldo'], 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full min-w-[780px] text-left text-xs">
                                <thead class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-[11px] border-b border-slate-100">
                                    <tr>
                                        <th class="py-3 px-3">Kampus</th>
                                        <th class="py-3 px-3 text-right">Timbang (Kg)</th>
                                        <th class="py-3 px-3 text-right">Dijual (Kg)</th>
                                        <th class="py-3 px-3 text-right">Diolah (Kg)</th>
                                        <th class="py-3 px-3 text-right">Terkelola</th>
                                        <th class="py-3 px-3 text-right">Diangkut TPA</th>
                                        <th class="py-3 px-3 text-right">Saldo Kas</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    @foreach($tabData['campus_rows'] ?? [] as $crow)
                                        <tr class="hover:bg-slate-50/50 transition {{ $campusId == $crow['id'] ? 'bg-emerald-50/50 font-semibold' : '' }}">
                                            <td class="py-3 px-3 font-bold text-slate-900 whitespace-nowrap" title="{{ $crow['name'] }}">{{ $crow['name'] }}</td>
                                            <td class="py-3 px-3 text-right font-mono">{{ number_format($crow['total_kg'], 1, ',', '.') }}</td>
                                            <td class="py-3 px-3 text-right font-mono text-emerald-600 font-semibold">{{ number_format($crow['sold_kg'] ?? 0, 1, ',', '.') }}</td>
                                            <td class="py-3 px-3 text-right font-mono text-sky-600 font-semibold">{{ number_format($crow['processed_kg'] ?? 0, 1, ',', '.') }}</td>
                                            <td class="py-3 px-3 text-right font-mono text-teal-700 font-semibold">
                                                {{ number_format($crow['managed_kg'] ?? 0, 1, ',', '.') }} ({{ number_format($crow['pct_terkelola'] ?? 0, 1) }}%)
                                            </td>
                                            <td class="py-3 px-3 text-right font-mono text-amber-700 font-semibold">
                                                {{ number_format($crow['unmanaged_kg'] ?? 0, 1, ',', '.') }} ({{ number_format($crow['pct_tidak_terkelola'] ?? 0, 1) }}%)
                                            </td>
                                            <td class="py-3 px-3 text-right font-mono font-bold whitespace-nowrap {{ $crow['saldo'] >= 0 ? 'text-slate-900' : 'text-rose-600' }}">
                                                Rp {{ number_format($crow['saldo'], 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                    @if (!empty($tabData['univ_summary']))
                                        <tr class="bg-slate-50 font-bold border-t-2 border-slate-200 text-slate-900">
                                            <td class="py-3 px-3 uppercase tracking-wider whitespace-nowrap">Agregat Universitas</td>
                                            <td class="py-3 px-3 text-right font-mono">{{ number_format($tabData['univ_summary']['total_kg'], 1, ',', '.') }}</td>
                                            <td class="py-3 px-3 text-right font-mono text-emerald-600">{{ number_format($tabData['univ_summary']['sold_kg'] ?? 0, 1, ',', '.') }}</td>
                                            <td class="py-3 px-3 text-right font-mono text-sky-600">{{ number_format($tabData['univ_summary']['processed_kg'] ?? 0, 1, ',', '.') }}</td>
                                            <td class="py-3 px-3 text-right font-mono text-teal-700">
                                                {{ number_format($tabData['univ_summary']['managed_kg'] ?? 0, 1, ',', '.') }} ({{ number_format($tabData['univ_summary']['pct_terkelola'] ?? 0, 1) }}%)
                                            </td>
                                            <td class="py-3 px-3 text-right font-mono text-amber-700">
                                                {{ number_format($tabData['univ_summary']['unmanaged_kg'] ?? 0, 1, ',', '.') }} ({{ number_format($tabData['univ_summary']['pct_tidak_terkelola'] ?? 0, 1) }}%)
                                            </td>
                                            <td class="py-3 px-3 text-right font-mono text-emerald-700 whitespace-nowrap">Rp {{ number_format($tabData['univ_summary']['saldo'], 0, ',', '.') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <!-- ══════════════════════════════════════════════════════════════ -->
            <!-- TAB 6: KAP (kap)                                              -->
            <!-- ══════════════════════════════════════════════════════════════ -->
            @elseif ($activeTab === 'kap')
                <div class="space-y-5 sm:space-y-6">
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-sky-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Total Responden</span>
                            <div class="mt-1.5 sm:mt-2 flex items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-slate-900">{{ $tabData['respondent_count'] ?? 0 }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">civitas</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Skor Rata-rata: {{ number_format($tabData['overall_avg'] ?? 0, 1) }}/100</p>
                        </div>

                        <div class="bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Pernah Sosialisasi</span>
                            <div class="mt-1.5 sm:mt-2 flex flex-wrap items-baseline gap-1">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-emerald-600">{{ $tabData['training_count'] ?? 0 }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">({{ $tabData['training_pct'] ?? 0 }}%)</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Telah mengikuti edukasi pilah sampah</p>
                        </div>

                        <div class="col-span-2 sm:col-span-1 bg-white border border-slate-200 rounded-2xl p-3.5 sm:p-5 shadow-sm relative overflow-hidden">
                            <div class="absolute top-0 left-0 right-0 h-1 bg-teal-500"></div>
                            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-slate-400">Bersedia Relawan</span>
                            <div class="mt-1.5 sm:mt-2 flex flex-wrap items-baseline gap-1.5">
                                <span class="text-xl sm:text-2xl font-bold font-mono text-teal-600">{{ $tabData['volunteer_count'] ?? 0 }}</span>
                                <span class="text-[11px] sm:text-xs text-slate-500">orang ({{ $tabData['volunteer_pct'] ?? 0 }}%)</span>
                            </div>
                            <p class="hidden sm:block text-[11px] text-slate-400 mt-1">Siap berkontribusi program kampus</p>
                        </div>
                    </div>

                    <!-- Responsive Full-Width SVG Bar Chart: Indeks per Konstruk Perilaku (Skala 0 - 100) -->
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 sm:gap-3 mb-4 sm:mb-5">
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Grafik Indeks per Konstruk Perilaku</h3>
                                <p class="hidden sm:block text-xs text-slate-400 mt-0.5">Indeks Komposit 4 Konstruk Sikap &amp; Perilaku Pemilahan (Skala 0–100) • {{ $selectedPeriodLabel }} &bull; {{ $selectedCampusName }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-3 text-xs">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3 h-2 rounded bg-gradient-to-r from-emerald-500 to-teal-600"></span>
                                    <span class="text-slate-600 font-medium">Indeks (0–100)</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3 h-0.5 bg-emerald-500 border-b border-dashed border-emerald-600"></span>
                                    <span class="text-slate-500">Target Minimum (≥ 70)</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span class="text-emerald-700 font-semibold">Baik (≥70)</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                    <span class="text-amber-700 font-semibold">Cukup (50-69)</span>
                                </div>
                            </div>
                        </div>

                        <div x-data="{
                            activeBar: null
                        }"
                        class="w-full relative overflow-visible"
                        @mouseleave="activeBar = null">

                            <!-- Floating Interactive Tooltip for Construct Bar -->
                            <div x-show="activeBar !== null" 
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute z-30 pointer-events-none -translate-x-1/2 -translate-y-full mb-3 pb-2"
                                 :style="activeBar ? `left: ${Math.min(Math.max(activeBar.center_x / 10, 22), 78)}%; top: ${(activeBar.bar_y / 240) * 100}%;` : ''">
                                <div class="relative bg-slate-900/95 backdrop-blur-sm text-white rounded-xl shadow-xl px-4 py-2.5 text-xs border border-slate-700/80 whitespace-nowrap min-w-[210px]">
                                    <div class="flex items-center justify-between gap-3 border-b border-slate-800 pb-1.5 mb-1.5">
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full" :style="`background-color: ${activeBar ? activeBar.color_from : '#10b981'}`"></span>
                                            <span class="font-bold text-slate-200" x-text="activeBar ? `${activeBar.name} (${activeBar.sub})` : ''"></span>
                                        </div>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold"
                                              :class="activeBar && activeBar.score >= 70 ? 'bg-emerald-950 text-emerald-300 border border-emerald-700/60' : (activeBar && activeBar.score >= 50 ? 'bg-amber-950 text-amber-300 border border-amber-700/60' : 'bg-rose-950 text-rose-300 border border-rose-700/60')"
                                              x-text="activeBar ? activeBar.interpretation : ''"></span>
                                    </div>
                                    <div class="flex items-baseline gap-2">
                                        <span class="text-white font-bold font-mono text-xl" x-text="activeBar ? Number(activeBar.score).toFixed(1) : ''"></span>
                                        <span class="text-slate-400 text-xs">/ 100</span>
                                        <span class="text-slate-400 text-[11px] ml-auto font-mono" x-text="activeBar ? `(Skor asli: ${activeBar.orig_val} [${activeBar.scale_orig}])` : ''"></span>
                                    </div>
                                    <p class="text-[11px] text-slate-300 mt-1 max-w-[240px] whitespace-normal leading-tight" x-text="activeBar ? activeBar.desc : ''"></p>
                                    <div class="absolute left-1/2 -bottom-1 -translate-x-1/2 w-2 h-2 bg-slate-900/95 rotate-45 border-r border-b border-slate-700/80"></div>
                                </div>
                            </div>

                            <svg viewBox="0 0 1000 240" class="w-full h-60 sm:h-72" preserveAspectRatio="none">
                                <defs>
                                    @foreach($tabData['constructs'] ?? [] as $c)
                                        <linearGradient id="{{ $c['grad_id'] }}" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="{{ $c['color_from'] }}" stop-opacity="1" />
                                            <stop offset="100%" stop-color="{{ $c['color_to'] }}" stop-opacity="0.85" />
                                        </linearGradient>
                                    @endforeach
                                </defs>

                                <!-- Grid Lines & Threshold (Skala 0 - 100) -->
                                <g stroke="#f1f5f9" stroke-width="1">
                                    <line x1="70" y1="40" x2="960" y2="40" stroke-dasharray="3" />
                                    <line x1="70" y1="77.5" x2="960" y2="77.5" stroke-dasharray="3" />
                                    <line x1="70" y1="115" x2="960" y2="115" stroke-dasharray="3" />
                                    <line x1="70" y1="152.5" x2="960" y2="152.5" stroke-dasharray="3" />
                                    <line x1="70" y1="190" x2="960" y2="190" stroke="#cbd5e1" stroke-width="1.5" />
                                </g>

                                <!-- Target Minimum Kampus Lestari (>= 70) Line -->
                                <line x1="70" y1="85" x2="960" y2="85" stroke="#10b981" stroke-width="1.5" stroke-dasharray="4" opacity="0.65" />
                                <text x="955" y="80" font-size="10" fill="#059669" font-family="sans-serif" text-anchor="end" font-weight="600">
                                    Target Minimum Kampus Lestari ≥ 70
                                </text>

                                <!-- Y-Axis Scale Labels -->
                                <g font-size="10" fill="#94a3b8" font-family="monospace" text-anchor="end">
                                    <text x="58" y="44">100</text>
                                    <text x="58" y="81">75</text>
                                    <text x="58" y="119">50</text>
                                    <text x="58" y="156">25</text>
                                    <text x="58" y="193">0</text>
                                </g>

                                <!-- SVG Bars & Interactive Overlays -->
                                @foreach($tabData['constructs'] ?? [] as $c)
                                    <!-- Background Bar Track -->
                                    <rect x="{{ $c['bar_x'] }}" y="40" width="{{ $c['bar_width'] }}" height="150" rx="8" fill="#f8fafc" stroke="#f1f5f9" stroke-width="1" />

                                    <!-- Value Bar with Gradient & Rounded Corners -->
                                    <rect x="{{ $c['bar_x'] }}" y="{{ $c['bar_y'] }}" width="{{ $c['bar_width'] }}" height="{{ $c['bar_height'] }}" rx="8" fill="url(#{{ $c['grad_id'] }})" class="transition-all duration-300 filter drop-shadow-sm hover:brightness-105" />

                                    <!-- Top Numeric Label -->
                                    <text x="{{ $c['center_x'] }}" y="{{ max(28, $c['bar_y'] - 8) }}" text-anchor="middle" font-size="13" font-weight="bold" fill="#0f172a" font-family="monospace">
                                        {{ number_format($c['score'], 1) }}
                                    </text>

                                    <!-- Interpretation Tag on Bar Top if space permits -->
                                    <text x="{{ $c['center_x'] }}" y="{{ min(182, $c['bar_y'] + 16) }}" text-anchor="middle" font-size="9" font-weight="bold" fill="#ffffff" opacity="0.95">
                                        {{ $c['interpretation'] }}
                                    </text>

                                    <!-- X-Axis Labels Below Baseline -->
                                    <text x="{{ $c['center_x'] }}" y="208" text-anchor="middle" font-size="12" font-weight="bold" fill="#1e293b">
                                        {{ $c['name'] }}
                                    </text>
                                    <text x="{{ $c['center_x'] }}" y="224" text-anchor="middle" font-size="10" fill="#64748b">
                                        ({{ $c['sub'] }})
                                    </text>

                                    <!-- Transparent Hover/Tap Rect for Easy Trigger -->
                                    <rect x="{{ $c['bar_x'] - 15 }}" y="30" width="{{ $c['bar_width'] + 30 }}" height="170" fill="transparent" class="cursor-pointer" @mouseenter="activeBar = {{ json_encode($c) }}" @click="activeBar = {{ json_encode($c) }}" />
                                @endforeach
                            </svg>
                        </div>
                    </div>

                    <!-- Indeks per Konstruk & Detail K1-K6 Grid -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Indeks per Konstruk (Prototype UI Table) -->
                        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">Indeks per Konstruk</h3>
                                    <p class="text-xs text-slate-400 mt-0.5">Rincian skor dan skala pengukuran perilaku civitas</p>
                                </div>
                                <span class="text-xs text-slate-400 font-medium">Skala 0–100</span>
                            </div>
                            <div class="md:hidden divide-y divide-slate-100">
                                @foreach($tabData['constructs'] ?? [] as $c)
                                    <div class="px-4 py-3 flex items-center justify-between gap-3">
                                        <div class="min-w-0">
                                            <div class="font-bold text-sm text-slate-900 truncate">{{ $c['name'] }}</div>
                                            <div class="text-xs text-slate-400 mt-0.5 truncate">{{ $c['sub'] }}</div>
                                        </div>
                                        <div class="shrink-0 flex items-center gap-2">
                                            <span class="font-mono text-sm font-bold text-slate-900">{{ number_format($c['score'], 1) }}</span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $c['tag_class'] }}">{{ $c['interpretation'] }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="hidden md:block overflow-x-auto">
                                <table class="w-full min-w-[540px] text-left text-xs table-fixed">
                                    <thead class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-[11px] border-b border-slate-100">
                                        <tr>
                                            <th class="py-3 px-3.5 w-[30%]">Konstruk</th>
                                            <th class="py-3 px-3.5 text-right w-[18%]">Skor</th>
                                            <th class="py-3 px-3.5 text-right w-[18%]">Skala Asli</th>
                                            <th class="py-3 px-3.5 text-right w-[18%]">Indeks</th>
                                            <th class="py-3 px-3.5 text-center w-[16%]">Interpretasi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach($tabData['constructs'] ?? [] as $c)
                                            <tr class="hover:bg-slate-50/80 transition-colors">
                                                <td class="py-3 px-3.5">
                                                    <div class="font-bold text-slate-900">{{ $c['name'] }}</div>
                                                    <div class="text-[11px] text-slate-400">{{ $c['sub'] }} &bull; {{ $c['desc'] }}</div>
                                                </td>
                                                <td class="py-3 px-3.5 text-right font-mono font-medium text-slate-700">
                                                    {{ $c['orig_val'] }}
                                                </td>
                                                <td class="py-3 px-3.5 text-right text-slate-500 text-[11px]">
                                                    {{ $c['scale_orig'] }}
                                                </td>
                                                <td class="py-3 px-3.5 text-right font-mono font-bold text-slate-900">
                                                    {{ number_format($c['score'], 1) }}
                                                </td>
                                                <td class="py-3 px-3.5 text-center">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $c['tag_class'] }}">
                                                        {{ $c['interpretation'] }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Detail Item Knowledge (K1 - K6) -->
                        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                            <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900">Detail per Item Knowledge</h3>
                                    <p class="text-xs text-slate-400 mt-0.5">Tingkat ketepatan jawaban pernyataan pengetahuan (K1–K6)</p>
                                </div>
                                <span class="text-xs text-slate-400 font-medium">Akurasi (%)</span>
                            </div>
                            <div class="p-4 sm:p-5 space-y-3.5">
                                @foreach($tabData['k_items'] ?? [] as $k)
                                    <div>
                                        <div class="flex items-center justify-between text-xs mb-1">
                                            <div class="flex items-center gap-2 truncate pr-2">
                                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-700 font-mono shrink-0">{{ $k['code'] }}</span>
                                                <span class="text-slate-800 font-medium truncate" title="{{ $k['item'] }}">{{ $k['item'] }}</span>
                                            </div>
                                            <span class="font-mono font-bold text-emerald-600 shrink-0">{{ $k['rate'] }}%</span>
                                        </div>
                                        <div class="w-full bg-slate-100 rounded-lg h-2.5 overflow-hidden border border-slate-200/60 p-0.5">
                                            <div class="bg-gradient-to-r from-emerald-500 to-sky-500 h-full rounded-md transition-all duration-500" style="width: {{ min(100, max(0, (float)$k['rate'])) }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Perbandingan KAP Antar Kampus -->
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-slate-900">Perbandingan Skor KAP Antar Kampus</h3>
                            <span class="text-xs text-slate-400 shrink-0">Kampus 1 s.d. 6</span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @foreach($tabData['campus_kap'] ?? [] as $ck)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="font-bold text-sm text-slate-900 truncate">{{ $ck['name'] }}</div>
                                        <div class="text-xs text-slate-400 mt-0.5">{{ $ck['n'] }} responden</div>
                                    </div>
                                    <div class="shrink-0 font-mono text-sm font-bold text-emerald-600">{{ number_format($ck['score'], 1) }}</div>
                                </div>
                            @endforeach
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full min-w-[600px] text-left text-xs table-fixed">
                                <thead class="bg-slate-50 text-slate-500 font-semibold uppercase tracking-wider text-[11px] border-b border-slate-100">
                                    <tr>
                                        <th class="py-3 px-3 w-[25%]">Kampus</th>
                                        <th class="py-3 px-3 text-right w-[15%]">Responden</th>
                                        <th class="py-3 px-3 text-right w-[15%]">Skor Komposit</th>
                                        <th class="py-3 px-3 text-right w-[15%]">Pengetahuan</th>
                                        <th class="py-3 px-3 text-right w-[15%]">Sikap</th>
                                        <th class="py-3 px-3 text-right w-[15%]">Perilaku</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    @foreach($tabData['campus_kap'] ?? [] as $ck)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <td class="py-3 px-3 font-bold text-slate-900 truncate" title="{{ $ck['name'] }}">{{ $ck['name'] }}</td>
                                            <td class="py-3 px-3 text-right font-mono">{{ $ck['n'] }} orang</td>
                                            <td class="py-3 px-3 text-right font-mono font-bold text-emerald-600">{{ number_format($ck['score'], 1) }}</td>
                                            <td class="py-3 px-3 text-right font-mono text-slate-600">{{ number_format($ck['k'], 1) }}</td>
                                            <td class="py-3 px-3 text-right font-mono text-slate-600">{{ number_format($ck['a'], 1) }}</td>
                                            <td class="py-3 px-3 text-right font-mono text-slate-600">{{ number_format($ck['p'], 1) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Riwayat Respons Civitas Detail Table (Uniform with kap/index.blade.php) -->
                    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-slate-900">Riwayat Respons Civitas</h3>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 shrink-0">
                                {{ $items->total() }} Responden
                            </span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse($items as $survey)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $survey->respondent_name ?: 'Anonim' }}</div>
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-0.5 text-xs text-slate-500">
                                            <span>{{ $survey->survey_date ? $survey->survey_date->format('d/m/Y') : '-' }}</span>
                                            <span>&bull;</span>
                                            <span class="font-mono font-bold text-slate-900">Skor {{ number_format($survey->overall_score, 1) }}</span>
                                        </div>
                                    </div>
                                    <button type="button"
                                            wire:click="viewSurvey({{ $survey->id }})"
                                            title="Lihat Rincian Jawaban Responden"
                                            aria-label="Lihat Rincian Jawaban Responden"
                                            class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-700 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition cursor-pointer shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            @empty
                                <div class="px-4 py-8 text-center text-xs text-slate-400">Belum ada data respons kuesioner pada periode ini.</div>
                            @endforelse
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto">
                            <table class="w-full min-w-[820px] text-left text-xs border-collapse table-fixed">
                                <thead class="bg-slate-50/75 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider text-[11px]">
                                    <tr>
                                        <th class="py-3 px-3 w-[11%]">Tanggal</th>
                                        <th class="py-3 px-3 w-[20%]">Responden</th>
                                        <th class="py-3 px-3 w-[20%]">Kampus & Unit</th>
                                        <th class="py-3 px-2 text-center w-[9%]">Pengetahuan</th>
                                        <th class="py-3 px-2 text-center w-[9%]">Sikap</th>
                                        <th class="py-3 px-2 text-center w-[9%]">Perilaku</th>
                                        <th class="py-3 px-2 text-right w-[9%]">Skor KAP</th>
                                        <th class="py-3 px-2 text-center w-[9%]">Kategori</th>
                                        <th class="py-3 px-1 text-center w-[4%]">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    @forelse($items as $survey)
                                        <tr class="hover:bg-slate-50/50 transition">
                                            <td class="py-2.5 px-3 font-mono text-slate-500 text-[11px]">
                                                {{ $survey->survey_date ? $survey->survey_date->format('d/m/Y') : '-' }}
                                            </td>
                                            <td class="py-2.5 px-3 truncate">
                                                <div class="font-semibold text-slate-900 truncate" title="{{ $survey->respondent_name ?: 'Anonim' }}">
                                                    {{ $survey->respondent_name ?: 'Anonim' }}
                                                </div>
                                                <div class="text-[10px] text-slate-400 flex items-center gap-1.5 mt-0.5 truncate">
                                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-medium shrink-0">
                                                        {{ $survey->role_label }}
                                                    </span>
                                                    @if($survey->respondent_identifier)
                                                        <span class="truncate">&bull; {{ $survey->respondent_identifier }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-2.5 px-3 truncate">
                                                <div class="font-medium text-slate-800 truncate" title="{{ $survey->campus?->name ?? '-' }}">{{ $survey->campus?->name ?? '-' }}</div>
                                                <div class="text-[11px] text-slate-400 truncate" title="{{ $survey->faculty_unit ?? '-' }}">{{ $survey->faculty_unit ?? '-' }}</div>
                                            </td>
                                            <td class="py-2.5 px-2 text-center font-mono font-bold text-sky-700">
                                                {{ number_format($survey->knowledge_score, 0) }}%
                                            </td>
                                            <td class="py-2.5 px-2 text-center font-mono font-bold text-teal-700">
                                                {{ number_format($survey->attitude_score, 0) }}%
                                            </td>
                                            <td class="py-2.5 px-2 text-center font-mono font-bold text-amber-700">
                                                {{ number_format($survey->practice_score, 0) }}%
                                            </td>
                                            <td class="py-2.5 px-2 text-right">
                                                <span class="font-mono text-sm font-bold text-slate-900">{{ number_format($survey->overall_score, 1) }}</span>
                                            </td>
                                            <td class="py-2.5 px-2 text-center">
                                                <span class="inline-flex px-1.5 py-0.5 rounded text-[10px] font-bold {{ $survey->category === 'Baik' || $survey->category === 'sangat_baik' ? 'bg-emerald-100 text-emerald-800' : ($survey->category === 'Cukup' || $survey->category === 'sedang' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                                    {{ $survey->category_label }}
                                                </span>
                                            </td>
                                            <td class="py-2.5 px-1 text-center">
                                                <button type="button"
                                                        wire:click="viewSurvey({{ $survey->id }})"
                                                        class="p-1.5 text-slate-400 hover:text-emerald-600 rounded-lg hover:bg-emerald-50 transition cursor-pointer"
                                                        title="Lihat Rincian Jawaban Responden">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="9" class="text-center py-6 text-slate-400">Belum ada data respons kuesioner pada periode ini.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50">
                            {{ $items->links(data: ['scrollTo' => false]) }}
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════════ -->
    <!-- UNIFIED MODALS DETAIL (Teleported to Body, Uniform with System)-->
    <!-- ══════════════════════════════════════════════════════════════ -->

    <!-- 1. Modal Detail Sesi Penimbangan -->
    @if ($viewSessionId && $selectedSession)
        <template x-teleport="body">
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn"
                 x-data
                 @click.self="$wire.closeViewModal()"
                 @keydown.escape.window="$wire.closeViewModal()">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
                    <!-- Header Modal Detail -->
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 font-mono">
                                    SESI #TIMBANG-{{ str_pad($selectedSession->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="text-xs text-slate-400 font-medium">
                                    {{ $selectedSession->weigh_date ? $selectedSession->weigh_date->translatedFormat('d F Y') : '-' }}
                                </span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 mt-1">Rincian Komposisi Penimbangan Sampah</h3>
                        </div>
                        <button wire:click="closeViewModal" type="button" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Body Modal Detail -->
                    <div class="p-5 sm:p-6 space-y-5 overflow-y-auto flex-1">
                        <!-- Kartu Highlight -->
                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-[11px] font-medium text-slate-500">Total Bobot Masuk</span>
                                <div class="font-mono text-xl font-bold text-slate-900 mt-0.5">
                                    {{ number_format($selectedSession->total_weight, 1, ',', '.') }} <span class="text-xs font-sans font-normal text-slate-500">kg</span>
                                </div>
                            </div>
                            <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-200/60">
                                <span class="text-[11px] font-medium text-emerald-700">Jumlah Jenis Terdata</span>
                                <div class="font-mono text-xl font-bold text-emerald-700 mt-0.5">
                                    {{ $selectedSession->items->count() }} <span class="text-xs font-sans font-normal text-emerald-600">Kategori</span>
                                </div>
                            </div>
                        </div>

                        <!-- Info Lokasi & Petugas -->
                        <div class="rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden text-xs">
                            <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                                <span class="text-slate-500 font-medium shrink-0">Kampus Asal</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedSession->campus?->name }}</span>
                            </div>
                            <div class="px-4 py-2.5 flex justify-between gap-3">
                                <span class="text-slate-500 font-medium shrink-0">Titik Sumber Pengumpulan</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedSession->wasteSource?->name ?? 'Titik Kampus Umum' }}</span>
                            </div>
                            <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                                <span class="text-slate-500 font-medium shrink-0">Petugas Pencatat</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedSession->creator?->name ?? 'Petugas TPS' }}</span>
                            </div>
                            @if ($selectedSession->notes)
                                <div class="px-4 py-2.5 flex justify-between gap-3">
                                    <span class="text-slate-500 font-medium shrink-0">Catatan Sesi</span>
                                    <span class="text-slate-700 italic text-right">{{ $selectedSession->notes }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Tabel Breakdown Item -->
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Breakdown Komposisi Item</h4>
                            <div class="rounded-xl border border-slate-200 overflow-x-auto text-xs">
                                <table class="w-full min-w-[440px] text-left">
                                    <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200 text-[11px]">
                                        <tr>
                                            <th class="py-2.5 px-3">Jenis Sampah</th>
                                            <th class="py-2.5 px-3">Kategori</th>
                                            <th class="py-2.5 px-3 text-right">Berat (kg)</th>
                                            <th class="py-2.5 px-3 text-right">Volume (m³)</th>
                                            <th class="py-2.5 px-3 text-right">% Komposisi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-slate-700">
                                        @php
                                            $sessTotal = max(0.1, $selectedSession->total_weight);
                                        @endphp
                                        @foreach ($selectedSession->items as $item)
                                            <tr class="hover:bg-slate-50/50">
                                                <td class="py-2.5 px-3 font-semibold text-slate-800">{{ $item->wasteType?->name }}</td>
                                                <td class="py-2.5 px-3">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium {{ $item->wasteType?->category === 'Organik' ? 'bg-emerald-50 text-emerald-700' : ($item->wasteType?->category === 'Anorganik' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700') }}">
                                                        {{ $item->wasteType?->category }}
                                                    </span>
                                                </td>
                                                <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">{{ number_format($item->weight_kg, 1, ',', '.') }}</td>
                                                <td class="py-2.5 px-3 text-right font-mono text-slate-500">{{ $item->volume_m3 ? number_format($item->volume_m3, 3, ',', '.') : '-' }}</td>
                                                <td class="py-2.5 px-3 text-right font-mono font-medium text-slate-700">
                                                    {{ number_format(($item->weight_kg / $sessTotal) * 100, 1) }}%
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="bg-slate-50/80 font-bold border-t border-slate-200">
                                        <tr>
                                            <td colspan="2" class="py-2.5 px-3 text-slate-800">Total Akumulasi Sesi</td>
                                            <td class="py-2.5 px-3 text-right font-mono text-emerald-700">{{ number_format($selectedSession->total_weight, 1, ',', '.') }} kg</td>
                                            <td class="py-2.5 px-3 text-right font-mono text-slate-600">{{ number_format($selectedSession->items->sum('volume_m3'), 3, ',', '.') }} m³</td>
                                            <td class="py-2.5 px-3 text-right font-mono text-slate-800">100%</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Modal Detail -->
                    <div class="px-5 sm:px-6 py-3.5 border-t border-slate-100 bg-slate-50/50 flex justify-end shrink-0">
                        <button type="button" wire:click="closeViewModal" class="w-full sm:w-auto inline-flex items-center justify-center py-2.5 px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs transition cursor-pointer min-h-[40px]">
                            Tutup Rincian
                        </button>
                    </div>
                </div>
            </div>
        </template>
    @endif

    <!-- 2. Modal Detail Transaksi Penjualan -->
    @if ($viewSaleId && $selectedSale)
        <template x-teleport="body">
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn"
                 x-data
                 @click.self="$wire.closeViewModal()"
                 @keydown.escape.window="$wire.closeViewModal()">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
                    <!-- Header Modal Detail -->
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-100 text-sky-800 font-mono">
                                    FAKTUR #SALE-{{ str_pad($selectedSale->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="text-xs text-slate-400 font-medium">
                                    {{ $selectedSale->sale_date ? $selectedSale->sale_date->translatedFormat('d F Y') : '-' }}
                                </span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 mt-1">Rincian Transaksi Penjualan</h3>
                        </div>
                        <button wire:click="closeViewModal" type="button" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Body Modal Detail -->
                    <div class="p-5 sm:p-6 space-y-5 overflow-y-auto flex-1">
                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-[11px] font-medium text-slate-500">Total Berat Terjual</span>
                                <div class="font-mono text-xl font-bold text-slate-900 mt-0.5">
                                    {{ number_format($selectedSale->total_weight, 1, ',', '.') }} <span class="text-xs font-sans font-normal text-slate-500">kg</span>
                                </div>
                            </div>
                            <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-200/60">
                                <span class="text-[11px] font-medium text-emerald-700">Total Nilai Penjualan</span>
                                <div class="font-mono text-lg sm:text-xl font-bold text-emerald-700 mt-0.5 truncate">
                                    Rp {{ number_format($selectedSale->total_amount, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <div class="rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden text-xs">
                            <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                                <span class="text-slate-500 font-medium shrink-0">Kampus Asal</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedSale->campus?->name }}</span>
                            </div>
                            <div class="px-4 py-2.5 flex justify-between gap-3">
                                <span class="text-slate-500 font-medium shrink-0">Pembeli / Pengepul Mitra</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedSale->buyer?->name }}</span>
                            </div>
                            <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                                <span class="text-slate-500 font-medium shrink-0">Petugas Pencatat</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedSale->creator?->name ?? 'Petugas TPS' }}</span>
                            </div>
                        </div>

                        <!-- Tabel Items -->
                        <div class="rounded-xl border border-slate-200 overflow-x-auto text-xs">
                            <table class="w-full min-w-[420px] text-left">
                                <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200 text-[11px]">
                                    <tr>
                                        <th class="py-2.5 px-3">Jenis Sampah</th>
                                        <th class="py-2.5 px-3 text-right">Berat (kg)</th>
                                        <th class="py-2.5 px-3 text-right">Harga / kg</th>
                                        <th class="py-2.5 px-3 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-slate-700">
                                    @foreach ($selectedSale->items as $it)
                                        <tr>
                                            <td class="py-2.5 px-3 font-semibold">{{ $it->wasteType?->name }}</td>
                                            <td class="py-2.5 px-3 text-right font-mono">{{ number_format($it->weight_kg, 1, ',', '.') }} kg</td>
                                            <td class="py-2.5 px-3 text-right font-mono">Rp {{ number_format($it->price_per_kg, 0, ',', '.') }}</td>
                                            <td class="py-2.5 px-3 text-right font-mono font-bold text-emerald-600">Rp {{ number_format($it->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 py-3.5 border-t border-slate-100 bg-slate-50/50 flex justify-end shrink-0">
                        <button type="button" wire:click="closeViewModal" class="w-full sm:w-auto inline-flex items-center justify-center py-2.5 px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold cursor-pointer min-h-[40px]">
                            Tutup Rincian
                        </button>
                    </div>
                </div>
            </div>
        </template>
    @endif

    <!-- 3. Modal Detail Pengangkutan Residu -->
    @if ($viewPickupId && $selectedPickup)
        <template x-teleport="body">
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn"
                 x-data
                 @click.self="$wire.closeViewModal()"
                 @keydown.escape.window="$wire.closeViewModal()">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden">
                    <!-- Header Modal Detail -->
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800 font-mono">
                                    LOG #{{ $selectedPickup->id }}
                                </span>
                                <span class="text-xs text-slate-400 font-medium">
                                    {{ $selectedPickup->pickup_date ? $selectedPickup->pickup_date->translatedFormat('d F Y') : '-' }}
                                </span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 mt-1">Rincian Pengangkutan Residu</h3>
                        </div>
                        <button wire:click="closeViewModal" type="button" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Body Modal Detail -->
                    <div class="p-5 sm:p-6 space-y-5 overflow-y-auto flex-1">
                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-[11px] font-medium text-slate-500">Volume Muatan Terangkut</span>
                                <div class="font-mono text-xl font-bold text-slate-900 mt-0.5">
                                    {{ number_format($selectedPickup->volume_kg, 1, ',', '.') }} <span class="text-xs font-sans font-normal text-slate-500">kg</span>
                                </div>
                            </div>
                            <div class="p-3.5 rounded-xl bg-rose-50/60 border border-rose-200/60">
                                <span class="text-[11px] font-medium text-rose-600">Total Biaya Operasional</span>
                                <div class="font-mono text-lg sm:text-xl font-bold text-rose-700 mt-0.5 truncate">
                                    Rp {{ number_format($selectedPickup->total_cost, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>

                        <div class="rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden text-xs">
                            <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                                <span class="text-slate-500 font-medium shrink-0">Kampus Asal</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedPickup->campus?->name }}</span>
                            </div>
                            <div class="px-4 py-2.5 flex justify-between gap-3">
                                <span class="text-slate-500 font-medium shrink-0">Vendor Pengangkut</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedPickup->vendor?->name }}</span>
                            </div>
                            <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                                <span class="text-slate-500 font-medium shrink-0">Tarif Satuan</span>
                                <span class="font-mono font-semibold text-slate-800 text-right">Rp {{ number_format($selectedPickup->cost_per_kg, 0, ',', '.') }} /kg</span>
                            </div>
                            <div class="px-4 py-2.5 flex justify-between gap-3">
                                <span class="text-slate-500 font-medium shrink-0">Armada &amp; Pengemudi</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedPickup->driver_name ?: '-' }} ({{ $selectedPickup->vehicle_plate ?: '-' }})</span>
                            </div>
                            <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                                <span class="text-slate-500 font-medium shrink-0">Petugas Pencatat</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedPickup->creator?->name ?? 'Petugas TPS' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 py-3.5 border-t border-slate-100 bg-slate-50/50 flex justify-end shrink-0">
                        <button type="button" wire:click="closeViewModal" class="w-full sm:w-auto inline-flex items-center justify-center py-2.5 px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold cursor-pointer min-h-[40px]">
                            Tutup Rincian
                        </button>
                    </div>
                </div>
            </div>
        </template>
    @endif

    <!-- 4. Modal Detail Survei KAP -->
    @if ($viewSurveyId && $selectedSurvey)
        <template x-teleport="body">
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn"
                 x-data
                 @click.self="$wire.closeViewModal()"
                 @keydown.escape.window="$wire.closeViewModal()">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
                    <!-- Header Modal Detail -->
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800 font-mono">
                                    SURVEI #{{ $selectedSurvey->id }}
                                </span>
                                <span class="text-xs text-slate-400 font-medium">
                                    {{ $selectedSurvey->survey_date ? $selectedSurvey->survey_date->translatedFormat('d F Y') : '-' }}
                                </span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 mt-1">Rincian Evaluasi KAP Responden</h3>
                        </div>
                        <button wire:click="closeViewModal" type="button" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Body Modal Detail -->
                    <div class="p-5 sm:p-6 space-y-5 overflow-y-auto flex-1">
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center text-xs">
                            <div class="p-2.5 rounded-xl bg-sky-50 border border-sky-100">
                                <span class="block text-[10px] text-sky-800 font-semibold uppercase">Knowledge</span>
                                <span class="font-mono text-base font-bold text-slate-900">{{ number_format($selectedSurvey->knowledge_score, 1) }}%</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-teal-50 border border-teal-100">
                                <span class="block text-[10px] text-teal-800 font-semibold uppercase">Attitude</span>
                                <span class="font-mono text-base font-bold text-slate-900">{{ number_format($selectedSurvey->attitude_score, 1) }}%</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-amber-50 border border-amber-100">
                                <span class="block text-[10px] text-amber-800 font-semibold uppercase">Practice</span>
                                <span class="font-mono text-base font-bold text-slate-900">{{ number_format($selectedSurvey->practice_score, 1) }}%</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-100">
                                <span class="block text-[10px] text-emerald-800 font-semibold uppercase">Skor KAP</span>
                                <span class="font-mono text-base font-bold text-emerald-800">{{ number_format($selectedSurvey->overall_score, 1) }}</span>
                            </div>
                        </div>

                        <div class="rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden text-xs">
                            <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                                <span class="text-slate-500 font-medium shrink-0">Nama Responden</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedSurvey->respondent_name ?: 'Anonim' }}</span>
                            </div>
                            <div class="px-4 py-2.5 flex justify-between gap-3">
                                <span class="text-slate-500 font-medium shrink-0">Status / Peran</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedSurvey->role_label }}</span>
                            </div>
                            <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                                <span class="text-slate-500 font-medium shrink-0">Kampus &amp; Fakultas / Unit</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedSurvey->campus?->name }} - {{ $selectedSurvey->faculty_unit }}</span>
                            </div>
                            @if ($selectedSurvey->feedback)
                                <div class="px-4 py-2.5 flex justify-between gap-3">
                                    <span class="text-slate-500 font-medium shrink-0">Masukan &amp; Saran</span>
                                    <span class="text-slate-700 italic text-right">{{ $selectedSurvey->feedback }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 py-3.5 border-t border-slate-100 bg-slate-50/50 flex justify-end shrink-0">
                        <button type="button" wire:click="closeViewModal" class="w-full sm:w-auto inline-flex items-center justify-center py-2.5 px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold cursor-pointer min-h-[40px]">
                            Tutup Rincian
                        </button>
                    </div>
                </div>
            </div>
        </template>
    @endif

    <!-- 5. Modal Detail Transaksi Jurnal Buku Kas -->
    @if ($viewKeuanganId && $selectedKeuangan)
        <template x-teleport="body">
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn"
                 x-data
                 @click.self="$wire.closeViewModal()"
                 @keydown.escape.window="$wire.closeViewModal()">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden">
                    <!-- Header Modal Detail -->
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50 shrink-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-800 font-mono">
                                MUTASI #KAS-{{ str_pad($selectedKeuangan->id, 5, '0', STR_PAD_LEFT) }}
                            </span>
                            <h3 class="text-sm font-bold text-slate-900">Rincian Transaksi Jurnal Buku Kas</h3>
                        </div>
                        <button wire:click="closeViewModal" type="button" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Body Modal Detail -->
                    <div class="p-5 sm:p-6 space-y-4 overflow-y-auto flex-1">
                        <div class="grid grid-cols-2 gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Unit Kampus</span>
                                <span class="font-bold text-slate-900">{{ $selectedKeuangan->campus?->name ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-400 block">Tanggal Jurnal</span>
                                <span class="font-bold text-slate-900">{{ $selectedKeuangan->tanggal ? $selectedKeuangan->tanggal->translatedFormat('d F Y') : '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-400 block">Jenis Mutasi</span>
                                <span class="font-bold {{ $selectedKeuangan->jenis === 'K' ? 'text-emerald-700' : 'text-rose-600' }}">
                                    {{ $selectedKeuangan->jenis === 'K' ? 'Kredit (Pemasukan)' : 'Debet (Pengeluaran)' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-400 block">Sumber Transaksi</span>
                                <span class="font-bold text-slate-800 capitalize">{{ str_replace('_', ' ', $selectedKeuangan->sumber) }}</span>
                            </div>
                            @if ($selectedKeuangan->expense_category_name)
                                <div class="col-span-2">
                                    <span class="text-[11px] text-slate-400 block">Kategori Pengeluaran</span>
                                    <span class="font-bold text-slate-900">{{ $selectedKeuangan->expense_category_name }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-3.5 rounded-xl border {{ $selectedKeuangan->jenis === 'K' ? 'border-emerald-200 bg-emerald-50/40' : 'border-rose-200 bg-rose-50/40' }}">
                            <span class="text-[11px] uppercase font-semibold tracking-wider block mb-1 {{ $selectedKeuangan->jenis === 'K' ? 'text-emerald-700' : 'text-rose-600' }}">
                                Nominal Mutasi
                            </span>
                            <div class="text-2xl font-mono font-bold {{ $selectedKeuangan->jenis === 'K' ? 'text-emerald-700' : 'text-rose-600' }}">
                                {{ $selectedKeuangan->jenis === 'K' ? '+' : '-' }} Rp {{ number_format($selectedKeuangan->nominal, 0, ',', '.') }}
                            </div>
                            @if ($selectedKeuangan->ref_id)
                                <span class="text-[10px] text-slate-400 mt-1 block">ID Referensi: #{{ $selectedKeuangan->ref_id }} (Terkait modul {{ $selectedKeuangan->sumber }})</span>
                            @endif
                        </div>

                        <div>
                            <span class="text-xs font-bold text-slate-700 block mb-1">Keterangan Transaksi</span>
                            <p class="text-xs text-slate-600 bg-slate-50 p-3 rounded-lg border border-slate-200/80 leading-relaxed">
                                {{ $selectedKeuangan->keterangan ?: 'Tidak ada keterangan tambahan.' }}
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-slate-400 pt-2 border-t border-slate-100">
                            <span>Petugas: <strong class="text-slate-600">{{ $selectedKeuangan->creator?->name ?? 'Petugas TPS' }}</strong></span>
                            <span>Tercatat: {{ $selectedKeuangan->created_at->format('d/m/Y H:i') }} WIB</span>
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 py-3.5 border-t border-slate-100 bg-slate-50/50 flex justify-end shrink-0">
                        <button wire:click="closeViewModal" type="button" class="w-full sm:w-auto inline-flex items-center justify-center py-2.5 px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold cursor-pointer min-h-[40px]">
                            Tutup Rincian
                        </button>
                    </div>
                </div>
            </div>
        </template>
    @endif

    <!-- 6. Modal Detail Pengolahan Organik -->
    @if ($viewProcessingId && $selectedProcessing)
        <template x-teleport="body">
            <div class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn"
                 x-data
                 @click.self="$wire.closeViewModal()"
                 @keydown.escape.window="$wire.closeViewModal()">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
                    <!-- Header Modal Detail -->
                    <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-teal-100 text-teal-800 font-mono">
                                    OLAH #PROC-{{ str_pad($selectedProcessing->id, 5, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="text-xs text-slate-400 font-medium">
                                    {{ $selectedProcessing->process_date ? $selectedProcessing->process_date->translatedFormat('d F Y') : '-' }}
                                </span>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 mt-1">Rincian Pengolahan Sampah Organik</h3>
                        </div>
                        <button wire:click="closeViewModal" type="button" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Body Modal Detail -->
                    <div class="p-5 sm:p-6 space-y-5 overflow-y-auto flex-1">
                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/60">
                                <span class="text-[11px] font-medium text-slate-500">Total Input Organik</span>
                                <div class="font-mono text-xl font-bold text-slate-900 mt-0.5">
                                    {{ number_format($selectedProcessing->input_weight_kg, 1, ',', '.') }} <span class="text-xs font-sans font-normal text-slate-500">kg</span>
                                </div>
                            </div>
                            <div class="p-3.5 rounded-xl bg-teal-50/70 border border-teal-200/60">
                                <span class="text-[11px] font-medium text-teal-700">Hasil Olahan</span>
                                <div class="font-mono text-xl font-bold text-teal-700 mt-0.5">
                                    {{ number_format($selectedProcessing->output_weight_kg, 1, ',', '.') }} <span class="text-xs font-sans font-normal text-teal-600">kg</span>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden text-xs">
                            <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                                <span class="text-slate-500 font-medium shrink-0">Kampus Asal</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedProcessing->campus?->name ?? '-' }}</span>
                            </div>
                            <div class="px-4 py-2.5 flex justify-between gap-3">
                                <span class="text-slate-500 font-medium shrink-0">Kategori Hasil Olah</span>
                                <span class="font-semibold text-teal-700 text-right">{{ $selectedProcessing->outputCategory?->name ?? '-' }}</span>
                            </div>
                            <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                                <span class="text-slate-500 font-medium shrink-0">Petugas Pencatat</span>
                                <span class="font-semibold text-slate-800 text-right">{{ $selectedProcessing->creator?->name ?? 'Petugas TPS' }}</span>
                            </div>
                            @if ($selectedProcessing->notes)
                                <div class="px-4 py-2.5 flex justify-between gap-3">
                                    <span class="text-slate-500 font-medium shrink-0">Catatan</span>
                                    <span class="text-slate-700 italic text-right">{{ $selectedProcessing->notes }}</span>
                                </div>
                            @endif
                        </div>

                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Bahan Organik yang Diolah</h4>
                            <div class="rounded-xl border border-slate-200 overflow-x-auto text-xs">
                                <table class="w-full min-w-[340px] text-left">
                                    <thead class="bg-slate-50 text-slate-600 font-bold border-b border-slate-200 text-[11px]">
                                        <tr>
                                            <th class="py-2.5 px-3">Jenis Sampah Organik</th>
                                            <th class="py-2.5 px-3 text-right">Berat (kg)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-slate-700">
                                        @forelse ($selectedProcessing->items as $pItem)
                                            <tr>
                                                <td class="py-2.5 px-3 font-semibold">{{ $pItem->wasteType?->name ?? '-' }}</td>
                                                <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">{{ number_format($pItem->weight_kg, 1, ',', '.') }} kg</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="2" class="py-4 text-center text-slate-400">Tidak ada rincian bahan.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 py-3.5 border-t border-slate-100 bg-slate-50/50 flex justify-end shrink-0">
                        <button type="button" wire:click="closeViewModal" class="w-full sm:w-auto inline-flex items-center justify-center py-2.5 px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold cursor-pointer min-h-[40px]">
                            Tutup Rincian
                        </button>
                    </div>
                </div>
            </div>
        </template>
    @endif

</div>
