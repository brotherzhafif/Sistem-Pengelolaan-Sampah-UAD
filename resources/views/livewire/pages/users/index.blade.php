<div x-data="{
    formModal: @entangle('isFormModalOpen'),
    deleteModal: @entangle('isDeleteModalOpen'),
    userDetail: null,
}"
@open-user-modal.window="formModal = true; $wire.openCreateModal()"
@close-user-modal.window="formModal = false">

    <!-- Topbar Header (Single Clean Title & Description) -->
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-lg sm:text-xl text-slate-900 tracking-tight flex items-center gap-2">
                <span>Manajemen Pengguna &amp; Hak Akses</span>
            </h2>
            <p class="hidden sm:block text-xs text-slate-500 mt-0.5">
                Kelola akun petugas timbangan, koordinator TPS3R, pengurus bank sampah, keuangan, dan pimpinan kampus UAD.
            </p>
        </div>
    </x-slot>

    <div class="py-5 sm:py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            <!-- Filter & Pencarian Bar -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-2xs space-y-3">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <!-- Search Input -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Cari Nama / Email</label>
                        <div class="relative">
                            <input type="text" 
                                   wire:model.live.debounce.300ms="search" 
                                   placeholder="Ketik nama atau email..." 
                                   class="w-full pl-9 pr-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 bg-white">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Filter Role -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Peran / Role Akses</label>
                        <select wire:model.live="filterRole" class="w-full pl-3 pr-10 py-2 rounded-xl border border-slate-200 text-xs text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 bg-white">
                            <option value="">Semua Peran (All Roles)</option>
                            @foreach($roles as $r)
                                <option value="{{ $r->name }}">{{ $this->getRoleLabel($r->name) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Kampus -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Unit Kampus</label>
                        @if ($isSuperAdmin)
                            <select wire:model.live="filterCampusId" class="w-full pl-3 pr-10 py-2 rounded-xl border border-slate-200 text-xs text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 bg-white">
                                <option value="">Semua Kampus Unit</option>
                                @foreach($campuses as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        @else
                            <div class="px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 font-semibold truncate">
                                {{ auth()->user()->campus?->name ?? 'Kampus Penugasan Anda' }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Toolbar Bawah: Info & Tombol Tambah Pengguna Body -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-3 border-t border-slate-100">
                    <div class="text-xs text-slate-500 font-medium">
                        Total <span class="font-bold text-slate-800">{{ $users->total() }}</span> akun pengguna terdaftar
                    </div>
                    <button type="button" 
                            @click="formModal = true; $wire.openCreateModal()"
                            class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition inline-flex items-center justify-center gap-1.5 cursor-pointer active:scale-95 min-h-[40px]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Tambah Pengguna Baru</span>
                    </button>
                </div>
            </div>

            <!-- Matriks Hak Akses Pengguna -->
            <div x-data="{ openRbac: false }" class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
                <button type="button" @click="openRbac = !openRbac" class="w-full px-4 py-3 flex items-center justify-between gap-3 hover:bg-slate-50/70 transition cursor-pointer text-left">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-6 h-6 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <span class="text-xs font-bold text-slate-900 block truncate">Matriks Hak Akses &amp; Peran</span>
                            <span class="hidden sm:block text-[11px] text-slate-500">Panduan modul dan wewenang untuk 6 peran pengguna di lingkungan kampus UAD</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-slate-500 font-medium shrink-0 whitespace-nowrap">
                        <span x-text="openRbac ? 'Tutup Matriks' : 'Buka Matriks'"></span>
                        <svg class="w-4 h-4 transition-transform duration-200 shrink-0" :class="{ 'rotate-180': openRbac }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </button>

                <div x-show="openRbac" x-cloak class="p-4 border-t border-slate-100 bg-slate-50/40 text-xs">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[640px] text-left table-fixed border border-slate-200 rounded-xl overflow-hidden bg-white text-[11px]">
                            <thead class="bg-slate-100/80 text-slate-700 font-bold border-b border-slate-200">
                                <tr>
                                    <th class="p-2.5 w-[20%]">Peran Pengguna</th>
                                    <th class="p-2.5 w-[18%]">Cakupan Kampus</th>
                                    <th class="p-2.5 w-[37%]">Modul yang Diizinkan</th>
                                    <th class="p-2.5 w-[25%]">Karakteristik & Wewenang</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <tr>
                                    <td class="p-2.5 font-bold text-purple-700">Super Admin</td>
                                    <td class="p-2.5 text-slate-600">Semua Kampus (Pusat)</td>
                                    <td class="p-2.5 text-slate-800">Semua Modul & Pengaturan Sistem</td>
                                    <td class="p-2.5 text-slate-500">Bypass scope kampus, kelola penuh data & akun pengguna</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-bold text-teal-700">Admin Kampus</td>
                                    <td class="p-2.5 text-slate-600">Unit Kampus Sendiri</td>
                                    <td class="p-2.5 text-slate-800">Timbang, Angkut, Jual, Biaya, Kas, Laporan, Master Lokal</td>
                                    <td class="p-2.5 text-slate-500">Koordinator TPS3R: kelola operasional & kas kampusnya</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-bold text-amber-700">Petugas TPS</td>
                                    <td class="p-2.5 text-slate-600">Unit Kampus Sendiri</td>
                                    <td class="p-2.5 text-slate-800">Penimbangan Harian & Pengangkutan Residu</td>
                                    <td class="p-2.5 text-slate-500">Operasional TPS lapangan; tidak akses kas atau penjualan</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-bold text-emerald-700">Petugas Penjualan</td>
                                    <td class="p-2.5 text-slate-600">Unit Kampus Sendiri</td>
                                    <td class="p-2.5 text-slate-800">Penjualan Sampah & Cek Stok Terpilah</td>
                                    <td class="p-2.5 text-slate-500">Pengurus bank sampah; catat penjualan ke pengepul</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-bold text-blue-700">Keuangan</td>
                                    <td class="p-2.5 text-slate-600">Unit Kampus Sendiri</td>
                                    <td class="p-2.5 text-slate-800">Pengeluaran Operasional & Buku Kas</td>
                                    <td class="p-2.5 text-slate-500">Administrasi biaya & pemantauan saldo buku besar</td>
                                </tr>
                                <tr>
                                    <td class="p-2.5 font-bold text-sky-700">Viewer</td>
                                    <td class="p-2.5 text-slate-600">Semua / Unit Kampus</td>
                                    <td class="p-2.5 text-slate-800">Dashboard, Laporan & Ekspor, Survei KAP, Buku Kas</td>
                                    <td class="p-2.5 text-slate-500">Pimpinan & auditor: hak akses pantau (Read-Only)</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tabel Data Pengguna (8 Baris Per Halaman) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden relative">
                <!-- Loading State Overlay -->
                <div wire:loading class="absolute inset-0 bg-white/60 backdrop-blur-xs flex items-center justify-center z-10">
                    <div class="flex items-center gap-2 text-xs font-semibold text-emerald-800 bg-emerald-50 px-3.5 py-1.5 rounded-lg border border-emerald-200 shadow-sm">
                        <svg class="animate-spin h-3.5 w-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                        <span>Memuat data pengguna...</span>
                    </div>
                </div>

                <div class="px-5 py-3.5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Daftar Akun Pengguna</h3>
                        <span class="text-xs text-slate-400">({{ $users->total() }} Akun Terdaftar)</span>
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

                {{-- Mobile Simplified List --}}
                <div class="md:hidden divide-y divide-slate-100">
                    @forelse($users as $userItem)
                        @php
                            $mRoleName = $userItem->roles->first()?->name ?? 'User';
                            $mRoleLabel = $this->getRoleLabel($mRoleName);
                            $mBadgeClasses = match($mRoleName) {
                                'super_admin' => 'bg-purple-50 text-purple-700 border-purple-200',
                                'admin_kampus', 'koordinator_tps3r' => 'bg-teal-50 text-teal-700 border-teal-200',
                                'petugas_tps', 'operator_timbangan' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'petugas_penjualan', 'pengurus_bank_sampah' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'keuangan' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'viewer', 'auditor_pimpinan' => 'bg-sky-50 text-sky-700 border-sky-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-200'
                            };
                            $mCurrentUser = auth()->user();
                            $mIsCurrentSuperAdmin = $mCurrentUser->hasRole(['super_admin', 'Super Admin']);
                            $mIsTargetSuperAdmin = $userItem->hasRole(['super_admin', 'Super Admin']);
                            $mIsTargetViewer = $userItem->hasRole(['viewer', 'Viewer', 'auditor_pimpinan', 'Auditor / Pimpinan']);
                            $mIsSameCampus = $mCurrentUser->campus_id && ($mCurrentUser->campus_id === $userItem->campus_id);
                            $mIsSelf = $userItem->id === $mCurrentUser->id;
                            $mCanEdit = $mIsCurrentSuperAdmin || (!$mIsTargetSuperAdmin && !$mIsTargetViewer && $mIsSameCampus) || $mIsSelf;
                            $mCanReset = $mIsCurrentSuperAdmin || (!$mIsTargetSuperAdmin && !$mIsTargetViewer && $mIsSameCampus && !$mIsSelf);
                            $mCanDelete = ($mIsCurrentSuperAdmin && !$mIsSelf) || (!$mIsTargetSuperAdmin && !$mIsTargetViewer && !$userItem->hasRole(['admin_kampus', 'koordinator_tps3r']) && $mIsSameCampus && !$mIsSelf);
                            $mPayload = [
                                'id' => $userItem->id,
                                'name' => $userItem->name,
                                'email' => $userItem->email,
                                'roleLabel' => $mRoleLabel,
                                'badgeClasses' => $mBadgeClasses,
                                'campusName' => $userItem->campus?->name ?? 'Semua Kampus (Pusat)',
                                'createdAt' => $userItem->created_at ? $userItem->created_at->format('d/m/Y') : '-',
                                'isSelf' => $mIsSelf,
                                'canEdit' => $mCanEdit,
                                'canReset' => $mCanReset,
                                'canDelete' => $mCanDelete,
                            ];
                        @endphp
                        <div class="px-4 py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold flex items-center justify-center text-xs shrink-0">
                                    {{ strtoupper(substr($userItem->name, 0, 1)) }}
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5">
                                        <span class="font-semibold text-sm text-slate-900 truncate">{{ $userItem->name }}</span>
                                        @if($mIsSelf)
                                            <span class="px-1.5 py-0.2 rounded bg-emerald-100 text-emerald-800 text-[9px] font-bold shrink-0">Anda</span>
                                        @endif
                                    </div>
                                    <div class="mt-0.5">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold border {{ $mBadgeClasses }}">{{ $mRoleLabel }}</span>
                                    </div>
                                </div>
                            </div>
                            <button type="button"
                                    @click="userDetail = {{ json_encode($mPayload) }}"
                                    title="Lihat Detail Pengguna"
                                    aria-label="Lihat Detail Pengguna"
                                    class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-500 hover:text-emerald-700 bg-slate-50 hover:bg-emerald-50 border border-slate-200 transition cursor-pointer shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    @empty
                        <div class="px-4 py-8 text-center text-xs text-slate-400">
                            Tidak ada data pengguna yang sesuai kriteria pencarian.
                        </div>
                    @endforelse
                </div>

                {{-- Desktop Table --}}
                <div class="hidden md:block overflow-x-auto overflow-y-auto max-h-[540px] sidebar-scroll">
                    <table class="w-full min-w-[740px] text-left text-xs table-fixed">
                        <thead class="sticky top-0 z-10 bg-slate-50/95 backdrop-blur-[2px] shadow-xs border-b border-slate-200 text-slate-600 font-semibold uppercase tracking-wider text-[10px]">
                            <tr>
                                <th class="py-3 px-3 w-[32%]">Pengguna</th>
                                <th class="py-3 px-3 w-[22%]">Peran (Role Akses)</th>
                                <th class="py-3 px-3 w-[20%]">Unit Penugasan</th>
                                <th class="py-3 px-3 w-[14%]">Tanggal Dibuat</th>
                                <th class="py-3 px-2 text-center w-[12%]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($users as $userItem)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-3 truncate">
                                        <div class="flex items-center gap-2.5 truncate">
                                            <div class="w-8 h-8 rounded-full bg-slate-100 border border-slate-200 text-slate-700 font-bold flex items-center justify-center text-xs shrink-0">
                                                {{ strtoupper(substr($userItem->name, 0, 1)) }}
                                            </div>
                                            <div class="truncate">
                                                <div class="font-bold text-slate-900 flex items-center gap-1.5 truncate">
                                                    <span class="truncate" title="{{ $userItem->name }}">{{ $userItem->name }}</span>
                                                    @if($userItem->id === auth()->id())
                                                        <span class="px-1.5 py-0.2 rounded bg-emerald-100 text-emerald-800 text-[9px] font-bold shrink-0">Anda</span>
                                                    @endif
                                                </div>
                                                <div class="text-[11px] text-slate-500 font-mono truncate" title="{{ $userItem->email }}">
                                                    {{ $userItem->email }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-3">
                                        @php
                                            $roleName = $userItem->roles->first()?->name ?? 'User';
                                            $badgeClasses = match($roleName) {
                                                'super_admin' => 'bg-purple-50 text-purple-700 border-purple-200',
                                                'admin_kampus', 'koordinator_tps3r' => 'bg-teal-50 text-teal-700 border-teal-200',
                                                'petugas_tps', 'operator_timbangan' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                'petugas_penjualan', 'pengurus_bank_sampah' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'keuangan' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                'viewer', 'auditor_pimpinan' => 'bg-sky-50 text-sky-700 border-sky-200',
                                                default => 'bg-slate-100 text-slate-700 border-slate-200'
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $badgeClasses }} truncate" title="{{ $this->getRoleLabel($roleName) }}">
                                            {{ $this->getRoleLabel($roleName) }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-3 truncate">
                                        @if($userItem->campus)
                                            <span class="font-medium text-slate-800 truncate" title="{{ $userItem->campus->name }}">{{ $userItem->campus->name }}</span>
                                        @else
                                            <span class="text-slate-500 italic">Semua Kampus (Pusat)</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-3 text-slate-500 font-mono text-[11px]">
                                        {{ $userItem->created_at ? $userItem->created_at->format('d/m/Y') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-2 text-center">
                                        @php
                                            $currentUser = auth()->user();
                                            $isCurrentSuperAdmin = $currentUser->hasRole(['super_admin', 'Super Admin']);
                                            $isTargetSuperAdmin = $userItem->hasRole(['super_admin', 'Super Admin']);
                                            $isTargetViewer = $userItem->hasRole(['viewer', 'Viewer', 'auditor_pimpinan', 'Auditor / Pimpinan']);
                                            $isSameCampus = $currentUser->campus_id && ($currentUser->campus_id === $userItem->campus_id);
                                            $isSelf = $userItem->id === $currentUser->id;

                                            // Hak Ubah: Super Admin bisa ubah siapa pun. Koordinator hanya bisa ubah staf di kampusnya sendiri atau profil dirinya sendiri.
                                            $canEditThis = $isCurrentSuperAdmin || (!$isTargetSuperAdmin && !$isTargetViewer && $isSameCampus) || $isSelf;

                                            // Hak Reset Password: Super Admin bisa reset siapa pun. Koordinator hanya bisa reset staf di kampusnya (bukan Super Admin, bukan Viewer, bukan dirinya sendiri).
                                            $canResetThis = $isCurrentSuperAdmin || (!$isTargetSuperAdmin && !$isTargetViewer && $isSameCampus && !$isSelf);

                                            // Hak Hapus: Super Admin bisa hapus selain dirinya dan bukan satu-satunya super admin. Koordinator HANYA bisa hapus staf di kampusnya (bukan Super Admin, bukan Viewer, bukan sesama koordinator, dan bukan dirinya sendiri).
                                            $canDeleteThis = ($isCurrentSuperAdmin && !$isSelf) || (!$isTargetSuperAdmin && !$isTargetViewer && !$userItem->hasRole(['admin_kampus', 'koordinator_tps3r']) && $isSameCampus && !$isSelf);
                                        @endphp

                                        @if($canEditThis || $canResetThis || $canDeleteThis)
                                            <div class="inline-flex items-center gap-1.5">
                                                @if($canEditThis)
                                                    <!-- Edit User Button -->
                                                    <button type="button" 
                                                            wire:click="openEditModal({{ $userItem->id }})"
                                                            class="w-7 h-7 rounded-lg border border-slate-200 text-slate-600 hover:text-emerald-700 hover:border-emerald-300 hover:bg-emerald-50 transition inline-flex items-center justify-center cursor-pointer"
                                                            title="Ubah Pengguna">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </button>
                                                @endif

                                                @if($canResetThis)
                                                    <!-- Reset Password Button -->
                                                    <button type="button" 
                                                            wire:click="resetPasswordDefault({{ $userItem->id }})"
                                                            wire:confirm="Yakin ingin mereset password pengguna ini ke default (password123)?"
                                                            class="w-7 h-7 rounded-lg border border-slate-200 text-slate-600 hover:text-amber-700 hover:border-amber-300 hover:bg-amber-50 transition inline-flex items-center justify-center cursor-pointer"
                                                            title="Reset Password ke password123">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                                        </svg>
                                                    </button>
                                                @endif

                                                @if($canDeleteThis)
                                                    <!-- Delete User Button -->
                                                    <button type="button" 
                                                            wire:click="confirmDelete({{ $userItem->id }})"
                                                            class="w-7 h-7 rounded-lg border border-slate-200 text-slate-600 hover:text-rose-700 hover:border-rose-300 hover:bg-rose-50 transition inline-flex items-center justify-center cursor-pointer"
                                                            title="Hapus Pengguna">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                @endif
                                            </div>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-400 border border-slate-200" title="Akses terproteksi tingkat pusat">
                                                Terkunci
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-xs text-slate-400">
                                        Tidak ada data pengguna yang sesuai kriteria pencarian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer (8 baris per halaman in-place) -->
                @if($users->hasPages())
                    <div class="p-3 border-t border-slate-100 bg-slate-50/50">
                        {{ $users->links(data: ['scrollTo' => false]) }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- MODAL FORM TAMBAH / UBAH PENGGUNA (RULE 1: TELEPORT BODY & FULL BACKDROP BLUR) -->
    <template x-teleport="body">
        <div x-show="formModal" 
             x-cloak 
             style="display: none;"
             class="fixed inset-0 z-[9999] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            
            <div @click.away="formModal = false; $wire.closeFormModal()"
                 class="bg-white rounded-2xl max-w-md w-full max-h-[90vh] overflow-hidden flex flex-col shadow-2xl border border-slate-200">
                
                <!-- Modal Header -->
                <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                    <div>
                        <h3 class="font-bold text-sm text-slate-900">
                            {{ $editUserId ? 'Ubah Data Pengguna' : 'Tambah Pengguna Baru' }}
                        </h3>
                        <p class="hidden sm:block text-[11px] text-slate-500">Konfigurasi akun dan hak akses pengguna sistem PS2</p>
                    </div>
                    <button type="button" @click="formModal = false; $wire.closeFormModal()" class="w-7 h-7 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200 flex items-center justify-center text-sm font-bold">
                        &times;
                    </button>
                </div>

                <!-- Modal Body Form -->
                <form wire:submit="saveUser" class="p-5 overflow-y-auto space-y-4 text-xs">
                    <!-- Nama Pengguna -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model.defer="name" placeholder="Misal: Ahmad Zaki, S.T." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 bg-white">
                        @error('name') <span class="text-[11px] text-rose-500 block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Alamat Email <span class="text-rose-500">*</span></label>
                        <input type="email" wire:model.defer="email" placeholder="contoh@uad.ac.id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 bg-white">
                        @error('email') <span class="text-[11px] text-rose-500 block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">
                            Kata Sandi
                            @if($editUserId)
                                <span class="text-slate-400 font-normal">(Kosongkan jika tidak ingin mengubah)</span>
                            @else
                                <span class="text-rose-500">*</span>
                            @endif
                        </label>
                        <input type="password" wire:model.defer="password" placeholder="{{ $editUserId ? 'Biarkan kosong untuk mempertahankan password lama' : 'Minimal 6 karakter' }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 bg-white">
                        @error('password') <span class="text-[11px] text-rose-500 block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Peran / Role -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Peran / Role Akses <span class="text-rose-500">*</span></label>
                        <select wire:model.live="selectedRole" class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 bg-white">
                            @foreach($formRoles as $r)
                                <option value="{{ $r->name }}">{{ $this->getRoleLabel($r->name) }}</option>
                            @endforeach
                        </select>
                        <div class="mt-2 p-2.5 rounded-xl bg-slate-50 border border-slate-200/80 text-[11px] text-slate-600 leading-relaxed">
                            <span class="font-bold text-slate-800 block mb-0.5">Wewenang Akses:</span>
                            {{ $this->getRoleDescription($selectedRole) }}
                        </div>
                        @error('selectedRole') <span class="text-[11px] text-rose-500 block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Unit Kampus -->
                    @if($isSuperAdmin)
                        @if($selectedRole !== 'super_admin')
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">Unit Kampus Penugasan <span class="text-rose-500">*</span></label>
                                <select wire:model.defer="selectedCampusId" class="w-full pl-3.5 pr-10 py-2.5 rounded-xl border border-slate-200 text-xs text-slate-800 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 bg-white">
                                    <option value="">Pilih Kampus...</option>
                                    @foreach($campuses as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                                @error('selectedCampusId') <span class="text-[11px] text-rose-500 block mt-1">{{ $message }}</span> @enderror
                            </div>
                        @else
                            <div class="p-2.5 rounded-xl bg-purple-50 border border-purple-100 text-[11px] text-purple-700">
                                <strong>Info:</strong> Akun Super Admin memiliki akses global tanpa terikat unit kampus tertentu.
                            </div>
                        @endif
                    @else
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-slate-700">
                            <strong>Unit Kampus:</strong> {{ auth()->user()->campus?->name ?? 'Kampus Penugasan Anda' }} <span class="text-slate-400 font-normal">(Otomatis terkunci)</span>
                        </div>
                    @endif

                    <!-- Modal Actions Footer -->
                    <div class="pt-4 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-center justify-end gap-2">
                        <button type="button" @click="formModal = false; $wire.closeFormModal()" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer min-h-[40px]">
                            Batal
                        </button>
                        <button type="submit" 
                                wire:loading.attr="disabled"
                                class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition gap-1.5 cursor-pointer disabled:opacity-50 min-h-[40px]">
                            <span wire:loading.remove>Simpan Pengguna</span>
                            <span wire:loading>Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    <!-- MODAL CONFIRM DELETE (TELEPORT BODY) -->
    <template x-teleport="body">
        <div x-show="deleteModal" 
             x-cloak 
             style="display: none;"
             class="fixed inset-0 z-[9999] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            
            <div @click.away="deleteModal = false; $wire.closeDeleteModal()"
                 class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4 text-center">
                
                @if($deleteBindingInfo && !empty($deleteBindingInfo['is_bound']))
                    <div class="w-12 h-12 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center mx-auto border border-amber-200 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-sm text-slate-900">Data Tidak Dapat Dihapus</h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            Akun <span class="font-bold text-slate-800">'{{ $deleteUserName }}'</span> tidak dapat dihapus karena masih terikat dengan data pada fitur lain:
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
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row items-center justify-center gap-2.5 sm:gap-3 pt-2">
                        <button type="button" @click="deleteModal = false; $wire.closeDeleteModal()" class="w-full inline-flex items-center justify-center py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-300 text-xs font-semibold text-slate-800 transition cursor-pointer min-h-[40px]">
                            Tutup
                        </button>
                        @php
                            $targetUrl = $deleteBindingInfo['primary_url'] ?? (!empty($deleteBindingInfo['bindings']) ? $deleteBindingInfo['bindings'][0]['url'] : null);
                            $targetLabel = $deleteBindingInfo['primary_label'] ?? (!empty($deleteBindingInfo['bindings']) ? $deleteBindingInfo['bindings'][0]['label'] : 'Lihat Data Terkait');
                        @endphp
                        @if($targetUrl)
                            <a href="{{ $targetUrl }}" 
                               class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm shadow-emerald-600/20 transition active:scale-95 text-center inline-flex items-center justify-center cursor-pointer min-h-[40px]"
                               style="background-color: #059669; color: #ffffff;">
                                <span>{{ $targetLabel }}</span>
                            </a>
                        @endif
                    </div>
                @else
                    <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto border border-rose-100 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-sm text-slate-900">Konfirmasi Hapus Pengguna</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Apakah Anda yakin ingin menghapus akun <span class="font-bold text-slate-800">{{ $deleteUserName }}</span>? Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>

                    <div class="flex flex-col-reverse sm:flex-row items-center justify-center gap-2.5 pt-2">
                        <button type="button" @click="deleteModal = false; $wire.closeDeleteModal()" class="w-full inline-flex items-center justify-center py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 border border-slate-300 text-xs font-semibold text-slate-800 transition cursor-pointer min-h-[40px]">
                            Batal
                        </button>
                        <button type="button" wire:click="deleteUser" class="w-full inline-flex items-center justify-center py-2.5 px-5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm shadow-rose-600/20 transition active:scale-95 cursor-pointer min-h-[40px]" style="background-color: #e11d48; color: #ffffff;">
                            Ya, Hapus Akun
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </template>

    <!-- MODAL DETAIL PENGGUNA MOBILE (TELEPORT BODY) -->
    <template x-teleport="body">
        <div x-show="userDetail !== null"
             x-cloak
             @click.self="userDetail = null"
             @keydown.escape.window="userDetail = null"
             style="display: none;"
             class="fixed inset-0 z-[9999] bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl max-w-md w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border border-slate-200">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50 shrink-0">
                    <div class="min-w-0">
                        <h3 class="font-bold text-sm text-slate-900 truncate" x-text="userDetail ? userDetail.name : ''"></h3>
                        <p class="text-[11px] font-mono text-slate-500 truncate" x-text="userDetail ? userDetail.email : ''"></p>
                    </div>
                    <button type="button" @click="userDetail = null" class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition cursor-pointer shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-5 space-y-4 overflow-y-auto flex-1 text-xs">
                    <div class="rounded-xl border border-slate-200 divide-y divide-slate-100 overflow-hidden">
                        <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                            <span class="text-slate-500 font-medium shrink-0">Peran Akses</span>
                            <span class="font-bold text-slate-900 text-right" x-text="userDetail ? userDetail.roleLabel : ''"></span>
                        </div>
                        <div class="px-4 py-2.5 flex justify-between gap-3">
                            <span class="text-slate-500 font-medium shrink-0">Unit Kampus</span>
                            <span class="font-semibold text-slate-800 text-right" x-text="userDetail ? userDetail.campusName : ''"></span>
                        </div>
                        <div class="px-4 py-2.5 flex justify-between gap-3 bg-slate-50/50">
                            <span class="text-slate-500 font-medium shrink-0">Tanggal Dibuat</span>
                            <span class="font-mono text-slate-700 text-right" x-text="userDetail ? userDetail.createdAt : '-'"></span>
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/50 flex flex-wrap items-center justify-end gap-2 shrink-0">
                    <template x-if="userDetail && userDetail.canEdit">
                        <button type="button"
                                @click="const uid = userDetail.id; userDetail = null; formModal = true; $wire.openEditModal(uid)"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700 text-xs font-semibold cursor-pointer min-h-[40px]">
                            Ubah
                        </button>
                    </template>
                    <template x-if="userDetail && userDetail.canReset">
                        <button type="button"
                                @click="if (confirm('Yakin ingin mereset password pengguna ini ke default (password123)?')) { const uid = userDetail.id; userDetail = null; $wire.resetPasswordDefault(uid); }"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl border border-amber-200 bg-amber-50 text-amber-700 text-xs font-semibold cursor-pointer min-h-[40px]">
                            Reset Sandi
                        </button>
                    </template>
                    <template x-if="userDetail && userDetail.canDelete">
                        <button type="button"
                                @click="const uid = userDetail.id; userDetail = null; $wire.confirmDelete(uid)"
                                class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl border border-rose-200 bg-rose-50 text-rose-700 text-xs font-semibold cursor-pointer min-h-[40px]">
                            Hapus
                        </button>
                    </template>
                    <button type="button" @click="userDetail = null" class="w-full sm:w-auto inline-flex items-center justify-center py-2 px-4 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold cursor-pointer min-h-[40px]">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </template>

</div>
