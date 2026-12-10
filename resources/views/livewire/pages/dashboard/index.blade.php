<div>
    <!-- Topbar Header -->
    <x-slot name="header">
        <div class="flex items-center justify-between gap-2">
            <div class="min-w-0">
                <h2 class="font-bold text-base sm:text-xl text-slate-900 tracking-tight truncate">
                    {{ $roleTitle }}
                </h2>
                <p class="hidden sm:block text-xs text-slate-500 mt-0.5">
                    {{ $activeCampus ? $activeCampus->name : 'Semua Kampus UAD (Pusat)' }} - {{ $roleSubtitle }}
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <span class="inline-flex items-center px-2 py-1 sm:px-2.5 sm:py-1.5 rounded-lg bg-slate-100 border border-slate-200 text-[10px] sm:text-[11px] font-semibold text-slate-700 uppercase tracking-wide whitespace-nowrap">
                    {{ $roleBadge }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-4 sm:py-6">
        <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 space-y-4 sm:space-y-6">

            <!-- 1. Role-Tailored Primary KPI Grid -->
            @if ($roleMode === 'petugas_tps')
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
                    <!-- KPI 1: Timbang Hari Ini -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Timbang Hari Ini</span>
                        <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Sampah masuk hari ini</p>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="font-mono text-lg sm:text-2xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($todayWeighedKg, 1, ',', '.') }}</span>
                            <span class="text-[11px] sm:text-xs text-slate-500 font-medium">kg</span>
                        </div>
                        <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Sesi Hari Ini:</span>
                            <span class="font-mono font-semibold text-emerald-600 shrink-0 whitespace-nowrap">{{ $todaySessionsCount ?? 0 }} Sesi</span>
                        </div>
                    </div>

                    <!-- KPI 2: Stok Organik TPS -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-teal-500"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Stok Organik TPS</span>
                        <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Siap diolah mandiri</p>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="font-mono text-lg sm:text-2xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($organicStockKg ?? 0, 1, ',', '.') }}</span>
                            <span class="text-[11px] sm:text-xs text-slate-500 font-medium">kg</span>
                        </div>
                        <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Total Diolah:</span>
                            <span class="font-mono font-semibold text-teal-700 shrink-0 whitespace-nowrap">{{ number_format($processedKg ?? 0, 1, ',', '.') }} kg</span>
                        </div>
                    </div>

                    <!-- KPI 3: Stok Residu TPS -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Stok Residu TPA</span>
                        <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Menunggu armada angkut</p>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="font-mono text-lg sm:text-2xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($residualStockKg, 1, ',', '.') }}</span>
                            <span class="text-[11px] sm:text-xs text-slate-500 font-medium">kg</span>
                        </div>
                        <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Status:</span>
                            <span class="font-mono font-semibold shrink-0 whitespace-nowrap {{ $residualStockKg > 0 ? 'text-amber-600' : 'text-emerald-600' }}">
                                {{ $residualStockKg > 0 ? 'Siap Angkut' : 'TPS Bersih' }}
                            </span>
                        </div>
                    </div>

                    <!-- KPI 4: Hasil Olah Organik -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-indigo-500"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Hasil Olah Organik</span>
                        <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Pupuk, pakan & produk olah</p>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="font-mono text-lg sm:text-2xl font-bold text-indigo-700 whitespace-nowrap">{{ number_format($organicOutputKg ?? 0, 1, ',', '.') }}</span>
                            <span class="text-[11px] sm:text-xs text-indigo-500 font-medium">kg</span>
                        </div>
                        <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Input Diolah:</span>
                            <span class="font-mono font-semibold text-slate-700 shrink-0 whitespace-nowrap">{{ number_format($organicInputKg ?? 0, 1, ',', '.') }} kg</span>
                        </div>
                    </div>
                </div>
            @elseif ($roleMode === 'petugas_penjualan')
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
                    <!-- KPI 1: Stok Terpilah Siap Jual -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-sky-500"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Stok Siap Jual</span>
                        <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Anorganik bernilai di TPS</p>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="font-mono text-lg sm:text-2xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($sellableStockKg, 1, ',', '.') }}</span>
                            <span class="text-[11px] sm:text-xs text-slate-500 font-medium">kg</span>
                        </div>
                        <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Potensi:</span>
                            <span class="font-mono font-semibold text-emerald-600 shrink-0 whitespace-nowrap">Rp {{ number_format($potentialRevenue ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- KPI 2: Total Penjualan Anorganik -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Realisasi Penjualan</span>
                        <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Akumulasi penjualan bank sampah</p>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="text-[10px] sm:text-xs font-semibold text-slate-400">Rp</span>
                            <span class="font-mono text-base sm:text-2xl font-bold text-emerald-700 truncate">{{ number_format($salesRevenue, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Terjual:</span>
                            <span class="font-mono font-semibold text-slate-700 shrink-0 whitespace-nowrap">{{ number_format($soldKg ?? 0, 1, ',', '.') }} kg</span>
                        </div>
                    </div>

                    <!-- KPI 3: Timbulan Anorganik -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-teal-500"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Anorganik Masuk</span>
                        <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Total timbang kategori jual</p>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="font-mono text-lg sm:text-2xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($anorganikKg, 1, ',', '.') }}</span>
                            <span class="text-[11px] sm:text-xs text-slate-500 font-medium">kg</span>
                        </div>
                        <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Porsi:</span>
                            <span class="font-mono font-semibold text-sky-600 shrink-0 whitespace-nowrap">{{ $anorganikPct }}%</span>
                        </div>
                    </div>

                    <!-- KPI 4: Diversion Rate -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-indigo-500"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Diversion Rate</span>
                        <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Teralihkan dari TPA</p>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-0.5 min-w-0">
                            <span class="font-mono text-lg sm:text-2xl font-bold text-indigo-700 whitespace-nowrap">{{ $diversionRate }}</span>
                            <span class="text-[11px] sm:text-xs text-indigo-500 font-bold">%</span>
                        </div>
                        <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Target:</span>
                            <span class="font-mono font-semibold shrink-0 whitespace-nowrap {{ $diversionRate >= 70 ? 'text-indigo-600' : 'text-amber-600' }}">
                                &ge;70% ({{ $diversionRate >= 70 ? 'Optimal' : 'Kurang' }})
                            </span>
                        </div>
                    </div>
                </div>
            @elseif ($roleMode === 'keuangan')
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
                    <!-- KPI 1: Saldo Kas Sirkular -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-600"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Saldo Kas</span>
                        <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Saldo kas operasional saat ini</p>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="text-[10px] sm:text-xs font-semibold text-slate-400">Rp</span>
                            <span class="font-mono text-base sm:text-2xl font-bold text-slate-900 truncate">{{ number_format($saldoKas, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Potensi:</span>
                            <span class="font-mono font-semibold text-emerald-600 shrink-0 whitespace-nowrap">Rp {{ number_format($potentialRevenue ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- KPI 2: Pemasukan Penjualan -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-sky-500"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Pemasukan Jual</span>
                        <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Kredit dari bank sampah</p>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="text-[10px] sm:text-xs font-semibold text-slate-400">Rp</span>
                            <span class="font-mono text-base sm:text-2xl font-bold text-emerald-700 truncate">{{ number_format($salesRevenue, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Terjual:</span>
                            <span class="font-mono font-semibold text-slate-700 shrink-0 whitespace-nowrap">{{ number_format($soldKg ?? 0, 1, ',', '.') }} kg</span>
                        </div>
                    </div>

                    <!-- KPI 3: Biaya Angkut Residu -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Biaya Angkut</span>
                        <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Debet jasa vendor armada</p>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="text-[10px] sm:text-xs font-semibold text-slate-400">Rp</span>
                            <span class="font-mono text-base sm:text-2xl font-bold text-amber-700 truncate">{{ number_format($pickupExpense, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Volume:</span>
                            <span class="font-mono font-semibold text-slate-700 shrink-0 whitespace-nowrap">{{ number_format($pickedUpKg ?? 0, 1, ',', '.') }} kg</span>
                        </div>
                    </div>

                    <!-- KPI 4: Pengeluaran Operasional -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-rose-500"></div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Operasional</span>
                        <p class="hidden sm:block text-[10px] text-slate-400 mt-0.5">Upah, perlengkapan & alat TPS</p>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="text-[10px] sm:text-xs font-semibold text-slate-400">Rp</span>
                            <span class="font-mono text-base sm:text-2xl font-bold text-rose-700 truncate">{{ number_format($operationalExpense, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-1.5 sm:mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-[11px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Debet:</span>
                            <span class="font-mono font-semibold text-rose-600 shrink-0 whitespace-nowrap">Rp {{ number_format($pickupExpense + $operationalExpense, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @else
                <!-- Executive / Koordinator / Auditor KPI Grid (6 Cards) -->
                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-2.5 sm:gap-3.5">
                    <!-- KPI 1: Timbangan Hari Ini -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden transition hover:shadow-xs">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500"></div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Timbang Hari Ini</span>
                            <p class="hidden sm:block text-[9px] text-slate-400 mt-0.5">Sampah masuk hari ini</p>
                        </div>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="font-mono text-base sm:text-xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($todayWeighedKg, 1, ',', '.') }}</span>
                            <span class="text-[11px] text-slate-500 font-medium">kg</span>
                        </div>
                        <div class="mt-1.5 flex items-center justify-between gap-1 text-[10px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Sesi:</span>
                            <span class="font-mono font-semibold text-emerald-600 shrink-0 whitespace-nowrap">{{ $todaySessionsCount ?? 0 }} Sesi</span>
                        </div>
                    </div>

                    <!-- KPI 2: Sampah Terkelola -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden transition hover:shadow-xs">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-teal-500"></div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Sampah Terkelola</span>
                            <p class="hidden sm:block text-[9px] text-slate-400 mt-0.5">Dijual + diolah mandiri</p>
                        </div>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="font-mono text-base sm:text-xl font-bold text-teal-700 whitespace-nowrap">{{ number_format($managedKg ?? 0, 1, ',', '.') }}</span>
                            <span class="text-[11px] text-slate-500 font-medium">kg</span>
                        </div>
                        <div class="mt-1.5 flex items-center justify-between gap-1 text-[10px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Rasio:</span>
                            <span class="font-mono font-semibold text-teal-700 shrink-0 whitespace-nowrap">{{ $managedPct ?? 0 }}%</span>
                        </div>
                    </div>

                    <!-- KPI 3: Stok Terpilah Anorganik -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden transition hover:shadow-xs">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-sky-500"></div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Stok Terpilah</span>
                            <p class="hidden sm:block text-[9px] text-slate-400 mt-0.5">Anorganik siap jual</p>
                        </div>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="font-mono text-base sm:text-xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($sellableStockKg, 1, ',', '.') }}</span>
                            <span class="text-[11px] text-slate-500 font-medium">kg</span>
                        </div>
                        <div class="mt-1.5 flex items-center justify-between gap-1 text-[10px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Potensi:</span>
                            <span class="font-mono font-semibold text-emerald-600 shrink-0 whitespace-nowrap">Rp {{ number_format($potentialRevenue ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- KPI 4: Pengolahan Organik -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden transition hover:shadow-xs">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-400"></div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Olahan Organik</span>
                            <p class="hidden sm:block text-[9px] text-slate-400 mt-0.5">Input olah & sisa organik</p>
                        </div>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="font-mono text-base sm:text-xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($organicInputKg ?? 0, 1, ',', '.') }}</span>
                            <span class="text-[11px] text-slate-500 font-medium">kg</span>
                        </div>
                        <div class="mt-1.5 flex items-center justify-between gap-1 text-[10px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Sisa:</span>
                            <span class="font-mono font-semibold text-emerald-700 shrink-0 whitespace-nowrap">{{ number_format($organicStockKg ?? 0, 1, ',', '.') }} kg</span>
                        </div>
                    </div>

                    <!-- KPI 5: Stok Residu TPA & Diversion Rate -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden transition hover:shadow-xs">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-amber-500"></div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Residu & Diversion</span>
                            <p class="hidden sm:block text-[9px] text-slate-400 mt-0.5">Sisa residu & pengalihan TPA</p>
                        </div>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="font-mono text-base sm:text-xl font-bold text-slate-900 whitespace-nowrap">{{ number_format($residualStockKg, 1, ',', '.') }}</span>
                            <span class="text-[11px] text-slate-500 font-medium">kg</span>
                        </div>
                        <div class="mt-1.5 flex items-center justify-between gap-1 text-[10px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Diversion:</span>
                            <span class="font-mono font-semibold shrink-0 whitespace-nowrap {{ $diversionRate >= 70 ? 'text-indigo-600' : 'text-amber-600' }}">{{ $diversionRate }}%</span>
                        </div>
                    </div>

                    <!-- KPI 6: Saldo Kas Sirkular -->
                    <div class="bg-white border border-slate-200 rounded-xl p-3 sm:p-4 shadow-2xs relative overflow-hidden transition hover:shadow-xs">
                        <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-600"></div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block truncate">Saldo Kas</span>
                            <p class="hidden sm:block text-[9px] text-slate-400 mt-0.5">Kas operasional aktif TPS</p>
                        </div>
                        <div class="mt-1.5 sm:mt-2.5 flex items-baseline gap-1 min-w-0">
                            <span class="text-[10px] font-semibold text-slate-400">Rp</span>
                            <span class="font-mono text-base sm:text-xl font-bold text-slate-900 truncate">{{ number_format($saldoKas, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-1.5 flex items-center justify-between gap-1 text-[10px] border-t border-slate-100 pt-1.5">
                            <span class="text-slate-500 truncate">Jual:</span>
                            <span class="font-mono font-semibold text-emerald-600 shrink-0 whitespace-nowrap">Rp {{ number_format($salesRevenue, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            @endif

            <!-- 2. Charts & Analytical Breakdown -->
            @if ($roleMode === 'keuangan')
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                    <!-- Kiri: Neraca Sirkular Keuangan TPS -->
                    <div class="lg:col-span-7 bg-white border border-slate-200 rounded-xl p-5 shadow-2xs">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="font-bold text-sm text-slate-900">Neraca Sirkular Keuangan TPS</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Ringkasan arus kas kredit penjualan terhadap beban angkut dan operasional</p>
                            </div>
                            <a href="{{ route('finance') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                                Buka Buku Kas
                            </a>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div class="flex items-center justify-between py-2 border-b border-slate-100">
                                <span class="text-slate-600 flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                    Penjualan Anorganik (Kredit)
                                </span>
                                <span class="font-mono font-bold text-emerald-700">+Rp {{ number_format($salesRevenue, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between py-2 border-b border-slate-100">
                                <span class="text-slate-600 flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                                    Biaya Angkut Residu ke TPA (Debet)
                                </span>
                                <span class="font-mono font-bold text-amber-700">-Rp {{ number_format($pickupExpense, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between py-2 border-b border-slate-100">
                                <span class="text-slate-600 flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                                    Pengeluaran Operasional & Upah (Debet)
                                </span>
                                <span class="font-mono font-bold text-rose-700">-Rp {{ number_format($operationalExpense, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between pt-2">
                                <span class="font-bold text-slate-900">Saldo Kas Bersih</span>
                                <span class="font-mono font-bold text-slate-900 text-lg">Rp {{ number_format($saldoKas, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: Ringkasan Volume & Potensi Kas -->
                    <div class="lg:col-span-5 bg-white border border-slate-200 rounded-xl p-5 shadow-2xs flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-sm text-slate-900">Kinerja Pengelolaan & Potensi Kas</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Keterkaitan arus barang TPS terhadap nilai kas sirkular</p>
                            <div class="mt-4 space-y-2.5 text-xs">
                                <div class="p-3 rounded-lg bg-teal-50/70 border border-teal-100 flex items-center justify-between">
                                    <span class="font-semibold text-teal-800">Terkelola (Dijual + Diolah)</span>
                                    <span class="font-mono font-bold text-teal-900">{{ number_format($managedKg ?? 0, 1, ',', '.') }} kg ({{ $managedPct ?? 0 }}%)</span>
                                </div>
                                <div class="p-3 rounded-lg bg-amber-50/70 border border-amber-100 flex items-center justify-between">
                                    <span class="font-semibold text-amber-800">Tidak Terkelola (Diangkut TPA)</span>
                                    <span class="font-mono font-bold text-amber-900">{{ number_format($unmanagedKg ?? 0, 1, ',', '.') }} kg ({{ $unmanagedPct ?? 0 }}%)</span>
                                </div>
                                <div class="p-3 rounded-lg bg-sky-50/70 border border-sky-100 flex items-center justify-between">
                                    <span class="font-semibold text-sky-800">Estimasi Nilai Stok Terpilah</span>
                                    <span class="font-mono font-bold text-sky-900">Rp {{ number_format($potentialRevenue ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] text-slate-500 flex items-center justify-between">
                            <span>Total Timbang Akumulasi</span>
                            <span class="font-mono font-semibold text-slate-700">{{ number_format($totalAllWeighedKg, 1, ',', '.') }} kg</span>
                        </div>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                    <!-- Chart Kolom Kiri: Tren Timbulan 7 Hari Terakhir -->
                    <div class="lg:col-span-7 bg-white border border-slate-200 rounded-xl p-4 sm:p-5 shadow-2xs">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                            <div class="min-w-0">
                                <h3 class="font-bold text-sm text-slate-900 flex flex-wrap items-center gap-2">
                                    <span>Tren Timbulan Sampah Masuk</span>
                                    <span class="hidden sm:inline-flex px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 whitespace-nowrap">7 Hari Terakhir</span>
                                </h3>
                                <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Grafik volume bobot sampah masuk harian di TPS Kampus</p>
                            </div>
                            <div class="flex items-center justify-between sm:justify-end gap-2 shrink-0">
                                <span class="sm:hidden px-2 py-1 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 whitespace-nowrap">7 Hari Terakhir</span>
                                <span class="text-[11px] font-mono font-bold text-slate-700 bg-slate-50 px-2.5 py-1 rounded-md border border-slate-200 shrink-0 whitespace-nowrap">
                                    Puncak: {{ number_format($maxTrendWeight, 1, ',', '.') }} kg
                                </span>
                            </div>
                        </div>

                        <div class="pt-9 pb-2">
                            <div class="h-48 flex items-end justify-between gap-2 sm:gap-4 px-2">
                                @foreach($sevenDaysTrend as $trend)
                                    @php
                                        $heightPercent = $maxTrendWeight > 0 ? max(6, round(($trend['weight_kg'] / $maxTrendWeight) * 100)) : 6;
                                        $isToday = $trend['date'] === \Carbon\Carbon::today()->format('Y-m-d');
                                    @endphp
                                    <div class="flex-1 flex flex-col items-center h-full min-w-0 group cursor-pointer">
                                        <div class="w-full flex-1 flex items-end justify-center relative">
                                            <div class="w-full max-w-[36px] sm:max-w-[42px] rounded-t-md transition-all duration-300 relative {{ $isToday ? 'bg-gradient-to-t from-emerald-600 to-emerald-400 shadow-sm' : 'bg-slate-200 group-hover:bg-emerald-300' }}"
                                                 style="height: {{ $heightPercent }}%;">
                                                <div class="opacity-0 group-hover:opacity-100 transition-all duration-150 transform group-hover:-translate-y-1 text-center px-2.5 py-1.5 rounded-xl bg-slate-900/95 text-white whitespace-nowrap shadow-xl pointer-events-none mb-2 border border-slate-700/80 absolute bottom-full left-1/2 -translate-x-1/2 z-30">
                                                    <div class="text-[9px] text-slate-300 font-medium">{{ $trend['day_name'] ?? $trend['short_day'] }}, {{ \Carbon\Carbon::parse($trend['date'])->translatedFormat('d M Y') }}</div>
                                                    <div class="text-[11px] font-mono font-bold text-emerald-400">{{ number_format($trend['weight_kg'], 1, ',', '.') }} kg</div>
                                                    <div class="absolute left-1/2 -bottom-1 -translate-x-1/2 w-1.5 h-1.5 bg-slate-900/95 rotate-45 border-r border-b border-slate-700/80"></div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="shrink-0 text-center mt-2 pt-1.5 border-t border-slate-100 w-full">
                                            <span class="block text-[11px] font-bold {{ $isToday ? 'text-emerald-700' : 'text-slate-600' }}">
                                                {{ $trend['short_day'] }}
                                            </span>
                                            <span class="block text-[10px] text-slate-400 font-mono">
                                                {{ $trend['day_num'] }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-[11px] text-slate-500">
                            <div class="flex items-center gap-3 flex-nowrap">
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                                    <span class="w-2.5 h-2.5 rounded-xs bg-emerald-500 shrink-0"></span>
                                    Hari Ini
                                </span>
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                                    <span class="w-2.5 h-2.5 rounded-xs bg-slate-200 shrink-0"></span>
                                    Hari Sebelumnya
                                </span>
                            </div>
                            <span class="text-[10px] text-slate-400 text-left sm:text-right">Total akumulasi: {{ number_format($totalAllWeighedKg, 1, ',', '.') }} kg</span>
                        </div>
                    </div>

                    <!-- Chart Kolom Kanan -->
                    <div class="lg:col-span-5 space-y-4">
                        <!-- Card Komposisi Sampah -->
                        <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-5 shadow-2xs">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                <div>
                                    <h3 class="font-bold text-sm text-slate-900">Komposisi Sampah Kampus</h3>
                                    <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Proporsi timbulan berdasarkan kategori</p>
                                </div>
                                <span class="text-xs font-mono font-bold text-slate-700 shrink-0 whitespace-nowrap">
                                    {{ number_format($totalCompositionKg, 1, ',', '.') }} kg
                                </span>
                            </div>

                            <div class="w-full h-4 rounded-full overflow-hidden bg-slate-100 flex mt-3 shadow-inner">
                                @if($totalCompositionKg > 0)
                                    <div style="width: {{ $organikPct }}%;" class="bg-emerald-500 transition-all duration-500" title="Organik: {{ $organikPct }}%"></div>
                                    <div style="width: {{ $anorganikPct }}%;" class="bg-sky-500 transition-all duration-500" title="Anorganik: {{ $anorganikPct }}%"></div>
                                    <div style="width: {{ $residuPct }}%;" class="bg-amber-500 transition-all duration-500" title="Residu: {{ $residuPct }}%"></div>
                                @else
                                    <div class="w-full bg-slate-200"></div>
                                @endif
                            </div>

                            <div class="grid grid-cols-3 gap-2 mt-4 text-center">
                                <div class="p-2.5 rounded-lg bg-emerald-50/60 border border-emerald-100">
                                    <span class="block text-[10px] font-bold text-emerald-800 uppercase tracking-wider">Organik</span>
                                    <span class="font-mono text-xs font-bold text-slate-900 mt-0.5 block">{{ number_format($organikKg, 1, ',', '.') }} kg</span>
                                    <span class="text-[10px] font-bold text-emerald-600 font-mono">{{ $organikPct }}%</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-sky-50/60 border border-sky-100">
                                    <span class="block text-[10px] font-bold text-sky-800 uppercase tracking-wider">Anorganik</span>
                                    <span class="font-mono text-xs font-bold text-slate-900 mt-0.5 block">{{ number_format($anorganikKg, 1, ',', '.') }} kg</span>
                                    <span class="text-[10px] font-bold text-sky-600 font-mono">{{ $anorganikPct }}%</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-amber-50/60 border border-amber-100">
                                    <span class="block text-[10px] font-bold text-amber-800 uppercase tracking-wider">Residu</span>
                                    <span class="font-mono text-xs font-bold text-slate-900 mt-0.5 block">{{ number_format($residuKg, 1, ',', '.') }} kg</span>
                                    <span class="text-[10px] font-bold text-amber-600 font-mono">{{ $residuPct }}%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Terkelola vs Tidak Terkelola -->
                        <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-2xs">
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                <h4 class="font-bold text-xs text-slate-900">Terkelola vs Tidak Terkelola</h4>
                                <span class="text-[11px] font-mono font-semibold text-teal-700 shrink-0 whitespace-nowrap">{{ $managedPct ?? 0 }}% Terkelola</span>
                            </div>
                            <div class="w-full h-2.5 rounded-full overflow-hidden bg-slate-100 flex mb-2.5">
                                @if(($managedKg + $unmanagedKg) > 0)
                                    <div style="width: {{ $managedPct }}%;" class="bg-teal-500"></div>
                                    <div style="width: {{ $unmanagedPct }}%;" class="bg-amber-500"></div>
                                @else
                                    <div class="w-full bg-slate-200"></div>
                                @endif
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-600">
                                <span>Terkelola: <strong class="font-mono text-teal-700 whitespace-nowrap">{{ number_format($managedKg ?? 0, 1, ',', '.') }} kg</strong></span>
                                <span>Diangkut TPA: <strong class="font-mono text-amber-700 whitespace-nowrap">{{ number_format($unmanagedKg ?? 0, 1, ',', '.') }} kg</strong></span>
                            </div>
                        </div>

                        <!-- Card Neraca Sirkular Finansial (Hanya untuk role dengan akses keuangan) -->
                        @if ($canSeeFinance)
                            <div class="bg-white border border-slate-200 rounded-xl p-4 shadow-2xs">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-bold text-xs text-slate-900">Neraca Sirkular Keuangan TPS</h4>
                                    <a href="{{ route('finance') }}" class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-700">
                                        Buku Kas
                                    </a>
                                </div>
                                <div class="space-y-2 text-xs">
                                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                                        <span class="text-slate-600 flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                            Penjualan Anorganik (Kredit)
                                        </span>
                                        <span class="font-mono font-bold text-emerald-700">+Rp {{ number_format($salesRevenue, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                                        <span class="text-slate-600 flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                            Biaya Angkut Residu (Debet)
                                        </span>
                                        <span class="font-mono font-bold text-amber-700">-Rp {{ number_format($pickupExpense, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex items-center justify-between py-1 border-b border-slate-100">
                                        <span class="text-slate-600 flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                            Operasional & Upah (Debet)
                                        </span>
                                        <span class="font-mono font-bold text-rose-700">-Rp {{ number_format($operationalExpense, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex items-center justify-between pt-1">
                                        <span class="font-semibold text-slate-800">Saldo Kas Bersih</span>
                                        <span class="font-mono font-bold text-slate-900 text-sm">Rp {{ number_format($saldoKas, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- 2B. Perbandingan Lintas Kampus (Khusus Super Admin / Auditor saat mode Semua Kampus) -->
            @if (in_array($roleMode, ['super_admin', 'auditor'], true) && !$activeCampus && count($campusComparison ?? []) > 0)
                <div class="bg-white border border-slate-200 rounded-xl shadow-2xs overflow-hidden">
                    <div class="p-4 border-b border-slate-100 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <h3 class="font-bold text-sm text-slate-900 truncate">Perbandingan Kinerja Antar Kampus</h3>
                            <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Rekap timbulan, capaian terkelola, sisa stok TPS, dan saldo kas tiap unit kampus</p>
                        </div>
                        <a href="{{ route('reports') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 shrink-0 whitespace-nowrap">
                            Laporan &rarr;
                        </a>
                    </div>
                    <!-- Mobile Compact List -->
                    <div class="md:hidden divide-y divide-slate-100">
                        @foreach ($campusComparison as $row)
                            <div class="px-4 py-3 flex items-center justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-800 truncate">{{ $row['campus_name'] }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        Timbang: <span class="font-mono font-semibold text-slate-700">{{ number_format($row['weighed_kg'], 1, ',', '.') }} kg</span>
                                        &bull; <span class="font-mono font-semibold text-teal-700">{{ $row['managed_pct'] }}% terkelola</span>
                                    </p>
                                </div>
                                <div class="text-right shrink-0 whitespace-nowrap">
                                    <span class="block font-mono text-xs font-bold text-slate-900">Rp {{ number_format($row['saldo_kas'], 0, ',', '.') }}</span>
                                    <span class="block text-[10px] text-slate-400 font-mono">Stok {{ number_format($row['stock_kg'], 1, ',', '.') }} kg</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="hidden md:block overflow-x-auto">
                        <table class="min-w-full text-xs">
                            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] tracking-wider border-b border-slate-200">
                                <tr>
                                    <th class="py-2.5 px-4 text-left font-bold">Unit Kampus</th>
                                    <th class="py-2.5 px-4 text-right font-bold">Total Timbang</th>
                                    <th class="py-2.5 px-4 text-right font-bold">Terkelola</th>
                                    <th class="py-2.5 px-4 text-right font-bold">Diangkut TPA</th>
                                    <th class="py-2.5 px-4 text-right font-bold">Sisa Stok TPS</th>
                                    <th class="py-2.5 px-4 text-right font-bold">Saldo Kas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($campusComparison as $row)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $row['campus_name'] }}</td>
                                        <td class="py-2.5 px-4 text-right font-mono text-slate-700">{{ number_format($row['weighed_kg'], 1, ',', '.') }} kg</td>
                                        <td class="py-2.5 px-4 text-right font-mono text-teal-700 font-semibold">
                                            {{ number_format($row['managed_kg'], 1, ',', '.') }} kg ({{ $row['managed_pct'] }}%)
                                        </td>
                                        <td class="py-2.5 px-4 text-right font-mono text-amber-700">{{ number_format($row['unmanaged_kg'], 1, ',', '.') }} kg</td>
                                        <td class="py-2.5 px-4 text-right font-mono text-slate-700">{{ number_format($row['stock_kg'], 1, ',', '.') }} kg</td>
                                        <td class="py-2.5 px-4 text-right font-mono font-semibold text-slate-900">Rp {{ number_format($row['saldo_kas'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- 3. Akses Cepat Modul Pengelolaan Sesuai Role -->
            @php
                $toneClasses = [
                    'emerald' => ['border' => 'hover:border-emerald-400', 'title' => 'group-hover:text-emerald-700', 'badge' => 'bg-emerald-100 text-emerald-800'],
                    'teal'    => ['border' => 'hover:border-teal-400',    'title' => 'group-hover:text-teal-700',    'badge' => 'bg-teal-100 text-teal-800'],
                    'sky'     => ['border' => 'hover:border-sky-400',     'title' => 'group-hover:text-sky-700',     'badge' => 'bg-sky-100 text-sky-800'],
                    'amber'   => ['border' => 'hover:border-amber-400',   'title' => 'group-hover:text-amber-700',   'badge' => 'bg-amber-100 text-amber-800'],
                    'rose'    => ['border' => 'hover:border-rose-400',    'title' => 'group-hover:text-rose-700',    'badge' => 'bg-rose-100 text-rose-800'],
                    'indigo'  => ['border' => 'hover:border-indigo-400',  'title' => 'group-hover:text-indigo-700',  'badge' => 'bg-indigo-100 text-indigo-800'],
                ];
                $quickGridCols = match (count($quickActions)) {
                    2 => 'grid-cols-1 sm:grid-cols-2',
                    3 => 'grid-cols-1 sm:grid-cols-3',
                    4 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
                    default => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6',
                };
            @endphp
            <div class="hidden md:block bg-white border border-slate-200 rounded-xl shadow-2xs p-5">
                <div class="mb-3.5 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-sm text-slate-900">Akses Cepat Modul</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Navigasi modul kerja sesuai peran {{ $roleBadge }}</p>
                    </div>
                </div>

                <div class="grid {{ $quickGridCols }} gap-3">
                    @foreach ($quickActions as $action)
                        @php
                            $tone = $toneClasses[$action['tone']] ?? $toneClasses['emerald'];
                        @endphp
                        <a href="{{ route($action['route']) }}" class="p-3.5 rounded-lg border border-slate-200 bg-slate-50/60 hover:bg-white {{ $tone['border'] }} hover:shadow-xs transition duration-150 block group">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-xs text-slate-800 {{ $tone['title'] }}">{{ $action['label'] }}</span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1 leading-snug">{{ $action['desc'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- 4. Unified Tabbed Feed Aktivitas Operasional Terkini -->
            @php
                $tabLabels = [
                    'weighing'   => 'Timbangan',
                    'processing' => 'Pengolahan',
                    'sales'      => 'Penjualan',
                    'pickups'    => 'Pengangkutan',
                    'expenses'   => 'Pengeluaran',
                ];
            @endphp
            <div class="bg-white border border-slate-200 rounded-xl shadow-2xs overflow-hidden">
                <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-sm text-slate-900">Aktivitas Terkini</h3>
                        <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Catatan transaksi dan pergerakan data terbaru sesuai akses Anda</p>
                    </div>

                    <div class="flex items-center gap-1 bg-slate-100 p-1 rounded-lg overflow-x-auto flex-nowrap scrollbar-none">
                        @foreach ($allowedTabs as $tabKey)
                            <button wire:click="setActivityTab('{{ $tabKey }}')"
                                    type="button"
                                    class="px-3 py-1.5 rounded-md text-xs font-semibold transition shrink-0 whitespace-nowrap min-h-[34px] inline-flex items-center justify-center {{ $activeActivityTab === $tabKey ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                                {{ $tabLabels[$tabKey] ?? ucfirst($tabKey) }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Tab Content: Timbangan -->
                @if ($activeActivityTab === 'weighing' && in_array('weighing', $allowedTabs, true))
                    <div class="divide-y divide-slate-100">
                        @forelse ($recentSessions as $session)
                            <div class="p-3.5 flex items-center justify-between gap-3 hover:bg-slate-50 transition">
                                <div class="flex items-center gap-3 min-w-0 flex-1">
                                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-semibold text-slate-800 truncate">{{ $session->campus->name }} &bull; {{ $session->wasteSource?->name ?? 'TPS Utama' }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">{{ $session->weigh_date->format('d M Y') }}<span class="hidden sm:inline"> &bull; Petugas: {{ $session->creator?->name }}</span></p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 whitespace-nowrap">
                                    <span class="font-mono text-xs font-bold text-slate-900">{{ number_format($session->total_weight, 1, ',', '.') }} kg</span>
                                    <span class="block text-[10px] text-slate-400">{{ $session->items->count() }} jenis</span>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-400">Belum ada riwayat penimbangan tercatat.</div>
                        @endforelse
                    </div>
                    <div class="p-3 bg-slate-50/60 border-t border-slate-100 text-center">
                        <a href="{{ route('weighing') }}" class="inline-flex items-center justify-center text-xs font-semibold text-emerald-600 hover:text-emerald-700">
                            Buka Modul Penimbangan
                        </a>
                    </div>
                @endif

                <!-- Tab Content: Pengolahan Organik -->
                @if ($activeActivityTab === 'processing' && in_array('processing', $allowedTabs, true))
                    <div class="divide-y divide-slate-100">
                        @forelse ($recentProcessings as $proc)
                            <div class="p-3.5 flex items-center justify-between gap-3 hover:bg-slate-50 transition">
                                <div class="flex items-center gap-3 min-w-0 flex-1">
                                    <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-xs shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-semibold text-slate-800 truncate">{{ $proc->campus->name }} &bull; {{ $proc->outputCategory?->name ?? 'Hasil Olah' }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">{{ $proc->process_date->format('d M Y') }}<span class="hidden sm:inline"> &bull; Petugas: {{ $proc->creator?->name }}</span></p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 whitespace-nowrap">
                                    <span class="font-mono text-xs font-bold text-teal-700">{{ number_format($proc->output_weight_kg, 1, ',', '.') }} kg</span>
                                    <span class="block text-[10px] text-slate-400 font-mono">Input {{ number_format($proc->input_weight_kg, 1, ',', '.') }} kg</span>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-400">Belum ada riwayat pengolahan organik tercatat.</div>
                        @endforelse
                    </div>
                    <div class="p-3 bg-slate-50/60 border-t border-slate-100 text-center">
                        <a href="{{ route('processing') }}" class="inline-flex items-center justify-center text-xs font-semibold text-teal-600 hover:text-teal-700">
                            Buka Modul Pengolahan Organik
                        </a>
                    </div>
                @endif

                <!-- Tab Content: Penjualan -->
                @if ($activeActivityTab === 'sales' && in_array('sales', $allowedTabs, true))
                    <div class="divide-y divide-slate-100">
                        @forelse ($recentSales as $sale)
                            <div class="p-3.5 flex items-center justify-between gap-3 hover:bg-slate-50 transition">
                                <div class="flex items-center gap-3 min-w-0 flex-1">
                                    <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center font-bold text-xs shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-semibold text-slate-800 truncate">{{ $sale->campus->name }} &bull; {{ $sale->buyer?->name }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">{{ $sale->sale_date->format('d M Y') }}<span class="hidden sm:inline"> &bull; Pembeli: {{ $sale->buyer?->name }}</span></p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 whitespace-nowrap">
                                    <span class="font-mono text-xs font-bold text-emerald-600">+Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                                    <span class="block text-[10px] text-slate-400">{{ $sale->items->count() }} jenis</span>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-400">Belum ada riwayat penjualan anorganik.</div>
                        @endforelse
                    </div>
                    @if ($roleMode !== 'keuangan')
                        <div class="p-3 bg-slate-50/60 border-t border-slate-100 text-center">
                            <a href="{{ route('sales') }}" class="inline-flex items-center justify-center text-xs font-semibold text-sky-600 hover:text-sky-700">
                                Buka Modul Penjualan
                            </a>
                        </div>
                    @endif
                @endif

                <!-- Tab Content: Pengangkutan -->
                @if ($activeActivityTab === 'pickups' && in_array('pickups', $allowedTabs, true))
                    <div class="divide-y divide-slate-100">
                        @forelse ($recentPickups as $pickup)
                            <div class="p-3.5 flex items-center justify-between gap-3 hover:bg-slate-50 transition">
                                <div class="flex items-center gap-3 min-w-0 flex-1">
                                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-xs shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-semibold text-slate-800 truncate">{{ $pickup->campus->name }} &bull; {{ $pickup->vendor?->name }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">{{ $pickup->pickup_date->format('d M Y') }}<span class="hidden sm:inline"> &bull; Nopol: {{ $pickup->driver_vehicle ?? '-' }}</span></p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 whitespace-nowrap">
                                    <span class="font-mono text-xs font-bold text-amber-700">{{ number_format($pickup->volume_kg, 1, ',', '.') }} kg</span>
                                    @if ($canSeePickupCost)
                                        <span class="block text-[10px] text-rose-600 font-mono">-Rp {{ number_format($pickup->total_cost, 0, ',', '.') }}</span>
                                    @else
                                        <span class="block text-[10px] text-slate-400">{{ $pickup->items->count() }} jenis</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-400">Belum ada riwayat pengangkutan residu.</div>
                        @endforelse
                    </div>
                    @if ($roleMode !== 'keuangan')
                        <div class="p-3 bg-slate-50/60 border-t border-slate-100 text-center">
                            <a href="{{ route('pickups') }}" class="inline-flex items-center justify-center text-xs font-semibold text-amber-600 hover:text-amber-700">
                                Buka Modul Pengangkutan
                            </a>
                        </div>
                    @endif
                @endif

                <!-- Tab Content: Pengeluaran -->
                @if ($activeActivityTab === 'expenses' && in_array('expenses', $allowedTabs, true))
                    <div class="divide-y divide-slate-100">
                        @forelse ($recentExpenses as $expense)
                            <div class="p-3.5 flex items-center justify-between gap-3 hover:bg-slate-50 transition">
                                <div class="flex items-center gap-3 min-w-0 flex-1">
                                    <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center font-bold text-xs shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-semibold text-slate-800 truncate">{{ $expense->campus->name }} &bull; {{ $expense->category?->name }}</p>
                                        <p class="text-[11px] text-slate-400 truncate">{{ $expense->expense_date->format('d M Y') }}<span class="hidden sm:inline"> &bull; {{ $expense->description }}</span></p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0 whitespace-nowrap">
                                    <span class="font-mono text-xs font-bold text-rose-600">-Rp {{ number_format($expense->amount, 0, ',', '.') }}</span>
                                    <span class="block text-[10px] text-slate-400">Operasional</span>
                                </div>
                            </div>
                        @empty
                            <div class="p-6 text-center text-xs text-slate-400">Belum ada riwayat pengeluaran operasional.</div>
                        @endforelse
                    </div>
                    @if ($roleMode !== 'auditor')
                        <div class="p-3 bg-slate-50/60 border-t border-slate-100 text-center">
                            <a href="{{ route('expenses') }}" class="inline-flex items-center justify-center text-xs font-semibold text-rose-600 hover:text-rose-700">
                                Buka Modul Pengeluaran
                            </a>
                        </div>
                    @endif
                @endif
            </div>

        </div>
    </div>
</div>
