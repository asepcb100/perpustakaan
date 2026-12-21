<x-app-layout>
    <x-slot name="title">Profil Saya</x-slot>
    <x-app-shell :menu-groups="$menuGroups" :active-module="$activeModule">
        <div class="mb-4">
            <p class="mb-1 text-[11px] text-[#606060]">Akun</p>
            <h1 class="text-[18px] font-bold leading-tight text-[#0f0f0f]">Profil Saya</h1>
            <p class="mt-1 text-[12px] text-[#606060]">Kelola informasi akun, kata sandi, dan keamanan.</p>
        </div>

        <div class="max-w-5xl" x-data="{ tab: @js($errors->updatePassword->isNotEmpty() ? 'password' : ($errors->userDeletion->isNotEmpty() ? 'danger' : 'profile')) }">
            <div class="flex flex-col gap-4 md:flex-row md:items-start">
                <aside class="w-full shrink-0 md:w-56">
                    <div class="rounded-xl border border-[#e5e5e5] bg-white p-2">
                        <button type="button" @click="tab='profile'"
                            :class="tab==='profile' ? 'bg-[#fdf2f1] text-[#C9402F] font-medium' : 'text-[#444] hover:bg-[#f2f2f2]'"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-[12px]">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.118a7.5 7.5 0 0115 0A17.933 17.933 0 0112 21.75c-2.68 0-5.216-.584-7.5-1.632z"/></svg>
                            <span>Informasi Profil</span>
                        </button>
                        <button type="button" @click="tab='password'"
                            :class="tab==='password' ? 'bg-[#fdf2f1] text-[#C9402F] font-medium' : 'text-[#444] hover:bg-[#f2f2f2]'"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-[12px]">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V7.125a4.5 4.5 0 10-9 0V10.5m-.75 0h10.5a1.5 1.5 0 011.5 1.5v6.75a1.5 1.5 0 01-1.5 1.5H6.75a1.5 1.5 0 01-1.5-1.5V12a1.5 1.5 0 011.5-1.5z"/></svg>
                            <span>Kata Sandi</span>
                        </button>
                        <button type="button" @click="tab='danger'"
                            :class="tab==='danger' ? 'bg-[#fdf2f1] text-[#c0392b] font-medium' : 'text-[#444] hover:bg-[#f2f2f2]'"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-[12px]">
                            <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                            <span>Hapus Akun</span>
                        </button>
                    </div>
                </aside>

                <div class="min-w-0 flex-1">
                    <div x-show="tab==='profile'" class="rounded-xl border border-[#e5e5e5] bg-white p-4 sm:p-5">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    <div x-show="tab==='password'" x-cloak class="rounded-xl border border-[#e5e5e5] bg-white p-4 sm:p-5">
                        @include('profile.partials.update-password-form')
                    </div>

                    <div x-show="tab==='danger'" x-cloak class="rounded-xl border border-[#f3c9c2] bg-white p-4 sm:p-5">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </x-app-shell>
</x-app-layout>
