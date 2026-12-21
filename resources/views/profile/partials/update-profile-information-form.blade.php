<section>
    <div class="mb-4">
        <h2 class="text-[14px] font-semibold text-[#0f0f0f]">Informasi Profil</h2>
        <p class="mt-1 text-[12px] text-[#606060]">Perbarui nama dan alamat email akun Anda.</p>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4 max-w-xl">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="mb-1 block text-[11px] font-medium text-[#606060]">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
            @error('name')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="email" class="mb-1 block text-[11px] font-medium text-[#606060]">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                class="w-full rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] placeholder-[#9a9a9a] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
            @error('email')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 text-[12px] text-[#606060]">
                    <p>
                        Email Anda belum terverifikasi.
                        <button form="send-verification" class="font-medium text-[#C9402F] underline hover:text-[#b73728]">Kirim ulang email verifikasi.</button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-[12px] font-medium text-[#1e7a3d]">Tautan verifikasi baru telah dikirim ke email Anda.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="rounded-full bg-[#C9402F] px-4 py-2 text-[12px] font-semibold text-white shadow-sm hover:bg-[#b73728]">Simpan</button>
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-[12px] text-[#1e7a3d]">Tersimpan.</p>
            @endif
        </div>
    </form>
</section>
