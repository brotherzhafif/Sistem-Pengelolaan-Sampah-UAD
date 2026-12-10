<div x-data="{ deleteModal: false }" @close-modal.window="deleteModal = false">
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-lg sm:text-xl text-slate-900 tracking-tight">Master Data Sistem</h2>
                <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Kelola titik lokasi sumber, jenis sampah, vendor angkut, dan pengepul</p>
            </div>
        </div>
    </x-slot>

    <div class="py-5 sm:py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <!-- Navigation Tabs -->
            <div class="bg-white border border-slate-200 rounded-xl p-1.5 flex items-center gap-1.5 overflow-x-auto flex-nowrap scrollbar-none shadow-sm">
                <button wire:click="$set('activeTab', 'campuses')" 
                        class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-lg text-xs font-semibold transition cursor-pointer {{ $activeTab === 'campuses' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Unit Kampus (UAD)
                </button>
                <button wire:click="$set('activeTab', 'sources')" 
                        class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-lg text-xs font-semibold transition cursor-pointer {{ $activeTab === 'sources' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Titik Sumber Sampah
                </button>
                <button wire:click="$set('activeTab', 'types')" 
                        class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-lg text-xs font-semibold transition cursor-pointer {{ $activeTab === 'types' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Jenis & Kategori Sampah
                </button>
                <button wire:click="$set('activeTab', 'vendors')" 
                        class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-lg text-xs font-semibold transition cursor-pointer {{ $activeTab === 'vendors' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Vendor Pengangkut (Residu)
                </button>
                <button wire:click="$set('activeTab', 'buyers')" 
                        class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-lg text-xs font-semibold transition cursor-pointer {{ $activeTab === 'buyers' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Pembeli / Pengepul
                </button>
                <button wire:click="$set('activeTab', 'categories')" 
                        class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-lg text-xs font-semibold transition cursor-pointer {{ $activeTab === 'categories' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Kategori Pengeluaran
                </button>
                <button wire:click="$set('activeTab', 'organic_outputs')" 
                        class="shrink-0 whitespace-nowrap px-3.5 py-2 rounded-lg text-xs font-semibold transition cursor-pointer {{ $activeTab === 'organic_outputs' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
                    Hasil Olah Organik
                </button>
            </div>

            <div id="master-form" class="scroll-mt-20"></div>

            <!-- Tab 0: Unit Kampus UAD -->
            @if ($activeTab === 'campuses')
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <!-- Form Tambah/Edit Kampus -->
                    @if ($isSuperAdmin)
                        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm h-fit">
                            <h3 class="font-bold text-sm text-slate-900 mb-3">
                                {{ $editingCampusId ? 'Edit Unit Kampus' : 'Tambah Unit Kampus Baru' }}
                            </h3>
                            <form wire:submit="saveCampus" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kampus</label>
                                    <input wire:model="campusName" type="text" placeholder="Contoh: Kampus 1 UAD" required maxlength="100" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                    <x-input-error :messages="$errors->get('campusName')" class="mt-1" />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kode Singkat Kampus</label>
                                    <input wire:model="campusCode" type="text" placeholder="Contoh: UAD-1" required maxlength="50" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                    <x-input-error :messages="$errors->get('campusCode')" class="mt-1" />
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Kampus (Opsional)</label>
                                    <input wire:model="campusAddress" type="text" placeholder="Jl. Kapas No. 9, Semaki, Yogyakarta" maxlength="255" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                </div>
                                <div class="flex items-center gap-2 pt-1">
                                    <input wire:model="campusIsActive" type="checkbox" id="campus_is_active" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                    <label for="campus_is_active" class="text-xs text-slate-700 font-medium">Status Aktif Beroperasi</label>
                                </div>
                                <div class="flex gap-2 pt-2">
                                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                                        {{ $editingCampusId ? 'Perbarui Kampus' : 'Simpan Kampus' }}
                                    </button>
                                    @if($editingCampusId)
                                        <button type="button" wire:click="$set('editingCampusId', null)" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                                            Batal
                                        </button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 text-center h-fit">
                            <div class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 text-slate-500 flex items-center justify-center mx-auto mb-2.5">
                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-xs text-slate-800">Unit Kampus Terpusat</h4>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                Pengaturan data master unit kampus dikelola secara terpusat oleh Super Administrator.
                            </p>
                        </div>
                    @endif

                    <!-- Tabel Kampus -->
                    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col">
                        <div class="p-4 border-b border-slate-200 flex justify-between items-center shrink-0">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Daftar Unit Kampus UAD ({{ $campuses->count() }})</span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse($campuses as $campus)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-semibold text-sm text-slate-900 truncate">{{ $campus->name }}</span>
                                            <span class="w-2 h-2 rounded-full shrink-0 {{ $campus->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                        </div>
                                        <div class="text-xs font-mono text-slate-500 mt-0.5">{{ $campus->code }}</div>
                                    </div>
                                    @if ($isSuperAdmin)
                                        <div class="inline-flex items-center gap-1.5 shrink-0">
                                            <button wire:click="editCampus({{ $campus->id }})" @click="document.getElementById('master-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' })" title="Edit Unit Kampus" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-600 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteModal = true; $wire.confirmDelete('campus', {{ $campus->id }}, '{{ addslashes($campus->name) }}')" title="Hapus Unit Kampus" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-rose-600 bg-slate-50 hover:bg-rose-50 border border-slate-200 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-400">Belum ada kampus terdaftar.</div>
                            @endforelse
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto overflow-y-auto max-h-[480px] sidebar-scroll">
                            <table class="w-full min-w-[540px] text-left text-xs">
                                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[11px] sticky top-0 z-10 shadow-xs">
                                    <tr>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Nama Unit</th>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Kode</th>
                                        <th class="py-2.5 px-4 font-semibold text-right bg-slate-50">{{ $isSuperAdmin ? 'Aksi' : 'Wewenang' }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($campuses as $campus)
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3 px-4 font-medium text-slate-900">
                                                <div class="flex items-center gap-1.5">
                                                    <span>{{ $campus->name }}</span>
                                                    @if($campus->is_active)
                                                        <span class="w-2 h-2 rounded-full bg-emerald-500" title="Aktif"></span>
                                                    @else
                                                        <span class="w-2 h-2 rounded-full bg-slate-300" title="Nonaktif"></span>
                                                    @endif
                                                </div>
                                                <div class="text-[10px] text-slate-400 font-normal mt-0.5 truncate max-w-xs">{{ $campus->address ?? 'Alamat belum diatur' }}</div>
                                            </td>
                                            <td class="py-3 px-4 font-mono font-bold text-slate-600">{{ $campus->code }}</td>
                                            @if ($isSuperAdmin)
                                                <td class="py-3 px-4 text-right">
                                                    <div class="inline-flex items-center gap-1 justify-end">
                                                        <button wire:click="editCampus({{ $campus->id }})" title="Edit Unit Kampus" class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                        </button>
                                                        <button @click="deleteModal = true; $wire.confirmDelete('campus', {{ $campus->id }}, '{{ addslashes($campus->name) }}')" title="Hapus Unit Kampus" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            @else
                                                <td class="py-3 px-4 text-right">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-400 border border-slate-200">
                                                        Pusat
                                                    </span>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-6 text-center text-slate-400">Belum ada kampus terdaftar.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($campuses->count() > 7)
                            <div class="px-4 py-2 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-[11px] text-slate-400 shrink-0">
                                <span>Total: {{ $campuses->count() }} unit kampus</span>
                                <span class="italic">Gulir ke bawah untuk data lainnya</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Tab 1: Titik Sumber Sampah -->
            @if ($activeTab === 'sources')
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <!-- Form Tambah/Edit -->
                    <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm h-fit">
                        <h3 class="font-bold text-sm text-slate-900 mb-3">
                            {{ $editingSourceId ? 'Edit Titik Sumber' : 'Tambah Titik Sumber Baru' }}
                        </h3>
                        <form wire:submit="saveSource" class="space-y-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Kampus Penugasan</label>
                                @if ($isSuperAdmin)
                                    <select wire:model.live="selectedCampusId" class="w-full text-xs border border-slate-200 rounded-lg pl-3 pr-10 py-2 bg-white focus:outline-none focus:border-emerald-500">
                                        @foreach($campuses as $campus)
                                            <option value="{{ $campus->id }}">{{ $campus->name }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-700 font-medium">
                                        {{ auth()->user()->campus?->name ?? 'Kampus Penugasan Anda' }}
                                        <span class="text-slate-400 font-normal block text-[11px] mt-0.5">(Terkunci sesuai unit kampus)</span>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lokasi / Gedung</label>
                                <input wire:model="sourceName" type="text" placeholder="Contoh: Gedung Laboratorium Terpadu" required maxlength="100" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                <x-input-error :messages="$errors->get('sourceName')" class="mt-1" />
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan (Opsional)</label>
                                <input wire:model="sourceDescription" type="text" placeholder="Lantai 1, Dekat Kantin, dll" maxlength="255" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                            </div>
                            <div class="flex gap-2 pt-2">
                                <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                                    {{ $editingSourceId ? 'Perbarui Lokasi' : 'Simpan Lokasi' }}
                                </button>
                                @if($editingSourceId)
                                    <button type="button" wire:click="$set('editingSourceId', null)" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                                        Batal
                                    </button>
                                @endif
                            </div>
                        </form>
                    </div>

                    <!-- Table List -->
                    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col">
                        <div class="p-4 border-b border-slate-200 flex justify-between items-center shrink-0">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Daftar Titik Sumber ({{ $sources->count() }})</span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse($sources as $source)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $source->name }}</div>
                                        @if ($source->description)
                                            <div class="text-xs text-slate-400 truncate mt-0.5">{{ $source->description }}</div>
                                        @endif
                                    </div>
                                    <div class="inline-flex items-center gap-1.5 shrink-0">
                                        <button wire:click="editSource({{ $source->id }})" @click="document.getElementById('master-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' })" title="Edit Titik Sumber" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-600 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button @click="deleteModal = true; $wire.confirmDelete('source', {{ $source->id }}, '{{ addslashes($source->name) }}')" title="Hapus Titik Sumber" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-rose-600 bg-slate-50 hover:bg-rose-50 border border-slate-200 transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-400">Belum ada titik sumber sampah di kampus ini.</div>
                            @endforelse
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto overflow-y-auto max-h-[480px] sidebar-scroll">
                            <table class="w-full min-w-[540px] text-left text-xs">
                                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[11px] sticky top-0 z-10 shadow-xs">
                                    <tr>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Nama Titik Sumber</th>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Keterangan</th>
                                        <th class="py-2.5 px-4 font-semibold text-right bg-slate-50">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($sources as $source)
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3 px-4 font-medium text-slate-900">{{ $source->name }}</td>
                                            <td class="py-3 px-4 text-slate-500">{{ $source->description ?? '-' }}</td>
                                            <td class="py-3 px-4 text-right">
                                                <div class="inline-flex items-center gap-1 justify-end">
                                                    <button wire:click="editSource({{ $source->id }})" title="Edit Titik Sumber" class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition cursor-pointer">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    </button>
                                                    <button @click="deleteModal = true; $wire.confirmDelete('source', {{ $source->id }}, '{{ addslashes($source->name) }}')" title="Hapus Titik Sumber" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-6 text-center text-slate-400">Belum ada titik sumber sampah di kampus ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($sources->count() > 7)
                            <div class="px-4 py-2 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-[11px] text-slate-400 shrink-0">
                                <span>Total: {{ $sources->count() }} titik sumber</span>
                                <span class="italic">Gulir ke bawah untuk data lainnya</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Tab 2: Jenis & Kategori Sampah -->
            @if ($activeTab === 'types')
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <!-- Form / Info -->
                    @if ($isSuperAdmin)
                        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm h-fit">
                            <h3 class="font-bold text-sm text-slate-900 mb-3">
                                {{ $editingTypeId ? 'Edit Jenis Sampah' : 'Tambah Jenis Sampah' }}
                            </h3>
                            <form wire:submit="saveWasteType" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Jenis Sampah</label>
                                    <input wire:model="typeName" type="text" placeholder="Contoh: Plastik PET" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori Induk</label>
                                    <select wire:model="typeCategory" class="w-full text-xs border border-slate-200 rounded-lg pl-3 pr-10 py-2 bg-white focus:outline-none focus:border-emerald-500">
                                        <option value="Organik">Organik</option>
                                        <option value="Anorganik">Anorganik</option>
                                        <option value="Residu">Residu</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Harga Default / Kg (Rp)</label>
                                    <input wire:model="typePrice" type="number" step="any" min="0" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                </div>
                                <div class="flex items-center gap-2 pt-1">
                                    <input wire:model="typeIsSellable" type="checkbox" id="is_sellable" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                    <label for="is_sellable" class="text-xs text-slate-700 font-medium">Bisa Dijual ke Pengepul (Bank Sampah)</label>
                                </div>
                                <div class="flex gap-2 pt-2">
                                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                                        {{ $editingTypeId ? 'Perbarui Jenis' : 'Simpan Jenis' }}
                                    </button>
                                    @if($editingTypeId)
                                        <button type="button" wire:click="$set('editingTypeId', null)" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                                            Batal
                                        </button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 text-center h-fit">
                            <div class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 text-slate-500 flex items-center justify-center mx-auto mb-2.5">
                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-xs text-slate-800">Master Data Terpusat</h4>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                Daftar jenis dan kategori sampah distandardisasi secara terpusat oleh Super Administrator untuk seluruh kampus UAD.
                            </p>
                        </div>
                    @endif

                    <!-- Table -->
                    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col">
                        <div class="p-4 border-b border-slate-200 shrink-0">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">9 Kategori Granular Sistem UAD ({{ $wasteTypes->count() }})</span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @foreach($wasteTypes as $type)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $type->name }}</div>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-0.5 text-xs">
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold {{ $type->category === 'Organik' ? 'bg-emerald-50 text-emerald-700' : ($type->category === 'Anorganik' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700') }}">{{ $type->category }}</span>
                                            <span class="font-mono text-slate-500">Rp {{ number_format($type->default_price_per_kg, 0, ',', '.') }}/kg</span>
                                        </div>
                                    </div>
                                    @if ($isSuperAdmin)
                                        <div class="inline-flex items-center gap-1.5 shrink-0">
                                            <button wire:click="editWasteType({{ $type->id }})" @click="document.getElementById('master-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' })" title="Edit Jenis Sampah" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-600 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteModal = true; $wire.confirmDelete('type', {{ $type->id }}, '{{ addslashes($type->name) }}')" title="Hapus Jenis Sampah" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-rose-600 bg-slate-50 hover:bg-rose-50 border border-slate-200 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto overflow-y-auto max-h-[480px] sidebar-scroll">
                            <table class="w-full min-w-[600px] text-left text-xs">
                                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[11px] sticky top-0 z-10 shadow-xs">
                                    <tr>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Jenis Sampah</th>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Kategori</th>
                                        <th class="py-2.5 px-4 font-semibold text-right bg-slate-50">Harga Default</th>
                                        <th class="py-2.5 px-4 font-semibold text-center bg-slate-50">Status Jual</th>
                                        <th class="py-2.5 px-4 font-semibold text-right bg-slate-50">{{ $isSuperAdmin ? 'Aksi' : 'Wewenang' }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($wasteTypes as $type)
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3 px-4 font-medium text-slate-900">{{ $type->name }}</td>
                                            <td class="py-3 px-4">
                                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold {{ $type->category === 'Organik' ? 'bg-emerald-50 text-emerald-700' : ($type->category === 'Anorganik' ? 'bg-sky-50 text-sky-700' : 'bg-amber-50 text-amber-700') }}">
                                                    {{ $type->category }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-right font-mono font-medium">Rp {{ number_format($type->default_price_per_kg, 0, ',', '.') }}</td>
                                            <td class="py-3 px-4 text-center">
                                                @if($type->is_sellable)
                                                    <span class="text-[10px] text-emerald-700 font-bold">✓ Bisa Jual</span>
                                                @else
                                                    <span class="text-[10px] text-slate-400 font-medium">Residu/Kompos</span>
                                                @endif
                                            </td>
                                            @if ($isSuperAdmin)
                                                <td class="py-3 px-4 text-right">
                                                    <div class="inline-flex items-center gap-1 justify-end">
                                                        <button wire:click="editWasteType({{ $type->id }})" title="Edit Jenis Sampah" class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                        </button>
                                                        <button @click="deleteModal = true; $wire.confirmDelete('type', {{ $type->id }}, '{{ addslashes($type->name) }}')" title="Hapus Jenis Sampah" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            @else
                                                <td class="py-3 px-4 text-right">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-400 border border-slate-200">
                                                        Pusat
                                                    </span>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($wasteTypes->count() > 7)
                            <div class="px-4 py-2 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-[11px] text-slate-400 shrink-0">
                                <span>Total: {{ $wasteTypes->count() }} jenis sampah</span>
                                <span class="italic">Gulir ke bawah untuk data lainnya</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Tab 3: Vendors (Pengangkut Residu) -->
            @if ($activeTab === 'vendors')
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <!-- Form / Info -->
                    @if ($isSuperAdmin)
                        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm h-fit">
                            <h3 class="font-bold text-sm text-slate-900 mb-3">
                                {{ $editingVendorId ? 'Edit Vendor Angkut' : 'Tambah Vendor Baru' }}
                            </h3>
                            <form wire:submit="saveVendor" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Vendor / Armada</label>
                                    <input wire:model="vendorName" type="text" placeholder="Contoh: Pasti Angkut Mitra" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kontak / Telepon</label>
                                    <input wire:model="vendorContact" type="text" placeholder="0812-xxxx-xxxx" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tarif Angkut / Kg (Rp)</label>
                                    <input wire:model="vendorCost" type="number" step="any" min="0" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                    <span class="text-[10px] text-slate-400">Tarif ini dipakai otomatis menghitung debet biaya angkut residu.</span>
                                </div>
                                <div class="flex gap-2 pt-2">
                                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                                        {{ $editingVendorId ? 'Perbarui Vendor' : 'Simpan Vendor' }}
                                    </button>
                                    @if($editingVendorId)
                                        <button type="button" wire:click="$set('editingVendorId', null)" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                                            Batal
                                        </button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 text-center h-fit">
                            <div class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 text-slate-500 flex items-center justify-center mx-auto mb-2.5">
                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-xs text-slate-800">Master Data Terpusat</h4>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                Rekanan vendor armada pengangkut residu dikelola secara terpusat oleh Super Administrator.
                            </p>
                        </div>
                    @endif

                    <!-- Table -->
                    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col">
                        <div class="p-4 border-b border-slate-200 shrink-0">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Daftar Vendor Pengangkut Residu ({{ $vendors->count() }})</span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse($vendors as $vendor)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $vendor->name }}</div>
                                        <div class="text-xs font-mono text-amber-700 mt-0.5">Rp {{ number_format($vendor->cost_per_kg, 0, ',', '.') }}/kg</div>
                                    </div>
                                    @if ($isSuperAdmin)
                                        <div class="inline-flex items-center gap-1.5 shrink-0">
                                            <button wire:click="editVendor({{ $vendor->id }})" @click="document.getElementById('master-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' })" title="Edit Vendor" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-600 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteModal = true; $wire.confirmDelete('vendor', {{ $vendor->id }}, '{{ addslashes($vendor->name) }}')" title="Hapus Vendor" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-rose-600 bg-slate-50 hover:bg-rose-50 border border-slate-200 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-400">Belum ada vendor terdaftar.</div>
                            @endforelse
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto overflow-y-auto max-h-[480px] sidebar-scroll">
                            <table class="w-full min-w-[540px] text-left text-xs">
                                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[11px] sticky top-0 z-10 shadow-xs">
                                    <tr>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Nama Vendor</th>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Kontak</th>
                                        <th class="py-2.5 px-4 font-semibold text-right bg-slate-50">Tarif / Kg</th>
                                        <th class="py-2.5 px-4 font-semibold text-right bg-slate-50">{{ $isSuperAdmin ? 'Aksi' : 'Wewenang' }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($vendors as $vendor)
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3 px-4 font-medium text-slate-900">{{ $vendor->name }}</td>
                                            <td class="py-3 px-4 text-slate-500">{{ $vendor->contact ?? '-' }}</td>
                                            <td class="py-3 px-4 text-right font-mono font-medium text-amber-700">Rp {{ number_format($vendor->cost_per_kg, 0, ',', '.') }}</td>
                                            @if ($isSuperAdmin)
                                                <td class="py-3 px-4 text-right">
                                                    <div class="inline-flex items-center gap-1 justify-end">
                                                        <button wire:click="editVendor({{ $vendor->id }})" title="Edit Vendor" class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                        </button>
                                                        <button @click="deleteModal = true; $wire.confirmDelete('vendor', {{ $vendor->id }}, '{{ addslashes($vendor->name) }}')" title="Hapus Vendor" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            @else
                                                <td class="py-3 px-4 text-right">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-400 border border-slate-200">
                                                        Pusat
                                                    </span>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-6 text-center text-slate-400">Belum ada vendor terdaftar.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($vendors->count() > 7)
                            <div class="px-4 py-2 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-[11px] text-slate-400 shrink-0">
                                <span>Total: {{ $vendors->count() }} vendor</span>
                                <span class="italic">Gulir ke bawah untuk data lainnya</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Tab 4: Buyers (Pengepul) -->
            @if ($activeTab === 'buyers')
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <!-- Form / Info -->
                    @if ($isSuperAdmin)
                        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm h-fit">
                            <h3 class="font-bold text-sm text-slate-900 mb-3">
                                {{ $editingBuyerId ? 'Edit Pengepul' : 'Tambah Pengepul Baru' }}
                            </h3>
                            <form wire:submit="saveBuyer" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Pengepul / Mitra</label>
                                    <input wire:model="buyerName" type="text" placeholder="Contoh: UD Jaya Makmur" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kontak / Telepon</label>
                                    <input wire:model="buyerContact" type="text" placeholder="0813-xxxx-xxxx" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                </div>
                                <div class="flex gap-2 pt-2">
                                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                                        {{ $editingBuyerId ? 'Perbarui Pengepul' : 'Simpan Pengepul' }}
                                    </button>
                                    @if($editingBuyerId)
                                        <button type="button" wire:click="$set('editingBuyerId', null)" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                                            Batal
                                        </button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 text-center h-fit">
                            <div class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 text-slate-500 flex items-center justify-center mx-auto mb-2.5">
                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-xs text-slate-800">Master Data Terpusat</h4>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                Rekanan pembeli dan pengepul bank sampah dikelola secara terpusat oleh Super Administrator.
                            </p>
                        </div>
                    @endif

                    <!-- Table -->
                    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col">
                        <div class="p-4 border-b border-slate-200 shrink-0">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Daftar Pengepul / Pembeli Bank Sampah ({{ $buyers->count() }})</span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse($buyers as $buyer)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $buyer->name }}</div>
                                        @if ($buyer->contact)
                                            <div class="text-xs text-slate-400 truncate mt-0.5">{{ $buyer->contact }}</div>
                                        @endif
                                    </div>
                                    @if ($isSuperAdmin)
                                        <div class="inline-flex items-center gap-1.5 shrink-0">
                                            <button wire:click="editBuyer({{ $buyer->id }})" @click="document.getElementById('master-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' })" title="Edit Pengepul" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-600 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteModal = true; $wire.confirmDelete('buyer', {{ $buyer->id }}, '{{ addslashes($buyer->name) }}')" title="Hapus Pengepul" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-rose-600 bg-slate-50 hover:bg-rose-50 border border-slate-200 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-400">Belum ada pengepul terdaftar.</div>
                            @endforelse
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto overflow-y-auto max-h-[480px] sidebar-scroll">
                            <table class="w-full min-w-[480px] text-left text-xs">
                                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[11px] sticky top-0 z-10 shadow-xs">
                                    <tr>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Nama Pengepul</th>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Kontak</th>
                                        <th class="py-2.5 px-4 font-semibold text-right bg-slate-50">{{ $isSuperAdmin ? 'Aksi' : 'Wewenang' }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($buyers as $buyer)
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3 px-4 font-medium text-slate-900">{{ $buyer->name }}</td>
                                            <td class="py-3 px-4 text-slate-500">{{ $buyer->contact ?? '-' }}</td>
                                            @if ($isSuperAdmin)
                                                <td class="py-3 px-4 text-right">
                                                    <div class="inline-flex items-center gap-1 justify-end">
                                                        <button wire:click="editBuyer({{ $buyer->id }})" title="Edit Pengepul" class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                        </button>
                                                        <button @click="deleteModal = true; $wire.confirmDelete('buyer', {{ $buyer->id }}, '{{ addslashes($buyer->name) }}')" title="Hapus Pengepul" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            @else
                                                <td class="py-3 px-4 text-right">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-400 border border-slate-200">
                                                        Pusat
                                                    </span>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-6 text-center text-slate-400">Belum ada pengepul terdaftar.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($buyers->count() > 7)
                            <div class="px-4 py-2 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-[11px] text-slate-400 shrink-0">
                                <span>Total: {{ $buyers->count() }} pengepul</span>
                                <span class="italic">Gulir ke bawah untuk data lainnya</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Tab 5: Expense Categories -->
            @if ($activeTab === 'categories')
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <!-- Form / Info -->
                    @if ($isSuperAdmin)
                        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm h-fit">
                            <h3 class="font-bold text-sm text-slate-900 mb-3">
                                {{ $editingCategoryId ? 'Edit Kategori' : 'Tambah Kategori Pengeluaran' }}
                            </h3>
                            <form wire:submit="saveCategory" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kategori</label>
                                    <input wire:model="categoryName" type="text" placeholder="Contoh: Upah Pilah TPS" required class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                </div>
                                <div class="flex gap-2 pt-2">
                                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition">
                                        {{ $editingCategoryId ? 'Perbarui Kategori' : 'Simpan Kategori' }}
                                    </button>
                                    @if($editingCategoryId)
                                        <button type="button" wire:click="$set('editingCategoryId', null)" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                                            Batal
                                        </button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 text-center h-fit">
                            <div class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 text-slate-500 flex items-center justify-center mx-auto mb-2.5">
                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-xs text-slate-800">Master Data Terpusat</h4>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                Kategori pos pengeluaran operasional dikelola secara terpusat oleh Super Administrator.
                            </p>
                        </div>
                    @endif

                    <!-- Table -->
                    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col">
                        <div class="p-4 border-b border-slate-200 shrink-0">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Kategori Pengeluaran Operasional TPS ({{ $expenseCategories->count() }})</span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse($expenseCategories as $category)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="font-semibold text-sm text-slate-900 truncate flex-1">{{ $category->name }}</div>
                                    @if ($isSuperAdmin)
                                        <div class="inline-flex items-center gap-1.5 shrink-0">
                                            <button wire:click="editCategory({{ $category->id }})" @click="document.getElementById('master-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' })" title="Edit Kategori" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-600 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteModal = true; $wire.confirmDelete('category', {{ $category->id }}, '{{ addslashes($category->name) }}')" title="Hapus Kategori" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-rose-600 bg-slate-50 hover:bg-rose-50 border border-slate-200 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-400">Belum ada kategori pengeluaran.</div>
                            @endforelse
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto overflow-y-auto max-h-[480px] sidebar-scroll">
                            <table class="w-full min-w-[400px] text-left text-xs">
                                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[11px] sticky top-0 z-10 shadow-xs">
                                    <tr>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Nama Kategori</th>
                                        <th class="py-2.5 px-4 font-semibold text-right bg-slate-50">{{ $isSuperAdmin ? 'Aksi' : 'Wewenang' }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse($expenseCategories as $category)
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3 px-4 font-medium text-slate-900">{{ $category->name }}</td>
                                            @if ($isSuperAdmin)
                                                <td class="py-3 px-4 text-right">
                                                    <div class="inline-flex items-center gap-1 justify-end">
                                                        <button wire:click="editCategory({{ $category->id }})" title="Edit Kategori" class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                        </button>
                                                        <button @click="deleteModal = true; $wire.confirmDelete('category', {{ $category->id }}, '{{ addslashes($category->name) }}')" title="Hapus Kategori" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            @else
                                                <td class="py-3 px-4 text-right">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-400 border border-slate-200">
                                                        Pusat
                                                    </span>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="py-6 text-center text-slate-400">Belum ada kategori pengeluaran.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($expenseCategories->count() > 7)
                            <div class="px-4 py-2 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-[11px] text-slate-400 shrink-0">
                                <span>Total: {{ $expenseCategories->count() }} kategori</span>
                                <span class="italic">Gulir ke bawah untuk data lainnya</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Tab 6: Kategori Hasil Pengolahan Organik -->
            @if ($activeTab === 'organic_outputs')
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    @if ($isSuperAdmin)
                        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm h-fit">
                            <h3 class="font-bold text-sm text-slate-900 mb-1">
                                {{ $editingOrganicOutputId ? 'Edit Kategori Hasil Olah' : 'Tambah Kategori Hasil Olah' }}
                            </h3>
                            <p class="text-[11px] text-slate-500 mb-3">Pilihan jenis produk olahan sampah organik (contoh: Pupuk, Pakan, Pupuk Cair)</p>
                            <form wire:submit="saveOrganicOutputCategory" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Kategori Hasil Olah</label>
                                    <input wire:model="organicOutputName" type="text" placeholder="Contoh: Pupuk, Pakan, Pupuk Cair" required maxlength="100" class="w-full text-xs border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:border-emerald-500">
                                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                                </div>
                                <div class="flex items-center gap-2 pt-1">
                                    <input wire:model="organicOutputIsActive" type="checkbox" id="organic_output_active" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                    <label for="organic_output_active" class="text-xs text-slate-700 font-medium">Aktif (ditampilkan di Pengolahan Organik)</label>
                                </div>
                                <div class="flex gap-2 pt-2">
                                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700 transition cursor-pointer">
                                        {{ $editingOrganicOutputId ? 'Perbarui Kategori' : 'Simpan Kategori' }}
                                    </button>
                                    @if ($editingOrganicOutputId)
                                        <button type="button" wire:click="cancelEditOrganicOutput" class="px-3 py-2 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50 cursor-pointer">
                                            Batal
                                        </button>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-5 text-center h-fit">
                            <div class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 text-slate-500 flex items-center justify-center mx-auto mb-2.5">
                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-xs text-slate-800">Master Data Terpusat</h4>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                                Kategori hasil olah organik dikelola terpusat oleh Super Administrator.
                            </p>
                        </div>
                    @endif

                    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden flex flex-col">
                        <div class="p-4 border-b border-slate-200 shrink-0">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">Daftar Kategori Hasil Pengolahan Organik ({{ $organicOutputCategories->count() }})</span>
                        </div>
                        {{-- Mobile Compact List --}}
                        <div class="md:hidden divide-y divide-slate-100">
                            @forelse ($organicOutputCategories as $outputCat)
                                <div class="px-4 py-3 flex items-center justify-between gap-3">
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-sm text-slate-900 truncate">{{ $outputCat->name }}</div>
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold mt-0.5 {{ $outputCat->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ $outputCat->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    </div>
                                    @if ($isSuperAdmin)
                                        <div class="inline-flex items-center gap-1.5 shrink-0">
                                            <button wire:click="editOrganicOutputCategory({{ $outputCat->id }})" @click="document.getElementById('master-form')?.scrollIntoView({ behavior: 'smooth', block: 'start' })" title="Edit Kategori Hasil Olah" aria-label="Edit Kategori Hasil Olah" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-600 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <button @click="deleteModal = true; $wire.confirmDelete('organic_output', {{ $outputCat->id }}, '{{ addslashes($outputCat->name) }}')" title="Hapus Kategori Hasil Olah" aria-label="Hapus Kategori Hasil Olah" class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-rose-600 bg-slate-50 hover:bg-rose-50 border border-slate-200 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-400">Belum ada kategori hasil olah organik.</div>
                            @endforelse
                        </div>
                        {{-- Desktop Table --}}
                        <div class="hidden md:block overflow-x-auto overflow-y-auto max-h-[480px] sidebar-scroll">
                            <table class="w-full min-w-[440px] text-left text-xs">
                                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[11px] sticky top-0 z-10 shadow-xs">
                                    <tr>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Nama Hasil Olah</th>
                                        <th class="py-2.5 px-4 font-semibold bg-slate-50">Status</th>
                                        <th class="py-2.5 px-4 font-semibold text-right bg-slate-50">{{ $isSuperAdmin ? 'Aksi' : 'Wewenang' }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse ($organicOutputCategories as $outputCat)
                                        <tr class="hover:bg-slate-50/60">
                                            <td class="py-3 px-4 font-medium text-slate-900">{{ $outputCat->name }}</td>
                                            <td class="py-3 px-4">
                                                @if ($outputCat->is_active)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-500 border border-slate-200">Nonaktif</span>
                                                @endif
                                            </td>
                                            @if ($isSuperAdmin)
                                                <td class="py-3 px-4 text-right">
                                                    <div class="inline-flex items-center gap-1 justify-end">
                                                        <button wire:click="editOrganicOutputCategory({{ $outputCat->id }})" title="Edit Kategori Hasil Olah" aria-label="Edit Kategori Hasil Olah" class="p-1.5 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                        </button>
                                                        <button @click="deleteModal = true; $wire.confirmDelete('organic_output', {{ $outputCat->id }}, '{{ addslashes($outputCat->name) }}')" title="Hapus Kategori Hasil Olah" aria-label="Hapus Kategori Hasil Olah" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            @else
                                                <td class="py-3 px-4 text-right">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-400 border border-slate-200">Pusat</span>
                                                </td>
                                            @endif
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-6 text-center text-slate-400">Belum ada kategori hasil olah organik.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus (Dribbble Clean Consistent Modal - Teleported to Body) -->
    <template x-teleport="body">
        <div x-show="deleteModal"
             x-cloak
             @click.self="deleteModal = false; $wire.cancelDelete()"
             @keydown.escape.window="if (deleteModal) { deleteModal = false; $wire.cancelDelete(); }"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm animate-fadeIn">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-6 text-center">
                @if($deleteBindingInfo && !empty($deleteBindingInfo['is_bound']))
                    <!-- State: Locked / Terikat Relasi -->
                    <div class="w-12 h-12 rounded-full bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Data Tidak Dapat Dihapus</h3>
                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                        Data <span class="font-bold text-slate-800">'{{ $deleteTargetName }}'</span> tidak dapat dihapus karena masih terikat dengan data pada fitur lain:
                    </p>
                    <div class="mt-3.5 p-3 bg-amber-50/80 border border-amber-200 rounded-xl text-left">
                        <p class="text-[11px] font-semibold text-amber-900 mb-2">Terikat dengan fitur:</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach($deleteBindingInfo['features'] ?? $deleteBindingInfo['reasons'] ?? [] as $feature)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-100 text-amber-900 border border-amber-300/60">
                                    {{ $feature }}
                                </span>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row items-center justify-center gap-2.5 sm:gap-3 mt-6">
                        <button type="button" @click="deleteModal = false; $wire.cancelDelete()" class="w-full inline-flex items-center justify-center py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-300 text-xs font-semibold text-slate-800 transition cursor-pointer min-h-[40px]">
                            Tutup
                        </button>
                        @php
                            $primaryBinding = !empty($deleteBindingInfo['bindings']) ? $deleteBindingInfo['bindings'][0] : null;
                        @endphp
                        @if($primaryBinding)
                            <a href="{{ $primaryBinding['url'] }}" 
                               class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm shadow-emerald-600/20 transition active:scale-95 text-center inline-flex items-center justify-center cursor-pointer min-h-[40px]"
                               style="background-color: #059669; color: #ffffff;">
                                <span>Lihat {{ $primaryBinding['label'] }}</span>
                            </a>
                        @endif
                    </div>
                @else
                    <!-- State: Unbound / Bebas Dihapus -->
                    <div class="w-12 h-12 rounded-full bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Konfirmasi Hapus Data</h3>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Apakah Anda yakin ingin menghapus <span class="font-bold text-slate-800">'{{ $deleteTargetName }}'</span>? Data ini belum terikat dengan transaksi apapun dan dapat dihapus dengan aman.
                    </p>
                    <div class="flex flex-col-reverse sm:flex-row items-center justify-center gap-2.5 sm:gap-3 mt-6">
                        <button type="button" @click="deleteModal = false; $wire.cancelDelete()" class="w-full inline-flex items-center justify-center py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-300 text-xs font-semibold text-slate-800 transition cursor-pointer min-h-[40px]">
                            Batal
                        </button>
                        <button type="button" wire:click="executeDelete" class="w-full inline-flex items-center justify-center py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm shadow-rose-600/20 transition active:scale-95 cursor-pointer min-h-[40px]" style="background-color: #e11d48; color: #ffffff;">
                            Ya, Hapus Data
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </template>
</div>

