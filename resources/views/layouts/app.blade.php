<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'PS2 UAD') }}</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <!-- Fonts: DM Sans & JetBrains Mono (Reference Standard) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            select:not([multiple]) {
                padding-right: 2.5rem !important;
                background-position: right 0.55rem center !important;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#f5f7fa] text-slate-900 h-dvh overflow-hidden">
        <div class="flex h-dvh overflow-hidden" x-data="{ mobileSidebarOpen: false }" @keydown.escape.window="mobileSidebarOpen = false">
            <!-- Left Sidebar Navigation (Drawer on mobile, fixed on lg+) -->
            <livewire:layout.sidebar />

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0 h-dvh overflow-y-auto">
                <!-- Page Top Header (If Provided) -->
                @if (isset($header))
                    <header class="bg-white border-b border-slate-200 shrink-0 sticky top-0 z-20">
                        <div class="max-w-7xl mx-auto py-3 sm:py-4 px-4 sm:px-6 lg:px-8 flex items-center sm:items-start gap-3">
                            <button type="button"
                                    @click="mobileSidebarOpen = true"
                                    aria-label="Buka menu navigasi"
                                    class="lg:hidden min-w-[40px] min-h-[40px] inline-flex items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                            <div class="flex-1 min-w-0">
                                {{ $header }}
                            </div>
                        </div>
                    </header>
                @else
                    <div class="lg:hidden bg-white border-b border-slate-200 px-4 py-3 flex items-center justify-between sticky top-0 z-20">
                        <button type="button"
                                @click="mobileSidebarOpen = true"
                                aria-label="Buka menu navigasi"
                                class="min-w-[40px] min-h-[40px] inline-flex items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-700 hover:bg-slate-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <span class="text-sm font-bold text-slate-900">PS2 <span class="text-emerald-600">UAD</span></span>
                    </div>
                @endif

                <!-- Page Main Body -->
                <main class="flex-1 pb-20 sm:pb-8">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- Global Floating Notification Bell (Bottom Right) -->
        <livewire:layout.notification-bell />

        <!-- Global Floating Toast / Snackbar (Bottom Right) -->
        <x-toast-notification />

        <!-- Global Top-Center Floating Input Validation Alert (Top Center) -->
        <x-top-alert />
    </body>
</html>
