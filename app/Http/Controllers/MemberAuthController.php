<?php

namespace App\Http\Controllers;

use App\Enums\MemberKind;
use App\Http\Requests\Auth\MemberLoginRequest;
use App\Models\Member;
use App\Models\MemberType;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class MemberAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(MemberLoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return $this->redirectAfterLogin(Auth::guard('member')->user());
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('member')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectAfterLogin(Member $member): RedirectResponse
    {
        $member->update(['last_login_at' => now()]);

        if ($member->status === Member::STATUS_PENDING) {
            return redirect()->route('member.pending');
        }

        return redirect()->intended(route('member.dashboard', absolute: false));
    }

    public function showRegister(): View
    {
        $memberTypes = MemberType::query()->orderBy('name')->get();

        return view('auth.member-register', compact('memberTypes'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Member::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'origin' => ['nullable', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.string' => 'Nama lengkap harus berupa teks.',
            'name.max' => 'Nama lengkap maksimal :max karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.string' => 'Email harus berupa teks.',
            'email.email' => 'Email harus berupa alamat email yang valid.',
            'email.max' => 'Email maksimal :max karakter.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal :min karakter.',
            'phone.string' => 'Nomor HP harus berupa teks.',
            'phone.max' => 'Nomor HP maksimal :max karakter.',
            'address.string' => 'Alamat harus berupa teks.',
            'address.max' => 'Alamat maksimal :max karakter.',
            'origin.string' => 'Asal harus berupa teks.',
            'origin.max' => 'Asal maksimal :max karakter.',
        ]);

        $defaultMemberType = MemberType::query()->where('code', 'SISWA')->first()
            ?? MemberType::query()->first();

        if (! $defaultMemberType) {
            return back()->withErrors(['email' => 'Tipe anggota belum tersedia. Hubungi petugas perpustakaan.'])->withInput();
        }

        $member = Member::create([
            'member_type_id' => $defaultMemberType->id,
            'member_no' => $this->generateMemberNo(),
            'name' => $validated['name'],
            'kind' => MemberKind::Siswa->value,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'origin' => $validated['origin'] ?? null,
            'status' => Member::STATUS_PENDING,
            'is_active' => true,
        ]);

        event(new Registered($member));

        return redirect()->route('login')->with('status', 'Pendaftaran berhasil. Akun menunggu persetujuan petugas.');
    }

    private function generateMemberNo(): string
    {
        $date = now()->format('Ymd');
        $last = Member::query()->whereDate('created_at', now()->toDateString())->withTrashed()->count() + 1;

        return 'MBR-'.$date.'-'.str_pad((string) $last, 4, '0', STR_PAD_LEFT);
    }

    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            Log::warning('Google login failed: '.$e->getMessage());

            return redirect()->route('login')->with('error', 'Gagal masuk dengan Google. Coba lagi.');
        }

        $member = Member::withTrashed()
            ->where('google_id', $googleUser->getId())
            ->first();

        if (! $member && $googleUser->getEmail()) {
            $member = Member::withTrashed()
                ->where('email', $googleUser->getEmail())
                ->first();
        }

        if ($member?->trashed()) {
            $member->update([
                'google_id' => null,
                'google_email' => null,
            ]);
            $member = null;
        }

        if (! $member) {
            $defaultMemberType = MemberType::query()->where('code', 'SISWA')->first()
                ?? MemberType::query()->first();

            if (! $defaultMemberType) {
                return redirect()->route('login')->with('error', 'Tipe anggota belum tersedia. Hubungi petugas perpustakaan.');
            }

            $member = Member::create([
                'member_type_id' => $defaultMemberType->id,
                'member_no' => $this->generateMemberNo(),
                'name' => $googleUser->getName() ?? ($googleUser->getNickname() ?? 'Anggota'),
                'kind' => MemberKind::Siswa->value,
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'google_email' => $googleUser->getEmail(),
                'avatar_url' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
                'status' => Member::STATUS_PENDING,
                'is_active' => true,
            ]);
        } else {
            $member->update([
                'google_id' => $googleUser->getId(),
                'google_email' => $googleUser->getEmail(),
                'avatar_url' => $googleUser->getAvatar() ?? $member->avatar_url,
            ]);
        }

        if ($member->status === Member::STATUS_REJECTED) {
            return redirect()->route('login')->with('error', 'Akun Anda ditolak. '.($member->rejection_note ?? ''));
        }

        if (! in_array($member->status, [Member::STATUS_PENDING, Member::STATUS_ACTIVE], true)) {
            return redirect()->route('login')->with('error', 'Akun Anda tidak aktif. Hubungi petugas perpustakaan.');
        }

        Auth::guard('member')->login($member, true);
        request()->session()->regenerate();

        return $this->redirectAfterLogin($member);
    }
}
