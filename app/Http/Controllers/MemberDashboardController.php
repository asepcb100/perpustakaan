<?php

namespace App\Http\Controllers;

use App\Enums\BookFormat;
use App\Models\Book;
use App\Models\Member;
use App\Models\ReadingHistory;
use Illuminate\Support\Facades\Auth;

class MemberDashboardController extends Controller
{
    public function index()
    {
        $member = Auth::guard('member')->user();

        if ($member instanceof Member && $member->status !== Member::STATUS_ACTIVE) {
            Auth::guard('member')->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();

            return redirect()->route('login')->with('error', 'Akun Anda belum aktif. Tunggu persetujuan petugas.');
        }

        $booksOnline = Book::query()
            ->with(['category', 'publisher', 'shelf'])
            ->whereNotNull('file_url')
            ->where(function ($q) {
                $q->whereIn('format', [BookFormat::Pdf->value, BookFormat::Audio->value])
                    ->orWhereNotNull('file_url');
            })
            ->latest()
            ->take(8)
            ->get();

        $recentReads = ReadingHistory::query()
            ->with('book')
            ->where('member_id', $member?->id)
            ->latest('last_read_at')
            ->take(5)
            ->get();

        return view('member.dashboard', compact('member', 'booksOnline', 'recentReads'));
    }
}
