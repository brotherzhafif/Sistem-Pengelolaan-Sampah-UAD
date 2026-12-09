<div>
@if($totalAlerts > 0)
<div class="fixed bottom-4 right-4 sm:bottom-8 sm:right-8 z-40" 
     x-data="{ notifOpen: false }" 
     @click.outside="notifOpen = false"
     @keydown.escape.window="notifOpen = false">
    
    <!-- Medium-Sized Floating Notification Bell Button (Pojok Kanan Bawah) -->
    <button @click="notifOpen = !notifOpen" 
            type="button" 
            class="relative w-12 h-12 sm:w-13 sm:h-13 rounded-2xl bg-white/95 backdrop-blur-md border border-slate-200/90 hover:border-emerald-400 hover:bg-white text-slate-700 hover:text-emerald-700 shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 active:scale-95 cursor-pointer flex items-center justify-center group"
            title="Notifikasi & Peringatan Operasional ({{ $totalAlerts }} aktif)">
        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-slate-700 group-hover:text-emerald-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>

        <!-- Red Alert Badge with Pulse -->
        <span class="absolute -top-1 -right-1 flex h-5 w-5">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
            <span class="relative inline-flex items-center justify-center rounded-full h-5 w-5 bg-rose-600 text-[10px] font-bold text-white leading-none shadow-md ring-2 ring-white">
                {{ $totalAlerts }}
            </span>
        </span>
    </button>

    <!-- Floating Dropdown Popup Card (Opens UPWARDS above the button) -->
    <div x-show="notifOpen" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
         class="absolute right-0 bottom-full mb-3 w-[calc(100vw-2rem)] max-w-sm rounded-2xl bg-white/95 backdrop-blur-md shadow-2xl border border-slate-200/90 z-50 overflow-hidden divide-y divide-slate-100">
        
        <!-- Header Popup -->
        <div class="px-3.5 py-3 bg-slate-50/90 flex items-center justify-between gap-2 border-b border-slate-100">
            <div class="flex items-center gap-1.5 min-w-0">
                <span class="text-xs font-bold text-slate-900 truncate">Peringatan Operasional</span>
                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 whitespace-nowrap shrink-0 leading-tight">
                    <span class="sm:hidden">{{ $totalAlerts }}</span>
                    <span class="hidden sm:inline">{{ $totalAlerts }} Peringatan</span>
                </span>
            </div>
            <a href="{{ route('notifications') }}"
               @click="notifOpen = false"
               class="text-[11px] text-emerald-600 hover:text-emerald-700 font-semibold transition whitespace-nowrap shrink-0">
                Lihat Semua
            </a>
        </div>

        <!-- Daftar Notifikasi (max 3) -->
        <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
            @foreach($alerts as $alert)
                <div class="p-3.5 hover:bg-slate-50/80 transition flex items-start gap-3">
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 mt-0.5 {{ $alert['type'] === 'danger' ? 'bg-rose-100 text-rose-600' : ($alert['type'] === 'warning' ? 'bg-amber-100 text-amber-600' : 'bg-emerald-100 text-emerald-600') }}">
                        @if($alert['type'] === 'danger')
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        @elseif($alert['type'] === 'warning')
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @else
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-1">
                            <h4 class="text-xs font-bold text-slate-900 truncate">{{ $alert['title'] }}</h4>
                            @if(!empty($alert['time']))
                                <span class="text-[9px] text-slate-400 shrink-0 font-medium">{{ $alert['time'] }}</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">{{ $alert['message'] }}</p>
                        @if(!empty($alert['action_url']))
                            <div class="mt-2">
                                <a href="{{ $alert['action_url'] }}" 
                                   @click="notifOpen = false"
                                   class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600 hover:text-emerald-700 transition">
                                    <span>{{ $alert['action_label'] }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Footer -->
        <div class="p-3 bg-slate-50/80">
            @if($totalAlerts > 3)
                <a href="{{ route('notifications') }}"
                   @click="notifOpen = false"
                   class="flex items-center justify-center gap-1.5 w-full py-2 rounded-xl text-xs font-semibold text-emerald-600 hover:text-emerald-700 hover:bg-emerald-50 transition">
                    <span>Lihat {{ $totalAlerts - 3 }} Notifikasi Lainnya</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @else
                <a href="{{ route('notifications') }}"
                   @click="notifOpen = false"
                   class="flex items-center justify-center gap-1.5 w-full py-2 rounded-xl text-xs font-semibold text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition">
                    <span>Buka Halaman Notifikasi Lengkap</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            @endif
        </div>
    </div>
</div>
@endif
</div>
