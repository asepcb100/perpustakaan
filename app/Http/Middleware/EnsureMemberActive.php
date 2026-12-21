<?php

namespace App\Http\Middleware;

use App\Models\Member;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureMemberActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $member = Auth::guard('member')->user();

        if (! $member instanceof Member) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        if ($member->status === Member::STATUS_PENDING) {
            return redirect()->route('member.pending');
        }

        if ($member->status !== Member::STATUS_ACTIVE) {
            Auth::guard('member')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = match ($member->status) {
                Member::STATUS_REJECTED => 'Akun Anda ditolak. '.$member->rejection_note,
                Member::STATUS_INACTIVE => 'Akun Anda dinonaktifkan. Silakan hubungi petugas perpustakaan.',
                default => 'Akun Anda belum dapat digunakan.',
            };

            return redirect()->route('login')->with('error', trim($message));
        }

        return $next($request);
    }
}
