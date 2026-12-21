<?php

namespace App\Http\Requests\Auth;

use App\Models\Member;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MemberLoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email wajib diisi.',
            'email.string' => 'Email harus berupa teks.',
            'email.email' => 'Email harus berupa alamat email yang valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.string' => 'Kata sandi harus berupa teks.',
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = $this->only('email', 'password');

        if (! Auth::guard('member')->attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai.',
            ]);
        }

        $member = Auth::guard('member')->user();

        if (! $member instanceof Member) {
            Auth::guard('member')->logout();

            throw ValidationException::withMessages([
                'email' => 'Akun member tidak ditemukan.',
            ]);
        }

        if ($member->status === Member::STATUS_PENDING) {
            RateLimiter::clear($this->throttleKey());

            return;
        }

        if ($member->status !== Member::STATUS_ACTIVE) {
            $reason = match ($member->status) {
                Member::STATUS_REJECTED => 'Akun Anda ditolak. '.($member->rejection_note ?? ''),
                Member::STATUS_INACTIVE => 'Akun Anda nonaktif.',
                default => 'Akun Anda belum aktif.',
            };

            Auth::guard('member')->logout();

            throw ValidationException::withMessages([
                'email' => trim($reason),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam '.$seconds.' detik.',
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
