<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-bold text-lg sm:text-xl text-slate-900 tracking-tight">
                Profil Akun
            </h2>
            <p class="hidden sm:block text-xs text-slate-500 mt-0.5">Kelola informasi akun, kata sandi, dan keamanan pengguna.</p>
        </div>
    </x-slot>

    <div class="py-5 sm:py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 sm:space-y-6">
            <div class="p-4 sm:p-8 bg-white border border-slate-200 shadow-sm rounded-2xl">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white border border-slate-200 shadow-sm rounded-2xl">
                <div class="max-w-xl">
                    <livewire:profile.update-password-form />
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white border border-slate-200 shadow-sm rounded-2xl">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
