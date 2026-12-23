<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <span class="text-[10px] font-black text-amber-400 bg-amber-500/10 border border-amber-500/20 px-3 py-1 rounded-full uppercase tracking-widest w-fit">Account Center</span>
            <h1 class="text-2xl font-black text-white tracking-tight">Profile</h1>
            <p class="text-sm text-slate-400">Kelola informasi akun dan keamanan Anda.</p>
        </div>
    </x-slot>

    <div class="space-y-6 max-w-3xl">
        <div class="p-6 sm:p-8 bg-slate-900 border border-slate-800 rounded-3xl shadow-xl">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="p-6 sm:p-8 bg-slate-900 border border-slate-800 rounded-3xl shadow-xl">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-6 sm:p-8 bg-slate-900 border border-slate-800 rounded-3xl shadow-xl">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
