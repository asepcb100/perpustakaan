<section class="space-y-4">
    <div>
        <h2 class="text-[14px] font-semibold text-[#c0392b]">Hapus Akun</h2>
        <p class="mt-1 text-[12px] text-[#606060]">Setelah akun dihapus, seluruh data akan dihapus permanen. Pastikan Anda sudah menyimpan data yang diperlukan.</p>
    </div>

    <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="rounded-full border border-[#f3c9c2] bg-[#fdf2f1] px-4 py-2 text-[12px] font-semibold text-[#c0392b] hover:bg-[#fbe4e0]">
        Hapus Akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-[15px] font-semibold text-[#0f0f0f]">Yakin ingin menghapus akun?</h2>
            <p class="mt-1 text-[12px] text-[#606060]">Setelah akun dihapus, seluruh data akan dihapus permanen. Masukkan kata sandi untuk konfirmasi.</p>

            <div class="mt-4">
                <label for="password" class="sr-only">Kata Sandi</label>
                <input id="password" name="password" type="password" placeholder="Kata sandi"
                    class="w-full max-w-sm rounded-lg border border-[#d8d8d8] bg-white px-3 py-2 text-[12px] text-[#0f0f0f] focus:border-[#E8604F] focus:outline-none focus:ring-1 focus:ring-[#E8604F]">
                @error('password', 'userDeletion')<p class="mt-1 text-[11px] text-[#c0392b]">{{ $message }}</p>@enderror
            </div>

            <div class="mt-5 flex justify-end gap-2">
                <button type="button" x-on:click="$dispatch('close')" class="rounded-full border border-[#d3d3d3] px-4 py-2 text-[12px] font-medium text-[#0f0f0f] hover:bg-[#f2f2f2]">Batal</button>
                <button type="submit" class="rounded-full bg-[#c0392b] px-4 py-2 text-[12px] font-semibold text-white hover:bg-[#a93226]">Hapus Akun</button>
            </div>
        </form>
    </x-modal>
</section>
